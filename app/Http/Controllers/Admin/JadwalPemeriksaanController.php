<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveJadwalPemeriksaanRequest;
use App\Models\JadwalPemeriksaan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\PeriodePMB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class JadwalPemeriksaanController extends Controller
{
    public function index()
    {
        $schedules = JadwalPemeriksaan::query()
            ->with('periode')
            ->withCount('pendaftaran')
            ->orderByDesc('tanggal_pemeriksaan')
            ->orderBy('jam')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (JadwalPemeriksaan $schedule) => [
                'id' => $schedule->id_jadwal,
                'id_periode' => $schedule->id_periode,
                'nama_periode' => $schedule->periode->nama_periode,
                'tahun' => $schedule->periode->tahun,
                'tanggal_pemeriksaan' => $schedule->tanggal_pemeriksaan->toDateString(),
                'jam' => substr((string) $schedule->jam, 0, 5),
                'lokasi' => $schedule->lokasi,
                'jumlah_pendaftar' => $schedule->pendaftaran_count,
            ]);

        return Inertia::render('admin/jadwal-pemeriksaan', [
            'schedules' => $schedules,
            'periods' => PeriodePMB::query()
                ->orderByDesc('tahun')
                ->orderBy('nama_periode')
                ->get(['id_periode', 'nama_periode', 'tahun']),
            'scheduleOptions' => JadwalPemeriksaan::query()
                ->orderBy('tanggal_pemeriksaan')
                ->orderBy('jam')
                ->get(['id_jadwal', 'id_periode', 'tanggal_pemeriksaan', 'jam', 'lokasi'])
                ->map(fn (JadwalPemeriksaan $schedule) => [
                    'id' => $schedule->id_jadwal,
                    'id_periode' => $schedule->id_periode,
                    'tanggal_pemeriksaan' => $schedule->tanggal_pemeriksaan->toDateString(),
                    'jam' => substr((string) $schedule->jam, 0, 5),
                    'lokasi' => $schedule->lokasi,
                ]),
            'registrations' => PendaftaranPemeriksaan::query()
                ->whereIn('status_pendaftaran', ['menunggu', 'terjadwal'])
                ->where('metode_pemeriksaan', 'klinik_unsur')
                ->whereHas('mahasiswa.pembayaran', fn ($query) => $query->where('status_pembayaran', 'tervalidasi'))
                ->with(['mahasiswa.user', 'mahasiswa.periode'])
                ->orderBy('tanggal_pendaftaran')
                ->get()
                ->map(fn (PendaftaranPemeriksaan $registration) => [
                    'id' => $registration->id_pendaftaran,
                    'nama' => $registration->mahasiswa->user->name,
                    'nomor_register' => $registration->mahasiswa->nomor_register,
                    'id_periode' => $registration->mahasiswa->id_periode,
                    'nama_periode' => $registration->mahasiswa->periode->nama_periode,
                    'id_jadwal' => $registration->id_jadwal,
                ]),
        ]);
    }

    public function store(SaveJadwalPemeriksaanRequest $request)
    {
        JadwalPemeriksaan::create([
            ...$request->validated(),
            'id_user_admin' => Auth::id(),
        ]);

        return back()->with('success', 'Jadwal pemeriksaan berhasil ditambahkan.');
    }

    public function update(SaveJadwalPemeriksaanRequest $request, JadwalPemeriksaan $schedule)
    {
        $schedule->update($request->validated());

        return back()->with('success', 'Jadwal pemeriksaan berhasil diperbarui.');
    }

    public function destroy(JadwalPemeriksaan $schedule)
    {
        if ($schedule->pendaftaran()->exists()) {
            return back()->withErrors([
                'jadwal' => 'Jadwal yang sudah digunakan pendaftaran tidak dapat dihapus.',
            ]);
        }

        DB::transaction(fn () => $schedule->delete());

        return back()->with('success', 'Jadwal pemeriksaan berhasil dihapus.');
    }

    public function assign(Request $request, PendaftaranPemeriksaan $registration)
    {
        $validated = $request->validate([
            'id_jadwal' => ['required', 'integer', 'exists:jadwal_pemeriksaan,id_jadwal'],
        ]);

        abort_unless(
            $registration->metode_pemeriksaan === 'klinik_unsur'
                && in_array($registration->status_pendaftaran, ['menunggu', 'terjadwal'], true)
                && $registration->mahasiswa->pembayaran?->status_pembayaran === 'tervalidasi',
            422,
            'Pendaftaran tidak memenuhi syarat penjadwalan.'
        );

        $schedule = JadwalPemeriksaan::findOrFail($validated['id_jadwal']);
        abort_unless(
            $schedule->id_periode === $registration->mahasiswa->id_periode,
            422,
            'Jadwal harus berasal dari periode PMB mahasiswa.'
        );

        DB::transaction(fn () => $registration->update([
            'id_jadwal' => $schedule->id_jadwal,
            'status_pendaftaran' => 'terjadwal',
        ]));

        return back()->with('success', 'Mahasiswa berhasil dijadwalkan.');
    }
}
