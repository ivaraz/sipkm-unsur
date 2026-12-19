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
        Schema::create('pendaftaran_pemeriksaan', function (Blueprint $table) {
            $table->id('id_pendaftaran');

            $table->foreignId('id_profil_mhs')->unique()
                ->constrained('profil_mahasiswa', 'id_profil_mhs');

            $table->foreignId('id_jadwal')->nullable()
                ->constrained('jadwal_pemeriksaan', 'id_jadwal');

            $table->enum('metode_pemeriksaan', [
                'klinik_unsur',
                'klinik_luar'
            ]);

            $table->date('tanggal_pendaftaran');

            $table->enum('status_pendaftaran', [
                'menunggu',
                'terjadwal',
                'selesai',
                'dibatalkan'
            ])->default('menunggu');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_pemeriksaan');
    }
};
