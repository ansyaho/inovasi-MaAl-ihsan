<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiswaBerprestasi extends Model
{
    use HasFactory;

    protected $table = 'siswa_berprestasis';

    protected $fillable = [
        'nama',
        'kelas',
        'prestasi',
        'tingkat',
        'foto'
    ];
}