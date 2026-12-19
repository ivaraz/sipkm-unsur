<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\StoreBuktiPemeriksaanRequest;
use App\Models\BuktiPemeriksaan;
use App\Models\PemeriksaanKesehatan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BuktiPemeriksaanController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        $profil = $user->profilMahasiswa()->with('programStudi')->firstOrFail();
        $pendaftaran = $profil->pendaftaranPemeriksaan()
            ->with(['pemeriksaan.bukti'])
            ->first();
        $pemeriksaan = $pendaftaran?->pemeriksaan;

        return Inertia::render('mahasiswa/upload-bukti-pemeriksaan', [
            'mahasiswa' => [
                'nama' => $user->name,
                'nomor_register' => $profil->nomor_register,
                'program_studi' => $profil->programStudi->nama_prodi,
            ],
            'pendaftaran' => $pendaftaran ? [
                'metode_pemeriksaan' => $pendaftaran->metode_pemeriksaan,
                'status_pendaftaran' => $pendaftaran->status_pendaftaran,
            ] : null,
            'bukti' => $pemeriksaan?->bukti->map(fn ($item) => [
                'id' => $item->id_bukti,
                'nama_file' => $item->nama_file,
                'tanggal_upload' => $item->tanggal_upload?->toDateString(),
                'keterangan' => $item->keterangan,
            ])->all() ?? [],
        ]);
    }

    public function store(StoreBuktiPemeriksaanRequest $request)
    {
        $profil = Auth::user()->profilMahasiswa()->firstOrFail();
        $pendaftaran = $profil->pendaftaranPemeriksaan()->firstOrFail();

        abort_unless(
            $pendaftaran->metode_pemeriksaan === 'klinik_luar',
            422,
            'Upload bukti hanya tersedia untuk jalur pemeriksaan mandiri.'
        );

        $pembayaran = $profil->pembayaran;
        abort_unless($pembayaran?->status_pembayaran === 'tervalidasi', 422, 'Pembayaran belum tervalidasi.');

        $file = $request->file('bukti');
        $storedPath = $file->store('bukti-pemeriksaan', 'local');

        DB::transaction(function () use ($request, $pendaftaran, $file, $storedPath) {
            $pemeriksaan = PemeriksaanKesehatan::firstOrCreate(
                ['id_pendaftaran' => $pendaftaran->id_pendaftaran],
                [
                    'tanggal_pemeriksaan' => $request->validated('tanggal_pemeriksaan'),
                ]
            );

            $pemeriksaan->update([
                'tanggal_pemeriksaan' => $request->validated('tanggal_pemeriksaan'),
            ]);

            BuktiPemeriksaan::create([
                'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan,
                'nama_file' => $file->getClientOriginalName(),
                'file_path' => $storedPath,
                'tanggal_upload' => now()->toDateString(),
                'keterangan' => $request->validated('keterangan'),
            ]);
        });

        return redirect()
            ->route('mahasiswa.riwayat-pemeriksaan')
            ->with('success', 'Bukti pemeriksaan berhasil diunggah.');
    }

    public function download(BuktiPemeriksaan $bukti): StreamedResponse
    {
        $profil = Auth::user()->profilMahasiswa()->firstOrFail();
        $belongsToStudent = $bukti->pemeriksaan()
            ->whereHas('pendaftaran', fn ($query) => $query->where('id_profil_mhs', $profil->id_profil_mhs))
            ->exists();

        abort_unless($belongsToStudent, 404);

        return Storage::disk('local')->download(
            $bukti->file_path,
            $bukti->nama_file
        );
    }
}
