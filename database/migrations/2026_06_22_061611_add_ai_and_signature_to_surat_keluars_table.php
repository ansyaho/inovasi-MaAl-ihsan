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
        Schema::table('surat_keluars', function (Blueprint $table) {
            // 1. Menambahkan kolom baru untuk kode klasifikasi
            $table->string('kode_klasifikasi')->nullable()->after('no_surat');
            
            // 2. Menambahkan kolom baru untuk menampung poin-poin dari operator
            $table->text('poin_penting')->nullable()->after('perihal'); 
            
            // 3. Menambahkan kolom baru berukuran besar untuk menampung teks HTML dari AI
            $table->longText('isi_surat_html')->nullable()->after('poin_penting');
        });
    }

    public function down(): void
    {
        Schema::table('surat_keluars', function (Blueprint $table) {
            // Menghapus kembali kolom jika migrasi di-rollback
            $table->dropColumn(['kode_klasifikasi', 'poin_penting', 'isi_surat_html']);
        });
    }
};
