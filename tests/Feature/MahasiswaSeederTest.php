<?php

use App\Models\ProfilMahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\MahasiswaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('mahasiswa seeder creates ten users and profiles for each program', function () {
    $this->seed(DatabaseSeeder::class);

    $programs = ProgramStudi::query()->with('mahasiswa.user')->get();

    expect($programs)->toHaveCount(15);

    foreach ($programs as $program) {
        $seededProfiles = $program->mahasiswa
            ->filter(fn (ProfilMahasiswa $profile) => str_starts_with(
                $profile->user->email,
                "mahasiswa.prodi{$program->id_prodi}.",
            ));

        expect($seededProfiles)->toHaveCount(10);

        foreach ($seededProfiles as $profile) {
            expect($profile->user->hasRole('mahasiswa'))->toBeTrue()
                ->and($profile->id_prodi)->toBe($program->id_prodi)
                ->and($profile->id_periode)->not->toBeNull();
        }
    }

    expect(User::where('email', 'like', 'mahasiswa.prodi%@unsur.ac.id')->count())->toBe(150)
        ->and(ProfilMahasiswa::whereHas(
            'user',
            fn ($query) => $query->where('email', 'like', 'mahasiswa.prodi%@unsur.ac.id'),
        )->count())->toBe(150);
});

test('mahasiswa seeder is idempotent and profile factory creates valid profiles', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(MahasiswaSeeder::class);

    $profile = ProfilMahasiswa::factory()->create();

    expect(User::where('email', 'like', 'mahasiswa.prodi%@unsur.ac.id')->count())->toBe(150)
        ->and(ProfilMahasiswa::whereHas(
            'user',
            fn ($query) => $query->where('email', 'like', 'mahasiswa.prodi%@unsur.ac.id'),
        )->count())->toBe(150)
        ->and($profile->user)->toBeInstanceOf(User::class)
        ->and($profile->programStudi)->toBeInstanceOf(ProgramStudi::class);
});
