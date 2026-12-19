<?php

namespace App\Http\Controllers\Fakultas;

use App\Http\Controllers\Controller;
use App\Models\ProfilMahasiswa;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $faculty = Auth::user()->fakultas()->with('programStudi')->firstOrFail();
        $studyIds = $faculty->programStudi->pluck('id_prodi');

        $profiles = ProfilMahasiswa::query()
            ->with([
                'user',
                'programStudi',
                'periode',
                'pembayaran',
                'pendaftaranPemeriksaan.pemeriksaan.evaluasiDokter',
            ])
            ->whereIn('id_prodi', $studyIds)
            ->latest()
            ->limit(100)
            ->get();

        $summary = [
            'total_mahasiswa' => $profiles->count(),
            'jumlah_prodi' => $faculty->programStudi->count(),
            'pembayaran_tervalidasi' => $profiles->filter(fn ($profile) => $profile->pembayaran?->status_pembayaran === 'tervalidasi')->count(),
            'pendaftaran' => $profiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan !== null)->count(),
            'pemeriksaan' => $profiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan?->pemeriksaan !== null)->count(),
            'evaluasi_dokter' => $profiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan?->pemeriksaan?->evaluasiDokter !== null)->count(),
        ];

        $studies = $faculty->programStudi->map(function ($study) use ($profiles) {
            $studyProfiles = $profiles->where('id_prodi', $study->id_prodi);
            return [
                'id' => $study->id_prodi,
                'nama_prodi' => $study->nama_prodi,
                'jenjang' => $study->jenjang,
                'total_mahasiswa' => $studyProfiles->count(),
                'pembayaran_tervalidasi' => $studyProfiles->filter(fn ($profile) => $profile->pembayaran?->status_pembayaran === 'tervalidasi')->count(),
                'pemeriksaan' => $studyProfiles->filter(fn ($profile) => $profile->pendaftaranPemeriksaan?->pemeriksaan !== null)->count(),
            ];
        })->values();

        return Inertia::render('fakultas/dashboard', [
            'faculty' => [
                'nama' => $faculty->nama_fakultas,
            ],
            'summary' => $summary,
            'studies' => $studies,
        ]);
    }
}
