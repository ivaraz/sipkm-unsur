<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PemeriksaanController extends Controller
{
    public function jadwal()
    {
        $user = Auth::user();
        $profil = $user->profilMahasiswa()
            ->with('programStudi')
            ->firstOrFail();

        $pendaftaran = $profil->pendaftaranPemeriksaan()
            ->with('jadwal')
            ->first();

        $pembayaran = $profil->pembayaran;

        $jadwalPeriode = $pendaftaran?->jadwal
            ? collect([$pendaftaran->jadwal])
            : $profil->periode?->jadwalPemeriksaan()
                ->orderBy('tanggal_pemeriksaan')
                ->orderBy('jam')
                ->get();

        return Inertia::render('mahasiswa/jadwal-pemeriksaan', [
            'mahasiswa' => [
                'nama' => $user->name,
                'nomor_register' => $profil->nomor_register,
                'program_studi' => $profil->programStudi->nama_prodi,
            ],
            'pendaftaran' => $pendaftaran ? [
                'metode_pemeriksaan' => $pendaftaran->metode_pemeriksaan,
                'status_pendaftaran' => $pendaftaran->status_pendaftaran,
                'tanggal_pendaftaran' => $pendaftaran->tanggal_pendaftaran?->toDateString(),
            ] : null,
            'pembayaran_tervalidasi' => $pembayaran?->status_pembayaran === 'tervalidasi',
            'jadwal' => ($jadwalPeriode ?? collect())->map(fn ($jadwal) => [
                'tanggal' => $jadwal->tanggal_pemeriksaan?->toDateString(),
                'jam' => substr((string) $jadwal->jam, 0, 5),
                'lokasi' => $jadwal->lokasi,
            ])->values(),
        ]);
    }

    public function riwayat()
    {
        $user = Auth::user();
        $profil = $user->profilMahasiswa()
            ->with('programStudi')
            ->firstOrFail();

        $pendaftaran = $profil->pendaftaranPemeriksaan()
            ->with([
                'jadwal',
                'pemeriksaan.petugas',
                'pemeriksaan.verifikasi.user',
                'pemeriksaan.bukti',
                'pemeriksaan.srq20',
                'pemeriksaan.hasilSPK',
                'pemeriksaan.evaluasiDokter',
            ])
            ->first();

        $pemeriksaan = $pendaftaran?->pemeriksaan;
        $verifikasi = $pemeriksaan?->verifikasi
            ->sortByDesc('tanggal_verifikasi')
            ->values();

        return Inertia::render('mahasiswa/riwayat-pemeriksaan', [
            'mahasiswa' => [
                'nama' => $user->name,
                'nomor_register' => $profil->nomor_register,
                'program_studi' => $profil->programStudi->nama_prodi,
            ],
            'pendaftaran' => $pendaftaran ? [
                'metode_pemeriksaan' => $pendaftaran->metode_pemeriksaan,
                'status_pendaftaran' => $pendaftaran->status_pendaftaran,
                'tanggal_pendaftaran' => $pendaftaran->tanggal_pendaftaran?->toDateString(),
            ] : null,
            'pemeriksaan' => $pemeriksaan ? [
                'tanggal_pemeriksaan' => $pemeriksaan->tanggal_pemeriksaan?->toDateString(),
                'tinggi_badan' => $pemeriksaan->tinggi_badan,
                'berat_badan' => $pemeriksaan->berat_badan,
                'imt' => $pemeriksaan->imt,
                'tekanan_darah' => $pemeriksaan->tekanan_darah,
                'petugas' => $pemeriksaan->petugas?->name,
            ] : null,
            'verifikasi' => $verifikasi?->map(fn ($item) => [
                'tanggal' => $item->tanggal_verifikasi?->toISOString(),
                'status' => $item->status_verifikasi,
                'catatan' => $item->catatan,
                'verifikator' => $item->user?->name,
            ])->all() ?? [],
            'bukti' => $pemeriksaan?->bukti->map(fn ($item) => [
                'id' => $item->id_bukti,
                'nama_file' => $item->nama_file,
                'tanggal_upload' => $item->tanggal_upload?->toDateString(),
                'keterangan' => $item->keterangan,
            ])->all() ?? [],
            'srq20' => $pemeriksaan?->srq20 ? [
                'tanggal_pengisian' => $pemeriksaan->srq20->tanggal_pengisian?->toDateString(),
                'total_skor' => $pemeriksaan->srq20->total_skor,
                'status_screening' => $pemeriksaan->srq20->status_screening,
            ] : null,
            'hasil_spk' => $pemeriksaan?->hasilSPK ? [
                'nilai_defuzzifikasi' => $pemeriksaan->hasilSPK->nilai_defuzzifikasi,
                'kategori_kondisi' => $pemeriksaan->hasilSPK->kategori_kondisi,
                'tanggal_analisis' => $pemeriksaan->hasilSPK->tanggal_analisis?->toDateString(),
                'versi_metode' => $pemeriksaan->hasilSPK->versi_metode,
            ] : null,
            'evaluasi_dokter' => $pemeriksaan?->evaluasiDokter ? [
                'tanggal_evaluasi' => $pemeriksaan->evaluasiDokter->tanggal_evaluasi?->toDateString(),
                'kesimpulan' => $pemeriksaan->evaluasiDokter->kesimpulan,
                'catatan' => $pemeriksaan->evaluasiDokter->catatan,
                'rekomendasi_tindak_lanjut' => $pemeriksaan->evaluasiDokter->rekomendasi_tindak_lanjut,
            ] : null,
        ]);
    }
}
