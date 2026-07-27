<?php

namespace App\Exports;

use App\Models\AbsensiPiket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class LaporanTerlambatExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggalMulai;
    protected $tanggalSelesai;
    protected $rowNumber = 0;

    public function __construct($tanggalMulai, $tanggalSelesai)
    {
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalSelesai = $tanggalSelesai;
    }

    public function collection()
    {
        return AbsensiPiket::with(['siswa.kelas', 'guru'])
            ->whereBetween('tanggal', [$this->tanggalMulai, $this->tanggalSelesai])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Jam Catat', 'Tanggal', 'Hari', 'Petugas', 'Nama Siswa', 'Kelas', 'Lama Keterlambatan', 'Nilai'];
    }

    public function map($row): array
    {
        $this->rowNumber++;

        $jamMasukSekolah = Carbon::parse($row->tanggal)->setTime(7, 0, 0);
        $jamDicatat = Carbon::parse($row->created_at);
        $nilai = 0;
        $lama = 'Tepat Waktu';

        if ($jamDicatat->greaterThan($jamMasukSekolah)) {
            $menitBulat = round($jamMasukSekolah->diffInMinutes($jamDicatat));
            $lama = $menitBulat . ' Menit';

            if ($menitBulat >= 0 && $menitBulat <= 5) { $nilai = 0.5; }
            elseif ($menitBulat >= 6 && $menitBulat <= 10) { $nilai = 1; }
            elseif ($menitBulat >= 11 && $menitBulat <= 30) { $nilai = 1.5; }
            else { $nilai = 2; }
        }

        $namaHariEnglish = Carbon::parse($row->tanggal)->format('l');
        $daftarHari = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $hari = $daftarHari[$namaHariEnglish] ?? $namaHariEnglish;

        return [
            $this->rowNumber,
            $jamDicatat->format('H:i') . ' WIB',
            date('d-m-Y', strtotime($row->tanggal)),
            $hari,
            data_get($row, 'guru.nama', 'N/A'),
            data_get($row, 'siswa.nama', 'N/A'),
            data_get($row, 'siswa.kelas.nama_kelas', 'Tanpa Kelas'),
            $lama,
            $nilai
        ];
    }
}
