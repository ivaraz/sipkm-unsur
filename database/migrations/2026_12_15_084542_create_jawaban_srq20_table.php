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
        Schema::create('jawaban_srq20', function (Blueprint $table) {
            $table->id('id_jawaban');

            $table->foreignId('id_srq')
                ->constrained('srq20', 'id_srq');

            $table->unsignedTinyInteger('no_pertanyaan');
            $table->enum('jawaban', ['ya', 'tidak']);
            $table->unsignedTinyInteger('skor');

            $table->unique(['id_srq', 'no_pertanyaan']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jawaban_srq20');
    }
};
