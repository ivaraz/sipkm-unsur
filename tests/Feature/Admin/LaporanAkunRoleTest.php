<?php

use App\Models\ProfilMahasiswa;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function prepareAdminForReports(object $testCase): array
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(UserSeeder::class);
    $testCase->seed(MasterDataSeeder::class);

    $admin = User::where('email', 'admin@unsur.ac.id')->firstOrFail();
    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $profile = ProfilMahasiswa::where('id_user', $student->id_user)->firstOrFail();

    return [$admin, $student, $profile];
}

test('admin can view report summary and create CSV report', function () {
    Storage::fake('local');
    [$admin] = prepareAdminForReports($this);
    $period = \App\Models\PeriodePMB::firstOrFail();

    $this->actingAs($admin)
        ->get('/admin/laporan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/laporan')
            ->has('summary'));

    $this->actingAs($admin)
        ->post('/admin/laporan', [
            'jenis_laporan' => 'periode_pmb',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-12-31',
            'id_periode' => $period->id_periode,
        ])
        ->assertRedirect();

    $report = \App\Models\Laporan::firstOrFail();

    expect($report->jenis_laporan)->toBe('periode_pmb');
    Storage::disk('local')->assertExists($report->file_laporan);
});

test('admin can update account status and roles', function () {
    [$admin, $student] = prepareAdminForReports($this);

    $this->actingAs($admin)
        ->get('/admin/akun-role')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/akun-role')
            ->has('roles'));

    $this->actingAs($admin)
        ->patch("/admin/akun-role/{$student->id_user}", [
            'status_akun' => 'nonaktif',
            'roles' => ['mahasiswa'],
        ])
        ->assertRedirect();

    $student->refresh();

    expect($student->status_akun)->toBe('nonaktif');
    expect($student->hasRole('mahasiswa'))->toBeTrue();
});

test('admin cannot remove own admin role or deactivate own account', function () {
    [$admin] = prepareAdminForReports($this);

    $this->actingAs($admin)
        ->patch("/admin/akun-role/{$admin->id_user}", [
            'status_akun' => 'nonaktif',
            'roles' => ['admin'],
        ])
        ->assertSessionHasErrors('roles');

    $admin->refresh();
    expect($admin->status_akun)->toBe('aktif');
    expect($admin->hasRole('admin'))->toBeTrue();
});
