<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@unsur.ac.id'],
            [
                'username' => 'admin',
                'name' => 'Administrator',
                'password' => Hash::make(
                    123
                ),
                'status_akun' => 'aktif',
            ]
        );

        $admin->assignRole('admin');
    }
}
