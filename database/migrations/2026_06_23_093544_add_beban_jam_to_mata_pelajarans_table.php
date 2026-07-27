<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint; // Pastikan Blueprint ini dipanggil
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ubah 'Schema $table' menjadi 'Blueprint $table'
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->integer('beban_jam')->default(2)->after('nama_mapel');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Ubah 'Schema $table' menjadi 'Blueprint $table'
        Schema::table('mata_pelajarans', function (Blueprint $table) {
            $table->dropColumn('beban_jam');
        });
    }
};