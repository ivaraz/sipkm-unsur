<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProgramStudiSeeder extends Seeder
{
    private const PROGRAM_STUDI = [
        'Fakultas Teknik' => [
            ['nama' => 'Teknik Informatika', 'legacy_email' => 'informatika@unsur.ac.id'],
            ['nama' => 'Teknik Sipil'],
            ['nama' => 'Teknik Industri'],
        ],
        'Fakultas Sains Terapan' => [
            ['nama' => 'Agroteknologi'],
            ['nama' => 'Agribisnis'],
            ['nama' => 'Peternakan'],
        ],
        'Fakultas Hukum' => [
            ['nama' => 'Ilmu Hukum'],
            ['nama' => 'Hukum Ekonomi Syariah'],
            ['nama' => 'Hukum Tata Negara'],
        ],
        'Fakultas Keguruan dan Ilmu Pendidikan' => [
            ['nama' => 'Pendidikan Bahasa Inggris'],
            ['nama' => 'Pendidikan Matematika'],
            ['nama' => 'Pendidikan Jasmani, Kesehatan dan Rekreasi'],
        ],
        'Fakultas Ekonomi Bisnis Islam' => [
            ['nama' => 'Ekonomi Syariah'],
            ['nama' => 'Perbankan Syariah'],
            ['nama' => 'Manajemen Bisnis Syariah'],
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::PROGRAM_STUDI as $facultyName => $studies) {
                $faculty = Fakultas::query()
                    ->where('nama_fakultas', $facultyName)
                    ->firstOrFail();

                foreach ($studies as $study) {
                    $user = $this->createProgramUser($study['nama'], $study['legacy_email'] ?? null);

                    ProgramStudi::updateOrCreate(
                        ['nama_prodi' => $study['nama']],
                        [
                            'id_fakultas' => $faculty->id_fakultas,
                            'id_user' => $user->id_user,
                            'jenjang' => 'S1',
                        ],
                    );
                }
            }
        });
    }

    private function createProgramUser(string $studyName, ?string $legacyEmail = null): User
    {
        $slug = Str::slug($studyName, '_');
        $email = 'prodi.'.$slug.'@unsur.ac.id';
        $user = User::query()
            ->where('email', $email)
            ->when($legacyEmail !== null, fn ($query) => $query->orWhere('email', $legacyEmail))
            ->first();

        if ($user === null) {
            $user = new User;
            $user->password = 'password';
        }

        $user->fill([
            'username' => 'prodi_'.$slug,
            'name' => 'Admin '.$studyName,
            'email' => $email,
            'status_akun' => 'aktif',
        ]);
        $user->email_verified_at ??= now();
        $user->save();
        $user->assignRole('prodi');

        return $user;
    }
}
