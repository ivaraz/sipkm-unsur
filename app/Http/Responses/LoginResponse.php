<?php

namespace App\Http\Responses;

use App\Models\User;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Fortify;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user instanceof User && $user->hasRole('mahasiswa')) {
            return redirect()->route('mahasiswa.dashboard');
        }

         if ($request->wantsJson()) {
             return response()->json(['two_factor' => false]);
         }

        return redirect()->intended(Fortify::redirects('login'));
    }
}
