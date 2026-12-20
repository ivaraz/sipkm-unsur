<?php

use App\Models\PeriodePMB;
use App\Models\ProgramStudi;
use App\Models\User;
use Database\Seeders\FakultasSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\ProgramStudiSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

test('registered student can access the dashboard after admin completes profile', function () {
    $this->withoutVite();
    $this->seed([
        RoleSeeder::class,
        FakultasSeeder::class,
        ProgramStudiSeeder::class,
        MasterDataSeeder::class,
    ]);

    $admin = User::factory()->create(['status_akun' => 'aktif']);
    $admin->assignRole('admin');

    $this->post(route('register.store'), [
        'name' => 'Registered Student',
        'email' => 'registered-student@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('login', absolute: false));

    $student = User::query()->where('email', 'registered-student@example.com')->firstOrFail();
    expect($student->hasRole('mahasiswa'))->toBeTrue();

    $this->actingAs($admin)
        ->patch(route('admin.akun-role.update', $student), [
            'status_akun' => 'aktif',
            'roles' => ['mahasiswa'],
        ])->assertSessionHasNoErrors();

    auth()->logout();

    $this->post(route('login.store'), [
        'email' => $student->email,
        'password' => 'password',
    ])->assertRedirect(route('mahasiswa.profile-incomplete', absolute: false));

    $this->get(route('mahasiswa.profile-incomplete'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('mahasiswa/profile-incomplete'));

    $this->get(route('mahasiswa.pendaftaran-pemeriksaan.create'))
        ->assertRedirect(route('mahasiswa.profile-incomplete', absolute: false));

    $this->post(route('logout'));

    $program = ProgramStudi::query()->firstOrFail();
    $period = PeriodePMB::query()->firstOrFail();

    $this->actingAs($admin)
        ->patch(route('admin.peserta.update', $student), [
            'name' => $student->name,
            'username' => $student->username,
            'email' => $student->email,
            'password' => '',
            'status_akun' => 'aktif',
            'id_prodi' => $program->id_prodi,
            'id_periode' => $period->id_periode,
            'nomor_register' => 'REG-NEW-001',
            'nomor_ktp' => '3201010101010002',
            'nisn' => '0098765433',
            'jenis_kelamin' => 'perempuan',
            'tempat_lahir' => 'Cianjur',
            'tanggal_lahir' => '2005-04-15',
            'alamat' => 'Jl. Contoh No. 1',
            'nomor_telepon' => '081234567891',
        ])->assertSessionHasNoErrors();

    expect($student->fresh()->profilMahasiswa)->not->toBeNull();

    $this->post(route('logout'));

    $this->post(route('login.store'), [
        'email' => $student->email,
        'password' => 'password',
    ])->assertRedirect(route('mahasiswa.dashboard', absolute: false));

    $this->get(route('mahasiswa.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('mahasiswa/dashboard'));
});
