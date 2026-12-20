<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectInactiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        if (
            $request->user() !== null
            && $request->user()->status_akun !== 'aktif'
            && ! $request->routeIs('account.inactive', 'logout')
        ) {
            return redirect()->route('account.inactive');
        }

        return $next($request);
    }
}
