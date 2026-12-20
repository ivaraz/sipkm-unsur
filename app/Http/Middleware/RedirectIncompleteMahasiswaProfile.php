<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIncompleteMahasiswaProfile
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user instanceof User
            && $user->status_akun === 'aktif'
            && $user->hasRole('mahasiswa')
            && ! $user->profilMahasiswa()->exists()
            && ! $request->routeIs('mahasiswa.profile-incomplete', 'logout')
        ) {
            return redirect()->route('mahasiswa.profile-incomplete');
        }

        return $next($request);
    }
}
