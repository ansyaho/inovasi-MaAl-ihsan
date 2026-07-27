<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $guarded = ['id'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi ke model Guru
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    /**
     * Relasi ke model Soal
     */
    public function soal()
    {
        return $this->hasMany(Soal::class, 'tugas_id');
    }

    /**
     * Relasi ke model JawabanSiswa
     * Ini yang dicari oleh Tugas::with('jawabanSiswa')
     */
    public function jawabanSiswa()
    {
        return $this->hasMany(JawabanSiswa::class, 'tugas_id');
    }
    public function tugasSiswa()
    {
        // Satu tugas bisa dikerjakan oleh banyak siswa (One-to-Many)
        return $this->hasMany(TugasSiswa::class, 'tugas_id');
    }

    /**
     * Relasi ke butir-butir soal (Jika belum ada, sekalian pastikan ini ada)
     */
    public function mataPelajaran()
{
    // Menggunakan nama model MataPelajaran dan target foreign key mata_pelajaran_id
    return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
}
    /**
     * Relasi ke data Kelas (Jika belum ada)
     */

}
