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
        Schema::create('surat_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('no_surat');          // Nomor surat dari instansi asal
            $table->string('asal_instansi');     // Nama instansi pengirim
            $table->string('perihal');          // Perihal surat
            $table->date('tanggal_surat');       // Tanggal yang tertera di surat asli
            $table->date('tanggal_diterima');    // Tanggal saat TU menginput surat
            $table->string('file_surat')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_masuks');
    }
};
