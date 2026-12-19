<?php

use App\Models\ProfilMahasiswa;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function prepareScopeDashboard(object $testCase): array
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(MasterDataSeeder::class);

    $faculty = User::where('email', 'fakultas@unsur.ac.id')->firstOrFail();
    $study = User::where('email', 'informatika@unsur.ac.id')->firstOrFail();
    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $profile = ProfilMahasiswa::where('id_user', $student->id_user)->firstOrFail();

    return [$faculty, $study, $profile];
}

test('faculty dashboard is scoped to its study programs', function () {
    [$faculty] = prepareScopeDashboard($this);

    $this->actingAs($faculty)
        ->get('/fakultas/dashboard')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('fakultas/dashboard')
            ->where('faculty.nama', 'Fakultas Teknik')
            ->where('summary.jumlah_prodi', 1));
});

test('study dashboard is scoped to its own students', function () {
    [, $study, $profile] = prepareScopeDashboard($this);

    $this->actingAs($study)
        ->get('/prodi/dashboard')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('prodi/dashboard')
            ->where('study.nama_prodi', 'Teknik Informatika')
            ->where('summary.total_mahasiswa', 1)
            ->where('students.0.nomor_register', $profile->nomor_register));
});

test('faculty and study routes reject unrelated roles', function () {
    prepareScopeDashboard($this);
    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $this->actingAs($student)
        ->get('/fakultas/dashboard')
        ->assertForbidden();

    $this->actingAs($student)
        ->get('/prodi/dashboard')
        ->assertForbidden();
});
