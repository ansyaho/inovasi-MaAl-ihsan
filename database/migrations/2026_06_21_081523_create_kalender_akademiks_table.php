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
        Schema::create('kalender_akademiks', function (Blueprint $table) {
            $table->id();
            $table->string('kegiatan'); // Nama Agenda/Kegiatan
            $table->date('tanggal_mulai'); // Tanggal Mulai Kegiatan
            $table->date('tanggal_selesai')->nullable(); // Tanggal Selesai (opsional)
            $table->text('keterangan')->nullable(); // Detail kegiatan (opsional)
            $table->string('warna_kategori')->default('bg-primary'); // Warna badge di dashboard (opsional)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kalender_akademiks');
    }
};
