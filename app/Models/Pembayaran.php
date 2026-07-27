<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    // Tetapkan fillable (kelas_id bawaan migration tetap di sana tidak apa-apa jika nullable)
    protected $fillable = ['nama_pembayaran', 'nominal', 'tanggal_mulai', 'tanggal_selesai', 'kelas_id'];

    /**
     * PERBAIKAN: Relasi Many-to-Many ke tabel pivot pembayaran_kelas
     */
    public function kelas() {
        // Tambahkan nama tabel pivot 'pembayaran_kelas' sebagai argumen kedua
        return $this->belongsToMany(Kelas::class, 'pembayaran_kelas', 'pembayaran_id', 'kelas_id');
    }

    public function pembayaranSiswa() {
        return $this->hasMany(PembayaranSiswa::class, 'pembayaran_id');
    }
}