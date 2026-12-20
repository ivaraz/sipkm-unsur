<?php

use App\Models\PeriodePMB;
use App\Models\ProgramStudi;
use Database\Seeders\FakultasSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\ProgramStudiSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('master data seeder creates four PMB waves and is repeatable', function () {
    $this->seed([
        RoleSeeder::class,
        UserSeeder::class,
        FakultasSeeder::class,
        ProgramStudiSeeder::class,
        MasterDataSeeder::class,
    ]);

    $expectedPeriods = [
        ['Gelombang 1', '2026-01-01', '2026-03-31'],
        ['Gelombang 2', '2026-04-01', '2026-06-30'],
        ['Gelombang 3', '2026-07-01', '2026-09-30'],
        ['Gelombang 4', '2026-10-01', '2026-12-31'],
    ];

    foreach ($expectedPeriods as [$name, $start, $end]) {
        $period = PeriodePMB::query()->where('nama_periode', $name)->firstOrFail();

        expect($period->tanggal_mulai->toDateString())->toBe($start)
            ->and($period->tanggal_selesai->toDateString())->toBe($end);
    }

    $this->seed(MasterDataSeeder::class);

    expect(PeriodePMB::query()->where('tahun', 2026)->count())->toBe(4)
        ->and(ProgramStudi::query()->where('nama_prodi', 'Teknik Informatika')->exists())->toBeTrue();
});
