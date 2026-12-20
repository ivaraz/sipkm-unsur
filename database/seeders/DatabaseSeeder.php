<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            FakultasSeeder::class,
            ProgramStudiSeeder::class,
            MasterDataSeeder::class,
            MahasiswaSeeder::class,
            SampleAccountsSeeder::class,
            OperationalDataSeeder::class,
        ]);
    }
}
