<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    use HasFactory;

    protected $fillable = [
        'hari', 'jam_ke', 'waktu_mulai', 'waktu_selesai',
        'kelas_id', 'guru_id', 'mata_pelajaran_id'
    ];

    // Relasi balik ke Kelas
    public function kelas() {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi balik ke Guru
    public function guru()
    {
        // Parameter ke-2: Kolom guru di tabel JADWALS (misal: 'guru_id' atau 'id_guru')
        // Parameter ke-3: Kolom ID di tabel GURUS (misal: 'id' atau 'id_guru' atau 'ID')
        return $this->belongsTo(Guru::class, 'guru_id', 'id');
    }

    // Relasi balik ke Mata Pelajaran
    public function mataPelajaran() {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }
    public function mapel()
    {
        // Pastikan 'mata_pelajaran_id' sesuai dengan nama kolom foreign key di tabel jadwal Anda
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }

    public function absensiKelas()
    {
        // 'jadwal_id' adalah foreign key yang ada di tabel absensi_kelas
        return $this->hasMany(AbsensiKelas::class, 'jadwal_id');
    }

}
