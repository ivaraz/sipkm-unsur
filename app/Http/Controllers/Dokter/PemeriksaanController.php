<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dokter\SaveEvaluasiDokterRequest;
use App\Models\EvaluasiDokter;
use App\Models\PemeriksaanKesehatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PemeriksaanController extends Controller
{
    public function dashboard()
    {
        $examinations = PemeriksaanKesehatan::query()
            ->with([
                'pendaftaran.mahasiswa.user',
                'pendaftaran.mahasiswa.programStudi',
                'hasilSPK',
                'evaluasiDokter',
            ])
            ->whereNotNull('tinggi_badan')
            ->whereNotNull('berat_badan')
            ->whereNotNull('imt')
            ->whereNotNull('tekanan_darah')
            ->whereHas(
                'pendaftaran.mahasiswa.pembayaran',
                fn ($query) => $query->where('status_pembayaran', 'tervalidasi')
            )
            ->latest('tanggal_pemeriksaan')
            ->limit(100)
            ->get();

        $summary = [
            'siap_tinjau' => $examinations->count(),
            'belum_dievaluasi' => $examinations->filter(fn ($exam) => $exam->evaluasiDokter === null)->count(),
            'sudah_dievaluasi' => $examinations->filter(fn ($exam) => $exam->evaluasiDokter !== null)->count(),
            'hasil_spk_tersedia' => $examinations->filter(fn ($exam) => $exam->hasilSPK !== null)->count(),
            'sehat' => $examinations->filter(
                fn ($exam) => $this->spkRecommendation($exam->hasilSPK?->kategori_kondisi) === 'Sehat'
            )->count(),
            'perlu_evaluasi_tindak_lanjut' => $examinations->filter(
                fn ($exam) => $this->spkRecommendation($exam->hasilSPK?->kategori_kondisi) === 'Perlu Evaluasi Tindak Lanjut'
            )->count(),
        ];

        $mapped = $examinations->map(fn (PemeriksaanKesehatan $exam) => $this->mapDashboardExamination($exam));

        return Inertia::render('dokter/dashboard', [
            'summary' => $summary,
            'spkCategories' => [
                'sehat' => $mapped
                    ->filter(fn (array $exam) => $exam['rekomendasi_spk'] === 'Sehat')
                    ->values(),
                'perlu_evaluasi_tindak_lanjut' => $mapped
                    ->filter(fn (array $exam) => $exam['rekomendasi_spk'] === 'Perlu Evaluasi Tindak Lanjut')
                    ->values(),
            ],
            'recent' => $mapped->take(8)->values(),
        ]);
    }

    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $reviewed = $request->string('reviewed')->toString();

        $examinations = PemeriksaanKesehatan::query()
            ->with([
                'pendaftaran.mahasiswa.user',
                'pendaftaran.mahasiswa.programStudi',
                'hasilSPK',
                'evaluasiDokter',
            ])
            ->whereNotNull('tinggi_badan')
            ->whereNotNull('berat_badan')
            ->whereNotNull('imt')
            ->whereNotNull('tekanan_darah')
            ->whereHas(
                'pendaftaran.mahasiswa.pembayaran',
                fn ($query) => $query->where('status_pembayaran', 'tervalidasi')
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('pendaftaran.mahasiswa', function ($student) use ($search) {
                    $student->where('nomor_register', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($reviewed === 'yes', fn ($query) => $query->whereHas('evaluasiDokter'))
            ->when($reviewed === 'no', fn ($query) => $query->whereDoesntHave('evaluasiDokter'))
            ->latest('tanggal_pemeriksaan')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (PemeriksaanKesehatan $examination) => [
                'id' => $examination->id_pemeriksaan,
                'tanggal_pemeriksaan' => $examination->tanggal_pemeriksaan->toDateString(),
                'nama' => $examination->pendaftaran->mahasiswa->user->name,
                'nomor_register' => $examination->pendaftaran->mahasiswa->nomor_register,
                'program_studi' => $examination->pendaftaran->mahasiswa->programStudi->nama_prodi,
                'kategori_spk' => $examination->hasilSPK?->kategori_kondisi,
                'rekomendasi_spk' => $this->spkRecommendation($examination->hasilSPK?->kategori_kondisi),
                'sudah_dievaluasi' => (bool) $examination->evaluasiDokter,
                'tanggal_evaluasi' => $examination->evaluasiDokter?->tanggal_evaluasi?->toDateString(),
            ]);

        return Inertia::render('dokter/pemeriksaan/index', [
            'examinations' => $examinations,
            'filters' => [
                'search' => $search,
                'reviewed' => $reviewed,
            ],
        ]);
    }

    public function show(PemeriksaanKesehatan $examination)
    {
        $examination->load([
            'pendaftaran.mahasiswa.user',
            'pendaftaran.mahasiswa.programStudi',
            'pendaftaran.jadwal',
            'hasilSPK',
            'srq20.jawaban',
            'evaluasiDokter',
        ]);

        abort_unless($this->isReadyForReview($examination), 404);

        return Inertia::render('dokter/pemeriksaan/show', [
            'examination' => [
                'id' => $examination->id_pemeriksaan,
                'tanggal_pemeriksaan' => $examination->tanggal_pemeriksaan->toDateString(),
                'tinggi_badan' => $examination->tinggi_badan,
                'berat_badan' => $examination->berat_badan,
                'imt' => $examination->imt,
                'tekanan_darah' => $examination->tekanan_darah,
                'mahasiswa' => [
                    'nama' => $examination->pendaftaran->mahasiswa->user->name,
                    'nomor_register' => $examination->pendaftaran->mahasiswa->nomor_register,
                    'program_studi' => $examination->pendaftaran->mahasiswa->programStudi->nama_prodi,
                ],
                'metode_pemeriksaan' => $examination->pendaftaran->metode_pemeriksaan,
                'hasil_spk' => $examination->hasilSPK ? [
                    'nilai_defuzzifikasi' => $examination->hasilSPK->nilai_defuzzifikasi,
                    'kategori_kondisi' => $examination->hasilSPK->kategori_kondisi,
                    'rekomendasi_spk' => $this->spkRecommendation($examination->hasilSPK->kategori_kondisi),
                    'tanggal_analisis' => $examination->hasilSPK->tanggal_analisis?->toDateString(),
                    'versi_metode' => $examination->hasilSPK->versi_metode,
                ] : null,
                'srq20' => $examination->srq20 ? [
                    'tanggal_pengisian' => $examination->srq20->tanggal_pengisian?->toDateString(),
                    'total_skor' => $examination->srq20->total_skor,
                    'status_screening' => $examination->srq20->status_screening,
                    'jawaban' => $examination->srq20->jawaban
                        ->sortBy('no_pertanyaan')
                        ->map(fn ($item) => [
                            'no_pertanyaan' => $item->no_pertanyaan,
                            'jawaban' => $item->jawaban,
                            'skor' => $item->skor,
                        ])
                        ->values()
                        ->all(),
                ] : null,
                'evaluasi' => $examination->evaluasiDokter ? [
                    'kesimpulan' => $examination->evaluasiDokter->kesimpulan,
                    'catatan' => $examination->evaluasiDokter->catatan,
                    'rekomendasi_tindak_lanjut' => $examination->evaluasiDokter->rekomendasi_tindak_lanjut,
                ] : null,
            ],
        ]);
    }

    public function update(
        SaveEvaluasiDokterRequest $request,
        PemeriksaanKesehatan $examination
    ) {
        abort_unless($this->isReadyForReview($examination), 404);

        DB::transaction(function () use ($request, $examination) {
            $evaluation = EvaluasiDokter::query()
                ->where('id_pemeriksaan', $examination->id_pemeriksaan)
                ->lockForUpdate()
                ->first();

            $validated = $request->validated();

            $attributes = [
                ...$validated,
                'rekomendasi_tindak_lanjut' => $validated['kesimpulan'] === 'Tidak Sehat'
                    ? ($validated['rekomendasi_tindak_lanjut'] ?? null)
                    : null,
                'id_user_dokter' => Auth::id(),
                'tanggal_evaluasi' => now()->toDateString(),
            ];

            if ($evaluation) {
                $evaluation->update($attributes);
            } else {
                EvaluasiDokter::create([
                    ...$attributes,
                    'id_pemeriksaan' => $examination->id_pemeriksaan,
                ]);
            }
        });

        return redirect()
            ->route('dokter.pemeriksaan.show', $examination)
            ->with('success', 'Evaluasi dokter berhasil disimpan.');
    }

    private function mapDashboardExamination(PemeriksaanKesehatan $exam): array
    {
        return [
            'id' => $exam->id_pemeriksaan,
            'nama' => $exam->pendaftaran->mahasiswa->user->name,
            'nomor_register' => $exam->pendaftaran->mahasiswa->nomor_register,
            'program_studi' => $exam->pendaftaran->mahasiswa->programStudi?->nama_prodi,
            'tanggal_pemeriksaan' => $exam->tanggal_pemeriksaan->toDateString(),
            'kategori_spk' => $exam->hasilSPK?->kategori_kondisi,
            'rekomendasi_spk' => $this->spkRecommendation($exam->hasilSPK?->kategori_kondisi),
            'nilai_defuzzifikasi' => $exam->hasilSPK?->nilai_defuzzifikasi,
            'sudah_dievaluasi' => $exam->evaluasiDokter !== null,
        ];
    }

    private function spkRecommendation(?string $kategoriKondisi): ?string
    {
        return match ($kategoriKondisi) {
            'normal' => 'Sehat',
            'perlu_perhatian', 'perlu_evaluasi_lanjut' => 'Perlu Evaluasi Tindak Lanjut',
            default => null,
        };
    }

    private function isReadyForReview(PemeriksaanKesehatan $examination): bool
    {
        return $examination->tinggi_badan !== null
            && $examination->berat_badan !== null
            && $examination->imt !== null
            && $examination->tekanan_darah !== null
            && $examination->pendaftaran()
                ->whereHas('mahasiswa.pembayaran', fn ($query) => $query->where('status_pembayaran', 'tervalidasi'))
                ->exists();
    }
}
