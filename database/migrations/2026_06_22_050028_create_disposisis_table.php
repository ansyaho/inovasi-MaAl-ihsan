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
        Schema::create('disposisis', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel surat_masuks
            $table->foreignId('surat_masuk_id')->constrained('surat_masuks')->onDelete('cascade');
            
            // Menghubungkan ke tabel gurus (Guru yang menerima perintah disposisi)
            // ⚠️ Catatan: Pastikan nama tabel guru Anda di database adalah 'gurus'. Jika berbeda, sesuaikan di bawah ini.
            $table->foreignId('guru_id')->constrained('gurus')->onDelete('cascade');
            
            $table->text('catatan_instruksi'); // Arahan dari Kepala Sekolah (cth: "Tolong hadiri rapat ini")
            $table->enum('sifat_disposisi', ['Biasa', 'Penting', 'Segera'])->default('Biasa');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposisis');
    }
};
