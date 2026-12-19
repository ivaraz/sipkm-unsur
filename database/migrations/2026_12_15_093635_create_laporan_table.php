
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan', function (Blueprint $table) {
            $table->id('id_laporan');

            $table->foreignId('id_user')
                ->constrained('users', 'id_user')
                ->cascadeOnDelete();

            $table->enum('jenis_laporan', [
                'keseluruhan',
                'periode_pmb',
                'fakultas',
                'program_studi',
            ]);

            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->date('tanggal_dibuat');

            $table->string('file_laporan', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
