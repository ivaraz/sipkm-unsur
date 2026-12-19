<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiPembayaranRequest;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VerifikasiPembayaranController extends Controller
{
    public function index()
    {
        $search = request('search');
        $status = request('status');

        $payments = Pembayaran::query()
            ->with(['mahasiswa.user', 'mahasiswa.programStudi', 'admin'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('mahasiswa', function ($student) use ($search) {
                    $student->where('nomor_register', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($status && in_array($status, ['menunggu', 'tervalidasi', 'ditolak'], true), fn ($query) => $query->where('status_pembayaran', $status))
            ->orderByRaw("CASE WHEN status_pembayaran = 'menunggu' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/verifikasi-pembayaran', [
            'payments' => $payments->through(fn ($payment) => [
                'id' => $payment->id_pembayaran,
                'nama_mahasiswa' => $payment->mahasiswa->user->name,
                'nomor_register' => $payment->mahasiswa->nomor_register,
                'program_studi' => $payment->mahasiswa->programStudi?->nama_prodi,
                'jumlah_pembayaran' => $payment->jumlah_pembayaran,
                'tanggal_pembayaran' => $payment->tanggal_pembayaran?->toDateString(),
                'metode_pembayaran' => $payment->metode_pembayaran,
                'status_pembayaran' => $payment->status_pembayaran,
                'catatan' => $payment->catatan,
                'admin' => $payment->admin?->name,
            ]),
            'filters' => [
                'search' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function update(VerifikasiPembayaranRequest $request, Pembayaran $payment)
    {
        DB::transaction(function () use ($request, $payment) {
            $payment->update([
                'id_user_admin' => Auth::id(),
                'status_pembayaran' => $request->validated('status_pembayaran'),
                'catatan' => $request->validated('catatan'),
            ]);
        });

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function bukti(Pembayaran $payment): StreamedResponse
    {
        abort_unless($payment->bukti_pembayaran, 404);

        return Storage::disk('local')->download(
            $payment->bukti_pembayaran,
            basename($payment->bukti_pembayaran)
        );
    }
}
