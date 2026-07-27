<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailJawabanSiswa extends Model
{
    protected $fillable = ['tugas_siswa_id', 'soal_id', 'jawaban_pg', 'jawaban_esai', 'skor_soal'];

    public function soal()
    {
        return $this->belongsTo(Soal::class);
    }
}
