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
        Schema::create('jadwal_pemeriksaan', function (Blueprint $table) {
            $table->id('id_jadwal');

            $table->foreignId('id_user_admin')
                ->constrained('users', 'id_user');

            $table->foreignId('id_periode')
                ->constrained('periode_pmb', 'id_periode');

            $table->date('tanggal_pemeriksaan');
            $table->time('jam');
            $table->string('lokasi', 100);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_pemeriksaan');
    }
};
