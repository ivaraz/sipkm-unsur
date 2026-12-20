<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePemeriksaanKesehatanRequest;
use App\Models\PemeriksaanKesehatan;
use App\Services\SPK\MamdaniSPKService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PemeriksaanKesehatanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $examinations = PemeriksaanKesehatan::query()
            ->with([
                'pendaftaran.mahasiswa.user',
                'pendaftaran.mahasiswa.programStudi',
                'pendaftaran.jadwal',
                'petugas',
                'verifikasi',
                'bukti',
            ])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('pendaftaran.mahasiswa', function ($student) use ($search) {
                    $student->where('nomor_register', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['lengkap', 'belum_lengkap'], true), function ($query) use ($status) {
                $complete = $status === 'lengkap';
                if ($complete) {
                    $query->whereNotNull('berat_badan')
                        ->whereNotNull('imt')
                        ->whereNotNull('tinggi_badan')
                        ->whereNotNull('tekanan_darah');
                } else {
                    $query->where(function ($incomplete) {
                        $incomplete->whereNull('tinggi_badan')
                            ->orWhereNull('berat_badan')
                            ->orWhereNull('imt')
                            ->orWhereNull('tekanan_darah');
                    });
                }
            })
            ->latest('tanggal_pemeriksaan')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (PemeriksaanKesehatan $exam) => [
                'id' => $exam->id_pemeriksaan,
                'nama' => $exam->pendaftaran->mahasiswa->user->name,
                'nomor_register' => $exam->pendaftaran->mahasiswa->nomor_register,
                'program_studi' => $exam->pendaftaran->mahasiswa->programStudi?->nama_prodi,
                'metode_pemeriksaan' => $exam->pendaftaran->metode_pemeriksaan,
                'tanggal_pemeriksaan' => $exam->tanggal_pemeriksaan?->toDateString(),
                'tinggi_badan' => $exam->tinggi_badan,
                'berat_badan' => $exam->berat_badan,
                'imt' => $exam->imt,
                'tekanan_darah' => $exam->tekanan_darah,
                'tekanan_sistolik' => $exam->tekanan_sistolik,
                'tekanan_diastolik' => $exam->tekanan_diastolik,
                'petugas' => $exam->petugas?->name,
                'jumlah_bukti' => $exam->bukti->count(),
                'jumlah_verifikasi' => $exam->verifikasi->count(),
                'lengkap' => $exam->tinggi_badan !== null
                    && $exam->berat_badan !== null
                    && $exam->imt !== null
                    && $exam->tekanan_darah !== null,
            ]);

        return Inertia::render('admin/pemeriksaan-kesehatan', [
            'examinations' => $examinations,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function update(
        UpdatePemeriksaanKesehatanRequest $request,
        PemeriksaanKesehatan $examination,
        MamdaniSPKService $spkService,
    )
    {
        $validated = $request->validated();
        $systolic = $validated['tekanan_sistolik'] ?? null;
        $diastolic = $validated['tekanan_diastolik'] ?? null;
        $pressure = $systolic && $diastolic ? $systolic.'/'.$diastolic : null;
        $height = $validated['tinggi_badan'] !== null ? (float) $validated['tinggi_badan'] : null;
        $weight = $validated['berat_badan'] !== null ? (float) $validated['berat_badan'] : null;
        $bmi = $height && $weight
            ? round($weight / (($height / 100) ** 2), 2)
            : null;

        if ($height && $weight && $bmi > 999.99) {
            return back()->withErrors([
                'tinggi_badan' => 'Hasil IMT melebihi kapasitas penyimpanan data.',
            ]);
        }

        DB::transaction(fn () => $examination->update([
            'tanggal_pemeriksaan' => $validated['tanggal_pemeriksaan'],
            'tinggi_badan' => $validated['tinggi_badan'],
            'berat_badan' => $validated['berat_badan'],
            'tekanan_darah' => $pressure,
            'tekanan_sistolik' => $systolic,
            'tekanan_diastolik' => $diastolic,
            'imt' => $bmi,
        ]));
        $spkService->recalculate($examination);

        return back()->with('success', 'Data pemeriksaan berhasil diperbarui.');
    }
}
