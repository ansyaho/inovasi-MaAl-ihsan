<?php

namespace App\Imports;

use App\Models\Guru;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GuruImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Ambil data mentah dari excel
        $rawKode = isset($row['kode_guru']) ? trim($row['kode_guru']) : '';
        $rawNama = isset($row['nama']) ? trim($row['nama']) : '';

        // 🌟 LOGIKA ANTI-TERBALIK (SMART SWAP)
        if (!empty($rawKode) && (str_contains($rawKode, ' ') || (!preg_match('/[0-9]/', $rawKode) && preg_match('/[0-9]/', $rawNama)))) {
            $nama = $rawKode;
            $kodeExcel = $rawNama;
        } else {
            $nama = $rawNama;
            $kodeExcel = $rawKode;
        }

        // Abaikan jika baris nama tetap kosong setelah dicek
        if (empty($nama)) {
            return null;
        }

        // 1. OTOMATISASI KODE GURU
        $kodeGuru = !empty($kodeExcel) ? $kodeExcel : 'GR-' . strtoupper(Str::random(5));

        // 2. 🟢 PRIORITAS USERNAME DARI EXCEL
        // Cek apakah kolom 'username' ada di Excel dan tidak kosong
        if (isset($row['username']) && !empty(trim($row['username']))) {
            // Jika ada di Excel, bersihkan spasi dan ubah ke huruf kecil
            $baseUsername = strtolower(trim($row['username']));
        } else {
            // Jika kosong di Excel, baru generate otomatis dari nama tanpa gelar
            $namaTanpaGelar = preg_replace('/\b(Prof|Dr|Drs|Ir|H|Hj|S\.Pd|M\.Pd|S\.Kom|M\.Kom|S\.T|M\.T|,)\b/i', '', $nama);
            $slugName = Str::slug($namaTanpaGelar, '-');
            $baseUsername = str_replace('-', '', $slugName);

            // Fallback jika nama kosong/karakter aneh
            if (empty($baseUsername)) {
                $baseUsername = !empty($row['nip']) ? trim($row['nip']) : 'guru' . rand(100, 999);
            }
        }

        $username = $baseUsername;
        $counter = 1;

        // Cek duplikasi username di database agar tidak crash (Unique Constraint)
        while (Guru::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        // 3. OTOMATISASI PASSWORD
        $plainPassword = !empty($row['password']) ? $row['password'] : $username;
        $defaultPassword = Hash::make($plainPassword);

        // 4. MASUKKAN KE DATABASE
        return new Guru([
            'kode_guru' => $kodeGuru,
            'nip'       => $row['nip'] ?? null,
            'nama'      => $nama,
            'username'  => $username,
            'password'  => $defaultPassword,
        ]);
    }
}
