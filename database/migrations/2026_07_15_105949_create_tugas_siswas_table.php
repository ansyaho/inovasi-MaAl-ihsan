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
        Schema::create('tugas_siswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tugas_id')->constrained('tugas')->onDelete('cascade');
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade'); // Asumsi siswa ada di tabel users
            $table->integer('nilai_pg')->nullable();
            $table->integer('nilai_esai')->nullable();
            $table->integer('nilai_total')->nullable();
            $table->enum('status', ['dikerjakan', 'diperiksa', 'selesai'])->default('dikerjakan');
            $table->timestamp('dikirim_pada')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas_siswas');
    }
};
