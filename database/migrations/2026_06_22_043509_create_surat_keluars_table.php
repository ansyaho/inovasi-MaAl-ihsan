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
        Schema::create('surat_keluars', function (Blueprint $table) {
            $table->id();
            $table->string('no_surat')->nullable(); // Nullable karena kalau status masih 'Draft', nomor belum keluar
            $table->string('tujuan_surat');        // Ditujukan kepada siapa
            $table->string('perihal');             // Perihal surat
            $table->date('tanggal_keluar');        // Tanggal surat dikirim
            $table->text('isi_surat')->nullable();  // Isi ringkas atau draf teks surat
            $table->enum('status', ['Draft', 'Disetujui'])->default('Draft'); // Status persetujuan Kepala Sekolah
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_keluars');
    }
};
