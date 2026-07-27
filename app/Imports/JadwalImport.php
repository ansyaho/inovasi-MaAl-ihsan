<?php

namespace App\Imports;

use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\MataPelajaran;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class JadwalImport implements ToModel, WithHeadingRow
{
    private $kelas, $guru, $mapel;

    public function __construct()
    {
        // Cache data untuk menghemat query saat looping Excel
        $this->kelas = Kelas::pluck('id', 'nama_kelas')->toArray(); // ['X IPA 1' => 1]
        $this->guru  = Guru::pluck('id', 'nama')->toArray();
        $this->mapel = MataPelajaran::pluck('id', 'nama_mapel')->toArray();
    }

    public function model(array $row)
    {
        // Mengambil teks dari excel dan membersihkan spasi di awal/akhir jika ada
        $namaKelasExcel = isset($row['kelas']) ? trim($row['kelas']) : null;
        $namaGuruExcel  = isset($row['guru']) ? trim($row['guru']) : null;
        $namaMapelExcel = isset($row['mata_pelajaran']) ? trim($row['mata_pelajaran']) : null;

        // Mencari ID berdasarkan teks di database
        $kelasId = $this->kelas[$namaKelasExcel] ?? null;
        $guruId  = $this->guru[$namaGuruExcel] ?? null;
        $mapelId = $this->mapel[$namaMapelExcel] ?? null;

        // 🔴 VALIDASI PINTAR: Jika tidak ketemu, langsung stop dan beri tahu operator teks mana yang salah
        if (!$kelasId) {
            throw new \Exception("Nama kelas '" . ($namaKelasExcel ?? 'KOSONG') . "' di Excel tidak terdaftar di database. Periksa ejaan atau spasi Anda.");
        }
        
        if (!$guruId) {
            throw new \Exception("Nama guru '" . ($namaGuruExcel ?? 'KOSONG') . "' di Excel tidak terdaftar di database. Periksa ejaan atau spasi Anda.");
        }

        if (!$mapelId) {
            throw new \Exception("Mata pelajaran '" . ($namaMapelExcel ?? 'KOSONG') . "' di Excel tidak terdaftar di database.");
        }

        // Jika semua lolos validasi, baru masukkan ke database
        return new Jadwal([
            'hari'              => $row['hari'],
            'jam_ke'            => $row['jam_ke'],
            'waktu_mulai'       => $row['waktu_mulai'],
            'waktu_selesai'     => $row['waktu_selesai'],
            'kelas_id'          => $kelasId,
            'guru_id'           => $guruId,
            'mata_pelajaran_id' => $mapelId,
        ]);
    }
}