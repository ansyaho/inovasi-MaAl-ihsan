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
    Schema::table('jadwals', function (Blueprint $table) {
        // Tambahkan kolom tahun_ajaran_id (Foreign Key ke tabel tahun_ajarans)
        $table->foreignId('tahun_ajaran_id')
              ->nullable()
              ->after('id')
              ->constrained('tahun_ajarans') // sesuaikan nama tabel tahun ajaran Anda
              ->onDelete('cascade');
    });
}

public function down(): void
{
    Schema::table('jadwals', function (Blueprint $table) {
        $table->dropForeign(['tahun_ajaran_id']);
        $table->dropColumn('tahun_ajaran_id');
    });
}
};
