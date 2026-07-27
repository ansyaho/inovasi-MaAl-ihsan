<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kelas', 'guru_id'];

    // Relasi: Satu kelas memiliki satu Wali Kelas (Guru)
    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'guru_id'); // Sesuaikan nama model Gurumu
    }

    public function siswas()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
    }
    public function mataPelajarans()
    {
        return $this->belongsToMany(MataPelajaran::class, 'kelas_mata_pelajaran', 'kelas_id', 'mata_pelajaran_id');
    }
    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'kelas_id');
        // Pastikan 'kelas_id' adalah nama kolom foreign key di tabel siswa Anda
    }

    /**
     * Relasi ke model Tugas (Opsional, tapi bagus untuk kelengkapan)
     */
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'kelas_id');
    }


}
