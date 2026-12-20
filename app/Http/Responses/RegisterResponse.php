<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request): RedirectResponse|JsonResponse
    {
        Auth::guard(config('fortify.guard'))->logout();

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Akun berhasil dibuat. Silakan login.',
            ], 201);
        }

        return redirect()
            ->route('login')
            ->with('status', 'Akun berhasil dibuat. Silakan login.');
    }
}
