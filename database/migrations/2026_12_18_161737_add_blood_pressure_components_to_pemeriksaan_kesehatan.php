<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pemeriksaan_kesehatan', function (Blueprint $table) {
            $table->unsignedSmallInteger('tekanan_sistolik')->nullable()->after('tekanan_darah');
            $table->unsignedSmallInteger('tekanan_diastolik')->nullable()->after('tekanan_sistolik');
        });

        DB::table('pemeriksaan_kesehatan')
            ->select(['id_pemeriksaan', 'tekanan_darah'])
            ->orderBy('id_pemeriksaan')
            ->each(function (object $exam): void {
                if (! preg_match('/^\s*(\d{2,3})\s*\/\s*(\d{2,3})\s*$/', (string) $exam->tekanan_darah, $matches)) {
                    return;
                }

                DB::table('pemeriksaan_kesehatan')
                    ->where('id_pemeriksaan', $exam->id_pemeriksaan)
                    ->update([
                        'tekanan_sistolik' => (int) $matches[1],
                        'tekanan_diastolik' => (int) $matches[2],
                    ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemeriksaan_kesehatan', function (Blueprint $table) {
            $table->dropColumn([
                'tekanan_sistolik',
                'tekanan_diastolik',
            ]);
        });
    }
};
