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
        Schema::create('verifikasi_pemeriksaan', function (Blueprint $table) {
            $table->id('id_verifikasi');

            $table->foreignId('id_pemeriksaan')
                ->constrained('pemeriksaan_kesehatan', 'id_pemeriksaan');

            $table->foreignId('id_user')
                ->constrained('users', 'id_user');

            $table->dateTime('tanggal_verifikasi');

            $table->enum('status_verifikasi', [
                'diterima',
                'ditolak'
            ]);

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('verifikasi_pemeriksaan');
    }
};
