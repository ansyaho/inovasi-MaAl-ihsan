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
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->string('hari'); // Senin, Selasa, dst.
            $table->integer('jam_ke'); // Jam ke-1, Jam ke-2, dst.
            $table->time('waktu_mulai'); // Contoh: 07:00
            $table->time('waktu_selesai'); // Contoh: 07:45
            
            // Relasi ke tabel Kelas
            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->onDelete('cascade');
                  
            // Relasi ke tabel Guru (nullable di depan)
            $table->foreignId('guru_id')
                  ->nullable()
                  ->constrained('gurus')
                  ->onDelete('cascade');
                  
            // Relasi ke tabel Mapel (nullable di depan)
            $table->foreignId('mata_pelajaran_id')
                  ->nullable()
                  ->constrained('mata_pelajarans')
                  ->onDelete('cascade');
                  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
