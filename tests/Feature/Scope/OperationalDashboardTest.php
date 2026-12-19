<?php

use App\Models\PemeriksaanKesehatan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\Pembayaran;
use App\Models\ProfilMahasiswa;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function prepareOperationalDashboards(object $testCase): array
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(MasterDataSeeder::class);

    $ksr = User::create([
        'username' => 'ksr-dashboard',
        'name' => 'Petugas KSR',
        'email' => 'ksr.dashboard@unsur.ac.id',
        'password' => Hash::make('password'),
        'status_akun' => 'aktif',
    ]);
    $ksr->assignRole('petugas_ksr');

    $doctor = User::create([
        'username' => 'doctor-dashboard',
        'name' => 'Dokter Penguji',
        'email' => 'doctor.dashboard@unsur.ac.id',
        'password' => Hash::make('password'),
        'status_akun' => 'aktif',
    ]);
    $doctor->assignRole('dokter');

    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $profile = ProfilMahasiswa::where('id_user', $student->id_user)->firstOrFail();

    Pembayaran::create([
        'id_profil_mhs' => $profile->id_profil_mhs,
        'jumlah_pembayaran' => 250000,
        'metode_pembayaran' => 'Transfer',
        'status_pembayaran' => 'tervalidasi',
        'bukti_pembayaran' => 'pembayaran/test.pdf',
    ]);

    $registration = PendaftaranPemeriksaan::create([
        'id_profil_mhs' => $profile->id_profil_mhs,
        'metode_pemeriksaan' => 'klinik_unsur',
        'tanggal_pendaftaran' => now()->toDateString(),
        'status_pendaftaran' => 'terjadwal',
    ]);

    $examination = PemeriksaanKesehatan::create([
        'id_pendaftaran' => $registration->id_pendaftaran,
        'tanggal_pemeriksaan' => now()->toDateString(),
        'tinggi_badan' => 170,
        'berat_badan' => 65,
        'imt' => 22.49,
        'tekanan_darah' => '120/80',
        'tekanan_sistolik' => 120,
        'tekanan_diastolik' => 80,
    ]);

    return [$ksr, $doctor, $registration, $examination];
}

test('KSR dashboard shows eligible registrations and recording status', function () {
    [$ksr] = prepareOperationalDashboards($this);

    $this->actingAs($ksr)
        ->get('/petugas-ksr/dashboard')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('petugas-ksr/dashboard')
            ->where('summary.total', 1)
            ->where('summary.data_tercatat', 1));
});

test('doctor dashboard shows examinations ready for review', function () {
    [, $doctor] = prepareOperationalDashboards($this);

    $this->actingAs($doctor)
        ->get('/dokter/dashboard')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('dokter/dashboard')
            ->where('summary.siap_tinjau', 1)
            ->where('summary.belum_dievaluasi', 1));
});

test('operational dashboards reject unrelated roles', function () {
    prepareOperationalDashboards($this);
    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $this->actingAs($student)
        ->get('/petugas-ksr/dashboard')
        ->assertForbidden();

    $this->actingAs($student)
        ->get('/dokter/dashboard')
        ->assertForbidden();
});
