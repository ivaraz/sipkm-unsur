<?php

namespace App\Services\SPK;

class RuleBase
{
    /**
     * @return list<array{
     *     imt: string,
     *     sistolik: string,
     *     diastolik: string,
     *     srq20: string,
     *     konsekuen: string
     * }>
     */
    public function all(): array
    {
        $rules = [];
        $normalCombinations = [
            'normal|normal|normal|rendah',
            'normal|meningkat|normal|rendah',
        ];

        foreach (['rendah', 'normal', 'tinggi'] as $imt) {
            foreach (['normal', 'meningkat', 'tinggi'] as $sistolik) {
                foreach (['normal', 'meningkat', 'tinggi'] as $diastolik) {
                    foreach (['rendah', 'sedang', 'tinggi'] as $srq20) {
                        $hasHighInput = in_array('tinggi', [
                            $imt,
                            $sistolik,
                            $diastolik,
                            $srq20,
                        ], true);
                        $combination = implode('|', [
                            $imt,
                            $sistolik,
                            $diastolik,
                            $srq20,
                        ]);

                        $rules[] = [
                            'imt' => $imt,
                            'sistolik' => $sistolik,
                            'diastolik' => $diastolik,
                            'srq20' => $srq20,
                            'konsekuen' => $hasHighInput
                                ? 'perlu_evaluasi_lanjut'
                                : (in_array($combination, $normalCombinations, true)
                                    ? 'normal'
                                    : 'perlu_perhatian'),
                        ];
                    }
                }
            }
        }

        return $rules;
    }
}
