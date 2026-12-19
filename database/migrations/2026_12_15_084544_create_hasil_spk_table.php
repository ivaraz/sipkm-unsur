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
        Schema::create('hasil_spk', function (Blueprint $table) {
            $table->id('id_hasil_spk');

            $table->foreignId('id_pemeriksaan')->unique()
                ->constrained('pemeriksaan_kesehatan', 'id_pemeriksaan');

            $table->decimal('nilai_defuzzifikasi', 8, 3);

            // Kategori mengikuti aturan Fuzzy Mamdani
            $table->string('kategori_kondisi', 50);

            $table->date('tanggal_analisis');
            $table->string('versi_metode', 20);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hasil_spk');
    }
};
