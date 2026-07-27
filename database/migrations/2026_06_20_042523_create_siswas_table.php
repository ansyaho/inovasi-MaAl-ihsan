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
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('id_ppdb')->nullable();
            $table->string('nisn')->nullable();
            $table->string('nama');
            $table->string('foto')->nullable();
            $table->enum('jk', ['L', 'P']);
            $table->foreignId('kelas_id')->nullable()->constrained('kelas')->onDelete('set null');
            $table->integer('tahun');
            $table->enum('role', ['ppdb', 'pending', 'siswa', 'alumni'])->default('ppdb');

            // Kolom Tambahan Baru (Nullable agar fleksibel saat pendaftaran awal)
            $table->string('nama_ayah')->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->string('no_telepon')->nullable();
            $table->text('alamat')->nullable();

            // Akses Login Siswa
            $table->string('username')->unique();
            $table->string('password');
            $table->integer('skor')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
