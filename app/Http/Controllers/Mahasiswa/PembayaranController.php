<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StorePembayaranRequest;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PembayaranController extends Controller
{
    public function index()
    {
        $profil = Auth::user()
            ->profilMahasiswa()
            ->with('programStudi')
            ->firstOrFail();

        $pembayaran = Pembayaran::where('id_profil_mhs', $profil->id_profil_mhs)
            ->with('admin')
            ->first();

        return Inertia::render('mahasiswa/pembayaran', [
            'mahasiswa' => [
                'nama' => Auth::user()->name,
                'nomor_register' => $profil->nomor_register,
                'program_studi' => $profil->programStudi->nama_prodi,
            ],
            'pembayaran' => $pembayaran ? [
                'jumlah_pembayaran' => $pembayaran->jumlah_pembayaran,
                'tanggal_pembayaran' => $pembayaran->tanggal_pembayaran?->toDateString(),
                'metode_pembayaran' => $pembayaran->metode_pembayaran,
                'status_pembayaran' => $pembayaran->status_pembayaran,
                'catatan' => $pembayaran->catatan,
            ] : null,
        ]);
    }

    public function create()
    {
        $profil = Auth::user()
            ->profilMahasiswa()
            ->with('programStudi')
            ->firstOrFail();

        $pembayaran = Pembayaran::where('id_profil_mhs', $profil->id_profil_mhs)->first();

        return Inertia::render('mahasiswa/upload-bukti-pembayaran', [
            'mahasiswa' => [
                'nama' => Auth::user()->name,
                'nomor_register' => $profil->nomor_register,
                'program_studi' => $profil->programStudi->nama_prodi,
            ],
            'pembayaran' => $pembayaran ? [
                'jumlah_pembayaran' => $pembayaran->jumlah_pembayaran,
                'metode_pembayaran' => $pembayaran->metode_pembayaran,
                'status_pembayaran' => $pembayaran->status_pembayaran,
                'catatan' => $pembayaran->catatan,
            ] : null,
        ]);
    }

    public function store(StorePembayaranRequest $request)
    {
        $profil = Auth::user()->profilMahasiswa()->firstOrFail();

        $existing = Pembayaran::where('id_profil_mhs', $profil->id_profil_mhs)->first();

        if ($existing && $existing->status_pembayaran === 'tervalidasi') {
            return back()->withErrors([
                'bukti_pembayaran' => 'Pembayaran yang sudah tervalidasi tidak dapat diubah.',
            ]);
        }

        $file = $request->file('bukti_pembayaran');
        $storedPath = $file->store('pembayaran', 'local');

        $oldPath = $existing?->bukti_pembayaran;

        DB::transaction(function () use ($request, $profil, $existing, $storedPath) {
            if ($existing) {
                $existing->update([
                    'jumlah_pembayaran' => $request->validated('jumlah_pembayaran'),
                    'tanggal_pembayaran' => now()->toDateString(),
                    'metode_pembayaran' => $request->validated('metode_pembayaran'),
                    'status_pembayaran' => 'menunggu',
                    'bukti_pembayaran' => $storedPath,
                    'catatan' => null,
                ]);
            } else {
                Pembayaran::create([
                    'id_profil_mhs' => $profil->id_profil_mhs,
                    'jumlah_pembayaran' => $request->validated('jumlah_pembayaran'),
                    'tanggal_pembayaran' => now()->toDateString(),
                    'metode_pembayaran' => $request->validated('metode_pembayaran'),
                    'status_pembayaran' => 'menunggu',
                    'bukti_pembayaran' => $storedPath,
                    'catatan' => null,
                ]);
            }
        });

        if ($oldPath && $oldPath !== $storedPath) {
            Storage::disk('local')->delete($oldPath);
        }

        return redirect()
            ->route('mahasiswa.pembayaran.index')
            ->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu validasi.');
    }

    public function bukti(): StreamedResponse
    {
        $profil = Auth::user()->profilMahasiswa()->firstOrFail();
        $pembayaran = Pembayaran::where('id_profil_mhs', $profil->id_profil_mhs)->firstOrFail();

        abort_unless($pembayaran->bukti_pembayaran, 404);

        return Storage::disk('local')->download(
            $pembayaran->bukti_pembayaran,
            basename($pembayaran->bukti_pembayaran)
        );
    }
}
