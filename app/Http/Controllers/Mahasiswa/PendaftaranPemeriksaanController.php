<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\PendaftaranPemeriksaan;

class PendaftaranPemeriksaanController extends Controller
{
    public function create()
    {
        $user = Auth::user();

        $profil = $user->profilMahasiswa()
            ->with('programStudi')
            ->firstOrFail();

        return Inertia::render('mahasiswa/pendaftaranMahasiswa', [
            'mahasiswa' => [
                'nama' => $user->name,
                'nomor_register' => $profil->nomor_register,
                'program_studi' => $profil->programStudi->nama_prodi,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'metode_pemeriksaan' => [
                'required',
                'in:klinik_unsur,klinik_luar',
            ],
        ]);

        $profil = Auth::user()
            ->profilMahasiswa()
            ->firstOrFail();

        $pembayaran = $profil->pembayaran;

        if (! $pembayaran || $pembayaran->status_pembayaran !== 'tervalidasi') {
            return back()->withErrors([
                'metode_pemeriksaan' => 'Pendaftaran hanya dapat dilakukan setelah pembayaran tervalidasi.',
            ]);
        }

        // Cegah pendaftaran pemeriksaan ganda.
        if (PendaftaranPemeriksaan::where('id_profil_mhs', $profil->id_profil_mhs)->exists()) {
            return back()->withErrors([
                'metode_pemeriksaan' => 'Anda sudah memiliki pendaftaran pemeriksaan.',
            ]);
        }

        PendaftaranPemeriksaan::create([
            'id_profil_mhs' => $profil->id_profil_mhs,
            'metode_pemeriksaan' => $validated['metode_pemeriksaan'],
            'tanggal_pendaftaran' => now()->toDateString(),
            'status_pendaftaran' => 'menunggu',
        ]);

        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('success', 'Pendaftaran pemeriksaan berhasil dibuat.');
    }
}
