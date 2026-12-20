<?php

use App\Models\Fakultas;
use App\Models\PeriodePMB;
use App\Models\ProfilMahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function prepareUnitReports(object $testCase): array
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(MasterDataSeeder::class);

    $outsideFacultyUser = User::create([
        'username' => 'faculty-outside-report',
        'name' => 'Fakultas Luar',
        'email' => 'faculty.outside.report@unsur.ac.id',
        'password' => 'password',
        'status_akun' => 'aktif',
    ]);
    $outsideFacultyUser->assignRole('fakultas');
    $outsideFaculty = Fakultas::create([
        'id_user' => $outsideFacultyUser->id_user,
        'nama_fakultas' => 'Fakultas Luar',
    ]);

    $outsideStudyUser = User::create([
        'username' => 'study-outside-report',
        'name' => 'Admin Prodi Luar',
        'email' => 'study.outside.report@unsur.ac.id',
        'password' => 'password',
        'status_akun' => 'aktif',
    ]);
    $outsideStudyUser->assignRole('prodi');
    $outsideStudy = ProgramStudi::create([
        'id_user' => $outsideStudyUser->id_user,
        'id_fakultas' => $outsideFaculty->id_fakultas,
        'nama_prodi' => 'Program Studi Luar',
        'jenjang' => 'S1',
    ]);

    $outsideStudent = User::create([
        'username' => 'student-outside-report',
        'name' => 'Mahasiswa Luar',
        'email' => 'student.outside.report@unsur.ac.id',
        'password' => 'password',
        'status_akun' => 'aktif',
    ]);
    $outsideStudent->assignRole('mahasiswa');
    $outsideProfile = ProfilMahasiswa::create([
        'id_user' => $outsideStudent->id_user,
        'id_prodi' => $outsideStudy->id_prodi,
        'id_periode' => PeriodePMB::query()->value('id_periode'),
        'nomor_register' => 'REG-OUTSIDE-REPORT',
        'nomor_ktp' => '3201010101010002',
        'nisn' => '0098765433',
        'jenis_kelamin' => 'laki-laki',
        'tempat_lahir' => 'Cianjur',
        'tanggal_lahir' => '2005-01-02',
        'alamat' => 'Jl. Contoh',
        'nomor_telepon' => '081234567891',
    ]);

    return [
        User::where('email', 'fakultas@unsur.ac.id')->firstOrFail(),
        User::where('email', 'informatika@unsur.ac.id')->firstOrFail(),
        ProfilMahasiswa::where('nomor_register', 'REG2026-0001')->firstOrFail(),
        $outsideProfile,
    ];
}

test('faculty report is limited to the faculty study programs', function () {
    [$faculty, , $profile, $outsideProfile] = prepareUnitReports($this);

    $this->actingAs($faculty)
        ->get('/fakultas/laporan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('fakultas/laporan')
            ->where('summary.peserta', 1)
            ->where('records.data.0.nomor_register', $profile->nomor_register)
            ->missing('records.data.1.nomor_register'));

    expect($outsideProfile->nomor_register)->not->toBe($profile->nomor_register);
});

test('study report is limited to the assigned study program', function () {
    [, $study, $profile] = prepareUnitReports($this);

    $this->actingAs($study)
        ->get('/prodi/laporan')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('prodi/laporan')
            ->where('summary.peserta', 1)
            ->where('records.data.0.nomor_register', $profile->nomor_register)
            ->missing('records.data.1.nomor_register'));
});

test('faculty and study report downloads stay within their assigned scope', function () {
    [$faculty, $study] = prepareUnitReports($this);

    $facultyResponse = $this->actingAs($faculty)->get('/fakultas/laporan/export');
    $facultyResponse->assertOk()->assertDownload();
    expect($facultyResponse->streamedContent())
        ->toContain('REG2026-0001')
        ->not->toContain('REG-OUTSIDE-REPORT');

    $studyResponse = $this->actingAs($study)->get('/prodi/laporan/export');
    $studyResponse->assertOk()->assertDownload();
    expect($studyResponse->streamedContent())
        ->toContain('REG2026-0001')
        ->not->toContain('REG-OUTSIDE-REPORT');
});

test('report routes reject users without a faculty or study role', function () {
    $this->seed(RoleSeeder::class);
    $this->seed(MasterDataSeeder::class);
    $student = User::where('email', 'mahasiswa@unsur.ac.id')->firstOrFail();

    $this->actingAs($student)
        ->get('/fakultas/laporan')
        ->assertForbidden();

    $this->actingAs($student)
        ->get('/prodi/laporan')
        ->assertForbidden();
});
