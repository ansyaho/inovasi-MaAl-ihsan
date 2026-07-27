<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            // 1. Menambahkan kolom mata_pelajaran_id setelah kelas_id
            $table->unsignedBigInteger('mata_pelajaran_id')->nullable()->after('kelas_id');

            // 2. Menghubungkan foreign key ke tabel mata_pelajarans
            $table->foreign('mata_pelajaran_id')->references('id')->on('mata_pelajarans')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('tugas', function (Blueprint $table) {
            // 1. Hapus foreign key constraint terlebih dahulu (Aturan Laravel: nama_tabel_nama_kolom_foreign)
            $table->dropForeign(['mata_pelajaran_id']);

            // 2. Baru hapus kolom mata_pelajaran_id (Sebelumnya salah tulis mapel_id)
            $table->dropColumn('mata_pelajaran_id');
        });
    }
};
