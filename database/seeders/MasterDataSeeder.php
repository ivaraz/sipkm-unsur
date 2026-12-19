<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\Models\PeriodePMB;
use App\Models\ProfilMahasiswa;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Data Fakultas
        |--------------------------------------------------------------------------
        */

        $userFakultas = User::firstOrCreate(
            ['email' => 'fakultas@unsur.ac.id'],
            [
                'username' => 'fakultas',
                'name' => 'Admin Fakultas',
                'password' => Hash::make(
                    "123"
                ),
                'status_akun' => 'aktif',
            ]
        );

        $userFakultas->assignRole('fakultas');

        $fakultas = Fakultas::firstOrCreate(
            ['nama_fakultas' => 'Fakultas Teknik'],
            ['id_user' => $userFakultas->id_user]
        );

        /*
        |--------------------------------------------------------------------------
        | Data Program Studi
        |--------------------------------------------------------------------------
        */

        $userProdi = User::firstOrCreate(
            ['email' => 'informatika@unsur.ac.id'],
            [
                'username' => 'informatika',
                'name' => 'Admin Teknik Informatika',
                'password' => Hash::make(
                    "123"
                ),
                'status_akun' => 'aktif',
            ]
        );

        $userProdi->assignRole('prodi');

        $programStudi = ProgramStudi::firstOrCreate(
            ['nama_prodi' => 'Teknik Informatika'],
            [
                'id_fakultas' => $fakultas->id_fakultas,
                'id_user' => $userProdi->id_user,
                'jenjang' => 'S1',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Data Periode PMB
        |--------------------------------------------------------------------------
        */

        $periodePMB = PeriodePMB::firstOrCreate(
            [
                'nama_periode' => 'Gelombang 1',
                'tahun' => 2026,
            ],
            [
                'tanggal_mulai' => '2026-01-01',
                'tanggal_selesai' => '2026-03-31',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Data Mahasiswa
        |--------------------------------------------------------------------------
        */

        $userMahasiswa = User::firstOrCreate(
            ['email' => 'mahasiswa@unsur.ac.id'],
            [
                'username' => 'mahasiswa',
                'name' => 'Budi Santoso',
                'password' => Hash::make('123'),
                'status_akun' => 'aktif',
            ]
        );

        $userMahasiswa->assignRole('mahasiswa');

        ProfilMahasiswa::firstOrCreate(
            ['id_user' => $userMahasiswa->id_user],
            [
                'id_prodi' => $programStudi->id_prodi,
                'id_periode' => $periodePMB->id_periode,
                'nomor_register' => 'REG2026-0001',
                'nomor_ktp' => '3201010101010001',
                'nisn' => '0098765432',
                'jenis_kelamin' => 'laki-laki',
                'tempat_lahir' => 'Cianjur',
                'tanggal_lahir' => '2005-01-01',
                'alamat' => 'Jl. Raya Cianjur No. 1',
                'nomor_telepon' => '081234567890',
            ]
        );
    }
}
