<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranSiswa extends Model
{
    use HasFactory;

    protected $fillable = ['pembayaran_id', 'siswa_id', 'nominal_dibayar', 'status'];

    public function pembayaran() {
        return $this->belongsTo(Pembayaran::class, 'pembayaran_id');
    }

    public function siswa() {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}