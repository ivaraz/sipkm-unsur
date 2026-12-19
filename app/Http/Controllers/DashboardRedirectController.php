<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class DashboardRedirectController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        $user = Auth::user();

        return match (true) {
            $user->hasRole('admin') => redirect()->route('admin.dashboard'),
            $user->hasRole('petugas_ksr') => redirect()->route('petugas-ksr.dashboard'),
            $user->hasRole('dokter') => redirect()->route('dokter.dashboard'),
            $user->hasRole('fakultas') => redirect()->route('fakultas.dashboard'),
            $user->hasRole('prodi') => redirect()->route('prodi.dashboard'),
            $user->hasRole('mahasiswa') => redirect()->route('mahasiswa.dashboard'),
            default => redirect()->route('home'),
        };
    }
}
