<?php

use App\Models\Laporan;
use App\Models\User;
use Database\Seeders\FakultasSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\ProgramStudiSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('admin can download a generated csv report', function () {
    Storage::fake('local');

    $this->seed([
        RoleSeeder::class,
        UserSeeder::class,
        FakultasSeeder::class,
        ProgramStudiSeeder::class,
        MasterDataSeeder::class,
    ]);

    $admin = User::query()->where('email', 'admin@unsur.ac.id')->firstOrFail();

    $this->actingAs($admin)
        ->from('/admin/laporan')
        ->post('/admin/laporan', [
            'jenis_laporan' => 'keseluruhan',
            'tanggal_mulai' => '2026-01-01',
            'tanggal_selesai' => '2026-03-31',
        ])
        ->assertRedirect('/admin/laporan');

    $report = Laporan::query()->firstOrFail();

    Storage::disk('local')->assertExists($report->file_laporan);

    $this->actingAs($admin)
        ->get(route('admin.laporan.download', $report))
        ->assertOk()
        ->assertDownload('laporan-sipkm-'.$report->tanggal_dibuat->format('Ymd').'.csv');

    expect(Storage::disk('local')->get($report->file_laporan))
        ->toContain('Nomor Register');
});
