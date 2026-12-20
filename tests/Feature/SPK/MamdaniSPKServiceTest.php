<?php

use App\Models\HasilSPK;
use App\Models\PemeriksaanKesehatan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\ProfilMahasiswa;
use App\Models\SRQ20;
use App\Models\User;
use App\Services\SPK\MamdaniSPKService;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('unsupported input removes an old result rather than retaining a stale score', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(MasterDataSeeder::class);

    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $profile = ProfilMahasiswa::where('id_user', $student->id_user)->firstOrFail();
    $registration = PendaftaranPemeriksaan::create([
        'id_profil_mhs' => $profile->id_profil_mhs,
        'metode_pemeriksaan' => 'klinik_unsur',
        'tanggal_pendaftaran' => now()->toDateString(),
        'status_pendaftaran' => 'selesai',
    ]);
    $examination = PemeriksaanKesehatan::create([
        'id_pendaftaran' => $registration->id_pendaftaran,
        'tanggal_pemeriksaan' => now()->toDateString(),
        'imt' => 50,
        'tekanan_sistolik' => 120,
        'tekanan_diastolik' => 80,
    ]);
    SRQ20::create([
        'id_pemeriksaan' => $examination->id_pemeriksaan,
        'tanggal_pengisian' => now()->toDateString(),
        'total_skor' => 0,
        'status_screening' => 'tidak_terindikasi',
    ]);
    HasilSPK::create([
        'id_pemeriksaan' => $examination->id_pemeriksaan,
        'nilai_defuzzifikasi' => 50,
        'kategori_kondisi' => 'perlu_perhatian',
        'tanggal_analisis' => now()->toDateString(),
        'versi_metode' => 'Mamdani v1.0',
    ]);

    $result = app(MamdaniSPKService::class)->recalculate($examination);

    expect($result['status'])->toBe('unsupported')
        ->and(HasilSPK::where('id_pemeriksaan', $examination->id_pemeriksaan)->exists())->toBeFalse();
});
