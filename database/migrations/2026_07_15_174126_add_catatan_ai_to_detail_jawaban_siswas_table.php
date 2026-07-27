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
        Schema::table('detail_jawaban_siswas', function (Blueprint $table) {
            // Menambahkan kolom catatan_ai bertipe text yang boleh kosong (nullable)
            $table->text('catatan_ai')->nullable()->after('skor_soal');
        });
    }

    public function down(): void
    {
        Schema::table('detail_jawaban_siswas', function (Blueprint $table) {
            $table->dropColumn('catatan_ai');
        });
    }
};
