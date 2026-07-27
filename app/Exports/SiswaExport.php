<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class SiswaExport implements
    FromCollection,
    WithHeadings,
    WithCustomStartCell,
    WithEvents,
    ShouldAutoSize,
    WithMapping
{
    protected $id;

    public function __construct($id)
    {
        $this->id = $id;
    }

    public function collection()
    {
        return Siswa::where('id_ppdb', $this->id)
            ->select('nama','jk', 'nama_ayah', 'asal_sekolah', 'no_telepon', 'alamat', 'updated_at', 'role')
            ->get();
    }

    // Data mulai dari baris ke-3
    public function startCell(): string
    {
        return 'A3';
    }

    public function headings(): array
    {
        return [
            'Nama',
            'Gender',
            'Nama Ayah',
            'Asal Sekolah',
            'No Telepon',
            'Alamat',
            'Tanggal Pendaftaran',
            'Status',
        ];
    }

    public function map($row): array
    {
        return [
            $row->nama,
            $row->jk,
            $row->nama_ayah,
            $row->asal_sekolah,
            $row->no_telepon,
            $row->alamat,
            $row->updated_at
                ? $row->updated_at->translatedFormat('d F Y')
                : '-',
            $row->role,
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {

                // Menghitung baris terakhir secara dinamis
                $highestRow = $event->sheet->getHighestRow();
                $fullTableRange = 'A3:H' . $highestRow; // Rentang dari header hingga data terakhir

                // === 1. JUDUL UTAMA ===
                // Diubah ke A1:H1 agar pas di tengah tabel (karena ada 8 kolom dari A sampai H)
                $event->sheet->mergeCells('A1:H1');
                $event->sheet->setCellValue('A1', 'DATA PENDAFTARAN PPDB MA AL-IHSAN');

                $event->sheet->getStyle('A1')->getFont()
                    ->setBold(true)
                    ->setSize(16);

                $event->sheet->getStyle('A1')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // === 2. HEADER TABEL (Baris 3) ===
                $event->sheet->getStyle('A3:H3')
                    ->getFont()
                    ->setBold(true);

                $event->sheet->getStyle('A3:H3')
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('D9D9D9'); // Abu-abu gelap untuk Header

                $event->sheet->getStyle('A3:H3')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // === 3. WARNA ABU-ABU BERSELANG-SELING (Zebra Row) ===
                // Data dimulai dari baris ke-4 hingga baris terakhir
                for ($row = 4; $row <= $highestRow; $row++) {
                    if ($row % 2 == 0) { // Jika baris genap, beri warna abu-abu tipis
                        $event->sheet->getStyle("A{$row}:H{$row}")
                            ->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()
                            ->setARGB('F2F2F2'); // Abu-abu tipis/terang
                    }
                }

                // === 4. MEMBUAT BORDER PADA SELURUH TABEL ===
                $event->sheet->getStyle($fullTableRange)->getBorders()->getAllBorders()->applyFromArray([
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'], // Warna border hitam murni
                ]);

                // Mengatur perataan teks (Optional: Alamat & Nama rata kiri, sisanya tengah)
                $event->sheet->getStyle('B4:B'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Gender
                $event->sheet->getStyle('E4:E'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // No Tlp
                $event->sheet->getStyle('G4:H'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Tgl & Status
            },
        ];
    }
}
