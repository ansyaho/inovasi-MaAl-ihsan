<?php

namespace App\Exports;

use App\Models\Siswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell; 
use Maatwebsite\Excel\Concerns\WithEvents;          
use Maatwebsite\Excel\Events\AfterSheet;             
use PhpOffice\PhpSpreadsheet\Style\Alignment;        
use PhpOffice\PhpSpreadsheet\Style\Fill;             
use PhpOffice\PhpSpreadsheet\Style\Border;           

class SemuaExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithEvents
{
    protected $kelas_id;
    private $rowNumber = 0; // 🌟 Tambahan: Property untuk menghitung nomor urut secara otomatis

    // Tampung parameter filter lewat constructor
    public function __construct($kelas_id)
    {
        $this->kelas_id = $kelas_id;
    }

    public function collection()
    {
        // 🌟 Diperbarui: Menggunakan join agar data urut dari kelas X 1 sampai seterusnya
        $query = Siswa::query()
            ->select('siswas.*')
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->where('siswas.role', 'siswa')
            ->with('kelas');

        if ($this->kelas_id) {
            $query->where('siswas.kelas_id', $this->kelas_id);
        }

        // Urutkan berdasarkan nama kelas, lalu nama siswa
        return $query->orderBy('kelas.nama_kelas', 'asc')
                     ->orderBy('siswas.nama', 'asc')
                     ->get();
    }

    // Data mulai dari baris ke-3
    public function startCell(): string
    {
        return 'A3';
    }

    public function headings(): array
    {
        // 🌟 Diperbarui: Menambahkan header 'No' di posisi pertama
        return [
            'No',
            'NISN',
            'Nama',
            'Gender',
            'Nama Ayah',
            'No Telepon',
            'Alamat',
            'Kelas',
        ];
    }

    public function map($row): array
    {
        $this->rowNumber++; // 🌟 Tambahan: Increment nomor urut setiap baris data dipetakan

        return [
            $this->rowNumber, // Kolom A otomatis terisi nomor 1, 2, 3, dst.
            $row->nisn,
            $row->nama,
            $row->jk,
            $row->nama_ayah,
            $row->no_telepon,
            $row->alamat,
            $row->kelas->nama_kelas ?? 'Tidak Ada Kelas',
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Menghitung baris terakhir secara dinamis
                $highestRow = $sheet->getHighestRow(); 
                
                // 🌟 Diperbarui: Range tabel diganti sampai kolom 'I' karena ada penambahan kolom No
                $fullTableRange = 'A3:H' . $highestRow; 

                // === 1. JUDUL UTAMA ===
                // 🌟 Diperbarui: Merge sampai kolom I
                $sheet->mergeCells('A1:H1'); 
                $sheet->setCellValue('A1', 'DATA SISWA MA AL-IHSAN');

                $sheet->getStyle('A1')->getFont()
                    ->setBold(true)
                    ->setSize(16);

                $sheet->getStyle('A1')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // === 2. HEADER TABEL (Baris 3) ===
                // 🌟 Diperbarui: Style diterapkan dari A3 sampai I3
                $sheet->getStyle('A3:H3')
                    ->getFont()
                    ->setBold(true);

                $sheet->getStyle('A3:H3')
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('D9D9D9'); 

                $sheet->getStyle('A3:H3')->getAlignment()
                    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

                // === 3. WARNA ABU-ABU BERSELANG-SELING (Zebra Row) ===
                // 🌟 Diperbarui: Loop background warna sampai kolom I
                for ($row = 4; $row <= $highestRow; $row++) {
                    if ($row % 2 == 0) { 
                        $sheet->getStyle("A{$row}:H{$row}")
                            ->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()
                            ->setARGB('F2F2F2'); 
                    }
                }

                // === 4. MEMBUAT BORDER PADA SELURUH TABEL ===
                $sheet->getStyle($fullTableRange)->getBorders()->getAllBorders()->applyFromArray([
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['argb' => '000000'], 
                ]);

                // === 5. PENGATURAN PERATAAN TEKS DATA (ALIGNMENT) ===
                // 🌟 Diperbarui: Menyesuaikan ulang indeks kolom pasca pergeseran
                $sheet->getStyle('A4:A'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // No (Rata Tengah)
                $sheet->getStyle('B4:B'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // NISN (Rata Tengah)
                $sheet->getStyle('D4:D'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Gender (Rata Tengah)
                $sheet->getStyle('F4:F'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // No Tlp (Rata Tengah)
                $sheet->getStyle('H4:H'.$highestRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER); // Kelas (Rata Tengah)
            },
        ];
    }
}