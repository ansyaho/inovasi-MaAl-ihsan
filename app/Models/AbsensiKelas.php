<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiKelas extends Model
{
    protected $table = 'absensi_kelas';
    protected $fillable = ['tanggal', 'jadwal_id', 'guru_id', 'kelas_id', 'mata_pelajaran_id', 'pertemuan_ke', 'materi_pembelajaran'];

    public function guru() {
    return $this->belongsTo(Guru::class, 'guru_id');
}

    public function mapel() {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function kelas() {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function details() {
        return $this->hasMany(DetailAbsensiKelas::class, 'absensi_kelas_id');
    }
}
