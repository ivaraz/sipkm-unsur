<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranPemeriksaan;
use App\Models\Pembayaran;
use App\Models\PemeriksaanKesehatan;
use App\Models\ProfilMahasiswa;
use App\Models\User;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = [
            'peserta' => ProfilMahasiswa::count(),
            'pembayaran_menunggu' => Pembayaran::where('status_pembayaran', 'menunggu')->count(),
            'pembayaran_tervalidasi' => Pembayaran::where('status_pembayaran', 'tervalidasi')->count(),
            'pendaftaran' => PendaftaranPemeriksaan::count(),
            'pemeriksaan' => PemeriksaanKesehatan::count(),
            'akun_aktif' => User::where('status_akun', 'aktif')->count(),
        ];

        $registrationStatuses = PendaftaranPemeriksaan::query()
            ->selectRaw('status_pendaftaran, count(*) as total')
            ->groupBy('status_pendaftaran')
            ->pluck('total', 'status_pendaftaran');

        $paymentStatuses = Pembayaran::query()
            ->selectRaw('status_pembayaran, count(*) as total')
            ->groupBy('status_pembayaran')
            ->pluck('total', 'status_pembayaran');

        $recentRegistrations = PendaftaranPemeriksaan::query()
            ->with(['mahasiswa.user', 'mahasiswa.programStudi', 'jadwal'])
            ->latest('tanggal_pendaftaran')
            ->limit(8)
            ->get()
            ->map(fn (PendaftaranPemeriksaan $registration) => [
                'nama' => $registration->mahasiswa->user->name,
                'nomor_register' => $registration->mahasiswa->nomor_register,
                'program_studi' => $registration->mahasiswa->programStudi?->nama_prodi,
                'tanggal_pendaftaran' => $registration->tanggal_pendaftaran->toDateString(),
                'status_pendaftaran' => $registration->status_pendaftaran,
                'jadwal' => $registration->jadwal ? [
                    'tanggal' => $registration->jadwal->tanggal_pemeriksaan->toDateString(),
                    'lokasi' => $registration->jadwal->lokasi,
                ] : null,
            ]);

        $recentPayments = Pembayaran::query()
            ->with(['mahasiswa.user'])
            ->latest('tanggal_pembayaran')
            ->limit(8)
            ->get()
            ->map(fn (Pembayaran $payment) => [
                'nama' => $payment->mahasiswa->user->name,
                'nomor_register' => $payment->mahasiswa->nomor_register,
                'jumlah_pembayaran' => $payment->jumlah_pembayaran,
                'tanggal_pembayaran' => $payment->tanggal_pembayaran?->toDateString(),
                'status_pembayaran' => $payment->status_pembayaran,
            ]);

        return Inertia::render('admin/dashboard', [
            'summary' => $summary,
            'registrationStatuses' => [
                'menunggu' => (int) ($registrationStatuses['menunggu'] ?? 0),
                'terjadwal' => (int) ($registrationStatuses['terjadwal'] ?? 0),
                'selesai' => (int) ($registrationStatuses['selesai'] ?? 0),
                'dibatalkan' => (int) ($registrationStatuses['dibatalkan'] ?? 0),
            ],
            'paymentStatuses' => [
                'menunggu' => (int) ($paymentStatuses['menunggu'] ?? 0),
                'tervalidasi' => (int) ($paymentStatuses['tervalidasi'] ?? 0),
                'ditolak' => (int) ($paymentStatuses['ditolak'] ?? 0),
            ],
            'recentRegistrations' => $recentRegistrations,
            'recentPayments' => $recentPayments,
        ]);
    }
}
