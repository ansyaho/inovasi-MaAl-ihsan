<?php

namespace App\Exports;

use App\Models\Kelas;
use App\Models\Tugas;
use App\Models\TugasSiswa;
use App\Models\MataPelajaran;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class WaliKelasTugasExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $mapelId;
    protected $kelasId;

    public function __construct($mapelId, $kelasId)
    {
        $this->mapelId = $mapelId;
        $this->kelasId = $kelasId;
    }

    public function view(): View
    {
        // 1. Ambil semua tugas pada mapel & kelas ini yang SUDAH DISERAHKAN
        $daftarTugas = Tugas::where('mata_pelajaran_id', $this->mapelId)
            ->where('kelas_id', $this->kelasId)
            ->where('is_published', true)
            ->where('diserahkan_ke_wali', true)
            ->orderBy('created_at', 'asc')
            ->get();

        // 2. Ambil data Kelas dan Siswa di dalamnya
        $kelas = Kelas::with('siswa')->findOrFail($this->kelasId);
        $daftarSiswa = $kelas->siswa;

        // 3. Ambil semua rekap nilai siswa untuk seluruh daftar tugas di atas
        $tugasIds = $daftarTugas->pluck('id');
        $rekapJawaban = TugasSiswa::whereIn('tugas_id', $tugasIds)
            ->get()
            // Kita kelompokkan dengan format key: "siswaId-tugasId" agar mudah dicari di Blade
            ->keyBy(function ($item) {
                return $item->siswa_id . '-' . $item->tugas_id;
            });

        return view('guru.walikelas.excel_format', compact('daftarTugas', 'daftarSiswa', 'rekapJawaban', 'kelas'));
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
