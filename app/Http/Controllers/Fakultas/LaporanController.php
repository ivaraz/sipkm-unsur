<?php

namespace App\Http\Controllers\Fakultas;

use App\Http\Controllers\Controller;
use App\Models\PeriodePMB;
use App\Services\Reports\ScopedUnitReportService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request, ScopedUnitReportService $reports)
    {
        $filters = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'id_periode' => ['nullable', 'integer', 'exists:periode_pmb,id_periode'],
        ]);
        $faculty = Auth::user()->fakultas()->with('programStudi')->firstOrFail();
        $query = $reports->query($faculty->programStudi->pluck('id_prodi')->all(), $filters);

        return Inertia::render('fakultas/laporan', [
            'unit' => $faculty->nama_fakultas,
            'summary' => $reports->summary($query),
            'records' => $query->latest('created_at')
                ->paginate(25)
                ->withQueryString()
                ->through(fn ($profile) => $reports->record($profile)),
            'filters' => [
                'tanggal_mulai' => $filters['tanggal_mulai'] ?? '',
                'tanggal_selesai' => $filters['tanggal_selesai'] ?? '',
                'id_periode' => $filters['id_periode'] ?? '',
            ],
            'periods' => PeriodePMB::query()
                ->orderByDesc('tahun')
                ->get(['id_periode', 'nama_periode', 'tahun']),
        ]);
    }

    public function export(Request $request, ScopedUnitReportService $reports): StreamedResponse
    {
        $filters = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'id_periode' => ['nullable', 'integer', 'exists:periode_pmb,id_periode'],
        ]);
        $faculty = Auth::user()->fakultas()->with('programStudi')->firstOrFail();
        $query = $reports->query($faculty->programStudi->pluck('id_prodi')->all(), $filters);

        return $reports->download($query, 'fakultas');
    }
}
