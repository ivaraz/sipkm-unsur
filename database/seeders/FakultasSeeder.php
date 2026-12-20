<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FakultasSeeder extends Seeder
{
    private const FAKULTAS = [
        [
            'nama' => 'Fakultas Teknik',
            'username' => 'ftunsur',
            'email' => 'ftunsur@unsur.ac.id',
            'legacy_email' => 'fakultas@unsur.ac.id',
        ],
        [
            'nama' => 'Fakultas Sains Terapan',
            'username' => 'faster',
            'email' => 'faster@unsur.ac.id',
        ],
        [
            'nama' => 'Fakultas Hukum',
            'username' => 'fh',
            'email' => 'fhunsur@unsur.ac.id',
        ],
        [
            'nama' => 'Fakultas Keguruan dan Ilmu Pendidikan',
            'username' => 'fkip',
            'email' => 'fkip@unsur.ac.id',
        ],
        [
            'nama' => 'Fakultas Ekonomi Bisnis Islam',
            'username' => 'febi',
            'email' => 'febi@unsur.ac.id',
        ],
    ];

    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (self::FAKULTAS as $data) {
                $user = $this->createFacultyUser($data);

                Fakultas::updateOrCreate(
                    ['nama_fakultas' => $data['nama']],
                    ['id_user' => $user->id_user],
                );
            }
        });
    }

    /**
     * @param  array{nama: string, username: string, email: string, legacy_email?: string}  $data
     */
    private function createFacultyUser(array $data): User
    {
        $user = User::query()
            ->where('email', $data['email'])
            ->when(
                isset($data['legacy_email']),
                fn ($query) => $query->orWhere('email', $data['legacy_email']),
            )
            ->first();

        if ($user === null) {
            $user = new User;
            $user->password = 'password';
        }

        $user->fill([
            'username' => $data['username'],
            'name' => 'Admin '.$data['nama'],
            'email' => $data['email'],
            'status_akun' => 'aktif',
        ]);
        $user->email_verified_at ??= now();
        $user->save();
        $user->assignRole('fakultas');

        return $user;
    }
}
