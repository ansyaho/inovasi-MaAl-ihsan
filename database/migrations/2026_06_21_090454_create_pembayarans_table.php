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
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pembayaran');
            $table->integer('nominal'); // Total tarif pembayaran
            $table->date('tanggal_mulai'); // Awal jatuh tempo
            $table->date('tanggal_selesai'); // Batas akhir pembayaran
            // Jika kelas_id NULL artinya berlaku untuk SEMUA SISWA
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
