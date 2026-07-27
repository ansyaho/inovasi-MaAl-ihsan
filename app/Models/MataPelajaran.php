<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MataPelajaran extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    public function guru()
    {
        return $this->belongsToMany(Guru::class, 'guru_mapel', 'mata_pelajaran_id', 'guru_id');
    }
    public function mataPelajarans()
    {
        return $this->belongsToMany(MataPelajaran::class, 'guru_mapel', 'guru_id', 'mata_pelajaran_id');
    }
    public function kelas()
    {
        return $this->belongsToMany(Kelas::class, 'kelas_mata_pelajaran', 'mata_pelajaran_id', 'kelas_id');
    }
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'mata_pelajaran_id');
    }
}
