<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajarans';

    protected $fillable = [
        'tahun_pelajaran',
        'semester',
        'is_aktif',
    ];

    /**
     * Scope helper untuk mempermudah pemanggilan Tahun Ajaran Aktif
     * Contoh penggunaan: TahunAjaran::aktif()->first();
     */
    public function scopeAktif($query)
    {
        return $query->where('is_aktif', true);
    }

    /**
     * Relasi ke Anggota Kelas
     */
    public function anggotaKelas()
    {
        return $this->hasMany(AnggotaKelas::class, 'tahun_ajaran_id');
    }
}
