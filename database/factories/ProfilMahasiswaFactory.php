<?php

namespace Database\Factories;

use App\Models\PeriodePMB;
use App\Models\ProfilMahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use RuntimeException;

/**
 * @extends Factory<ProfilMahasiswa>
 */
class ProfilMahasiswaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id_user' => User::factory(),
            'id_prodi' => ProgramStudi::query()->inRandomOrder()->value('id_prodi')
                ?? throw new RuntimeException('Seed program studi before creating student profiles.'),
            'id_periode' => PeriodePMB::query()->inRandomOrder()->value('id_periode')
                ?? throw new RuntimeException('Seed an admission period before creating student profiles.'),
            'nomor_register' => 'REG'.fake()->unique()->numerify('##########'),
            'nomor_ktp' => fake()->unique()->numerify('################'),
            'nisn' => fake()->unique()->numerify('##########'),
            'jenis_kelamin' => fake()->randomElement(['laki-laki', 'perempuan']),
            'tempat_lahir' => fake()->city(),
            'tanggal_lahir' => fake()->dateTimeBetween('-25 years', '-18 years')->format('Y-m-d'),
            'alamat' => fake()->address(),
            'nomor_telepon' => fake()->numerify('08##########'),
        ];
    }
}
