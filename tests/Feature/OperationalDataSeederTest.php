<?php

use App\Models\BuktiPemeriksaan;
use App\Models\EvaluasiDokter;
use App\Models\JadwalPemeriksaan;
use App\Models\JawabanSRQ20;
use App\Models\Laporan;
use App\Models\Pembayaran;
use App\Models\PemeriksaanKesehatan;
use App\Models\PendaftaranPemeriksaan;
use App\Models\ProfilMahasiswa;
use App\Models\SRQ20;
use App\Models\VerifikasiPemeriksaan;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\OperationalDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('database seeder populates operational tables with linked dummy records', function () {
    Storage::fake('local');

    $this->seed(DatabaseSeeder::class);

    $examinationCount = PemeriksaanKesehatan::count();

    expect(Pembayaran::count())->toBe(ProfilMahasiswa::count())
        ->and(JadwalPemeriksaan::count())->toBe(3)
        ->and(PendaftaranPemeriksaan::count())->toBeGreaterThan(0)
        ->and($examinationCount)->toBeGreaterThan(0)
        ->and(SRQ20::count())->toBe($examinationCount)
        ->and(JawabanSRQ20::count())->toBe($examinationCount * 20)
        ->and(BuktiPemeriksaan::count())->toBeGreaterThan(0)
        ->and(VerifikasiPemeriksaan::count())->toBe(BuktiPemeriksaan::count())
        ->and(EvaluasiDokter::count())->toBe($examinationCount)
        ->and(Laporan::count())->toBe(4)
        ->and(DB::table('hasil_spk')->count())->toBe(0);

    Storage::disk('local')->assertExists('seeder/demo-bukti.txt');

    $this->seed(OperationalDataSeeder::class);

    expect(Pembayaran::count())->toBe(ProfilMahasiswa::count())
        ->and(JadwalPemeriksaan::count())->toBe(3)
        ->and(PendaftaranPemeriksaan::count())->toBeGreaterThan(0)
        ->and(PemeriksaanKesehatan::count())->toBe($examinationCount)
        ->and(SRQ20::count())->toBe($examinationCount)
        ->and(JawabanSRQ20::count())->toBe($examinationCount * 20)
        ->and(BuktiPemeriksaan::count())->toBeGreaterThan(0)
        ->and(VerifikasiPemeriksaan::count())->toBe(BuktiPemeriksaan::count())
        ->and(EvaluasiDokter::count())->toBe($examinationCount)
        ->and(Laporan::count())->toBe(4);

    Storage::disk('local')->delete('seeder/demo-bukti.txt');
});
