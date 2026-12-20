<?php

use App\Models\HasilSPK;
use App\Models\PemeriksaanKesehatan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\ProfilMahasiswa;
use App\Models\SRQ20;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can view and update health examination data', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(UserSeeder::class);
    $this->seed(MasterDataSeeder::class);

    $admin = User::where('email', 'admin@unsur.ac.id')->firstOrFail();
    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $profile = ProfilMahasiswa::where('id_user', $student->id_user)->firstOrFail();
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
    ]);
    SRQ20::create([
        'id_pemeriksaan' => $examination->id_pemeriksaan,
        'tanggal_pengisian' => now()->toDateString(),
        'total_skor' => 0,
        'status_screening' => 'tidak_terindikasi',
    ]);

    $this->actingAs($admin)
        ->get('/admin/pemeriksaan-kesehatan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/pemeriksaan-kesehatan')
            ->where('examinations.data.0.id', $examination->id_pemeriksaan));

    $this->actingAs($admin)
        ->patch("/admin/pemeriksaan-kesehatan/{$examination->id_pemeriksaan}", [
            'tanggal_pemeriksaan' => now()->toDateString(),
            'tinggi_badan' => '175',
            'berat_badan' => '70',
            'tekanan_sistolik' => 118,
            'tekanan_diastolik' => 78,
        ])
        ->assertRedirect();

    $examination->refresh();
    expect((float) $examination->tinggi_badan)->toBe(175.0);
    expect((float) $examination->imt)->toBe(22.86);
    expect(HasilSPK::where('id_pemeriksaan', $examination->id_pemeriksaan)->exists())->toBeTrue();
});

test('dashboard route redirects users to their role dashboard', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(UserSeeder::class);
    $this->seed(MasterDataSeeder::class);

    $admin = User::where('email', 'admin@unsur.ac.id')->firstOrFail();
    $this->actingAs($admin)
        ->get('/dashboard')
        ->assertRedirect('/admin/dashboard');

    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $this->actingAs($student)
        ->get('/dashboard')
        ->assertRedirect('/mahasiswa/dashboard');
});
