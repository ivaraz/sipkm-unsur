<?php

use App\Services\SPK\MamdaniSPKCalculator;

test('fuzzifier matches the reference memberships and handles shoulder boundaries', function () {
    $calculator = new MamdaniSPKCalculator;

    expect($calculator->fuzzify('imt', 14.0))->toBe([
        'rendah' => 1.0,
        'normal' => 0.0,
        'tinggi' => 0.0,
    ])->and($calculator->fuzzify('imt', 23.5))->toEqual([
        'rendah' => 0.0,
        'normal' => 0.75,
        'tinggi' => 0.25,
    ])->and($calculator->fuzzify('sistolik', 122.0))->toEqual([
        'normal' => 0.3,
        'meningkat' => 1 / 3,
        'tinggi' => 0.0,
    ])->and($calculator->fuzzify('diastolik', 80.0))->toEqual([
        'normal' => 2 / 7,
        'meningkat' => 2 / 7,
        'tinggi' => 0.0,
    ])->and($calculator->fuzzify('srq20', 20.0))->toBe([
        'rendah' => 0.0,
        'sedang' => 0.0,
        'tinggi' => 1.0,
    ])->and($calculator->fuzzify('srq20', 5.0))->toEqual([
        'rendah' => 0.5,
        'sedang' => 1 / 3,
        'tinggi' => 0.0,
    ]);
});

test('calculator rejects inputs outside the approved numeric domains', function () {
    expect(fn () => (new MamdaniSPKCalculator)->fuzzify('imt', 13.99))
        ->toThrow(OutOfRangeException::class);
});

test('calculator returns a centroid and the corresponding crisp category', function () {
    $result = (new MamdaniSPKCalculator)->calculate([
        'imt' => 23.5,
        'sistolik' => 122.0,
        'diastolik' => 80.0,
        'srq20' => 5.0,
    ]);

    expect(round($result['nilai_defuzzifikasi'], 6))->toBe(48.614691)
        ->and($result['nilai_defuzzifikasi'])->toBeGreaterThan(0.0)
        ->and($result['nilai_defuzzifikasi'])->toBeLessThanOrEqual(100.0)
        ->and($result['kategori_kondisi'])->toBe('perlu_perhatian');
});
