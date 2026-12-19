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
        Schema::create('program_studi', function (Blueprint $table) {
            $table->id('id_prodi');

            $table->foreignId('id_fakultas')
                ->constrained('fakultas', 'id_fakultas')
                ->cascadeOnDelete();

            $table->foreignId('id_user')->unique()
                ->constrained('users', 'id_user')
                ->cascadeOnDelete();

            $table->string('nama_prodi', 100);
            $table->string('jenjang', 10);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_studi');
    }
};
