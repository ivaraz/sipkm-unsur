<?php

use App\Models\BuktiPemeriksaan;
use App\Models\PemeriksaanKesehatan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\Pembayaran;
use App\Models\ProfilMahasiswa;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function createAdminAndMahasiswaForVerification(object $testCase): array
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(MasterDataSeeder::class);
    $testCase->seed(UserSeeder::class);

    $admin = User::where('email', 'admin@unsur.ac.id')->firstOrFail();

    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $profil = ProfilMahasiswa::where('id_user', $student->id_user)->firstOrFail();

    return [$admin, $student, $profil];
}

test('admin can view and validate payment', function () {
    [$admin, , $profil] = createAdminAndMahasiswaForVerification($this);

    $payment = Pembayaran::create([
        'id_profil_mhs' => $profil->id_profil_mhs,
        'jumlah_pembayaran' => 250000,
        'tanggal_pembayaran' => now()->toDateString(),
        'metode_pembayaran' => 'Transfer bank',
        'status_pembayaran' => 'menunggu',
        'bukti_pembayaran' => 'pembayaran/test.pdf',
    ]);

    $this->actingAs($admin)
        ->get('/admin/verifikasi-pembayaran')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/verifikasi-pembayaran')
            ->where('payments.data.0.id', $payment->id_pembayaran));

    $this->actingAs($admin)
        ->patch("/admin/pembayaran/{$payment->id_pembayaran}", [
            'status_pembayaran' => 'tervalidasi',
            'catatan' => 'Bukti valid',
        ])
        ->assertRedirect();

    $payment->refresh();

    expect($payment->status_pembayaran)->toBe('tervalidasi');
    expect($payment->catatan)->toBe('Bukti valid');
    expect($payment->id_user_admin)->toBe($admin->id_user);
});

test('admin can verify examination proof and retain verification history', function () {
    [$admin, , $profil] = createAdminAndMahasiswaForVerification($this);

    $pendaftaran = PendaftaranPemeriksaan::create([
        'id_profil_mhs' => $profil->id_profil_mhs,
        'metode_pemeriksaan' => 'klinik_luar',
        'tanggal_pendaftaran' => now()->toDateString(),
        'status_pendaftaran' => 'menunggu',
    ]);

    $pemeriksaan = PemeriksaanKesehatan::create([
        'id_pendaftaran' => $pendaftaran->id_pendaftaran,
        'tanggal_pemeriksaan' => now()->toDateString(),
    ]);

    $proof = BuktiPemeriksaan::create([
        'id_pemeriksaan' => $pemeriksaan->id_pemeriksaan,
        'nama_file' => 'hasil.pdf',
        'file_path' => 'bukti-pemeriksaan/hasil.pdf',
        'tanggal_upload' => now()->toDateString(),
        'keterangan' => 'Hasil klinik luar',
    ]);

    $this->actingAs($admin)
        ->get('/admin/verifikasi-bukti-pemeriksaan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/verifikasi-bukti-pemeriksaan')
            ->where('proofs.data.0.id', $proof->id_bukti));

    $this->actingAs($admin)
        ->patch("/admin/bukti-pemeriksaan/{$proof->id_bukti}", [
            'status_verifikasi' => 'diterima',
            'catatan' => 'Bukti lengkap',
        ])
        ->assertRedirect();

    $verification = $pemeriksaan->verifikasi()->latest('tanggal_verifikasi')->firstOrFail();

    expect($verification->status_verifikasi)->toBe('diterima');
    expect($verification->catatan)->toBe('Bukti lengkap');
    expect($verification->id_user)->toBe($admin->id_user);
});
