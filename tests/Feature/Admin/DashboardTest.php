<?php

use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin dashboard shows aggregate operational summary', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(UserSeeder::class);
    $this->seed(MasterDataSeeder::class);
    $admin = User::where('email', 'admin@unsur.ac.id')->firstOrFail();

    $this->actingAs($admin)
        ->get('/admin/dashboard')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/dashboard')
            ->where('auth.roles', ['admin'])
            ->where('summary.peserta', 1)
            ->has('registrationStatuses')
            ->has('paymentStatuses')
            ->has('recentRegistrations')
            ->has('recentPayments'));
});

test('non-admin cannot access admin dashboard', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(UserSeeder::class);
    $this->seed(MasterDataSeeder::class);
    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $this->actingAs($student)
        ->get('/admin/dashboard')
        ->assertForbidden();
});
