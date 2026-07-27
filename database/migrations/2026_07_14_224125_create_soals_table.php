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
        Schema::create('soals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            $table->text('teks_soal');
            // Untuk Pilihan Ganda (kosongkan jika Esai)
            $table->json('pilihan')->nullable(); // Simpan ['A' => '...', 'B' => '...']
            $table->string('kunci_jawaban')->nullable(); // A/B/C/D atau kata kunci untuk Esai
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('soals');
    }
};
