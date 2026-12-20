<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hasil_spk', function (Blueprint $table) {
            $table->decimal('nilai_defuzzifikasi', 18, 12)->change();
        });
    }

    public function down(): void
    {
        Schema::table('hasil_spk', function (Blueprint $table) {
            $table->decimal('nilai_defuzzifikasi', 8, 3)->change();
        });
    }
};
