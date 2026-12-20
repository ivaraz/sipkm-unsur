<?php

use App\Models\EvaluasiDokter;
use App\Models\PemeriksaanKesehatan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\Pembayaran;
use App\Models\ProfilMahasiswa;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

function createDoctorExamination(object $testCase): array
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(UserSeeder::class);
    $testCase->seed(MasterDataSeeder::class);

    $doctor = User::create([
        'username' => 'dokter',
        'name' => 'Dr. Penguji',
        'email' => 'dokter@unsur.ac.id',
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

    return [$doctor, $examination];
}

test('doctor can view examination list and detail', function () {
    [$doctor, $examination] = createDoctorExamination($this);

    $this->actingAs($doctor)
        ->get('/dokter/pemeriksaan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('dokter/pemeriksaan/index')
            ->where('examinations.data.0.id', $examination->id_pemeriksaan));

    $this->actingAs($doctor)
        ->get("/dokter/pemeriksaan/{$examination->id_pemeriksaan}")
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('dokter/pemeriksaan/show')
            ->where('examination.mahasiswa.nama', 'Budi Santoso'));
});

test('doctor can save and update one evaluation per examination', function () {
    [$doctor, $examination] = createDoctorExamination($this);

    $this->actingAs($doctor)
        ->put("/dokter/pemeriksaan/{$examination->id_pemeriksaan}/evaluasi", [
            'kesimpulan' => 'Tidak Sehat',
            'catatan' => 'Catatan pemeriksaan dokter.',
            'rekomendasi_tindak_lanjut' => 'Konsultasi sesuai kebutuhan.',
        ])
        ->assertRedirect("/dokter/pemeriksaan/{$examination->id_pemeriksaan}");

    $evaluation = EvaluasiDokter::where('id_pemeriksaan', $examination->id_pemeriksaan)->firstOrFail();

    expect($evaluation->kesimpulan)->toBe('Tidak Sehat');
    expect($evaluation->rekomendasi_tindak_lanjut)->toBe('Konsultasi sesuai kebutuhan.');
    expect($evaluation->id_user_dokter)->toBe($doctor->id_user);

    $this->actingAs($doctor)
        ->put("/dokter/pemeriksaan/{$examination->id_pemeriksaan}/evaluasi", [
            'kesimpulan' => 'Sehat',
            'catatan' => null,
            'rekomendasi_tindak_lanjut' => 'Harus terhapus saat sehat.',
        ])
        ->assertRedirect();

    expect($evaluation->fresh()->kesimpulan)->toBe('Sehat');
    expect($evaluation->fresh()->rekomendasi_tindak_lanjut)->toBeNull();
    expect(EvaluasiDokter::where('id_pemeriksaan', $examination->id_pemeriksaan)->count())->toBe(1);
});

test('doctor evaluation requires valid conclusion and follow-up when tidak sehat', function () {
    [$doctor, $examination] = createDoctorExamination($this);

    $this->actingAs($doctor)
        ->put("/dokter/pemeriksaan/{$examination->id_pemeriksaan}/evaluasi", [
            'kesimpulan' => 'Lainnya',
        ])
        ->assertSessionHasErrors('kesimpulan');

    $this->actingAs($doctor)
        ->put("/dokter/pemeriksaan/{$examination->id_pemeriksaan}/evaluasi", [
            'kesimpulan' => 'Tidak Sehat',
            'rekomendasi_tindak_lanjut' => null,
        ])
        ->assertSessionHasErrors('rekomendasi_tindak_lanjut');
});

test('non-doctor cannot access doctor review routes', function () {
    [, $examination] = createDoctorExamination($this);
    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $this->actingAs($student)
        ->get('/dokter/pemeriksaan')
        ->assertForbidden();

    $this->actingAs($student)
        ->put("/dokter/pemeriksaan/{$examination->id_pemeriksaan}/evaluasi", [
            'kesimpulan' => 'Tidak berwenang',
        ])
        ->assertForbidden();
});
