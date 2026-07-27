<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\DetailAbsensiKelas;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiSiswaController extends Controller
{
    public function index()
    {
        // 1. Ambil ID siswa yang sedang login
        $siswaId = auth('siswa')->id();

        // 2. Ambil seluruh riwayat absensi (Ganti handleSort() dengan orderBy)
        $riwayatAbsensi = DetailAbsensiKelas::with(['absensiKelas.mapel', 'absensiKelas.guru'])
            ->where('siswa_id', $siswaId)
            ->orderBy('id', 'desc') // Menggantikan handleSort() agar diurutkan dari yang terbaru
            ->get();

        // 3. Hitung total statistik kehadiran akumulatif siswa tersebut
        $totalHadir = $riwayatAbsensi->where('status', 'Hadir')->count();
        $totalSakit = $riwayatAbsensi->where('status', 'Sakit')->count();
        $totalIzin  = $riwayatAbsensi->where('status', 'Izin')->count();
        $totalAlfa  = $riwayatAbsensi->where('status', 'Alfa')->count();
        $totalPertemuan = $riwayatAbsensi->count();

        // 4. Hitung persentase kehadiran
        $persentase = $totalPertemuan > 0 ? round(($totalHadir / $totalPertemuan) * 100, 1) : 0;

        return view('siswa.absensi.index', compact(
            'riwayatAbsensi',
            'totalHadir',
            'totalSakit',
            'totalIzin',
            'totalAlfa',
            'totalPertemuan',
            'persentase'
        ));
    }
}
