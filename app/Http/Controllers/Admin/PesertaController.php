<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePesertaRequest;
use App\Models\PeriodePMB;
use App\Models\ProfilMahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $participants = User::query()
            ->whereHas('roles', fn ($query) => $query->where('name', 'mahasiswa'))
            ->with(['profilMahasiswa.programStudi', 'profilMahasiswa.periode'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhereHas('profilMahasiswa', fn ($profile) => $profile
                            ->where('nomor_register', 'like', "%{$search}%")
                            ->orWhere('nomor_ktp', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($status, ['aktif', 'nonaktif'], true), fn ($query) => $query->where('status_akun', $status))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (User $participant) => [
                'id' => $participant->id_user,
                'name' => $participant->name,
                'username' => $participant->username,
                'email' => $participant->email,
                'status_akun' => $participant->status_akun,
                'profil_lengkap' => $participant->profilMahasiswa()->exists(),
                'nomor_register' => $participant->profilMahasiswa?->nomor_register,
                'nomor_ktp' => $participant->profilMahasiswa?->nomor_ktp,
                'nisn' => $participant->profilMahasiswa?->nisn,
                'jenis_kelamin' => $participant->profilMahasiswa?->jenis_kelamin,
                'tempat_lahir' => $participant->profilMahasiswa?->tempat_lahir,
                'tanggal_lahir' => $participant->profilMahasiswa?->tanggal_lahir?->toDateString(),
                'alamat' => $participant->profilMahasiswa?->alamat,
                'nomor_telepon' => $participant->profilMahasiswa?->nomor_telepon,
                'id_prodi' => $participant->profilMahasiswa?->id_prodi,
                'id_periode' => $participant->profilMahasiswa?->id_periode,
                'program_studi' => $participant->profilMahasiswa?->programStudi?->nama_prodi,
                'periode' => $participant->profilMahasiswa?->periode?->nama_periode,
            ]);

        return Inertia::render('admin/peserta', [
            'participants' => $participants,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
            'programStudies' => ProgramStudi::orderBy('nama_prodi')->get(['id_prodi', 'nama_prodi', 'jenjang']),
            'periods' => PeriodePMB::orderByDesc('tahun')->get(['id_periode', 'nama_periode', 'tahun']),
        ]);
    }

    public function store(SavePesertaRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $participant = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'status_akun' => $validated['status_akun'],
            ]);
            $participant->assignRole('mahasiswa');

            ProfilMahasiswa::create([
                'id_user' => $participant->id_user,
                'id_prodi' => $validated['id_prodi'],
                'id_periode' => $validated['id_periode'],
                'nomor_register' => $validated['nomor_register'],
                'nomor_ktp' => $validated['nomor_ktp'],
                'nisn' => $validated['nisn'] ?: null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
                'nomor_telepon' => $validated['nomor_telepon'],
            ]);
        });

        return back()->with('success', 'Peserta mahasiswa berhasil ditambahkan.');
    }

    public function update(SavePesertaRequest $request, User $participant)
    {
        abort_unless($participant->hasRole('mahasiswa'), 404);
        $validated = $request->validated();

        DB::transaction(function () use ($participant, $validated) {
            $participant->update([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'status_akun' => $validated['status_akun'],
                ...(! empty($validated['password']) ? ['password' => Hash::make($validated['password'])] : []),
            ]);

            $participant->profilMahasiswa()->updateOrCreate([], [
                'id_prodi' => $validated['id_prodi'],
                'id_periode' => $validated['id_periode'],
                'nomor_register' => $validated['nomor_register'],
                'nomor_ktp' => $validated['nomor_ktp'],
                'nisn' => $validated['nisn'] ?: null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'alamat' => $validated['alamat'],
                'nomor_telepon' => $validated['nomor_telepon'],
            ]);
        });

        return back()->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function destroy(User $participant)
    {
        abort_unless($participant->hasRole('mahasiswa'), 404);

        $profile = $participant->profilMahasiswa()->first();
        if ($profile && (
            $profile->pembayaran()->exists()
            || $profile->pendaftaranPemeriksaan()->exists()
        )) {
            return back()->withErrors([
                'peserta' => 'Peserta yang sudah memiliki transaksi tidak dapat dihapus.',
            ]);
        }

        DB::transaction(fn () => $participant->delete());

        return back()->with('success', 'Peserta berhasil dihapus.');
    }
}
