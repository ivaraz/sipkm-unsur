<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreSrq20Request;
use App\Models\JawabanSRQ20;
use App\Models\SRQ20;
use App\Services\SPK\MamdaniSPKService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class Srq20Controller extends Controller
{
    public function create()
    {
        $user = Auth::user();
        $profil = $user->profilMahasiswa()->with('programStudi')->firstOrFail();
        $pendaftaran = $profil->pendaftaranPemeriksaan()
            ->with('pemeriksaan.srq20.jawaban')
            ->first();
        $pemeriksaan = $pendaftaran?->pemeriksaan;
        $srq20 = $pemeriksaan?->srq20;

        return Inertia::render('mahasiswa/srq20', [
            'mahasiswa' => [
                'nama' => $user->name,
                'nomor_register' => $profil->nomor_register,
                'program_studi' => $profil->programStudi->nama_prodi,
            ],
            'srq20' => $srq20 ? [
                'tanggal_pengisian' => $srq20->tanggal_pengisian?->toDateString(),
                'total_skor' => $srq20->total_skor,
                'status_screening' => $srq20->status_screening,
                'jawaban' => $srq20->jawaban->sortBy('no_pertanyaan')->pluck('jawaban')->values(),
            ] : null,
            'dapat_mengisi' => (bool) $pemeriksaan,
        ]);
    }

    public function store(StoreSrq20Request $request, MamdaniSPKService $spkService)
    {
        $profil = Auth::user()->profilMahasiswa()->firstOrFail();
        $pendaftaran = $profil->pendaftaranPemeriksaan()->with('pemeriksaan')->firstOrFail();
        $pemeriksaan = $pendaftaran->pemeriksaan;

        abort_unless($pemeriksaan, 422, 'Pemeriksaan belum tersedia.');

        if ($pemeriksaan->srq20()->exists()) {
            return back()->withErrors(['jawaban' => 'SRQ-20 untuk pemeriksaan ini sudah pernah diisi.']);
        }

        $jawaban = array_values($request->validated('jawaban'));
        $totalSkor = collect($jawaban)->filter(fn ($item) => $item === 'ya')->count();

        DB::transaction(function () use ($pemeriksaan, $jawaban, $totalSkor) {
            $srq20 = SRQ20::create([
                'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan,
                'tanggal_pengisian' => now()->toDateString(),
                'total_skor' => $totalSkor,
                'status_screening' => $totalSkor >= 5 ? 'terindikasi' : 'tidak_terindikasi',
            ]);

            foreach ($jawaban as $index => $jawabanItem) {
                JawabanSRQ20::create([
                    'id_srq' => $srq20->id_srq,
                    'no_pertanyaan' => $index + 1,
                    'jawaban' => $jawabanItem,
                    'skor' => $jawabanItem === 'ya' ? 1 : 0,
                ]);
            }
        });
        $spkService->recalculate($pemeriksaan);

        return redirect()
            ->route('mahasiswa.riwayat-pemeriksaan')
            ->with('success', 'SRQ-20 berhasil disimpan.');
    }
}
