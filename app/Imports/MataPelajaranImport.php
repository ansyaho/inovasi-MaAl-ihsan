<?php

namespace App\Imports;

use App\Models\MataPelajaran;
use App\Models\Kelas;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MataPelajaranImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Abaikan jika nama mapel kosong
            if (empty($row['nama_mapel'])) {
                continue;
            }

            // 1. Buat atau update Mata Pelajaran
            $mapel = MataPelajaran::updateOrCreate(
                ['kode_mapel' => $row['kode_mapel']], // Unik berdasarkan kode
                [
                    'nama_mapel' => $row['nama_mapel'],
                    'beban_jam'  => $row['beban_jam'] ?? 0,
                ]
            );

            // 2. Proses Relasi Kelas jika kolom target_kelas diisi (Contoh: "X-RPL-1, X-RPL-2")
            if (!empty($row['target_kelas'])) {
                // Pecah string kelas berdasarkan koma dan hilangkan spasi kosong
                $namaKelasArray = array_map('trim', explode(',', $row['target_kelas']));

                // Cari ID Kelas berdasarkan nama_kelas yang cocok di database
                $kelasIds = Kelas::whereIn('nama_kelas', $namaKelasArray)->pluck('id')->toArray();

                // Sinkronkan ke tabel pivot kelas_mata_pelajaran
                $mapel->kelas()->sync($kelasIds);
            }
        }
    }
}
