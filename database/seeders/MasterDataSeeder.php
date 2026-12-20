<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\ProgramStudi;
use App\Models\PeriodePMB;
use App\Models\ProfilMahasiswa;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        if (! ProgramStudi::query()->where('nama_prodi', 'Teknik Informatika')->exists()) {
            $this->call([
                FakultasSeeder::class,
                ProgramStudiSeeder::class,
            ]);
        }

        $programStudi = ProgramStudi::query()
            ->where('nama_prodi', 'Teknik Informatika')
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Data Periode PMB
        |--------------------------------------------------------------------------
        */

        $periods = [
            [
                'nama_periode' => 'Gelombang 1',
                'tahun' => 2026,
                'tanggal_mulai' => '2026-01-01',
                'tanggal_selesai' => '2026-03-31',
            ],
            [
                'nama_periode' => 'Gelombang 2',
                'tahun' => 2026,
                'tanggal_mulai' => '2026-04-01',
                'tanggal_selesai' => '2026-06-30',
            ],
            [
                'nama_periode' => 'Gelombang 3',
                'tahun' => 2026,
                'tanggal_mulai' => '2026-07-01',
                'tanggal_selesai' => '2026-09-30',
            ],
            [
                'nama_periode' => 'Gelombang 4',
                'tahun' => 2026,
                'tanggal_mulai' => '2026-10-01',
                'tanggal_selesai' => '2026-12-31',
            ],
        ];

        foreach ($periods as $periodData) {
            $period = PeriodePMB::query()->firstOrNew([
                'nama_periode' => $periodData['nama_periode'],
                'tahun' => $periodData['tahun'],
            ]);
            $period->fill($periodData)->save();

            if ($periodData['nama_periode'] === 'Gelombang 1') {
                $periodePMB = $period;
            }
        }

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

        if ($userMahasiswa->email_verified_at === null) {
            $userMahasiswa->forceFill(['email_verified_at' => now()])->save();
        }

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
