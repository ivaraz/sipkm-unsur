<?php

use App\Models\Fakultas;
use App\Models\ProgramStudi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\FakultasSeeder;
use Database\Seeders\ProgramStudiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('database seeder creates five faculty accounts and at least three study programs per faculty', function () {
    $this->seed(DatabaseSeeder::class);

    $expectedPrograms = [
        'Fakultas Teknik' => ['Teknik Informatika', 'Teknik Sipil', 'Teknik Industri'],
        'Fakultas Sains Terapan' => ['Agroteknologi', 'Agribisnis', 'Peternakan'],
        'Fakultas Hukum' => ['Ilmu Hukum', 'Hukum Ekonomi Syariah', 'Hukum Tata Negara'],
        'Fakultas Keguruan dan Ilmu Pendidikan' => [
            'Pendidikan Bahasa Inggris',
            'Pendidikan Matematika',
            'Pendidikan Jasmani, Kesehatan dan Rekreasi',
        ],
        'Fakultas Ekonomi Bisnis Islam' => [
            'Ekonomi Syariah',
            'Perbankan Syariah',
            'Manajemen Bisnis Syariah',
        ],
    ];

    expect(Fakultas::count())->toBe(5)
        ->and(User::role('fakultas')->count())->toBe(5)
        ->and(ProgramStudi::count())->toBe(15)
        ->and(User::role('prodi')->count())->toBe(15);

    foreach ($expectedPrograms as $facultyName => $programNames) {
        $faculty = Fakultas::query()
            ->with(['user', 'programStudi.user'])
            ->where('nama_fakultas', $facultyName)
            ->firstOrFail();

        expect($faculty->programStudi->pluck('nama_prodi')->sort()->values()->all())
            ->toBe(collect($programNames)->sort()->values()->all());

        foreach ($faculty->programStudi as $program) {
            expect($program->user->hasRole('prodi'))->toBeTrue()
                ->and($program->user->status_akun)->toBe('aktif');
        }

        expect($faculty->user->hasRole('fakultas'))->toBeTrue()
            ->and($faculty->user->status_akun)->toBe('aktif');
    }

    $this->seed(FakultasSeeder::class);
    $this->seed(ProgramStudiSeeder::class);

    expect(Fakultas::count())->toBe(5)
        ->and(ProgramStudi::count())->toBe(15)
        ->and(User::role('fakultas')->count())->toBe(5)
        ->and(User::role('prodi')->count())->toBe(15);
});
