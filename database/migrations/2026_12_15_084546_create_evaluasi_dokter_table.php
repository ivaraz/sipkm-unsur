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
        Schema::create('evaluasi_dokter', function (Blueprint $table) {
            $table->id('id_evaluasi');

            $table->foreignId('id_pemeriksaan')->unique()
                ->constrained('pemeriksaan_kesehatan', 'id_pemeriksaan');

            $table->foreignId('id_user_dokter')
                ->constrained('users', 'id_user');

            $table->date('tanggal_evaluasi');
            $table->string('kesimpulan', 100);
            $table->text('catatan')->nullable();
            $table->text('rekomendasi_tindak_lanjut')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluasi_dokter');
    }
};
