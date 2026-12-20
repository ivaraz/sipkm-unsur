<?php

use App\Models\Pembayaran;
use App\Models\HasilSPK;
use App\Models\PendaftaranPemeriksaan;
use App\Models\ProfilMahasiswa;
use App\Models\PemeriksaanKesehatan;
use App\Models\SRQ20;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function createKsrWithRegistration(object $testCase, bool $paymentValidated = true): array
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(UserSeeder::class);
    $testCase->seed(MasterDataSeeder::class);

    $ksr = User::create([
        'username' => 'petugasksr',
        'name' => 'Petugas KSR',
        'email' => 'ksr@unsur.ac.id',
        'password' => Hash::make('password'),
        'status_akun' => 'aktif',
    ]);
    $ksr->assignRole('petugas_ksr');

    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $profile = ProfilMahasiswa::where('id_user', $student->id_user)->firstOrFail();

    if ($paymentValidated) {
        Pembayaran::create([
            'id_profil_mhs' => $profile->id_profil_mhs,
            'jumlah_pembayaran' => 250000,
            'metode_pembayaran' => 'Transfer',
            'status_pembayaran' => 'tervalidasi',
            'bukti_pembayaran' => 'pembayaran/test.pdf',
        ]);
    }

    $registration = PendaftaranPemeriksaan::create([
        'id_profil_mhs' => $profile->id_profil_mhs,
        'metode_pemeriksaan' => 'klinik_unsur',
        'tanggal_pendaftaran' => now()->toDateString(),
        'status_pendaftaran' => 'terjadwal',
    ]);

    return [$ksr, $registration];
}

test('KSR can view only registrations with validated payments', function () {
    [$ksr] = createKsrWithRegistration($this);

    $this->actingAs($ksr)
        ->get('/petugas-ksr/pemeriksaan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('petugas-ksr/pemeriksaan/index')
            ->has('registrations.data', 1));
});

test('KSR can record physical measurements and calculated BMI', function () {
    [$ksr, $registration] = createKsrWithRegistration($this);

    $this->actingAs($ksr)
        ->get("/petugas-ksr/pemeriksaan/{$registration->id_pendaftaran}")
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('petugas-ksr/pemeriksaan/edit')
            ->where('registration.id', $registration->id_pendaftaran));

    $this->actingAs($ksr)
        ->put("/petugas-ksr/pemeriksaan/{$registration->id_pendaftaran}", [
            'tanggal_pemeriksaan' => now()->toDateString(),
            'tinggi_badan' => '170',
            'berat_badan' => '65',
            'tekanan_sistolik' => 120,
            'tekanan_diastolik' => 80,
        ])
        ->assertRedirect('/petugas-ksr/pemeriksaan');

    $exam = $registration->fresh()->pemeriksaan;

    expect((float) $exam->tinggi_badan)->toBe(170.0);
    expect((float) $exam->berat_badan)->toBe(65.0);
    expect((float) $exam->imt)->toBe(22.49);
    expect($exam->id_user_petugas)->toBe($ksr->id_user);
    expect(HasilSPK::where('id_pemeriksaan', $exam->id_pemeriksaan)->exists())->toBeFalse();
});

test('KSR recalculates SPK when SRQ-20 was submitted first', function () {
    [$ksr, $registration] = createKsrWithRegistration($this);
    $examination = PemeriksaanKesehatan::create([
        'id_pendaftaran' => $registration->id_pendaftaran,
        'tanggal_pemeriksaan' => now()->toDateString(),
    ]);
    SRQ20::create([
        'id_pemeriksaan' => $examination->id_pemeriksaan,
        'tanggal_pengisian' => now()->toDateString(),
        'total_skor' => 0,
        'status_screening' => 'tidak_terindikasi',
    ]);

    $this->actingAs($ksr)
        ->put("/petugas-ksr/pemeriksaan/{$registration->id_pendaftaran}", [
            'tanggal_pemeriksaan' => now()->toDateString(),
            'tinggi_badan' => '170',
            'berat_badan' => '65',
            'tekanan_sistolik' => 120,
            'tekanan_diastolik' => 80,
        ])
        ->assertRedirect('/petugas-ksr/pemeriksaan');

    expect(HasilSPK::where('id_pemeriksaan', $examination->id_pemeriksaan)->exists())->toBeTrue();
});

test('KSR cannot edit registrations without validated payments', function () {
    [$ksr, $registration] = createKsrWithRegistration($this, false);

    $this->actingAs($ksr)
        ->get("/petugas-ksr/pemeriksaan/{$registration->id_pendaftaran}")
        ->assertNotFound();

    $this->actingAs($ksr)
        ->put("/petugas-ksr/pemeriksaan/{$registration->id_pendaftaran}", [
            'tanggal_pemeriksaan' => now()->toDateString(),
            'tinggi_badan' => '170',
            'berat_badan' => '65',
            'tekanan_sistolik' => 120,
            'tekanan_diastolik' => 80,
        ])
        ->assertNotFound();
});

test('KSR cannot store an IMT outside the database column range', function () {
    [$ksr, $registration] = createKsrWithRegistration($this);

    $this->actingAs($ksr)
        ->put("/petugas-ksr/pemeriksaan/{$registration->id_pendaftaran}", [
            'tanggal_pemeriksaan' => now()->toDateString(),
            'tinggi_badan' => '1',
            'berat_badan' => '999.99',
            'tekanan_sistolik' => 120,
            'tekanan_diastolik' => 80,
        ])
        ->assertSessionHasErrors('tinggi_badan');

    expect($registration->fresh()->pemeriksaan)->toBeNull();
});
