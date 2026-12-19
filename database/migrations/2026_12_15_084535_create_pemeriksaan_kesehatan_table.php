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
        Schema::create('pemeriksaan_kesehatan', function (Blueprint $table) {
            $table->id('id_pemeriksaan');

            $table->foreignId('id_pendaftaran')->unique()
                ->constrained('pendaftaran_pemeriksaan', 'id_pendaftaran');

            $table->foreignId('id_user_petugas')->nullable()
                ->constrained('users', 'id_user');

            $table->date('tanggal_pemeriksaan');
            $table->decimal('tinggi_badan', 5, 2);
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('imt', 5, 2);
            $table->string('tekanan_darah', 20);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_kesehatan');
    }
};
