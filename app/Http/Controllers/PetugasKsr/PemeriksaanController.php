<?php

namespace App\Http\Controllers\PetugasKsr;

use App\Http\Controllers\Controller;
use App\Http\Requests\PetugasKsr\SavePemeriksaanKesehatanRequest;
use App\Models\PemeriksaanKesehatan;
use App\Models\PendaftaranPemeriksaan;
use App\Services\SPK\MamdaniSPKService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PemeriksaanController extends Controller
{
    public function dashboard()
    {
        $registrations = PendaftaranPemeriksaan::query()
            ->with(['mahasiswa.user', 'mahasiswa.programStudi', 'jadwal', 'pemeriksaan'])
            ->whereHas('mahasiswa.pembayaran', fn ($query) => $query->where('status_pembayaran', 'tervalidasi'))
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->latest('tanggal_pendaftaran')
            ->limit(100)
            ->get();

        $summary = [
            'total' => $registrations->count(),
            'terjadwal' => $registrations->where('status_pendaftaran', 'terjadwal')->count(),
            'belum_terjadwal' => $registrations->where('status_pendaftaran', 'menunggu')->count(),
            'data_tercatat' => $registrations->filter(fn ($registration) => $registration->pemeriksaan !== null)->count(),
            'belum_dicatat' => $registrations->filter(fn ($registration) => $registration->pemeriksaan === null)->count(),
        ];

        $recent = $registrations
            ->take(8)
            ->map(fn (PendaftaranPemeriksaan $registration) => [
                'id' => $registration->id_pendaftaran,
                'nama' => $registration->mahasiswa->user->name,
                'nomor_register' => $registration->mahasiswa->nomor_register,
                'program_studi' => $registration->mahasiswa->programStudi?->nama_prodi,
                'status_pendaftaran' => $registration->status_pendaftaran,
                'pemeriksaan_tercatat' => $registration->pemeriksaan !== null,
            ]);

        return Inertia::render('petugas-ksr/dashboard', [
            'summary' => $summary,
            'recent' => $recent,
        ]);
    }

    public function index(Request $request)
    {
        $search = $request->string('search')->toString();
        $status = $request->string('status')->toString();

        $registrations = PendaftaranPemeriksaan::query()
            ->with([
                'mahasiswa.user',
                'mahasiswa.programStudi',
                'jadwal',
                'pemeriksaan.petugas',
            ])
            ->whereHas('mahasiswa.pembayaran', fn ($query) => $query->where('status_pembayaran', 'tervalidasi'))
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('mahasiswa', function ($student) use ($search) {
                    $student->where('nomor_register', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(
                in_array($status, ['menunggu', 'terjadwal', 'selesai'], true),
                fn ($query) => $query->where('status_pendaftaran', $status)
            )
            ->orderByRaw("CASE WHEN status_pendaftaran = 'menunggu' THEN 0 WHEN status_pendaftaran = 'terjadwal' THEN 1 ELSE 2 END")
            ->latest('tanggal_pendaftaran')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (PendaftaranPemeriksaan $registration) => [
                'id' => $registration->id_pendaftaran,
                'nama' => $registration->mahasiswa->user->name,
                'nomor_register' => $registration->mahasiswa->nomor_register,
                'program_studi' => $registration->mahasiswa->programStudi->nama_prodi,
                'metode_pemeriksaan' => $registration->metode_pemeriksaan,
                'status_pendaftaran' => $registration->status_pendaftaran,
                'tanggal_pendaftaran' => $registration->tanggal_pendaftaran->toDateString(),
                'jadwal' => $registration->jadwal ? [
                    'tanggal' => $registration->jadwal->tanggal_pemeriksaan->toDateString(),
                    'jam' => substr((string) $registration->jadwal->jam, 0, 5),
                    'lokasi' => $registration->jadwal->lokasi,
                ] : null,
                'pemeriksaan_tercatat' => (bool) $registration->pemeriksaan,
                'petugas' => $registration->pemeriksaan?->petugas?->name,
            ]);

        return Inertia::render('petugas-ksr/pemeriksaan/index', [
            'registrations' => $registrations,
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function edit(PendaftaranPemeriksaan $registration)
    {
        $registration->load([
            'mahasiswa.user',
            'mahasiswa.programStudi',
            'mahasiswa.pembayaran',
            'jadwal',
            'pemeriksaan',
        ]);

        abort_unless(
            $registration->mahasiswa->pembayaran?->status_pembayaran === 'tervalidasi'
                && $registration->status_pendaftaran !== 'dibatalkan',
            404
        );

        return Inertia::render('petugas-ksr/pemeriksaan/edit', [
            'registration' => [
                'id' => $registration->id_pendaftaran,
                'nama' => $registration->mahasiswa->user->name,
                'nomor_register' => $registration->mahasiswa->nomor_register,
                'program_studi' => $registration->mahasiswa->programStudi->nama_prodi,
                'metode_pemeriksaan' => $registration->metode_pemeriksaan,
                'status_pendaftaran' => $registration->status_pendaftaran,
                'jadwal' => $registration->jadwal ? [
                    'tanggal' => $registration->jadwal->tanggal_pemeriksaan->toDateString(),
                    'jam' => substr((string) $registration->jadwal->jam, 0, 5),
                    'lokasi' => $registration->jadwal->lokasi,
                ] : null,
            ],
            'pemeriksaan' => $registration->pemeriksaan ? [
                'tanggal_pemeriksaan' => $registration->pemeriksaan->tanggal_pemeriksaan?->toDateString(),
                'tinggi_badan' => $registration->pemeriksaan->tinggi_badan,
                'berat_badan' => $registration->pemeriksaan->berat_badan,
                'tekanan_darah' => $registration->pemeriksaan->tekanan_darah,
                'tekanan_sistolik' => $registration->pemeriksaan->tekanan_sistolik,
                'tekanan_diastolik' => $registration->pemeriksaan->tekanan_diastolik,
            ] : null,
            'today' => now()->toDateString(),
        ]);
    }

    public function update(
        SavePemeriksaanKesehatanRequest $request,
        PendaftaranPemeriksaan $registration,
        MamdaniSPKService $spkService,
    ) {
        $registration->load('mahasiswa.pembayaran');

        abort_unless(
            $registration->mahasiswa->pembayaran?->status_pembayaran === 'tervalidasi'
                && $registration->status_pendaftaran !== 'dibatalkan',
            404
        );

        $validated = $request->validated();
        $pressure = $validated['tekanan_sistolik'].'/'.$validated['tekanan_diastolik'];
        $heightInMeters = (float) $validated['tinggi_badan'] / 100;
        $bmi = round((float) $validated['berat_badan'] / ($heightInMeters ** 2), 2);

        $examination = DB::transaction(function () use ($registration, $validated, $pressure, $bmi) {
            $exam = PemeriksaanKesehatan::query()
                ->where('id_pendaftaran', $registration->id_pendaftaran)
                ->lockForUpdate()
                ->first();

            if ($exam) {
                $exam->update([
                    ...$validated,
                    'tekanan_darah' => $pressure,
                    'imt' => $bmi,
                    'id_user_petugas' => Auth::id(),
                ]);
            } else {
                $exam = PemeriksaanKesehatan::create([
                    ...$validated,
                    'id_pendaftaran' => $registration->id_pendaftaran,
                    'tekanan_darah' => $pressure,
                    'imt' => $bmi,
                    'id_user_petugas' => Auth::id(),
                ]);
            }

            return $exam;
        });
        $spkService->recalculate($examination);

        return redirect()
            ->route('petugas-ksr.pemeriksaan.index')
            ->with('success', 'Data pemeriksaan kesehatan berhasil disimpan.');
    }
}
