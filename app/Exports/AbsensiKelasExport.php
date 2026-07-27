<?php

namespace App\Exports;

use App\Models\Siswa;
use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AbsensiKelasExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles, WithTitle, WithCustomStartCell
{
    protected $kelasId;
    protected $tanggalMulai;
    protected $tanggalSelesai;
    protected $rowNumber = 0;
    protected $siswaCollection;
    protected $infoKelas;

    public function __construct($kelasId, $tanggalMulai, $tanggalSelesai)
    {
        $this->kelasId = $kelasId;
        $this->tanggalMulai = $tanggalMulai;
        $this->tanggalSelesai = $tanggalSelesai;

        // Ambil info nama kelas untuk judul laporan
        $this->infoKelas = Kelas::find($kelasId);

        // Ambil collection data siswa beserta data rekap detail absensinya
        $query = Siswa::query()->with('kelas');

        if (!empty($this->kelasId)) {
            $query->where('kelas_id', $this->kelasId);
        }

        $query->with(['detailsAbsening' => function ($q) {
            $q->whereHas('absensiKelas', function ($subQ) {
                $subQ->whereBetween('tanggal', [$this->tanggalMulai, $this->tanggalSelesai]);
            });
        }]);

        $this->siswaCollection = $query->orderBy('nama', 'asc')->get();
    }

    /**
     * Mengatur agar tabel utama dimulai dari baris ke-5 (menyisakan baris 1-3 untuk informasi ringkasan)
     */
    public function startCell(): string
    {
        return 'A5';
    }

    /**
     * Ambil data koleksi siswa untuk diproses
     */
    public function collection()
    {
        return $this->siswaCollection;
    }

    /**
     * Judul Sheet di Excel
     */
    public function title(): string
    {
        return $this->infoKelas ? 'Rekap ' . $this->infoKelas->nama_kelas : 'Rekap Semua Kelas';
    }

    /**
     * Judul Kolom (Header Tabel Utama)
     */
    public function headings(): array
    {
        return [
            'No',
            'NISN',
            'Nama Siswa',
            'Kelas',
            'Hadir (H)',
            'Sakit (S)',
            'Izin (I)',
            'Alfa (A)'
        ];
    }

    /**
     * Mapping data baris rekap per nama siswa
     */
    public function map($siswa): array
    {
        $this->rowNumber++;

        // Hitung total akumulasi status absensi siswa dari relasi
        $hadir = $siswa->detailsAbsensi->where('status', 'Hadir')->count();
        $sakit = $siswa->detailsAbsensi->where('status', 'Sakit')->count();
        $izin  = $siswa->detailsAbsensi->where('status', 'Izin')->count();
        $alfa  = $siswa->detailsAbsensi->where('status', 'Alfa')->count();

        return [
            $this->rowNumber,
            $siswa->nisn ? "'" . $siswa->nisn : '-', // Beri tanda petik satu agar NISN bertipe string di excel
            $siswa->nama,
            data_get($siswa, 'kelas.nama_kelas', '-'),
            $hadir,
            $sakit,
            $izin,
            $alfa
        ];
    }

    /**
     * Tulis Informasi Ringkasan Rekap Global dan berikan Styling Tabel
     */
    public function styles(Worksheet $sheet)
    {
        // 1. Hitung akumulasi statistik keseluruhan data dari total baris siswa
        $globalHadir = 0;
        $globalSakit = 0;
        $globalIzin  = 0;
        $globalAlfa  = 0;

        foreach ($this->siswaCollection as $siswa) {
            $globalHadir += $siswa->detailsAbsensi->where('status', 'Hadir')->count();
            $globalSakit += $siswa->detailsAbsensi->where('status', 'Sakit')->count();
            $globalIzin  += $siswa->detailsAbsensi->where('status', 'Izin')->count();
            $globalAlfa  += $siswa->detailsAbsensi->where('status', 'Alfa')->count();
        }

        $namaKelasSelected = $this->infoKelas ? $this->infoKelas->nama_kelas : 'Semua Kelas';
        $rentangTanggal = \Carbon\Carbon::parse($this->tanggalMulai)->translatedFormat('d/m/Y') . ' s.d ' . \Carbon\Carbon::parse($this->tanggalSelesai)->translatedFormat('d/m/Y');

        $sheet->setCellValue('A1', 'LAPORAN REKAP ABSENSI GLOBAL');
        $sheet->mergeCells('A1:H1'); // Gabung cell judul atas

        $sheet->setCellValue('A2', 'Filter Kelas: ' . $namaKelasSelected);
        $sheet->setCellValue('D2', 'Periode Rentang: ' . $rentangTanggal);

        $sheet->setCellValue('A3', 'TOTAL GLOBAL KEHADIRAN:');
        $sheet->setCellValue('D3', 'Hadir: ' . $globalHadir);
        $sheet->setCellValue('E3', 'Sakit: ' . $globalSakit);
        $sheet->setCellValue('F3', 'Izin: ' . $globalIzin);
        $sheet->setCellValue('G3', 'Alfa: ' . $globalAlfa);

        // Styling untuk judul & ringkasan atas
        $sheet->getStyle('A1:H3')->getFont()->setBold(true);
        $sheet->getStyle('A1')->getFont()->setSize(14);

        // 3. Styling untuk Header Tabel Utama (Sekarang berada di Baris ke-5 dengan 8 Kolom: A sampai H)
        $sheet->getStyle('A5:H5')->getFont()->setBold(true);
        $sheet->getStyle('A5:H5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
        $sheet->getStyle('A5:H5')->getFill()->getStartColor()->setARGB('F2F2F2');
        $sheet->getStyle('E5:H5')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        // 4. Beri border tipis pada seluruh baris data siswa yang terisi (dimulai dari baris 5 sampai selesai)
        $highestRow = $sheet->getHighestRow();
        $sheet->getStyle("A5:H{$highestRow}")->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // Buat kolom statistik angka menjadi rata tengah agar rapi
        $sheet->getStyle("E6:H{$highestRow}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

        return [];
    }
}
