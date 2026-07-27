<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('soals', function (Blueprint $blueprint) {
            // Mengubah tipe data kolom kunci_jawaban menjadi TEXT
            $blueprint->text('kunci_jawaban')->change();
        });
    }

    public function down(): void
    {
        Schema::table('soals', function (Blueprint $blueprint) {
            // Kembalikan ke varchar jika di-rollback (opsional)
            $blueprint->string('kunci_jawaban', 255)->change();
        });
    }
};
