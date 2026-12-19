<?php

use App\Models\JadwalPemeriksaan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\PeriodePMB;
use App\Models\Pembayaran;
use App\Models\ProfilMahasiswa;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function getAdminForPeriodAndScheduleTests(object $testCase): User
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(UserSeeder::class);
    $testCase->seed(MasterDataSeeder::class);

    return User::where('email', 'admin@unsur.ac.id')->firstOrFail();
}

test('admin can create and update PMB periods', function () {
    $admin = getAdminForPeriodAndScheduleTests($this);

    $this->actingAs($admin)
        ->get('/admin/periode-pmb')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('admin/periode-pmb'));

    $this->actingAs($admin)
        ->post('/admin/periode-pmb', [
            'nama_periode' => 'Gelombang 2',
            'tahun' => 2027,
            'tanggal_mulai' => '2027-04-01',
            'tanggal_selesai' => '2027-06-30',
        ])
        ->assertRedirect();

    $period = PeriodePMB::where('nama_periode', 'Gelombang 2')->firstOrFail();

    $this->actingAs($admin)
        ->patch("/admin/periode-pmb/{$period->id_periode}", [
            'nama_periode' => 'Gelombang 2 Reguler',
            'tahun' => 2027,
            'tanggal_mulai' => '2027-04-01',
            'tanggal_selesai' => '2027-07-01',
        ])
        ->assertRedirect();

    expect($period->fresh()->nama_periode)->toBe('Gelombang 2 Reguler');
});

test('admin can manage schedules and cannot delete an assigned schedule', function () {
    $admin = getAdminForPeriodAndScheduleTests($this);
    $period = PeriodePMB::where('nama_periode', 'Gelombang 1')->firstOrFail();

    $this->actingAs($admin)
        ->get('/admin/jadwal-pemeriksaan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('admin/jadwal-pemeriksaan'));

    $this->actingAs($admin)
        ->post('/admin/jadwal-pemeriksaan', [
            'id_periode' => $period->id_periode,
            'tanggal_pemeriksaan' => '2026-07-01',
            'jam' => '09:30',
            'lokasi' => 'Klinik UNSUR',
        ])
        ->assertRedirect();

    $schedule = JadwalPemeriksaan::where('lokasi', 'Klinik UNSUR')->firstOrFail();

    $this->actingAs($admin)
        ->patch("/admin/jadwal-pemeriksaan/{$schedule->id_jadwal}", [
            'id_periode' => $period->id_periode,
            'tanggal_pemeriksaan' => '2026-07-02',
            'jam' => '10:00',
            'lokasi' => 'Klinik Kampus',
        ])
        ->assertRedirect();

    expect($schedule->fresh()->lokasi)->toBe('Klinik Kampus');

    $profil = ProfilMahasiswa::whereHas('user', fn ($query) => $query->where('email', 'mahasiswa@unsur.ac.id'))->firstOrFail();
    Pembayaran::create([
        'id_profil_mhs' => $profil->id_profil_mhs,
        'jumlah_pembayaran' => 250000,
        'metode_pembayaran' => 'Transfer',
        'status_pembayaran' => 'tervalidasi',
        'bukti_pembayaran' => 'pembayaran/test.pdf',
    ]);
    $registration = PendaftaranPemeriksaan::create([
        'id_profil_mhs' => $profil->id_profil_mhs,
        'metode_pemeriksaan' => 'klinik_unsur',
        'tanggal_pendaftaran' => now()->toDateString(),
        'status_pendaftaran' => 'menunggu',
    ]);

    $this->actingAs($admin)
        ->patch("/admin/pendaftaran-pemeriksaan/{$registration->id_pendaftaran}/jadwal", [
            'id_jadwal' => $schedule->id_jadwal,
        ])
        ->assertRedirect();

    expect($registration->fresh()->status_pendaftaran)->toBe('terjadwal');

    $this->actingAs($admin)
        ->delete("/admin/jadwal-pemeriksaan/{$schedule->id_jadwal}")
        ->assertSessionHasErrors('jadwal');

    expect(JadwalPemeriksaan::find($schedule->id_jadwal))->not->toBeNull();
});

test('admin cannot delete a period used by student records', function () {
    $admin = getAdminForPeriodAndScheduleTests($this);
    $period = PeriodePMB::where('nama_periode', 'Gelombang 1')->firstOrFail();

    $this->actingAs($admin)
        ->delete("/admin/periode-pmb/{$period->id_periode}")
        ->assertSessionHasErrors('periode');

    expect(PeriodePMB::find($period->id_periode))->not->toBeNull();
});
