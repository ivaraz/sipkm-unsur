<?php

namespace App\Http\Controllers\mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $profil = $user->profilMahasiswa()
            ->with(['programStudi'])
            ->firstOrFail();

        $pembayaran = $profil->pembayaran;

        $pendaftaran = $profil->pendaftaranPemeriksaan()
            ->first();

        $pemeriksaan = $pendaftaran?->pemeriksaan;

        $srq20 = $pemeriksaan?->srq20;

        return Inertia::render('mahasiswa/dashboard', [
            'mahasiswa' => [
                'nama' => $user->name,
                'nomor_register' => $profil->nomor_register,
                'program_studi' => $profil->programStudi->nama_prodi,
            ],

            'statusPemeriksaan' => match ($pendaftaran?->status_pendaftaran) {
                'menunggu' => 'menunggu',
                'terjadwal' => 'terverifikasi',
                'selesai' => 'selesai',
                'dibatalkan' => 'ditolak',
                default => 'belum',
            },

            'statusPembayaran' => match ($pembayaran?->status_pembayaran) {
                'tervalidasi' => 'terverifikasi',
                'ditolak' => 'ditolak',
                'menunggu' => 'menunggu',
                default => 'belum',
            },

            'statusSrq20' => $srq20 ? 'selesai' : 'belum',

            'informasiTerbaru' => [
                [
                    'judul' => 'Pilih jalur pemeriksaan',
                    'deskripsi' => 'Pemeriksaan dapat dilakukan di Klinik UNSUR atau secara mandiri.',
                ],
            ],
        ]);
    }
}
