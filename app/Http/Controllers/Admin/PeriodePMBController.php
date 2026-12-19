<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SavePeriodePMBRequest;
use App\Models\PeriodePMB;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class PeriodePMBController extends Controller
{
    public function index()
    {
        $periods = PeriodePMB::query()
            ->withCount(['mahasiswa', 'jadwalPemeriksaan'])
            ->orderByDesc('tahun')
            ->orderBy('tanggal_mulai')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (PeriodePMB $period) => [
                'id' => $period->id_periode,
                'nama_periode' => $period->nama_periode,
                'tahun' => $period->tahun,
                'tanggal_mulai' => $period->tanggal_mulai->toDateString(),
                'tanggal_selesai' => $period->tanggal_selesai->toDateString(),
                'jumlah_mahasiswa' => $period->mahasiswa_count,
                'jumlah_jadwal' => $period->jadwal_pemeriksaan_count,
            ]);

        return Inertia::render('admin/periode-pmb', [
            'periods' => $periods,
        ]);
    }

    public function store(SavePeriodePMBRequest $request)
    {
        PeriodePMB::create($request->validated());

        return back()->with('success', 'Periode PMB berhasil ditambahkan.');
    }

    public function update(SavePeriodePMBRequest $request, PeriodePMB $period)
    {
        $period->update($request->validated());

        return back()->with('success', 'Periode PMB berhasil diperbarui.');
    }

    public function destroy(PeriodePMB $period)
    {
        if ($period->mahasiswa()->exists() || $period->jadwalPemeriksaan()->exists()) {
            return back()->withErrors([
                'periode' => 'Periode yang sudah memiliki mahasiswa atau jadwal tidak dapat dihapus.',
            ]);
        }

        DB::transaction(fn () => $period->delete());

        return back()->with('success', 'Periode PMB berhasil dihapus.');
    }
}
