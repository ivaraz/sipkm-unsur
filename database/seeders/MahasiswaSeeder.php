<?php

namespace Database\Seeders;

use App\Models\PeriodePMB;
use App\Models\ProfilMahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MahasiswaSeeder extends Seeder
{
    private const STUDENTS_PER_PROGRAM = 10;

    public function run(): void
    {
        DB::transaction(function (): void {
            $period = PeriodePMB::query()->orderBy('id_periode')->firstOrFail();
            $programs = ProgramStudi::query()->orderBy('id_prodi')->get();

            if ($programs->isEmpty()) {
                throw new RuntimeException('Seed program studi before seeding mahasiswa.');
            }

            foreach ($programs as $program) {
                $students = User::factory()
                    ->count(self::STUDENTS_PER_PROGRAM)
                    ->sequence(fn (Sequence $sequence) => [
                        'username' => sprintf('mhs_prodi_%d_%02d', $program->id_prodi, $sequence->index + 1),
                        'email' => sprintf(
                            'mahasiswa.prodi%d.%02d@unsur.ac.id',
                            $program->id_prodi,
                            $sequence->index + 1,
                        ),
                    ])
                    ->make();

                foreach ($students as $number => $student) {
                    $user = User::firstOrCreate(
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

                    $profile = ProfilMahasiswa::factory()->make([
                        'id_user' => $user->id_user,
                        'id_prodi' => $program->id_prodi,
                        'id_periode' => $period->id_periode,
                    ]);
                    $profileAttributes = $profile->getAttributes();
                    unset(
                        $profileAttributes['id_profil_mhs'],
                        $profileAttributes['created_at'],
                        $profileAttributes['updated_at'],
                    );

                    ProfilMahasiswa::updateOrCreate(
                        ['id_user' => $user->id_user],
                        $profileAttributes,
                    );
                }
            }
        });
    }
}
