<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnggotaKelas extends Model
{
    use HasFactory;

    protected $table = 'anggota_kelas';

    // 🚀 OPSI 1 (Sangat Direkomendasikan): Buka semua kolom agar fleksibel
    protected $guarded = ['id'];

    /*
    // OPSI 2: Atau Daftarkan Kolom Secara Spesifik
    protected $fillable = [
        'tahun_ajaran_id',
        'kelas_id',
        'siswa_id',
        'status',
    ];
    */

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}
