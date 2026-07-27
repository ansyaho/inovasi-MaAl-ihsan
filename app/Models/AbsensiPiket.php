<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AbsensiPiket extends Model
{
    use HasFactory;

    // Tuliskan nama tabel jika tidak otomatis (opsional)
    protected $table = 'absensi_pikets';

    // WAJIB TAMBAHKAN INI: Mendaftarkan kolom agar diizinkan Mass Assignment
    protected $fillable = [
        'tanggal',
        'guru_id',
        'siswa_id',
        'status',
        'keterangan'
    ];

    // Tambahkan relasi ke model Siswa (untuk tabel rekap bagian bawah)
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    // Tambahkan relasi ke model Guru (untuk tabel rekap bagian bawah)
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
}
