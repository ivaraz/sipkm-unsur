<?php

use App\Models\ProfilMahasiswa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('database seeder creates accounts for every role and twenty additional students', function () {
    $this->seed(DatabaseSeeder::class);

    foreach (['admin', 'mahasiswa', 'petugas_ksr', 'dokter', 'fakultas', 'prodi'] as $role) {
        expect(User::role($role)->where('status_akun', 'aktif')->whereNotNull('email_verified_at')->exists())
            ->toBeTrue();
    }

    expect(User::where('email', 'petugas.ksr@unsur.ac.id')->exists())->toBeTrue()
        ->and(User::where('email', 'dokter@unsur.ac.id')->exists())->toBeTrue()
        ->and(User::where('email', 'like', 'mahasiswa.dummy%@unsur.ac.id')->count())->toBe(20)
        ->and(ProfilMahasiswa::whereHas(
            'user',
            fn ($query) => $query->where('email', 'like', 'mahasiswa.dummy%@unsur.ac.id'),
        )->count())->toBe(20);
});

test('sample account seeders are safe to run more than once', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(User::where('email', 'like', 'mahasiswa.dummy%@unsur.ac.id')->count())->toBe(20)
        ->and(ProfilMahasiswa::whereHas(
            'user',
            fn ($query) => $query->where('email', 'like', 'mahasiswa.dummy%@unsur.ac.id'),
        )->count())->toBe(20);
});
