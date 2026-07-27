<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Siswa;
use App\Models\AbsensiKelas;
use App\Models\Kelas;
use App\Models\DetailAbsensiKelas;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http; // <--- PASTIKAN INI DITAMBAHKAN
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AbsensiKelasExport;
use Barryvdh\DomPDF\Facade\Pdf;

class AbsensiKelasController extends Controller
{
    public function index()
    {
        $guruId = auth('guru')->id();
        $sekarang = \Carbon\Carbon::now();

        // 1. Dapatkan nama hari ini dalam Bahasa Indonesia
        $daftarHari = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $hariIni = $daftarHari[$sekarang->format('l')];

        // 2. VALIDASI 1: Cek apakah guru yang login MEMILIKI JADWAL MENGAJAR HARI INI
        // Kita ambil semua jadwal milik guru ini khusus hari ini saja
        $daftarJadwalGuruHariIni = Jadwal::where('guru_id', $guruId)
                                        ->where('hari', $hariIni)
                                        ->get();

        // Jika guru tidak punya jadwal mengajar sama sekali hari ini, block aksesnya
        if ($daftarJadwalGuruHariIni->isEmpty()) {
            return redirect()->route('guru.dashboard')->with('error', 'Akses Ditolak! Anda tidak memiliki jadwal mengajar pada hari ini.');
        }

        // Ambil semua kelas_id yang diajar oleh guru ini hari ini untuk validasi berikutnya
        $listKelasIdGuru = $daftarJadwalGuruHariIni->pluck('kelas_id')->toArray();

        // 3. Ambil kelas aktif yang ingin diabsen (biasanya dikirim lewat request/parameter, misal: ?kelas_id=1)
        // Jika Anda menggunakan single-page form berdasarkan jam aktif saat ini, gunakan format ini:
        $jamSekarang = $sekarang->format('H:i:s');
        // $jamSekarang = $sekarang->format('07:00');

        $jadwalAktif = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $guruId)
            ->where('hari', $hariIni)
            ->where('waktu_mulai', '<=', $jamSekarang)
            ->where('waktu_selesai', '>=', $jamSekarang)
            ->first();

        if (!$jadwalAktif) {
            return redirect()->route('guru.dashboard')->with('error', 'Akses Ditolak! Anda hanya bisa membuka absensi pada jam mengajar Anda.');
        }

        // 4. VALIDASI 2 (LOGIKA BARU): Cek apakah kelas tersebut SUDAH DIABSEN oleh GURU MANA PUN hari ini
        $kelasSudahDiabsenHariIni = AbsensiKelas::where('kelas_id', $jadwalAktif->kelas_id)
                                                ->where('tanggal', date('Y-m-d'))
                                                ->exists();

        // Jika sudah ada guru lain (atau Anda sendiri) yang mengabsen kelas ini hari ini, KUNCI AKSESNYA
        if ($kelasSudahDiabsenHariIni) {
            return redirect()->route('guru.dashboard')->with('info', 'Akses Terkunci! Absensi untuk kelas ini sudah diisi hari ini oleh guru mata pelajaran lain.');
        }

        // 5. Jika lolos semua validasi, ambil daftar siswa untuk kelas tersebut
        $daftarSiswa = Siswa::where('kelas_id', $jadwalAktif->kelas_id)
                            ->orderBy('nama', 'asc')
                            ->get();

        return view('guru.absensi.create', compact('jadwalAktif', 'daftarSiswa'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input Dasar
        $request->validate([
            'jadwal_id' => 'required',
            'kelas_id' => 'required',
            'mata_pelajaran_id' => 'required',
            'status' => 'required|array'
        ]);

        // 2. Proteksi Double-Absen
        $kelasSudahDiabsenHariIni = AbsensiKelas::where('kelas_id', $request->kelas_id)
                                                ->where('tanggal', date('Y-m-d'))
                                                ->exists();

        if ($kelasSudahDiabsenHariIni) {
            return redirect()->route('guru.dashboard')->with('error', 'Gagal! Absensi untuk kelas ini sudah diisi hari ini oleh guru lain.');
        }

        \DB::beginTransaction();

        try {
            // 3. Simpan data induk absensi
            $absensi = AbsensiKelas::create([
                'tanggal' => date('Y-m-d'),
                'jadwal_id' => $request->jadwal_id,
                'guru_id' => auth('guru')->id(),
                'kelas_id' => $request->kelas_id,
                'mata_pelajaran_id' => $request->mata_pelajaran_id,
                'pertemuan_ke' => null,
                'materi_pembelajaran' => null,
            ]);

            // Ambil nama kelas dan guru untuk template pesan WA
            $namaKelas = Kelas::find($request->kelas_id)->nama_kelas ?? '-';
            $namaGuru = auth('guru')->user()->nama;

            // 4. Simpan status kehadiran masing-masing siswa
            if ($request->has('status')) {
                foreach ($request->status as $siswaId => $statusKehadiran) {

                    // Simpan ke database detail
                    DetailAbsensiKelas::create([
                        'absensi_kelas_id' => $absensi->id,
                        'siswa_id' => $siswaId,
                        'status' => $statusKehadiran,
                        'keterangan' => $request->keterangan[$siswaId] ?? null
                    ]);

                    // LOGIKA WA OTOMATIS JIKA SISWA "ALFA"
                    if ($statusKehadiran === 'Alfa') {
                        // Cari data siswa berdasarkan id
                        $siswa = Siswa::find($siswaId);

                        // Sesuaikan nama field database Anda: no_telefon
                        if ($siswa && !empty($siswa->no_telepon)) {
                            $tanggalFormat = \Carbon\Carbon::now()->translatedFormat('d F Y');

                            // Draft Pesan WA
                            $pesan = "Assalamualaikum Wr. Wb.\n\n"
                                   . "Yth. Orang Tua/Wali dari siswa *{$siswa->nama}*,\n\n"
                                   . "Menginfokan bahwa pada hari ini, *{$tanggalFormat}*, putra/putri Bapak/Ibu dinyatakan *TIDAK HADIR (ALFA)* tanpa keterangan di Kelas *{$namaKelas}* pada jam pelajaran guru *{$namaGuru}*.\n\n"
                                   . "Mohon untuk memantau kehadiran anak atau segera memberikan surat keterangan tertulis jika siswa berhalangan hadir.\n\n"
                                   . "Terima kasih atas perhatiannya.\n"
                                   . "Wassalamualaikum Wr. Wb.\n\n"
                                   . "*Sistem Absensi Otomatis MA AL-IHSAN*";

                            // Format nomor wa agar diawali 62
                            $nomorWa = $this->formatNomorWa($siswa->no_telepon);

                            // Jalankan pengiriman WA menggunakan API Fonnte
                            $this->kirimWhatsApp($nomorWa, $pesan);
                        }
                    }
                }
            }

            \DB::commit();

            return redirect()->route('guru.dashboard')->with('success', 'Absensi kelas berhasil disimpan dan notifikasi alfa telah dikirim ke orang tua siswa!');

        } catch (\Exception $e) {
            \DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    /**
     * Helper untuk merapikan format nomor HP agar diawali '62'
     */
    private function formatNomorWa($nomor)
    {
        $nomor = preg_replace('/[^0-9]/', '', $nomor);

        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        return $nomor;
    }

    /**
     * Fungsi kirim WA menggunakan Laravel Http Client (Sama persis dengan Token Anda)
     */
    private function kirimWhatsApp($nomor, $pesan)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Rw864CnRNbtZYccX8NZj', // Token Fonnte Anda
            ])->post('https://api.fonnte.com/send', [
                'target' => $nomor,
                'message' => $pesan,
                'countryCode' => '62',
            ]);

            if ($response->failed()) {
                Log::error("Gagal kirim WhatsApp Absensi ke nomor {$nomor}: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Sistem gagal mengeksekusi API WhatsApp Absensi: " . $e->getMessage());
        }
    }

    public function exportPdf(Request $request)
    {
        // 1. Ambil ID Guru yang sedang login & kunci kelas perwaliannya
        $guru = auth()->guard('guru')->user();
        $guruId = $guru->id;
        $nama = $guru->nama;

        $daftarKelas = Kelas::where('guru_id', $guruId)->get();
        $kelasIds = $daftarKelas->pluck('id')->toArray();

        // Jika bukan wali kelas manapun, batalkan proses ekspor
        if (empty($kelasIds)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses wali kelas.');
        }

        // Ambil parameter filter dari query string URL
        $kelasId = $request->input('kelas_id');
        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

        // 2. Kunci query awal hanya untuk kelas wali kelas ini
        $query = Siswa::query()->with('kelas')->whereIn('kelas_id', $kelasIds);

        // Jika filter kelas_id diisi, pastikan kelas tersebut milik wali kelas ini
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
        // Kunci pencarian hanya pada kelas yang diampu
        $kelas = Kelas::where('guru_id', $guruId)->find($kelasId);
        $namaKelas = $kelas ? $kelas->nama_kelas : 'Kelas_Perwalian';

        // Konfigurasi PDF
        $pdf = Pdf::loadView('admin.laporan.cetak_pdf', compact('laporanAbsensi', 'tanggalMulai', 'tanggalSelesai', 'kelas', 'nama', 'daftarKelas'))
                ->setPaper('a4', 'portrait');

        return $pdf->stream('Laporan_Rekap_Absensi_'.$namaKelas.'_'.date('d-m-Y').'.pdf');
    }

    // 2. Fungsi Ekspor Excel Berdasarkan Filter
    public function exportExcel(Request $request)
    {
        // 1. Ambil ID Guru yang sedang login & kunci kelas perwaliannya
        $guru = auth()->guard('guru')->user();
        $guruId = $guru->id;

        $daftarKelas = Kelas::where('guru_id', $guruId)->get();
        $kelasIds = $daftarKelas->pluck('id')->toArray();

        if (empty($kelasIds)) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses wali kelas.');
        }

        $kelasId = $request->input('kelas_id');
        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

        // 2. Jika filter kelas_id kosong, gunakan semua id kelas perwalian guru ini
        if (empty($kelasId)) {
            $kelasIdTarget = $kelasIds; // Berupa array berisi ID kelas wali kelas
        } else {
            // Jika memilih filter, pastikan kelas tersebut memang miliknya
            $kelasIdTarget = in_array($kelasId, $kelasIds) ? $kelasId : null;
            if (!$kelasIdTarget) {
                return redirect()->back()->with('error', 'Akses ke kelas ini ditolak.');
            }
        }

        $kelas = Kelas::where('guru_id', $guruId)->find($kelasId);
        $namaKelas = $kelas ? $kelas->nama_kelas : 'Kelas_Perwalian';
        $namaFile = 'Laporan_Rekap_Absensi_'.$namaKelas.'_'.date('d-m-Y').'.xlsx';

        // Memanggil class export dengan melempar parameter filter perwalian yang aman
        return Excel::download(new AbsensiKelasExport($kelasIdTarget, $tanggalMulai, $tanggalSelesai), $namaFile);
    }
}
