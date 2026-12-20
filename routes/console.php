<?php

use App\Models\PemeriksaanKesehatan;
use App\Services\SPK\MamdaniSPKService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('spk:recalculate', function (MamdaniSPKService $spkService) {
    $totals = [
        'available' => 0,
        'pending' => 0,
        'unsupported' => 0,
    ];

    PemeriksaanKesehatan::query()
        ->chunkById(100, function ($examinations) use ($spkService, &$totals) {
            foreach ($examinations as $examination) {
                $result = $spkService->recalculate($examination);
                $totals[$result['status']]++;

                if ($result['status'] === 'unsupported') {
                    $this->warn("Pemeriksaan {$examination->getKey()}: {$result['message']}");
                }
            }
        }, 'id_pemeriksaan');

    $this->info(sprintf(
        'SPK selesai: %d hasil tersedia, %d menunggu data, %d di luar domain.',
        $totals['available'],
        $totals['pending'],
        $totals['unsupported'],
    ));
})->purpose('Hitung ulang hasil SPK untuk data pemeriksaan yang tersimpan');
