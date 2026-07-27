<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SiswaImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    private $listKelas;

    public function __construct()
    {
        $this->listKelas = Kelas::pluck('id', 'nama_kelas')->toArray();
    }

    public function model(array $row)
    {
        // 1. Abaikan jika baris NISN kosong
        if (empty($row['nisn'])) {
            return null;
        }
        // 2. Membaca Nama (Bisa header 'nama_lengkap' atau 'nama')
        $namaSiswa = null;
        if (isset($row['nama_lengkap']) && !empty(trim($row['nama_lengkap']))) {
            $namaSiswa = trim($row['nama_lengkap']);
        } elseif (isset($row['nama']) && !empty(trim($row['nama']))) {
            $namaSiswa = trim($row['nama']);
        }

        if (!$namaSiswa) {
            throw new \Exception("Gagal import! Kolom nama untuk NISN '" . $row['nisn'] . "' tidak terbaca.");
        }

        // 3. Membaca Kelas
        $namaKelasInput = isset($row['nama_kelas']) ? trim($row['nama_kelas']) : null;
        $kelasId = $this->listKelas[$namaKelasInput] ?? null;

        if (!$kelasId) {
            throw new \Exception("Gagal import! Nama kelas '" . ($namaKelasInput ?? 'KOSONG') . "' pada siswa '" . $namaSiswa . "' tidak terdaftar di database.");
        }

        // 4. 🟢 FIX JENIS KELAMIN (DETEKSI PINTAR): Mendukung L/P, Laki-laki/Perempuan, Wanita, dll.
        $jkRaw = null;
        if (isset($row['jk']) && !empty(trim($row['jk']))) {
            $jkRaw = trim($row['jk']);
        } elseif (isset($row['jk']) && !empty(trim($row['jk']))) {
            $jkRaw = trim($row['jk']);
        }

        // Bersihkan semua spasi kosong & jadikan huruf besar (UPPERCASE)
        $jkClean = strtoupper(preg_replace('/\s+/', '', $jkRaw));

        $jk = null;
        if (!empty($jkClean)) {
            // Jika diawali huruf L atau mengandung kata 'LAKI'
            if (str_starts_with($jkClean, 'L') || str_contains($jkClean, 'LAKI')) {
                $jk = 'L';
            }
            // Jika diawali huruf P, mengandung kata 'PEREMPUAN', atau diawali huruf W (Wanita)
            elseif (str_starts_with($jkClean, 'P') || str_contains($jkClean, 'PEREMPUAN') || str_starts_with($jkClean, 'W')) {
                $jk = 'P';
            }
        }

        // Validasi akhir sebelum masuk ke array input database
        if (!$jk || !in_array($jk, ['L', 'P'])) {
            throw new \Exception("Gagal import! Jenis kelamin siswa '" . $namaSiswa . "' tidak valid. Di Excel terbaca: '" . ($jkRaw ?? 'KOSONG') . "'. Harap isi dengan L/Laki-laki atau P/Perempuan.");
        }

        // 5. FIX TAHUN: Mengikuti Excel, jika di Excel kosong baru pakai tahun ini
        $tahun = isset($row['tahun']) && !empty(trim($row['tahun'])) ? trim($row['tahun']) : date('Y');

        // 6. Generate Username
        if (isset($row['username']) && !empty(trim($row['username']))) {
            $username = strtolower(trim($row['username']));
        } else {
            $username = Str::slug($namaSiswa, '') . substr($row['nisn'], -3);
        }

        // 7. Membaca Data Tambahan Baru
        $namaAyah = isset($row['nama_ayah']) ? trim($row['nama_ayah']) : null;
        $noTelepon = isset($row['no_telepon']) ? trim($row['no_telepon']) : (isset($row['no_hp']) ? trim($row['no_hp']) : null);
        $alamat = isset($row['alamat']) ? trim($row['alamat']) : null;

        return new Siswa([
            'nisn'          => $row['nisn'],
            'nama'          => $namaSiswa,
            'jk' => $jk,
            'username'      => $username,
            'kelas_id'      => $kelasId,
            'tahun'         => $tahun,
            'password'      => Hash::make($row['nisn']),

            // Input otomatis & Kolom Baru:
            'role'          => 'siswa',
            'nama_ayah'     => $namaAyah,
            'no_telepon'    => $noTelepon,
            'alamat'        => $alamat,
        ]);
    }

    /**
     * Jumlah baris database yang di-insert dalam 1 query SQL.
     */
    public function batchSize(): int
    {
        return 100;
    }

    /**
     * Ukuran potongan (chunk) pembacaan file Excel.
     */
    public function chunkSize(): int
    {
        return 100;
    }
}
