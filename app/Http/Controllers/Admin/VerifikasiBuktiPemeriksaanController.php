<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiBuktiPemeriksaanRequest;
use App\Models\BuktiPemeriksaan;
use App\Models\VerifikasiPemeriksaan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerifikasiBuktiPemeriksaanController extends Controller
{
    public function index()
    {
        $search = request('search');

        $bukti = BuktiPemeriksaan::query()
            ->with([
                'pemeriksaan.pendaftaran.mahasiswa.user',
                'pemeriksaan.pendaftaran.mahasiswa.programStudi',
                'pemeriksaan.verifikasi.user',
            ])
            ->when($search, function ($query) use ($search) {
                $query->where('nama_file', 'like', "%{$search}%")
                    ->orWhereHas('pemeriksaan.pendaftaran.mahasiswa', function ($student) use ($search) {
                        $student->where('nomor_register', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/verifikasi-bukti-pemeriksaan', [
            'proofs' => $bukti->through(function ($item) {
                $latest = $item->pemeriksaan->verifikasi
                    ->sortByDesc('tanggal_verifikasi')
                    ->first();

                $pendaftaran = $item->pemeriksaan->pendaftaran;

                return [
                    'id' => $item->id_bukti,
                    'nama_file' => $item->nama_file,
                    'tanggal_upload' => $item->tanggal_upload?->toDateString(),
                    'keterangan' => $item->keterangan,
                    'nama_mahasiswa' => $pendaftaran->mahasiswa->user->name,
                    'nomor_register' => $pendaftaran->mahasiswa->nomor_register,
                    'program_studi' => $pendaftaran->mahasiswa->programStudi?->nama_prodi,
                    'metode_pemeriksaan' => $pendaftaran->metode_pemeriksaan,
                    'status_verifikasi' => $latest?->status_verifikasi,
                    'catatan_verifikasi' => $latest?->catatan,
                    'tanggal_verifikasi' => $latest?->tanggal_verifikasi?->toISOString(),
                    'verifikator' => $latest?->user?->name,
                ];
            }),
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function update(VerifikasiBuktiPemeriksaanRequest $request, BuktiPemeriksaan $proof)
    {
        DB::transaction(function () use ($request, $proof) {
            VerifikasiPemeriksaan::create([
                'id_pemeriksaan' => $proof->id_pemeriksaan,
                'id_user' => Auth::id(),
                'tanggal_verifikasi' => now(),
                'status_verifikasi' => $request->validated('status_verifikasi'),
                'catatan' => $request->validated('catatan'),
            ]);
        });

        return back()->with('success', 'Verifikasi bukti pemeriksaan berhasil disimpan.');
    }

    public function download(BuktiPemeriksaan $proof): StreamedResponse
    {
        return Storage::disk('local')->download(
            $proof->file_path,
            $proof->nama_file
        );
    }
}
