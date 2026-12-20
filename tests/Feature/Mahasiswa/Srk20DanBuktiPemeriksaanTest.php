<?php

use App\Models\Pembayaran;
use App\Models\HasilSPK;
use App\Models\PemeriksaanKesehatan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\ProfilMahasiswa;
use App\Models\SRQ20;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function createMahasiswaWithRegistrationForTest(object $testCase, string $metode = 'klinik_luar'): array
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(MasterDataSeeder::class);
    $user = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();
    $profil = ProfilMahasiswa::where('id_user', $user->id_user)->firstOrFail();

    Pembayaran::create([
        'id_profil_mhs' => $profil->id_profil_mhs,
        'jumlah_pembayaran' => 250000,
        'tanggal_pembayaran' => now()->toDateString(),
        'metode_pembayaran' => 'Transfer bank',
        'status_pembayaran' => 'tervalidasi',
        'bukti_pembayaran' => 'pembayaran/test.pdf',
    ]);

    $pendaftaran = PendaftaranPemeriksaan::create([
        'id_profil_mhs' => $profil->id_profil_mhs,
        'metode_pemeriksaan' => $metode,
        'tanggal_pendaftaran' => now()->toDateString(),
        'status_pendaftaran' => 'terjadwal',
    ]);

    return [$user, $profil, $pendaftaran];
}

test('mahasiswa can view srq20 page', function () {
    [$user] = createMahasiswaWithRegistrationForTest($this);

    $this->actingAs($user)
        ->get('/mahasiswa/srq20')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('mahasiswa/srq20')
            ->where('dapat_mengisi', false));
});

test('srq20 stores 20 answers and threshold', function () {
    [$user, , $pendaftaran] = createMahasiswaWithRegistrationForTest($this);

    $pemeriksaan = PemeriksaanKesehatan::create([
        'id_pendaftaran' => $pendaftaran->id_pendaftaran,
        'tanggal_pemeriksaan' => now()->toDateString(),
        'tinggi_badan' => 170,
        'berat_badan' => 65,
        'imt' => 22.49,
        'tekanan_darah' => '120/80',
        'tekanan_sistolik' => 120,
        'tekanan_diastolik' => 80,
    ]);

    $jawaban = array_fill(0, 20, 'tidak');
    for ($index = 0; $index < 5; $index++) {
        $jawaban[$index] = 'ya';
    }

    $this->actingAs($user)
        ->post('/mahasiswa/srq20', ['jawaban' => $jawaban])
        ->assertRedirect('/mahasiswa/riwayat-pemeriksaan');

    $srq20 = SRQ20::where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)->firstOrFail();

    expect($srq20->total_skor)->toBe(5);
    expect($srq20->status_screening)->toBe('terindikasi');
    expect($srq20->jawaban()->count())->toBe(20);
    expect(HasilSPK::where('id_pemeriksaan', $pemeriksaan->id_pemeriksaan)->exists())->toBeTrue();
});

test('mahasiswa can upload external examination proof', function () {
    Storage::fake('local');
    [$user, , $pendaftaran] = createMahasiswaWithRegistrationForTest($this);

    $this->actingAs($user)
        ->post('/mahasiswa/bukti-pemeriksaan/upload', [
            'tanggal_pemeriksaan' => now()->toDateString(),
            'keterangan' => 'Hasil pemeriksaan dari klinik mitra',
            'bukti' => UploadedFile::fake()->create('hasil.pdf', 100, 'application/pdf'),
        ])
        ->assertRedirect('/mahasiswa/riwayat-pemeriksaan');

    $pemeriksaan = PemeriksaanKesehatan::where('id_pendaftaran', $pendaftaran->id_pendaftaran)->firstOrFail();

    expect($pemeriksaan->tinggi_badan)->toBeNull();
    expect($pemeriksaan->bukti()->count())->toBe(1);
    Storage::disk('local')->assertExists($pemeriksaan->bukti()->first()->file_path);
});
