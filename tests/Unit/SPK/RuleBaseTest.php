<?php

use App\Services\SPK\RuleBase;

function ruleBaseByCombination(): array
{
    $rules = app(RuleBase::class)->all();
    $indexed = [];

    foreach ($rules as $rule) {
        $key = implode('|', [
            $rule['imt'],
            $rule['sistolik'],
            $rule['diastolik'],
            $rule['srq20'],
        ]);
        $indexed[$key] = $rule['konsekuen'];
    }

    return $indexed;
}

test('rule base contains exactly 81 rules with four valid fuzzy inputs', function () {
    $rules = app(RuleBase::class)->all();

    expect($rules)->toHaveCount(81);

    foreach ($rules as $rule) {
        expect($rule)->toHaveKeys([
            'imt',
            'sistolik',
            'diastolik',
            'srq20',
            'konsekuen',
        ])
            ->and($rule['imt'])->toBeIn(['rendah', 'normal', 'tinggi'])
            ->and($rule['sistolik'])->toBeIn(['normal', 'meningkat', 'tinggi'])
            ->and($rule['diastolik'])->toBeIn(['normal', 'meningkat', 'tinggi'])
            ->and($rule['srq20'])->toBeIn(['rendah', 'sedang', 'tinggi']);
    }
});

test('rule base has no duplicate input combinations and covers the complete cartesian set', function () {
    $rules = app(RuleBase::class)->all();
    $actual = array_map(
        fn (array $rule) => implode('|', [
            $rule['imt'],
            $rule['sistolik'],
            $rule['diastolik'],
            $rule['srq20'],
        ]),
        $rules,
    );

    $expected = [];
    foreach (['rendah', 'normal', 'tinggi'] as $imt) {
        foreach (['normal', 'meningkat', 'tinggi'] as $sistolik) {
            foreach (['normal', 'meningkat', 'tinggi'] as $diastolik) {
                foreach (['rendah', 'sedang', 'tinggi'] as $srq20) {
                    $expected[] = implode('|', [$imt, $sistolik, $diastolik, $srq20]);
                }
            }
        }
    }

    expect(array_unique($actual))->toHaveCount(81)
        ->and($actual)->toBe($expected);
});

test('rule base uses only the allowed output categories with the specified distribution', function () {
    $outputs = array_count_values(array_column(app(RuleBase::class)->all(), 'konsekuen'));
    ksort($outputs);

    $expected = [
        'perlu_perhatian' => 14,
        'normal' => 2,
        'perlu_evaluasi_lanjut' => 65,
    ];
    ksort($expected);

    expect($outputs)->toBe($expected);
});

test('every rule with at least one high input requires further evaluation', function () {
    foreach (app(RuleBase::class)->all() as $rule) {
        if (in_array('tinggi', [
            $rule['imt'],
            $rule['sistolik'],
            $rule['diastolik'],
            $rule['srq20'],
        ], true)) {
            expect($rule['konsekuen'])->toBe(
                'perlu_evaluasi_lanjut',
                'Unexpected consequence for '.implode(' / ', [
                    $rule['imt'],
                    $rule['sistolik'],
                    $rule['diastolik'],
                    $rule['srq20'],
                ]),
            );
        }
    }
});

test('non-high rules follow the approved consequence table', function () {
    $rules = ruleBaseByCombination();

    foreach ([
        'normal|normal|normal|rendah' => 'normal',
        'normal|meningkat|normal|rendah' => 'normal',
    ] as $combination => $consequence) {
        expect($rules[$combination])->toBe($consequence);
    }

    foreach ($rules as $combination => $consequence) {
        if (! str_contains($combination, 'tinggi')
            && ! in_array($combination, [
                'normal|normal|normal|rendah',
                'normal|meningkat|normal|rendah',
            ], true)) {
            expect($consequence)->toBe(
                'perlu_perhatian',
                "Unexpected consequence for {$combination}",
            );
        }
    }
});

test('boundary and increasing-input combinations have their specified consequences', function () {
    $rules = ruleBaseByCombination();

    $expected = [
        'rendah|normal|normal|rendah' => 'perlu_perhatian',
        'normal|normal|normal|rendah' => 'normal',
        'normal|meningkat|normal|rendah' => 'normal',
        'normal|normal|normal|sedang' => 'perlu_perhatian',
        'normal|meningkat|normal|sedang' => 'perlu_perhatian',
        'normal|normal|meningkat|rendah' => 'perlu_perhatian',
        'normal|meningkat|meningkat|sedang' => 'perlu_perhatian',
        'tinggi|normal|normal|rendah' => 'perlu_evaluasi_lanjut',
        'normal|tinggi|normal|rendah' => 'perlu_evaluasi_lanjut',
        'normal|tinggi|tinggi|rendah' => 'perlu_evaluasi_lanjut',
        'tinggi|tinggi|tinggi|tinggi' => 'perlu_evaluasi_lanjut',
    ];

    foreach ($expected as $combination => $consequence) {
        expect($rules[$combination])->toBe(
            $consequence,
            "Unexpected consequence for {$combination}",
        );
    }
});
