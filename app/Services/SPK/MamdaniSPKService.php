<?php

namespace App\Services\SPK;

use App\Models\HasilSPK;
use App\Models\PemeriksaanKesehatan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use OutOfRangeException;

class MamdaniSPKService
{
    private const METHOD_VERSION = 'Mamdani v1.0';

    public function __construct(
        private readonly MamdaniSPKCalculator $calculator,
    ) {}

    /**
     * @return array{status: 'available'|'pending'|'unsupported', message: string, hasil: ?HasilSPK}
     */
    public function recalculate(PemeriksaanKesehatan $examination): array
    {
        return DB::transaction(function () use ($examination): array {
            $lockedExamination = PemeriksaanKesehatan::query()
                ->whereKey($examination->getKey())
                ->lockForUpdate()
                ->firstOrFail();
            $lockedExamination->load('srq20');

            $missing = [];

            foreach ([
                'imt' => 'IMT',
                'tekanan_sistolik' => 'tekanan sistolik',
                'tekanan_diastolik' => 'tekanan diastolik',
            ] as $field => $label) {
                if ($lockedExamination->{$field} === null) {
                    $missing[] = $label;
                }
            }

            if ($lockedExamination->srq20 === null) {
                $missing[] = 'skor SRQ-20';
            }

            if ($missing !== []) {
                $lockedExamination->hasilSPK()->delete();

                return [
                    'status' => 'pending',
                    'message' => 'SPK menunggu data: '.implode(', ', $missing).'.',
                    'hasil' => null,
                ];
            }

            try {
                $result = $this->calculator->calculate([
                    'imt' => (float) $lockedExamination->imt,
                    'sistolik' => (float) $lockedExamination->tekanan_sistolik,
                    'diastolik' => (float) $lockedExamination->tekanan_diastolik,
                    'srq20' => (float) $lockedExamination->srq20->total_skor,
                ]);
            } catch (OutOfRangeException $exception) {
                $lockedExamination->hasilSPK()->delete();
                Log::warning('SPK calculation skipped because an input is outside its approved domain.', [
                    'id_pemeriksaan' => $lockedExamination->getKey(),
                    'reason' => $exception->getMessage(),
                ]);

                return [
                    'status' => 'unsupported',
                    'message' => 'SPK tidak dihitung: nilai input berada di luar domain parameter.',
                    'hasil' => null,
                ];
            }

            $hasil = HasilSPK::query()->updateOrCreate(
                ['id_pemeriksaan' => $lockedExamination->getKey()],
                [
                    ...$result,
                    'tanggal_analisis' => now()->toDateString(),
                    'versi_metode' => self::METHOD_VERSION,
                ],
            );

            return [
                'status' => 'available',
                'message' => 'Hasil SPK berhasil dihitung.',
                'hasil' => $hasil,
            ];
        });
    }
}
