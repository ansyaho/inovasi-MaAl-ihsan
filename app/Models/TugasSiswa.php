<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TugasSiswa extends Model
{
    protected $fillable = ['tugas_id', 'siswa_id', 'nilai_pg', 'nilai_esai', 'nilai_total', 'status', 'dikirim_pada'];

    public function detailJawaban()
    {
        return $this->hasMany(DetailJawabanSiswa::class);
    }


    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /**
     * Relasi ke model Tugas
     */
    public function tugas()
    {
        return $this->belongsTo(Tugas::class, 'tugas_id');
    }
}
