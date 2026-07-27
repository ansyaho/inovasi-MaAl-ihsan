<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\PembayaranSiswa;
use App\Models\Siswa;
use App\Models\Kelas;
use Barrier;
use Barryvdh\DomPDF\Facade\Pdf;
 use App\Exports\LaporanPembayaranExport; // 👈 Jangan lupa import file export di paling atas
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PembayaranController extends Controller
{
    // Halaman list jenis pembayaran bagi Admin
    public function indexAdmin()
    {
        // Gunakan pagination jika data sudah sangat banyak di masa depan
        $pembayarans = Pembayaran::with('kelas')->orderBy('id', 'desc')->get();
        $daftar_kelas = Kelas::select('id', 'nama_kelas')->get(); // Optimasi select kolom yang diperlukan saja
        return view('admin.pembayaran.index', compact('pembayarans', 'daftar_kelas'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Inputan Masuk
        $request->validate([
            'nama_pembayaran' => 'required|string|max:255',
            'nominal'         => 'required|numeric|min:0',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'kelas_id'        => 'nullable|array',
            'kelas_id.*'      => 'exists:kelas,id',
        ]);

        // Gunakan DB Transaction untuk menjaga integritas data
        DB::beginTransaction();

        try {
            // 2. Buat Master Pembayaran
            $pembayaran = Pembayaran::create([
                'nama_pembayaran' => $request->nama_pembayaran,
                'nominal'         => $request->nominal,
                'tanggal_mulai'   => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'kelas_id'        => null
            ]);

            // 3. LOGIKA FILTER TARGET SISWA
            if ($request->has('kelas_id') && is_array($request->kelas_id) && count($request->kelas_id) > 0) {

                // Bulk insert ke tabel pivot pembayaran_kelas untuk efisiensi
                $pivotData = [];
                foreach ($request->kelas_id as $k_id) {
                    $pivotData[] = [
                        'pembayaran_id' => $pembayaran->id,
                        'kelas_id'      => $k_id,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ];
                }
                DB::table('pembayaran_kelas')->insert($pivotData);

                // Ambil ID siswa dari kelas terpilih
                $siswas = Siswa::select('id')
                               ->whereIn('kelas_id', $request->kelas_id)
                               ->where('role', 'siswa')
                               ->get();
            } else {
                // Ambil semua ID siswa jika global
                $siswas = Siswa::select('id')->where('role', 'siswa')->get();
            }

            // 4. BULK INSERT TAGIHAN SISWA (Mencegah N+1 Loop Overload Database)
            if ($siswas->count() > 0) {
                $tagihanData = [];
                foreach ($siswas as $siswa) {
                    $tagihanData[] = [
                        'pembayaran_id'   => $pembayaran->id,
                        'siswa_id'        => $siswa->id,
                        'nominal_dibayar' => 0,
                        'status'          => 'Belum Lunas',
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ];
                }
                // Membagi insert data per 500 baris agar tidak melebihi limit query placeholder mysql
                foreach (array_chunk($tagihanData, 500) as $chunk) {
                    PembayaranSiswa::insert($chunk);
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Jenis pembayaran berhasil diterbitkan ke target kelas yang sesuai!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal membuat pembayaran: ' . $e->getMessage());
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan sistem saat menerbitkan pembayaran.');
        }
    }

    public function detailPembayaran($id)
    {
        $pembayaran = Pembayaran::with('kelas')->findOrFail($id);

        $query = PembayaranSiswa::with(['siswa.kelas' => function($q) {
                    $q->select('id', 'nama_kelas'); // Optimasi query ambil kolom penting saja
                 }])
                 ->where('pembayaran_id', $id)
                 ->whereHas('siswa', function($query) {
                     $query->where('role', 'siswa');
                 });

        if ($pembayaran->kelas->count() > 0) {
            $kelasIds = $pembayaran->kelas->pluck('id')->toArray();
            $query->whereHas('siswa', function($q) use ($kelasIds) {
                $q->whereIn('kelas_id', $kelasIds);
            });
        }

        $tagihan_siswa = $query->get();
        return view('admin.pembayaran.detail', compact('pembayaran', 'tagihan_siswa'));
    }

    public function updateBayar(Request $request, $id)
    {
        // Menggunakan lockForUpdate untuk mencegah perlombaan update data jika diakses multi-admin
        $tagihan = PembayaranSiswa::with('pembayaran')->lockForUpdate()->findOrFail($id);
        $total_tagihan = $tagihan->pembayaran->nominal;
        $sisa_kekurangan = $total_tagihan - $tagihan->nominal_dibayar;

        if ($request->has('aksi_lunas')) {
            if ($sisa_kekurangan <= 0) {
                return redirect()->back()->with('error', 'Tagihan siswa ini memang sudah lunas.');
            }
            $tagihan->nominal_dibayar = $total_tagihan;
            $tagihan->status = 'Lunas';
        } else {
            // Proteksi tambahan jika admin mencoba menginput cicilan pada data yang sudah lunas
            if ($sisa_kekurangan <= 0) {
                return redirect()->back()->with('error', 'Tagihan sudah lunas, tidak dapat menambah cicilan.');
            }

            $request->validate([
                'jumlah_cicilan' => [
                    'required',
                    'numeric',
                    'min:1',
                    'max:' . $sisa_kekurangan
                ]
            ], [
                'jumlah_cicilan.required' => 'Nominal cicilan wajib diisi.',
                'jumlah_cicilan.numeric'  => 'Input harus berupa angka yang valid.',
                'jumlah_cicilan.min'      => 'Nominal cicilan tidak boleh minus atau Rp 0.',
                'jumlah_cicilan.max'      => 'Nominal cicilan melebihi kekurangan siswa (Maks: Rp ' . number_format($sisa_kekurangan, 0, ',', '.') . ').',
            ]);

            $total_baru = $tagihan->nominal_dibayar + $request->jumlah_cicilan;

            if ($total_baru >= $total_tagihan) {
                $tagihan->nominal_dibayar = $total_tagihan;
                $tagihan->status = 'Lunas';
            } else {
                $tagihan->nominal_dibayar = $total_baru;
                $tagihan->status = 'Dicicil';
            }
        }

        $tagihan->save();
        return redirect()->back()->with('success', 'Status pembayaran siswa berhasil diperbarui!');
    }

    public function laporanIndex(Request $request)
    {
        // 1. Ambil data filter dari request
        $kelas_id = $request->get('kelas_id');
        $status = $request->get('status');
        $pembayaran_id = $request->get('pembayaran_id');

        // 2. Query dasar dengan Eager Loading agar cepat
        $query = PembayaranSiswa::with(['siswa.kelas', 'pembayaran']);

        // 3. Logika Filter Dinamis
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

        // 4. Ambil semua data hasil filter
        $laporan_data = $query->latest()->get();

        // 5. Hitung Ringkasan Metrik Keuangan Berdasarkan Hasil Filter
        $total_tagihan = 0;
        $total_terbayar = $laporan_data->sum('nominal_dibayar');

        foreach ($laporan_data as $data) {
            // Akumulasi total tagihan dari master pembayaran masing-masing
            $total_tagihan += $data->pembayaran->nominal ?? 0;
        }

        $total_piutang = $total_tagihan - $total_terbayar;

        // 6. Ambil data master untuk isian Dropdown Filter
        $daftar_kelas = Kelas::select('id', 'nama_kelas')->get();
        $daftar_pembayaran = Pembayaran::select('id', 'nama_pembayaran')->get();

        return view('admin.pembayaran.laporan', compact(
            'laporan_data',
            'daftar_kelas',
            'daftar_pembayaran',
            'total_tagihan',
            'total_terbayar',
            'total_piutang'
        ));
    }
    public function downloadPDF(Request $request)
    {
        // 1. Ambil query filter yang dikirimkan dari halaman laporan
        $kelas_id = $request->get('kelas_id');
        $status = $request->get('status');
        $pembayaran_id = $request->get('pembayaran_id');

        $query = PembayaranSiswa::with(['siswa.kelas', 'pembayaran']);

        // 2. Terapkan filter yang sama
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

        $laporan_data = $query->latest()->get();

        // 3. Hitung total rangkuman untuk Kop Atas Tabel PDF
        $total_tagihan = 0;
        $total_terbayar = $laporan_data->sum('nominal_dibayar');
        foreach ($laporan_data as $data) {
            $total_tagihan += $data->pembayaran->nominal ?? 0;
        }
        $total_piutang = $total_tagihan - $total_terbayar;

        // 4. Masukkan data ke dalam view khusus PDF dengan orientasi Landscape (Mendatar)
        $pdf = Pdf::loadView('admin.pembayaran.pdf_laporan', compact(
            'laporan_data', 'total_tagihan', 'total_terbayar', 'total_piutang'
        ))->setPaper('a4', 'landscape');

        // 5. Download Otomatis
        return $pdf->download('Laporan_Keuangan_Siswa_'.now()->format('Y-m-d').'.pdf');
    }



    public function downloadExcel(Request $request)
    {
        $nama_file = 'Laporan_Keuangan_Siswa_' . now()->format('Y-m-d') . '.xlsx';

        // Memanggil class LaporanPembayaranExport dengan melempar request filter saat ini
        return Excel::download(new LaporanPembayaranExport($request), $nama_file);
    }
}
