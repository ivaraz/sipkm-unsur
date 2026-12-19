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
        Schema::create('profil_mahasiswa', function (Blueprint $table) {
            $table->id('id_profil_mhs');

            $table->foreignId('id_user')->unique()
                ->constrained('users', 'id_user')
                ->cascadeOnDelete();

            $table->foreignId('id_prodi')
                ->constrained('program_studi', 'id_prodi');

            $table->foreignId('id_periode')
                ->constrained('periode_pmb', 'id_periode');

            $table->string('nomor_register', 30)->unique();
            $table->string('nomor_ktp', 30)->unique();
            $table->string('nisn', 20)->nullable()->unique();

            $table->enum('jenis_kelamin', [
                'laki-laki',
                'perempuan'
            ]);

            $table->string('tempat_lahir', 100);
            $table->date('tanggal_lahir');
            $table->string('alamat', 255);
            $table->string('nomor_telepon', 20);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_mahasiswa');
    }
};
