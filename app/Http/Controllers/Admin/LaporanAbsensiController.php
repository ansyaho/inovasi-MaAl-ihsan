<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Exports\AbsensiKelasExport;
use App\Models\AbsensiKelas;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanAbsensiController extends Controller
{

    public function index(Request $request)
    {
        // 1. Ambil data kelas untuk opsi filter
        $daftarKelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        // 2. Inisialisasi Query Siswa (Hanya siswa yang memiliki kelas jika kelas di-filter, atau semua siswa)
        $query = Siswa::query()->with('kelas');

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // Ambil data rentang tanggal filter (default bulan ini jika tidak diisi)
        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

        // 3. Muat relasi detail absensi siswa yang di-filter berdasarkan rentang tanggal
        $query->with(['detailsAbsensi' => function ($q) use ($tanggalMulai, $tanggalSelesai) {
            $q->whereHas('absensiKelas', function ($subQ) use ($tanggalMulai, $tanggalSelesai) {
                $subQ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
            });
        }]);

        // 4. Ambil data siswa
        $laporanAbsensi = $query->orderBy('nama', 'asc')->get();

        return view('admin.laporan.absensi', compact('daftarKelas', 'laporanAbsensi'));
    }

    public function exportPdf(Request $request)
    {
        // Ambil parameter filter dari query string URL
        $kelasId = $request->input('kelas_id');
        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

        // Query data siswa beserta rekap absensinya sesuai rentang filter tanggal
        $query = Siswa::query()->with('kelas');

        if (!empty($kelasId)) {
            $query->where('kelas_id', $kelasId);
        }

        $query->with(['detailsAbsensi' => function ($q) use ($tanggalMulai, $tanggalSelesai) {
            $q->whereHas('absensiKelas', function ($subQ) use ($tanggalMulai, $tanggalSelesai) {
                $subQ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
            });
        }]);

        $laporanAbsensi = $query->orderBy('nama', 'asc')->get();

        // Ambil info kelas untuk penamaan file & judul di dalam PDF
        $kelas = Kelas::find($kelasId);
        $namaKelas = $kelas ? $kelas->nama_kelas : 'Semua_Kelas';

        // Konfigurasi PDF (Menggunakan kertas A4 Portrait)
        // Mengirim data compact baru ke view cetak_pdf
        $pdf = Pdf::loadView('admin.laporan.cetak_pdf', compact('laporanAbsensi', 'tanggalMulai', 'tanggalSelesai', 'kelas'))
                ->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Rekap_Absensi_'.$namaKelas.'_'.date('d-m-Y').'.pdf');
    }

    // 2. Fungsi Ekspor Excel Berdasarkan Filter
    public function exportExcel(Request $request)
    {
        $kelasId = $request->input('kelas_id');
        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

        $kelas = Kelas::find($kelasId);
        $namaKelas = $kelas ? $kelas->nama_kelas : 'Semua_Kelas';
        $namaFile = 'Laporan_Rekap_Absensi_'.$namaKelas.'_'.date('d-m-Y').'.xlsx';

        // Memanggil class export dengan melempar parameter filter (bukan $id lagi)
        return Excel::download(new AbsensiKelasExport($kelasId, $tanggalMulai, $tanggalSelesai), $namaFile);
    }
}
