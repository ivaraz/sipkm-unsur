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
        Schema::create('srq20', function (Blueprint $table) {
            $table->id('id_srq');

            $table->foreignId('id_pemeriksaan')->unique()
                ->constrained('pemeriksaan_kesehatan', 'id_pemeriksaan');

            $table->date('tanggal_pengisian');
            $table->unsignedTinyInteger('total_skor');

            $table->enum('status_screening', [
                'terindikasi',
                'tidak_terindikasi'
            ]);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('srq20');
    }
};
