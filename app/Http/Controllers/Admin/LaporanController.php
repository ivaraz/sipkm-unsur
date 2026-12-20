<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BuatLaporanRequest;
use App\Models\Fakultas;
use App\Models\Laporan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\PeriodePMB;
use App\Models\ProfilMahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'tanggal_mulai' => $request->string('tanggal_mulai')->toString(),
            'tanggal_selesai' => $request->string('tanggal_selesai')->toString(),
            'jenis_laporan' => $request->string('jenis_laporan')->toString(),
            'id_periode' => $request->string('id_periode')->toString(),
            'id_fakultas' => $request->string('id_fakultas')->toString(),
            'id_prodi' => $request->string('id_prodi')->toString(),
        ];

        $profileQuery = ProfilMahasiswa::query()
            ->with([
                'user',
                'programStudi.fakultas',
                'periode',
                'pembayaran',
                'pendaftaranPemeriksaan.pemeriksaan.evaluasiDokter',
                'pendaftaranPemeriksaan.pemeriksaan.srq20',
                'pendaftaranPemeriksaan.pemeriksaan.hasilSPK',
            ])
            ->when($filters['tanggal_mulai'] !== '', fn ($query) => $query->whereHas(
                'pendaftaranPemeriksaan',
                fn ($registration) => $registration->whereDate('tanggal_pendaftaran', '>=', $filters['tanggal_mulai'])
            ))
            ->when($filters['tanggal_selesai'] !== '', fn ($query) => $query->whereHas(
                'pendaftaranPemeriksaan',
                fn ($registration) => $registration->whereDate('tanggal_pendaftaran', '<=', $filters['tanggal_selesai'])
            ))
            ->when($filters['id_periode'] !== '', fn ($query) => $query->where('id_periode', $filters['id_periode']))
            ->when($filters['id_fakultas'] !== '', fn ($query) => $query->whereHas(
                'programStudi',
                fn ($study) => $study->where('id_fakultas', $filters['id_fakultas'])
            ))
            ->when($filters['id_prodi'] !== '', fn ($query) => $query->where('id_prodi', $filters['id_prodi']));

        $profiles = $profileQuery->get();

        $summary = [
            'peserta' => $profiles->count(),
            'pembayaran_menunggu' => $profiles->filter(fn ($profile) => $profile->pembayaran?->status_pembayaran === 'menunggu')->count(),
            'pembayaran_tervalidasi' => $profiles->filter(fn ($profile) => $profile->pembayaran?->status_pembayaran === 'tervalidasi')->count(),
            'pembayaran_ditolak' => $profiles->filter(fn ($profile) => $profile->pembayaran?->status_pembayaran === 'ditolak')->count(),
            'pendaftaran' => $profiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan !== null)->count(),
            'pemeriksaan' => $profiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan?->pemeriksaan !== null)->count(),
            'evaluasi_dokter' => $profiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan?->pemeriksaan?->evaluasiDokter !== null)->count(),
        ];

        $records = $profiles->map(fn (ProfilMahasiswa $profile) => [
            'nomor_register' => $profile->nomor_register,
            'nama' => $profile->user->name,
            'program_studi' => $profile->programStudi?->nama_prodi,
            'fakultas' => $profile->programStudi?->fakultas?->nama_fakultas,
            'periode' => $profile->periode?->nama_periode,
            'status_pembayaran' => $profile->pembayaran?->status_pembayaran ?? 'belum',
            'status_pendaftaran' => $profile->pendaftaranPemeriksaan?->status_pendaftaran ?? 'belum',
            'status_srq20' => $profile->pendaftaranPemeriksaan?->pemeriksaan?->srq20
                ? $profile->pendaftaranPemeriksaan->pemeriksaan->srq20->status_screening
                : 'belum',
            'hasil_spk' => $profile->pendaftaranPemeriksaan?->pemeriksaan?->hasilSPK?->kategori_kondisi ?? '-',
            'evaluasi_dokter' => $profile->pendaftaranPemeriksaan?->pemeriksaan?->evaluasiDokter
                ? 'Ada'
                : 'Belum',
        ]);

        $reports = Laporan::query()
            ->with('admin')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/laporan', [
            'summary' => $summary,
            'records' => $records,
            'reports' => $reports->through(fn (Laporan $report) => [
                'id' => $report->id_laporan,
                'jenis_laporan' => $report->jenis_laporan,
                'tanggal_mulai' => $report->tanggal_mulai->toDateString(),
                'tanggal_selesai' => $report->tanggal_selesai->toDateString(),
                'tanggal_dibuat' => $report->tanggal_dibuat->toDateString(),
                'file_laporan' => $report->file_laporan,
                'dibuat_oleh' => $report->admin?->name,
            ]),
            'filters' => $filters,
            'periods' => PeriodePMB::orderByDesc('tahun')->get(['id_periode', 'nama_periode', 'tahun']),
            'faculties' => Fakultas::orderBy('nama_fakultas')->get(['id_fakultas', 'nama_fakultas']),
            'programStudies' => ProgramStudi::orderBy('nama_prodi')->get(['id_prodi', 'nama_prodi']),
        ]);
    }

    public function store(BuatLaporanRequest $request)
    {
        $validated = $request->validated();

        $reportData = $this->buildReportRecords($validated);
        $rows = [];
        $rows[] = ['Nomor Register', 'Nama', 'Program Studi', 'Fakultas', 'Periode', 'Pembayaran', 'Pendaftaran', 'SRQ-20', 'Hasil SPK', 'Evaluasi Dokter'];
        foreach ($reportData as $record) {
            $rows[] = [
                $record['nomor_register'],
                $record['nama'],
                $record['program_studi'],
                $record['fakultas'],
                $record['periode'],
                $record['status_pembayaran'],
                $record['status_pendaftaran'],
                $record['status_srq20'],
                $record['hasil_spk'],
                $record['evaluasi_dokter'],
            ];
        }

        $path = 'laporan/laporan-'.now()->format('Ymd-His').'-'.uniqid().'.csv';
        $content = implode("\n", array_map(
            fn (array $row) => implode(',', array_map(
                fn ($value) => '"'.str_replace('"', '""', (string) $value).'"',
                $row
            )),
            $rows
        ));
        if (! Storage::disk('local')->put($path, $content)) {
            abort(500, 'Laporan gagal disimpan.');
        }

        DB::transaction(fn () => Laporan::create([
            'id_user' => Auth::id(),
            'jenis_laporan' => $validated['jenis_laporan'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'tanggal_dibuat' => now()->toDateString(),
            'file_laporan' => $path,
        ]));

        return back()->with('success', 'Laporan berhasil dibuat.');
    }

    public function download(Laporan $report): StreamedResponse
    {
        abort_unless($report->file_laporan && Storage::disk('local')->exists($report->file_laporan), 404);

        return Storage::disk('local')->download(
            $report->file_laporan,
            'laporan-sipkm-'.$report->tanggal_dibuat->format('Ymd').'.csv'
        );
    }

    private function buildReportRecords(array $filters): array
    {
        $query = ProfilMahasiswa::query()
            ->with([
                'user',
                'programStudi.fakultas',
                'periode',
                'pembayaran',
                'pendaftaranPemeriksaan.pemeriksaan.evaluasiDokter',
                'pendaftaranPemeriksaan.pemeriksaan.srq20',
                'pendaftaranPemeriksaan.pemeriksaan.hasilSPK',
            ])
            ->whereHas('pendaftaranPemeriksaan', function ($registration) use ($filters) {
                $registration->whereDate('tanggal_pendaftaran', '>=', $filters['tanggal_mulai'])
                    ->whereDate('tanggal_pendaftaran', '<=', $filters['tanggal_selesai']);
            })
            ->when(! empty($filters['id_periode']), fn ($query) => $query->where('id_periode', $filters['id_periode']))
            ->when(! empty($filters['id_fakultas']), fn ($query) => $query->whereHas(
                'programStudi',
                fn ($study) => $study->where('id_fakultas', $filters['id_fakultas'])
            ))
            ->when(! empty($filters['id_prodi']), fn ($query) => $query->where('id_prodi', $filters['id_prodi']));

        return $query->get()->map(fn (ProfilMahasiswa $profile) => [
            'nomor_register' => $profile->nomor_register,
            'nama' => $profile->user->name,
            'program_studi' => $profile->programStudi?->nama_prodi ?? '-',
            'fakultas' => $profile->programStudi?->fakultas?->nama_fakultas ?? '-',
            'periode' => $profile->periode?->nama_periode ?? '-',
            'status_pembayaran' => $profile->pembayaran?->status_pembayaran ?? 'belum',
            'status_pendaftaran' => $profile->pendaftaranPemeriksaan?->status_pendaftaran ?? 'belum',
            'status_srq20' => $profile->pendaftaranPemeriksaan?->pemeriksaan?->srq20
                ? $profile->pendaftaranPemeriksaan->pemeriksaan->srq20->status_screening
                : 'belum',
            'hasil_spk' => $profile->pendaftaranPemeriksaan?->pemeriksaan?->hasilSPK?->kategori_kondisi ?? '-',
            'evaluasi_dokter' => $profile->pendaftaranPemeriksaan?->pemeriksaan?->evaluasiDokter ? 'Ada' : 'Belum',
        ])->all();
    }
}
