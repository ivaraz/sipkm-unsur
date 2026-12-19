<?php

use App\Models\Pembayaran;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('mahasiswa can view payment status and upload pages', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(MasterDataSeeder::class);
    $user = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $this->actingAs($user)
        ->get('/mahasiswa/pembayaran')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('mahasiswa/pembayaran')
            ->where('pembayaran', null));

    $this->actingAs($user)
        ->get('/mahasiswa/pembayaran/upload')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('mahasiswa/upload-bukti-pembayaran'));
});

test('mahasiswa can upload payment proof', function () {
    Storage::fake('local');
    $this->seed(RoleSeeder::class);
    $this->seed(MasterDataSeeder::class);
    $user = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $response = $this->actingAs($user)->post('/mahasiswa/pembayaran/upload', [
        'jumlah_pembayaran' => '250000',
        'metode_pembayaran' => 'Transfer bank',
        'bukti_pembayaran' => UploadedFile::fake()->create('bukti.pdf', 100, 'application/pdf'),
    ]);

    $response->assertRedirect('/mahasiswa/pembayaran');

    $pembayaran = Pembayaran::firstOrFail();

    expect((string) $pembayaran->jumlah_pembayaran)->toBe('250000.00');
    expect($pembayaran->metode_pembayaran)->toBe('Transfer bank');
    expect($pembayaran->status_pembayaran)->toBe('menunggu');
    Storage::disk('local')->assertExists($pembayaran->bukti_pembayaran);
});

test('payment proof rejects invalid file types', function () {
    Storage::fake('local');
    $this->seed(RoleSeeder::class);
    $this->seed(MasterDataSeeder::class);
    $user = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $this->actingAs($user)->post('/mahasiswa/pembayaran/upload', [
        'jumlah_pembayaran' => '250000',
        'metode_pembayaran' => 'Transfer bank',
        'bukti_pembayaran' => UploadedFile::fake()->create('bukti.txt', 100, 'text/plain'),
    ])->assertSessionHasErrors('bukti_pembayaran');
});
