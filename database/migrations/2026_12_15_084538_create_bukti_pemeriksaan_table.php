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
        Schema::create('bukti_pemeriksaan', function (Blueprint $table) {
            $table->id('id_bukti');

            $table->foreignId('id_pemeriksaan')
                ->constrained('pemeriksaan_kesehatan', 'id_pemeriksaan');

            $table->string('nama_file', 100);
            $table->string('file_path', 255);
            $table->date('tanggal_upload');
            $table->string('keterangan', 255)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukti_pemeriksaan');
    }
};
