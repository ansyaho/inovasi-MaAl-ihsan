<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetailAbsensiKelasTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('detail_absensi_kelas', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel induk 'absensi_kelas'
            $table->foreignId('absensi_kelas_id')->constrained('absensi_kelas')->onDelete('cascade');
            // Menghubungkan ke tabel 'siswas'
            $table->foreignId('siswa_id')->constrained('siswas')->onDelete('cascade');
            // Status kehadiran siswa
            $table->enum('status', ['Hadir', 'Sakit', 'Izin', 'Alfa'])->default('Hadir');
            // Keterangan opsional (misal: nama penyakit, alasan izin)
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('detail_absensi_kelas');
    }
}
