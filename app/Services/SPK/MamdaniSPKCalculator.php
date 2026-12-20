<?php

namespace App\Services\SPK;

use DomainException;
use InvalidArgumentException;
use OutOfRangeException;

class MamdaniSPKCalculator
{
    /**
     * @var array<string, array{
     *     domain: array{0: float, 1: float},
     *     sets: array<string, array{0: 'triangle'|'trapezoid', 1: list<float>}>
     * }>
     */
    private const INPUTS = [
        'imt' => [
            'domain' => [14.0, 35.0],
            'sets' => [
                'rendah' => ['trapezoid', [14.0, 14.0, 17.0, 18.5]],
                'normal' => ['trapezoid', [17.5, 18.5, 23.0, 25.0]],
                'tinggi' => ['trapezoid', [23.0, 25.0, 35.0, 35.0]],
            ],
        ],
        'sistolik' => [
            'domain' => [80.0, 180.0],
            'sets' => [
                'normal' => ['trapezoid', [80.0, 80.0, 115.0, 125.0]],
                'meningkat' => ['triangle', [118.0, 130.0, 142.0]],
                'tinggi' => ['trapezoid', [135.0, 145.0, 180.0, 180.0]],
            ],
        ],
        'diastolik' => [
            'domain' => [50.0, 120.0],
            'sets' => [
                'normal' => ['trapezoid', [50.0, 50.0, 75.0, 82.0]],
                'meningkat' => ['triangle', [78.0, 85.0, 92.0]],
                'tinggi' => ['trapezoid', [88.0, 95.0, 120.0, 120.0]],
            ],
        ],
        'srq20' => [
            'domain' => [0.0, 20.0],
            'sets' => [
                'rendah' => ['trapezoid', [0.0, 0.0, 4.0, 6.0]],
                'sedang' => ['triangle', [4.0, 7.0, 10.0]],
                'tinggi' => ['trapezoid', [8.0, 11.0, 20.0, 20.0]],
            ],
        ],
    ];

    /**
     * @var array<string, array{0: 'triangle'|'trapezoid', 1: list<float>}>
     */
    private const OUTPUTS = [
        'normal' => ['trapezoid', [0.0, 0.0, 25.0, 45.0]],
        'perlu_perhatian' => ['triangle', [35.0, 55.0, 75.0]],
        'perlu_evaluasi_lanjut' => ['trapezoid', [65.0, 80.0, 100.0, 100.0]],
    ];

    /**
     * @param array{imt: float, sistolik: float, diastolik: float, srq20: float} $inputs
     * @return array{nilai_defuzzifikasi: float, kategori_kondisi: string}
     */
    public function calculate(array $inputs): array
    {
        $memberships = [];

        foreach (['imt', 'sistolik', 'diastolik', 'srq20'] as $variable) {
            $memberships[$variable] = $this->fuzzify($variable, $inputs[$variable]);
        }

        $activation = array_fill_keys(array_keys(self::OUTPUTS), 0.0);

        foreach ((new RuleBase)->all() as $rule) {
            $strength = min(
                $memberships['imt'][$rule['imt']],
                $memberships['sistolik'][$rule['sistolik']],
                $memberships['diastolik'][$rule['diastolik']],
                $memberships['srq20'][$rule['srq20']],
            );

            $activation[$rule['konsekuen']] = max(
                $activation[$rule['konsekuen']],
                $strength,
            );
        }

        $weightedTotal = 0.0;
        $membershipTotal = 0.0;

        for ($z = 0; $z <= 100; $z++) {
            $aggregated = 0.0;

            foreach (self::OUTPUTS as $category => $set) {
                $clipped = min(
                    $activation[$category],
                    $this->membership((float) $z, $set),
                );
                $aggregated = max($aggregated, $clipped);
            }

            $weightedTotal += $z * $aggregated;
            $membershipTotal += $aggregated;
        }

        if ($membershipTotal <= 0.0) {
            throw new DomainException('Mamdani output has no membership; defuzzification is undefined.');
        }

        $centroid = $weightedTotal / $membershipTotal;

        return [
            'nilai_defuzzifikasi' => $centroid,
            'kategori_kondisi' => match (true) {
                $centroid <= 40.0 => 'normal',
                $centroid <= 70.0 => 'perlu_perhatian',
                default => 'perlu_evaluasi_lanjut',
            },
        ];
    }

    /**
     * @return array<string, float>
     */
    public function fuzzify(string $variable, float $value): array
    {
        $definition = self::INPUTS[$variable] ?? throw new InvalidArgumentException(
            "Unknown fuzzy input: {$variable}",
        );
        [$minimum, $maximum] = $definition['domain'];

        if (! is_finite($value) || $value < $minimum || $value > $maximum) {
            throw new OutOfRangeException(sprintf(
                '%s must be between %s and %s.',
                $variable,
                $minimum,
                $maximum,
            ));
        }

        $memberships = [];

        foreach ($definition['sets'] as $label => $set) {
            $memberships[$label] = $this->membership($value, $set);
        }

        return $memberships;
    }

    /**
     * @param array{0: 'triangle'|'trapezoid', 1: list<float>} $set
     */
    private function membership(float $value, array $set): float
    {
        [$shape, $parameters] = $set;

        if ($shape === 'triangle') {
            [$left, $peak, $right] = $parameters;

            if ($value <= $left || $value >= $right) {
                return 0.0;
            }

            if ($value === $peak) {
                return 1.0;
            }

            return $value < $peak
                ? ($value - $left) / ($peak - $left)
                : ($right - $value) / ($right - $peak);
        }

        [$left, $leftShoulder, $rightShoulder, $right] = $parameters;

        if ($left === $leftShoulder && $value <= $leftShoulder) {
            return 1.0;
        }

        if ($rightShoulder === $right && $value >= $rightShoulder) {
            return 1.0;
        }

        if ($value < $left || $value > $right) {
            return 0.0;
        }

        if ($value >= $leftShoulder && $value <= $rightShoulder) {
            return 1.0;
        }

        return $value < $leftShoulder
            ? ($value - $left) / ($leftShoulder - $left)
            : ($right - $value) / ($right - $rightShoulder);
    }
}
