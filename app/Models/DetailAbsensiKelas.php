<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailAbsensiKelas extends Model
{
    protected $table = 'detail_absensi_kelas';
    protected $fillable = ['absensi_kelas_id', 'siswa_id', 'status', 'keterangan'];

    public function siswa()
    {
        // 'siswa_id' adalah nama foreign key di tabel detail_absensi_kelas Anda
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    // Relasi balik ke header absensi (opsional tapi baik untuk dimiliki)
    public function absensiKelas()
    {
        return $this->belongsTo(AbsensiKelas::class, 'absensi_kelas_id');
    }
}
