<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\MataPelajaran;
use App\Models\Guru;
use App\Models\Kelas;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Data User Admin
        DB::table('users')->insert([
            'name' => 'Administrator Sekolah',
            'email' => 'admin@maalihsanjbg.sch.id',
            'password' => Hash::make('password123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Data Kelas
        $kelas = [
            ['nama_kelas' => 'X-1'], ['nama_kelas' => 'X-2'],
            ['nama_kelas' => 'XI-IPA'], ['nama_kelas' => 'XI-IPS'],
            ['nama_kelas' => 'XII-IPA'], ['nama_kelas' => 'XII-IPS']
        ];
        foreach ($kelas as $k) { Kelas::create($k); }
    }
}
