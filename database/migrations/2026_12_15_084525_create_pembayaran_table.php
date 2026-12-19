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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->foreignId('id_profil_mhs')->unique()
                ->constrained('profil_mahasiswa', 'id_profil_mhs');

            $table->foreignId('id_user_admin')->nullable()
                ->constrained('users', 'id_user');

            $table->decimal('jumlah_pembayaran', 12, 2);
            $table->date('tanggal_pembayaran')->nullable();

            $table->string('metode_pembayaran', 50);

            $table->enum('status_pembayaran', [
                'menunggu',
                'tervalidasi',
                'ditolak'
            ])->default('menunggu');

            $table->string('bukti_pembayaran', 255);
            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
