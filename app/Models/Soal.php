<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Soal extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'pilihan' => 'json', // Mengubah string JSON di DB menjadi array secara otomatis
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }
}
