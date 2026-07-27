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
        Schema::create('tugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade');
            $table->foreignId('guru_id')->constrained('gurus')->onDelete('cascade');
            $table->string('judul');
            $table->enum('jenis', ['Tugas', 'Ulangan', 'Ujian']);
            $table->integer('jumlah_pg')->default(0);   // Jumlah soal PG
            $table->integer('jumlah_esai')->default(0); // Jumlah soal Esai
            $table->dateTime('tenggat_waktu');
            $table->boolean('is_published')->default(false); // Status draf/siap dikerjakan siswa
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tugas');
    }
};
