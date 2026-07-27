<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi_pikets', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal'); // Tanggal pelaksanaan piket
            $table->foreignId('guru_id')->constrained('gurus')->onDelete('cascade'); // Guru yang piket/mengabsen
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade'); // Siswa yang diabsen
            $table->enum('status', ['Hadir', 'Sakit', 'Izin', 'Alfa']); // Status kehadiran siswa
            $table->text('keterangan')->nullable(); // Alasan jika sakit/izin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_pikets');
    }
};
