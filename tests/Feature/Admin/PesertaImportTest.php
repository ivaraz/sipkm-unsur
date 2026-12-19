<?php

use App\Models\ProfilMahasiswa;
use App\Models\User;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

function prepareAdminForPesertaTest(object $testCase): User
{
    $testCase->seed(RoleSeeder::class);
    $testCase->seed(UserSeeder::class);
    $testCase->seed(MasterDataSeeder::class);

    return User::where('email', 'admin@unsur.ac.id')->firstOrFail();
}

test('admin can manage participant records', function () {
    $admin = prepareAdminForPesertaTest($this);
    $period = \App\Models\PeriodePMB::firstOrFail();
    $program = \App\Models\ProgramStudi::firstOrFail();

    $this->actingAs($admin)
        ->get('/admin/peserta')
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('admin/peserta')
            ->has('participants'));

    $this->actingAs($admin)
        ->post('/admin/peserta', [
            'name' => 'Peserta Baru',
            'username' => 'peserta_baru',
            'email' => 'peserta.baru@example.com',
            'password' => 'password123',
            'status_akun' => 'aktif',
            'id_prodi' => $program->id_prodi,
            'id_periode' => $period->id_periode,
            'nomor_register' => 'REG2026-NEW',
            'nomor_ktp' => '3201010101019999',
            'nisn' => '0098765999',
            'jenis_kelamin' => 'perempuan',
            'tempat_lahir' => 'Cianjur',
            'tanggal_lahir' => '2005-02-02',
            'alamat' => 'Alamat peserta baru',
            'nomor_telepon' => '081234567999',
        ])
        ->assertRedirect();

    $participant = User::where('email', 'peserta.baru@example.com')->firstOrFail();
    expect($participant->hasRole('mahasiswa'))->toBeTrue();
    expect(ProfilMahasiswa::where('id_user', $participant->id_user)->exists())->toBeTrue();
});

test('admin can import valid PMB CSV atomically', function () {
    $admin = prepareAdminForPesertaTest($this);
    $period = \App\Models\PeriodePMB::firstOrFail();
    $program = \App\Models\ProgramStudi::firstOrFail();

    $csv = implode("\n", [
        'name,username,email,password,id_prodi,nomor_register,nomor_ktp,nisn,jenis_kelamin,tempat_lahir,tanggal_lahir,alamat,nomor_telepon',
        "Peserta Impor,peserta_impor,peserta.impor@example.com,password123,{$program->id_prodi},REG2026-IMPOR,3201010101018888,0098765888,perempuan,Cianjur,2005-03-03,\"Alamat impor\",081234567888",
    ]);

    $file = UploadedFile::fake()->createWithContent('peserta.csv', $csv);

    $this->actingAs($admin)
        ->post('/admin/import-pmb', [
            'id_periode' => $period->id_periode,
            'file' => $file,
        ])
        ->assertRedirect('/admin/peserta');

    expect(User::where('email', 'peserta.impor@example.com')->exists())->toBeTrue();
    expect(ProfilMahasiswa::where('nomor_register', 'REG2026-IMPOR')->exists())->toBeTrue();
});

test('invalid PMB CSV is rejected before creating users', function () {
    $admin = prepareAdminForPesertaTest($this);
    $period = \App\Models\PeriodePMB::firstOrFail();
    $program = \App\Models\ProgramStudi::firstOrFail();

    $csv = implode("\n", [
        'name,username,email,password,id_prodi,nomor_register,nomor_ktp,nisn,jenis_kelamin,tempat_lahir,tanggal_lahir,alamat,nomor_telepon',
        "Peserta Salah,peserta_salah,bukan-email,password123,{$program->id_prodi},REG2026-SALAH,3201010101017777,0098765777,laki-laki,Cianjur,2005-03-03,Alamat,081234567777",
    ]);

    $this->actingAs($admin)
        ->post('/admin/import-pmb', [
            'id_periode' => $period->id_periode,
            'file' => UploadedFile::fake()->createWithContent('peserta.csv', $csv),
        ])
        ->assertSessionHasErrors('file');

    expect(User::where('email', 'bukan-email')->exists())->toBeFalse();
});
