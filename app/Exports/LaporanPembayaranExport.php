<?php

namespace App\Exports;

use App\Models\PembayaranSiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanPembayaranExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $request;
    private $rowNumber = 0;

    // Menangkap filter request dari Controller
    public function __construct($request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $kelas_id = $this->request->get('kelas_id');
        $status = $this->request->get('status');
        $pembayaran_id = $this->request->get('pembayaran_id');

        $query = PembayaranSiswa::with(['siswa.kelas', 'pembayaran']);

        if ($kelas_id) {
            $query->whereHas('siswa', function($q) use ($kelas_id) {
                $q->where('kelas_id', $kelas_id);
            });
        }
        if ($status) {
            $query->where('status', $status);
        }
        if ($pembayaran_id) {
            $query->where('pembayaran_id', $pembayaran_id);
        }

        return $query->latest()->get();
    }

    // Mengatur Nama Kolom / Header di Excel
    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Kelas',
            'Jenis Tagihan',
            'Total Tagihan (Rp)',
            'Telah Dibayar (Rp)',
            'Sisa Kekurangan (Rp)',
            'Status'
        ];
    }

    // Memetakan data dari database ke kolom Excel
    public function map($data): array
    {
        $this->rowNumber++;
        $tagihan_master = $data->pembayaran->nominal ?? 0;
        $kekurangan = $tagihan_master - $data->nominal_dibayar;

        return [
            $this->rowNumber,
            $data->siswa->nama ?? '-',
            $data->siswa->kelas->nama_kelas ?? '-',
            $data->pembayaran->nama_pembayaran ?? '-',
            $tagihan_master,
            $data->nominal_dibayar,
            $kekurangan,
            strtoupper($data->status)
        ];
    }

    // Memberikan desain/styling pada tabel Excel agar rapi
    public function styles(Worksheet $sheet)
    {
        return [
            // Tebalkan baris pertama (Header) dan beri warna abu-abu tipis
            1 => [
                'font' => ['bold' => true, 'size' => 11],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'F2F2F2']
                ]
            ],
        ];
    }
}
