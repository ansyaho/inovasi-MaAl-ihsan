<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ppdb extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

     public function siswabaru()
    {
        return $this->hasMany(Siswa::class, 'id_ppdb');
    }
    public function siswas()
    {
        // Tambahkan parameter 'id_ppdb' sebagai foreign key yang benar
        return $this->hasMany(Siswa::class, 'id_ppdb', 'id');
    }
}