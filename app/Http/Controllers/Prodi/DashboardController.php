<?php

namespace App\Http\Controllers\Prodi;

use App\Http\Controllers\Controller;
use App\Models\ProfilMahasiswa;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $study = Auth::user()->programStudi()->with('fakultas')->firstOrFail();

        $profiles = ProfilMahasiswa::query()
            ->with([
                'user',
                'periode',
                'pembayaran',
                'pendaftaranPemeriksaan.pemeriksaan.evaluasiDokter',
                'pendaftaranPemeriksaan.pemeriksaan.srq20',
            ])
            ->where('id_prodi', $study->id_prodi)
            ->latest()
            ->limit(100)
            ->get();

        $summary = [
            'total_mahasiswa' => $profiles->count(),
            'pembayaran_tervalidasi' => $profiles->filter(fn ($profile) => $profile->pembayaran?->status_pembayaran === 'tervalidasi')->count(),
            'pendaftaran' => $profiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan !== null)->count(),
            'pemeriksaan' => $profiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan?->pemeriksaan !== null)->count(),
            'evaluasi_dokter' => $profiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan?->pemeriksaan?->evaluasiDokter !== null)->count(),
        ];

        $students = $profiles->map(fn ($profile) => [
            'nama' => $profile->user->name,
            'nomor_register' => $profile->nomor_register,
            'periode' => $profile->periode?->nama_periode,
            'status_pembayaran' => $profile->pembayaran?->status_pembayaran ?? 'belum',
            'status_pendaftaran' => $profile->pendaftaranPemeriksaan?->status_pendaftaran ?? 'belum',
            'srq20' => $profile->pendaftaranPemeriksaan?->pemeriksaan?->srq20
                ? $profile->pendaftaranPemeriksaan->pemeriksaan->srq20->status_screening
                : 'belum',
            'evaluasi_dokter' => $profile->pendaftaranPemeriksaan?->pemeriksaan?->evaluasiDokter
                ? 'Ada'
                : 'Belum',
        ]);

        return Inertia::render('prodi/dashboard', [
            'study' => [
                'nama_prodi' => $study->nama_prodi,
                'jenjang' => $study->jenjang,
                'fakultas' => $study->fakultas?->nama_fakultas,
            ],
            'summary' => $summary,
            'students' => $students,
        ]);
    }
}
