<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Guru extends Authenticatable
{
    use Notifiable;
    protected $table = 'gurus'; // nama tabel di database
    protected $guarded = ['id'];

    public function mataPelajarans()
    {
        return $this->belongsToMany(\App\Models\MataPelajaran::class, 'guru_mapel', 'guru_id', 'mata_pelajaran_id');
    }
    public function mataPelajaran()
    {
        return $this->belongsTo(MataPelajaran::class, 'mata_pelajaran_id');
    }
    public function mataPelajarani()
    {
        return $this->belongsToMany(
            MataPelajaran::class,
            'guru_mapel',          // 🔄 Nama tabel pivot Anda
            'guru_id',             // Foreign key di tabel pivot yang merujuk ke model Guru
            'mata_pelajaran_id'    // Foreign key di tabel pivot yang merujuk ke model MataPelajaran
        );
    }
}
