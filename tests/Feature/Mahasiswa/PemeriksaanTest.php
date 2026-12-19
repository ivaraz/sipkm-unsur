<?php

use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('mahasiswa can view jadwal and riwayat pages', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(MasterDataSeeder::class);
    $user = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $this->actingAs($user)
        ->get('/mahasiswa/jadwal-pemeriksaan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('mahasiswa/jadwal-pemeriksaan')
            ->where('pembayaran_tervalidasi', false));

    $this->actingAs($user)
        ->get('/mahasiswa/riwayat-pemeriksaan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('mahasiswa/riwayat-pemeriksaan')
            ->where('pendaftaran', null));
});

test('pendaftaran pemeriksaan requires validated payment', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(MasterDataSeeder::class);
    $user = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $this->actingAs($user)
        ->post('/mahasiswa/pendaftaran-pemeriksaan', [
            'metode_pemeriksaan' => 'klinik_unsur',
        ])
        ->assertSessionHasErrors('metode_pemeriksaan');
});
