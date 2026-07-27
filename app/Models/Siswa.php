<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Siswa extends Authenticatable
{
    use Notifiable;
    protected $table = 'siswas';
    protected $guarded = ['id'];

    public function ppdb()
    {
        return $this->belongsTo(Ppdb::class, 'id_ppdb');
    }
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function detailsAbsensi()
    {
        // Parameter kedua adalah 'siswa_id' sebagai Foreign Key di tabel detail_absensi_kelas
        return $this->hasMany(DetailAbsensiKelas::class, 'siswa_id');
    }

    public function anggotaKelas()
    {
        return $this->hasMany(AnggotaKelas::class, 'siswa_id');
    }

    /**
     * Relasi ke Tabel Kelas Utama
     */


}
