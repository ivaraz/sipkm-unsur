<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pemeriksaan_kesehatan', function (Blueprint $table) {
            $table->decimal('tinggi_badan', 5, 2)->nullable()->change();
            $table->decimal('berat_badan', 5, 2)->nullable()->change();
            $table->decimal('imt', 5, 2)->nullable()->change();
            $table->string('tekanan_darah', 20)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemeriksaan_kesehatan', function (Blueprint $table) {
            $table->decimal('tinggi_badan', 5, 2)->nullable(false)->change();
            $table->decimal('berat_badan', 5, 2)->nullable(false)->change();
            $table->decimal('imt', 5, 2)->nullable(false)->change();
            $table->string('tekanan_darah', 20)->nullable(false)->change();
        });
    }
};
