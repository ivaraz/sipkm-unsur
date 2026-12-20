<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'password' => $this->passwordRules(),
        ])->validate();

        return DB::transaction(function () use ($input): User {
            $user = User::create([
                'username' => $this->generateUsername($input['email']),
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
                'status_akun' => 'nonaktif',
            ]);

            $user->assignRole('mahasiswa');

            return $user;
        });
    }

    private function generateUsername(string $email): string
    {
        $base = Str::slug(Str::before($email, '@'), '_');
        $base = $base !== '' ? $base : 'user';
        $username = Str::limit($base, 50, '');
        $suffix = 1;

        while (User::query()->where('username', $username)->exists()) {
            $suffixText = '_'.$suffix;
            $username = Str::limit($base, 50 - strlen($suffixText), '').$suffixText;
            $suffix++;
        }

        return $username;
    }
}
