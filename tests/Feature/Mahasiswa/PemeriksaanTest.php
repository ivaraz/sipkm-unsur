<?php

use App\Models\HasilSPK;
use App\Models\PemeriksaanKesehatan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\ProfilMahasiswa;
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

test('mahasiswa dashboard and history display a saved spk result', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(MasterDataSeeder::class);

    $user = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $profile = ProfilMahasiswa::where('id_user', $user->id_user)->firstOrFail();
    $registration = PendaftaranPemeriksaan::create([
        'id_profil_mhs' => $profile->id_profil_mhs,
        'metode_pemeriksaan' => 'klinik_unsur',
        'tanggal_pendaftaran' => now()->toDateString(),
        'status_pendaftaran' => 'selesai',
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
    HasilSPK::create([
        'id_pemeriksaan' => $examination->id_pemeriksaan,
        'nilai_defuzzifikasi' => 0.5,
        'kategori_kondisi' => 'normal',
        'tanggal_analisis' => now()->toDateString(),
        'versi_metode' => 'Mamdani',
    ]);

    $this->actingAs($user)
        ->get('/mahasiswa/dashboard')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('mahasiswa/dashboard')
            ->where('hasilSpk.kategori_kondisi', 'normal')
            ->where('hasilSpk.nilai_defuzzifikasi', '0.500000000000'));

    $this->actingAs($user)
        ->get('/mahasiswa/riwayat-pemeriksaan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('mahasiswa/riwayat-pemeriksaan')
            ->where('hasil_spk.kategori_kondisi', 'normal')
            ->where('hasil_spk.nilai_defuzzifikasi', '0.500000000000'));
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
