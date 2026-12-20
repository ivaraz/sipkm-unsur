<?php

namespace Database\Seeders;

use App\Models\PeriodePMB;
use App\Models\ProfilMahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Support\Facades\DB;

class SampleAccountsSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->createRoleAccount(
                'petugas-ksr',
                'Petugas KSR',
                'petugas.ksr@unsur.ac.id',
                'petugas_ksr',
            );
            $this->createRoleAccount(
                'dokter',
                'Dokter SiPKM',
                'dokter@unsur.ac.id',
                'dokter',
            );

            $study = ProgramStudi::query()->orderBy('id_prodi')->firstOrFail();
            $period = PeriodePMB::query()->orderBy('id_periode')->firstOrFail();

            $students = User::factory()
                ->count(20)
                ->sequence(fn (Sequence $sequence) => [
                    'username' => sprintf('mahasiswa_dummy_%02d', $sequence->index + 1),
                    'email' => sprintf('mahasiswa.dummy%02d@unsur.ac.id', $sequence->index + 1),
                ])
                ->make();

            foreach ($students as $offset => $student) {
                $number = $offset + 1;
                $user = User::updateOrCreate(
                    ['email' => $student->email],
                    $student->only([
                        'username',
                        'name',
                        'email',
                        'password',
                        'status_akun',
                    ]),
                );

                if ($user->email_verified_at === null) {
                    $user->forceFill(['email_verified_at' => now()])->save();
                }

                $user->assignRole('mahasiswa');

                ProfilMahasiswa::firstOrCreate(
                    ['id_user' => $user->id_user],
                    [
                        'id_prodi' => $study->id_prodi,
                        'id_periode' => $period->id_periode,
                        'nomor_register' => "DUMMY2026-".str_pad((string) $number, 4, '0', STR_PAD_LEFT),
                        'nomor_ktp' => '3201019900'.str_pad((string) $number, 6, '0', STR_PAD_LEFT),
                        'nisn' => '0099'.str_pad((string) $number, 6, '0', STR_PAD_LEFT),
                        'jenis_kelamin' => $number % 2 === 0 ? 'perempuan' : 'laki-laki',
                        'tempat_lahir' => 'Cianjur',
                        'tanggal_lahir' => sprintf(
                            '%04d-%02d-%02d',
                            2004 + ($number % 4),
                            (($number - 1) % 12) + 1,
                            (($number - 1) % 27) + 1,
                        ),
                        'alamat' => "Jl. Contoh No. {$number}, Cianjur",
                        'nomor_telepon' => '080000'.str_pad((string) $number, 6, '0', STR_PAD_LEFT),
                    ],
                );
            }
        });
    }

    private function createRoleAccount(
        string $username,
        string $name,
        string $email,
        string $role,
    ): User {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'username' => $username,
                'name' => $name,
                'password' => 'password',
                'status_akun' => 'aktif',
            ],
        );

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $user->assignRole($role);

        return $user;
    }
}
