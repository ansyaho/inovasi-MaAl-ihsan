<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\AbsensiPiket;
use App\Models\Pembayaran;
use App\Models\PembayaranSiswa;
use App\Models\KalenderAkademik;
use App\Models\Broadcast;
use App\Models\Ppdb;
use App\Models\Jadwal;
use Pdf;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Storage;
use Barrier\Unused\Maybe;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Throwable;
use App\Exports\SiswaExport;
use App\Exports\SemuaExport;
use App\Exports\LaporanTerlambatExport;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Imports\SiswaImport;
use App\Imports\GuruImport;
use Illuminate\Support\Facades\Log;


class AdminController extends Controller
{
    // Halaman Utama Admin
    public function index()
{
    // 1. Ambil Tahun Ajaran Aktif
    $tahunAktif = TahunAjaran::where('is_aktif', true)->first();
    $tahunAktifId = $tahunAktif ? $tahunAktif->id : null;

    if ($tahunAktif) {
        // Ambil tahun awal dari string tahun ajaran (Contoh: "2026" dari "2026/2027")
        $tahunBuka = substr($tahunAktif->tahun_pelajaran, 0, 4);

        // 🟢 A. Total Form PPDB Terdaftar di Tahun Ini
        $totalPendaftar = Ppdb::whereYear('created_at', $tahunBuka)->count();

        // 🟢 B. Total Siswa Baru Terverifikasi (KUNCI PERBAIKAN: Filter via relasi PPDB tahun ini)
        $totalPendaftarAplikasi = Siswa::whereNotNull('id_ppdb')
            ->where('role', 'siswa')
            ->whereHas('ppdb', function ($q) use ($tahunBuka) {
                $q->whereYear('created_at', $tahunBuka);
            })
            ->count();

        // 🟢 C. Data Grafik Gelombang (Sudah terbukti normal)
        $dataGelombang = DB::table('ppdbs')
            ->join('siswas', 'ppdbs.id', '=', 'siswas.id_ppdb')
            ->where('siswas.role', 'siswa')
            ->whereYear('ppdbs.created_at', $tahunBuka)
            ->select('ppdbs.gelombang', DB::raw('count(siswas.id) as total'))
            ->groupBy('ppdbs.gelombang')
            ->get();

        // 🟢 D. Top Asal Sekolah Siswa Baru (KUNCI PERBAIKAN: Filter via relasi PPDB tahun ini)
        $dataAsalSekolah = Siswa::select('asal_sekolah', DB::raw('count(*) as total'))
            ->whereNotNull('asal_sekolah')
            ->where('role', 'siswa')
            ->whereHas('ppdb', function ($q) use ($tahunBuka) {
                $q->whereYear('created_at', $tahunBuka);
            })
            ->groupBy('asal_sekolah')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();

    } else {
        $totalPendaftar = 0;
        $totalPendaftarAplikasi = 0;
        $dataGelombang = collect();
        $dataAsalSekolah = collect();
    }

    // 2. Aset Akademik & Status Jadwal
    $totalGuru  = \App\Models\Guru::count();
    $totalKelas = \App\Models\Kelas::count();
    $totalMapel = \App\Models\MataPelajaran::count();

    $statusJadwal = Jadwal::when($tahunAktifId, function ($q) use ($tahunAktifId) {
        $q->where('tahun_ajaran_id', $tahunAktifId);
    })->exists() ? 'Sudah Dibuat' : 'Belum Dibuat';

    \Carbon\Carbon::setLocale('id');
    $hariIni = now()->translatedFormat('l');

    $jadwalHariIni = Jadwal::with(['kelas', 'guru', 'mapel'])
        ->when($tahunAktifId, function ($q) use ($tahunAktifId) {
            $q->where('tahun_ajaran_id', $tahunAktifId);
        })
        ->where('hari', $hariIni)
        ->orderBy('jam_ke', 'asc')
        ->get();

    return view('admin.main.index', compact(
        'totalPendaftar', 'dataAsalSekolah', 'dataGelombang', 'totalPendaftarAplikasi',
        'totalGuru', 'totalKelas', 'totalMapel', 'statusJadwal',
        'hariIni', 'jadwalHariIni', 'tahunAktif'
    ));
}
    // Menghitung Total Siswa di Halaman Utama Admin
    public function getSiswaCount(Request $request)
    {
        $level = $request->query('level');
        $query = Siswa::where('role', 'siswa');

        if ($level && $level !== 'all') {
            $query->whereHas('kelas', function($q) use ($level) {
                // Memeriksa pencarian seperti 'X %', 'X-%', atau 'X' saja
                $q->where('nama_kelas', 'LIKE', $level . ' %')
                ->orWhere('nama_kelas', 'LIKE', $level . '-%')
                ->orWhere('nama_kelas', $level);
            });
        }

        return response()->json(['total' => $query->count()]);
    }

// ===================== PROFILE ADMIN ============================
    // Update Profile Admin
    public function updateadmin(Request $request)
    {
        $user = Auth::user();
        // 1. Validasi data input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['nullable', 'string', 'min:8'], // nullable berarti boleh kosong
        ]);
        // 2. Kumpulkan data yang akan diupdate
        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];
        // 3. Cek apakah input password diisi oleh user
        if ($request->filled('password')) {
            // Jika diisi, enkripsi password baru dan masukkan ke data update
            $data['password'] = Hash::make($request->password);
        }
        // 4. Jalankan perintah update ke database
        $user->update($data);
        // 5. Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Pengaturan akun berhasil diperbarui!');
    }

// ======================== PROFILE SEKOLAH ===========================
    // Tampilan Munu Berita
    public function berita()
    {
        // Gunakan get() lagi agar DataTables bisa mencari ke seluruh data
        $beritas = Berita::orderBy('tanggal_upload', 'desc')->get();
        return view('admin.editberita.berita', compact('beritas'));
    }
    // Proses Tambah Berita (Create)
    public function store_berita(Request $request)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'foto'           => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_upload' => 'required|date',
            'isi'            => 'required',
        ], [
            // Pesan Error untuk Judul
            'judul.required'          => 'Judul berita wajib diisi agar pembaca tahu topik utama.',
            'judul.string'            => 'Judul berita harus berupa teks yang valid.',
            'judul.max'               => 'Judul berita terlalu panjang (maksimal 255 karakter).',

            // Pesan Error untuk Foto
            'foto.required'           => 'Mohon unggah foto sebagai cover atau gambar utama berita.',
            'foto.image'              => 'File yang diunggah harus berupa gambar.',
            'foto.mimes'              => 'Format foto harus berupa JPG, JPEG, atau PNG.',
            'foto.max'                => 'Ukuran foto terlalu besar (maksimal 2 MB).',

            // Pesan Error untuk Tanggal Upload
            'tanggal_upload.required' => 'Tanggal upload wajib ditentukan.',
            'tanggal_upload.date'     => 'Format tanggal upload tidak valid.',

            // Pesan Error untuk Isi Berita
            'isi.required'            => 'Isi atau konten berita tidak boleh kosong.',
        ]);

        // Jika validasi lolos, proses penyimpanan akan dijalankan
        $fotoPath = $request->file('foto')->store('berita', 'public');

        Berita::create([
            'judul'          => $request->judul,
            'foto'           => $fotoPath,
            'tanggal_upload' => $request->tanggal_upload,
            'isi'            => $request->isi,
        ]);

        return back()->with('success', 'Berita berhasil diterbitkan!');
    }
    // Proses Edit Berita (Update)
    public function update_berita(Request $request, $id)
    {
        $request->validate([
            'judul'          => 'required|string|max:255',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'tanggal_upload' => 'required|date',
            'isi'            => 'required',
        ]);
        $berita = Berita::findOrFail($id);
        $berita->judul = $request->judul;
        $berita->tanggal_upload = $request->tanggal_upload;
        $berita->isi = $request->isi;
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($berita->foto && Storage::disk('public')->exists($berita->foto)) {
                Storage::disk('public')->delete($berita->foto);
            }
            // Simpan foto baru
            $berita->foto = $request->file('foto')->store('berita', 'public');
        }
        if ($berita->isDirty()) {
            $berita->save();
            return back()->with('success', 'Berita berhasil diperbarui!');
        }
        return back()->with('info', 'Tidak ada perubahan data.');
    }
    // Proses Hapus Berita (Delete)
    public function destroy_berita($id)
    {
        $berita = Berita::findOrFail($id);
        // Hapus file fisik foto dari storage sebelum data di DB dihapus
        if ($berita->foto && Storage::disk('public')->exists($berita->foto)) {
            Storage::disk('public')->delete($berita->foto);
        }
        $berita->delete();
        return back()->with('success', 'Berita berhasil dihapus!');
    }

// ============================= PPDB =================================
    // Tampilan Halaman Utama PPDB
    public function ppdb()
    {
        // Eager load count siswa untuk menghindari N+1 query di blade
        $data = Ppdb::withCount('siswas')
            ->latest()
            ->get();


        $tahunAjaran = TahunAjaran::where('is_aktif', false)
            ->orderBy('tahun_pelajaran', 'desc')
            ->get();

        return view('admin.PPDB.index', [
            'data'        => $data,
            'tahunAjaran' => $tahunAjaran, // 👈 Lempar data ke view
        ]);
    }
    // Proses Input PPDB
    public function ppdbproses(Request $request)
    {
        $validated = $request->validate([
            'periode'        => 'required|string',
            'gelombang'      => 'required|in:Gelombang 1,Gelombang 2,Susulan',
            'tanggal_mulai'  => 'required|date',
            'tanggal_selesai'=> 'required|date|after:tanggal_mulai',
            'kuota'          => 'required|integer|min:1',
            'biaya'          => 'required|numeric|min:0'
        ]);

        $existingRecords = Ppdb::where('periode', $request->periode)->get();
        // 1. Cek duplikasi gelombang di periode yang sama
        if ($existingRecords->contains('gelombang', $request->gelombang)) {
            return back()->withErrors([
                'gelombang' => 'Gelombang ini sudah ada pada periode tersebut.'
            ])->withInput();
        }
        // 2. Validasi rentang tanggal agar tidak tumpang tindih (Overlap)
        foreach ($existingRecords as $record) {
            if (($request->tanggal_mulai >= $record->tanggal_mulai && $request->tanggal_mulai <= $record->tanggal_selesai) ||
                ($request->tanggal_selesai >= $record->tanggal_mulai && $request->tanggal_selesai <= $record->tanggal_selesai)) {
                return back()->withErrors([
                    'tanggal_mulai' => "Tanggal bentrok dengan {$record->gelombang} ({$record->tanggal_mulai} s/d {$record->tanggal_selesai})."
                ])->withInput();
            }
        }
        $isActive = $existingRecords->isEmpty();
        Ppdb::create(array_merge($validated, [
            'is_active' => $isActive
        ]));
        return back()->with('success', 'Gelombang berhasil ditambahkan');
    }
    // Proses Edit PPDB
    public function psbProsesEdit(Request $request, $id)
    {
        $data = Ppdb::findOrFail($id);
        $validated = $request->validate([
            'periode' => 'required|string',
            'gelombang' => 'required|in:Gelombang 1,Gelombang 2,Susulan',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'kuota' => 'required|integer|min:1',
            'biaya' => 'required|numeric|min:0'
        ], [
            'periode.required' => 'Periode tidak boleh kosong',
            'gelombang.required' => 'Gelombang tidak boleh kosong',
            'gelombang.in' => 'Gelombang tidak tersedia',
            'tanggal_mulai.required' => 'Tanggal mulai tidak boleh kosong',
            'tanggal_selesai.required' => 'Tanggal selesai tidak boleh kosong',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai',
            'kuota.required' => 'Kuota tidak boleh kosong',
            'kuota.integer' => 'Kuota harus berupa angka',
            'biaya.required' => 'Biaya tidak boleh kosong'
        ]);

        // 1. Ambil data gelombang LAIN di periode yang sama untuk validasi bentrok
        $otherRecords = Ppdb::where('periode', $request->periode)->where('id', '!=', $id)->get();
        // Cek duplikasi nama gelombang jika mencoba mengubah nama gelombang
        if ($otherRecords->contains('gelombang', $request->gelombang)) {
            return back()->withErrors([
                'gelombang' => 'Gelombang tersebut sudah digunakan di periode ini.'
            ])->withInput();
        }
        // Cek irisan rentang tanggal dengan gelombang lain
        foreach ($otherRecords as $record) {
            if (($request->tanggal_mulai >= $record->tanggal_mulai && $request->tanggal_mulai <= $record->tanggal_selesai) ||
                ($request->tanggal_selesai >= $record->tanggal_mulai && $request->tanggal_selesai <= $record->tanggal_selesai)) {
                return back()->withErrors([
                    'tanggal_mulai' => "Rentang tanggal bentrok dengan {$record->gelombang}."
                ])->withInput();
            }
        }
        // 2. Validasi Kontekstual Siswa Terdaftar
        $jumlahSiswaPendaftar = Siswa::where('id_ppdb', $id)->count();
        if ($request->kuota < $jumlahSiswaPendaftar) {
            return back()->withErrors([
                'kuota' => "Kuota tidak boleh kurang dari jumlah pendaftar saat ini ({$jumlahSiswaPendaftar} siswa)."
            ])->withInput();
        }
        $adaSiswaSebelumMulai = Siswa::where('id_ppdb', $id)
            ->whereDate('created_at', '<', $request->tanggal_mulai)
            ->exists();
        if ($adaSiswaSebelumMulai) {
            return back()->withErrors([
                'tanggal_mulai' => 'Sudah ada siswa yang mendaftar sebelum tanggal mulai baru.'
            ])->withInput();
        }
        $adaSiswaSetelahSelesai = Siswa::where('id_ppdb', $id)
            ->whereDate('created_at', '>', $request->tanggal_selesai)
            ->exists();
        if ($adaSiswaSetelahSelesai) {
            return back()->withErrors([
                'tanggal_selesai' => 'Sudah ada siswa yang mendaftar setelah batas tanggal selesai baru.'
            ])->withInput();
        }
        // Update mass assignment agar lebih rapi
        $data->update($validated);
        return back()->with('success', 'Data berhasil diubah');
    }
    // Lihat Detail Dihalaman PPDB
    public function lihat(Request $request)
    {
        // Ambil ID dari URL query parameter (?id=...)
        $id = $request->query('id');
        // 🌟 OPTIMASI: Cari gelombang, sekaligus hitung jumlah relasi siswa (menggunakan relasi siswas)
        // Jika ID tidak ditemukan, otomatis melempar error 404 yang aman.
        $gel = Ppdb::withCount('siswas')->findOrFail($id);

        // Ambil data siswa yang terikat dengan PPDB ini
        $siswa = Siswa::where('id_ppdb', $id)->get();
        return view('admin.PPDB.lihat', [
            'gel'        => $gel,
            'siswa'      => $siswa,
            'totalSiswa' => $gel->siswas_count // 🌟 Otomatis didapat dari withCount()
        ]);
    }
    // Eksport Exel Dihalaman Detail PPDB
    public function exportExcel($id)
    {
        return Excel::download(new UsersExport($id), 'pendaftar_' . $id . '.xlsx');
    }
    // Eksport PDF Dihalaman Dtail PPDB
    public function exportPdf($id)
    {
        $gel = Ppdb::findOrFail($id);

        // 🌟 OPTIMASI: Menggunakan nama relasi yang benar 'siswas' jika di model dinamakan 'siswas'
        $siswa = Siswa::where('id_ppdb', $id)->get();

        $pdf = Pdf::loadView('admin.PPDB.pdf', compact('siswa', 'gel'));
        return $pdf->download('pendaftar_' . $gel->gelombang . '.pdf');
    }
    // Update Data Siswa Baru Dihalaman PPDB
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        // 🌟 OPTIMASI VALIDASI: Menolak username kembar & menjaga integritas format nomor tlp
        $request->validate([
            'nama'         => 'required|string|max:255',
            'asal_sekolah' => 'required|string|max:255',
            'no_telepon'   => 'required|numeric',
            'alamat'       => 'required|string',
            'username'     => 'required|string|max:255|unique:siswas,username,' . $id . ',id', // Ubah nama tabel jika nama tabel user Anda bukan 'siswas'
            'password'     => 'nullable|string|min:6', // Password boleh kosong (nullable) jika tidak diganti
        ]);
        // UPDATE DATA TEXT
        $siswa->nama         = strtoupper($request->nama);
        $siswa->asal_sekolah = strtoupper($request->asal_sekolah);
        $siswa->no_telepon   = $request->no_telepon;
        $siswa->alamat       = $request->alamat;
        $siswa->username     = $request->username;
        // 🌟 AMAN & BARU: Logika eksekusi perubahan password jika diisi oleh admin di modal
        if ($request->filled('password')) {
            $siswa->password = Hash::make($request->password);
        }
        $siswa->save();
        return back()->with('success', 'Data biodata pendaftar berhasil diperbarui');
    }

// =========================== SISWA BARU =================================
    // Halaman Index Siswa Baru
    public function dataSiswa(Request $request)
    {
        // 1. Validasi input query parameter URL agar aman dari injection
        $request->validate([
            'periode_id' => 'nullable|string|max:50',
            'gelombang'  => 'nullable|integer'
        ]);

        // 2. Ambil semua list periode yang unik (distinct)
        $periodes = Ppdb::select('periode')->distinct()->get();

        // 3. Ambil periode aktif sebagai fallback default
        $periodeAktif = Ppdb::where('is_active', true)->select('periode')->first();
        $namaPeriodeAktif = $periodeAktif ? $periodeAktif->periode : null;

        // Tangkap periode pilihan user atau gunakan default periode aktif
        $periodeId = $request->get('periode_id', $namaPeriodeAktif);

        // Jika tidak ada periode aktif dan user belum memilih periode apa pun
        if (!$periodeId) {
            return view('admin.siswa.siswabaru', [
                'periodes' => $periodes,
                'gelombangs' => collect(),
                'siswas' => collect(),
                'periode' => 'Belum Ada Periode Aktif',
                'periodeId' => null,
                'gelombangId' => null,
                'gel' => null
            ]);
        }

        // 4. Ambil semua gelombang yang TERSEDIA HANYA di periode terpilih
        $gelombangs = Ppdb::where('periode', $periodeId)->get();

        // 5. Tangkap gelombang yang dipilih user
        $gelombangId = $request->get('gelombang');

        // 🌟 PERBAIKAN BUG KEBOCORAN: Pastikan gelombang yang dipilih memang bagian dari periode tersebut
        if ($gelombangId && !$gelombangs->contains('id', $gelombangId)) {
            $gelombangId = null; // Reset jika dipaksa lewat URL atau ganti dropdown periode
        }

        // 6. Query data siswa dengan Eager Loading untuk efisiensi memory
        $siswas = Siswa::query()
            ->when($gelombangId, function ($query) use ($gelombangId) {
                $query->where('id_ppdb', $gelombangId);
            }, function ($query) use ($periodeId, $gelombangs) {
                $ppdbIds = $gelombangs->pluck('id');
                $query->whereIn('id_ppdb', $ppdbIds);
            })
            ->latest()
            ->get();

        // 7. Tentukan target '$gel' untuk link export PDF & Excel
        $gel = $gelombangId
            ? $gelombangs->where('id', $gelombangId)->first()
            : $gelombangs->first();

        return view('admin.siswa.siswabaru', [
            'periodes'    => $periodes,
            'gelombangs'  => $gelombangs,
            'siswas'      => $siswas,
            'gel'         => $gel,
            'periode'     => $namaPeriodeAktif ?? $periodeId,
            'periodeId'   => $periodeId,
            'gelombangId' => $gelombangId
        ]);
    }
    public function updateStatus(Request $request)
    {
    // 🌟 PENGETATAN VALIDATION RULES
    $request->validate([
        'id' => 'required|integer|exists:siswas,id',
        'role' => 'required|in:siswa,pending'
    ]);

    DB::beginTransaction(); // 🌟 Amankan transaksi database dengan DB Transaction
    try {
        $siswa = Siswa::findOrFail($request->id);
        $oldRole = $siswa->role;
        $siswa->role = $request->role;
        $message = 'Status berhasil diperbarui!';

        // 🚀 KONDISI A: Verifikasi menjadi Siswa
        if ($request->role === 'siswa') {

            // 🌟 PROTEKSI BACKEND VALIDASI SKOR: Cegah kecurangan bypass AJAX browser

            if (($siswa->skor ?? 0) < 70) {
                throw ValidationException::withMessages([
                'id' => ["Siswa {$siswa->nama} tidak memenuhi syarat kelulusan tes (Skor: " . ($siswa->skor ?? 0) . ")."]
                ]);
            }

            // Alokasi Kelas Otomatis

            if (is_null($siswa->kelas_id)) {
                $kelasPalingSepi = Kelas::where('nama_kelas', 'like', 'X-%')
                ->withCount('siswas')
                ->orderBy('siswas_count', 'asc')
                ->first();


                if ($kelasPalingSepi) {
                    $siswa->kelas_id = $kelasPalingSepi->id;
                    $message = 'Siswa diverifikasi! Otomatis ditempatkan di ' . $kelasPalingSepi->nama_kelas;
                } else {
                    $message = 'Status diperbarui menjadi siswa, tetapi sistem gagal menemukan kelas berawalan "X".';
                }
            }
            // Sinkronisasi Tagihan Keuangan Siswa Baru
            if ($oldRole === 'pending') {
                $pembayaran_aktif = Pembayaran::where(function($query) use ($siswa) {
                $query->where('kelas_id', $siswa->kelas_id)
                ->orWhereNull('kelas_id');
                })->get();

                foreach ($pembayaran_aktif as $pembayaran) {
                    PembayaranSiswa::firstOrCreate([
                        'pembayaran_id' => $pembayaran->id,
                        'siswa_id' => $siswa->id,
                    ], [
                        'nominal_dibayar' => 0,
                        'status' => 'Belum Lunas'
                    ]);
                }

                $message .= ' Serta seluruh tagihan iuran sekolah telah disinkronkan!';
            }
        }

        // 🔄 KONDISI B: Pembatalan Status kembali ke Pending

        elseif ($request->role === 'pending') {
            $siswa->kelas_id = null;

            // Opsional: Hapus rekam tagihan lama pendaftar jika status dibatalkan (Menjaga kebersihan DB)
            PembayaranSiswa::where('siswa_id', $siswa->id)->delete();
            $message = 'Verifikasi dibatalkan. Status kembali pending, alokasi kelas & data tagihan dibersihkan!';

        }

        $siswa->save();
        DB::commit(); // Simpan permanen jika sukses tanpa eror


        return response()->json([
            'success' => true,
            'message' => $message
        ]);


    } catch (ValidationException $e) {

        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => $e->errors()['id'][0] ?? 'Validasi gagal.'
        ], 422);

    } catch (Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Terjadi kesalahan server: ' . $e->getMessage()
        ], 500);

    }

    }
    // Eksport Exel Dihalaman Siswa Baru
    public function exportExcelSiswa($id)
    {
        return Excel::download(new SiswaExport($id), 'siswa_' . $id . '.xlsx');
    }
    // Eksport PDF Dihalaman Siswa Baru
    public function exportPdfSiswa($id)
    {
        $gel = Ppdb::findOrFail($id);
        $siswa = Siswa::where('id_ppdb', $id)->get();

        $asal = DB::table('siswas')
            ->join('ppdbs', 'siswas.id_ppdb', '=', 'ppdbs.id')
            ->where('ppdbs.is_active', true)
            ->select('asal_sekolah', DB::raw('COUNT(*) as total'))
            ->groupBy('asal_sekolah')
            ->orderBy('total', 'desc')
            ->get();

        $pdf = Pdf::loadView('admin.PPDB.pdfSiswa', compact('siswa', 'gel', 'asal'));
        return $pdf->download('pendaftar_' . $gel->gelombang . '.pdf');
    }

// ========================= SEMUA SISWA ========================
    public function indexsemua(Request $request)
    {
        // 1. Ambil semua kelas untuk pilihan Dropdown Filter & Form Input
        $daftar_kelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        // 2. Query Dasar dengan Eager Loading untuk mencegah N+1 Problem
        $query = Siswa::where('role', 'siswa')->with('kelas');

        // 3. Logika Filter Kelas
        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        // 4. Ambil datanya secara efisien
        $siswas = $query->latest()->get();

        return view('admin.siswa.semua', compact('siswas', 'daftar_kelas'));
    }

    public function storesemua(Request $request)
    {
        $request->validate([
            'nisn'       => 'required|numeric|unique:siswas,nisn',
            'nama'       => 'required|string|max:255',
            'jk'         => 'required|in:L,P',
            'username'   => 'required|alpha_num|unique:siswas,username|max:255',
            'password'   => 'required|string|min:6',
            'kelas_id'   => 'required|exists:kelas,id',
            'tahun'      => 'required|numeric|digits:4',
            'nama_ayah'  => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'alamat'     => 'required|string',
        ]);

        // Gunakan Database Transaction untuk keamanan data relasional
        DB::beginTransaction();
        try {
            // 1. Buat Data Siswa Baru
            $siswa = Siswa::create([
                'nisn'         => $request->nisn,
                'nama'         => strtoupper($request->nama),
                'jk'           => $request->jk,
                'username'     => strtolower($request->username),
                'password'     => Hash::make($request->password), // Lebih aman dibanding bcrypt() bawaan lama
                'kelas_id'     => $request->kelas_id,
                'role'         => 'siswa',
                'tahun'        => $request->tahun,
                'nama_ayah'    => strtoupper($request->nama_ayah),
                'no_telepon'   => $request->no_telepon,
                'asal_sekolah' => '-',
                'alamat'       => $request->alamat,
            ]);

            // 2. Ambil tarif pembayaran yang berlaku (Menggunakan Query Grouping agar aman)
            $tagihanBerlaku = DB::table('pembayarans')
                ->where(function($q) use ($siswa) {
                    $q->whereNull('kelas_id')
                      ->orWhere('kelas_id', $siswa->kelas_id);
                })->get();

            // 3. Generasikan tagihan otomatis
            if ($tagihanBerlaku->isNotEmpty()) {
                $insertData = [];
                foreach ($tagihanBerlaku as $tagihan) {
                    $insertData[] = [
                        'pembayaran_id'   => $tagihan->id,
                        'siswa_id'        => $siswa->id,
                        'nominal_dibayar' => 0,
                        'status'          => 'Belum Lunas',
                        'created_at'      => now(),
                        'updated_at'      => now(),
                    ];
                }
                DB::table('pembayaran_siswas')->insert($insertData); // Bulk Insert lebih cepat dibanding looping query langsung
            }

            DB::commit();
            return redirect()->back()->with('success', 'Siswa baru berhasil ditambahkan dan tagihan pembayaran otomatis dibuat!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Gagal menambahkan siswa: ' . $e->getMessage());
        }
    }

    public function import(Request $request)
    {
        $request->validate([
            'file_siswa' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file_siswa');
        $handle = fopen($file->getRealPath(), "r");

        // Lewati baris pertama jika itu adalah nama header teks
        $headers = fgetcsv($handle, 1000, ",");

        $importedCount = 0;
        $skippedCount = 0;

        DB::beginTransaction();
        try {
            // Membaca baris per baris berdasarkan urutan kolom (Sesuai panduan modal Anda)
            // Kolom 0: NISN, Kolom 1: Nama Lengkap, Kolom 2: JK, Kolom 3: Username, Kolom 4: ID Kelas (atau Nama Kelas)
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                if (empty($data[0]) || empty($data[1])) {
                    $skippedCount++;
                    continue; // Skip jika NISN atau Nama kosong
                }

                $nisn = trim($data[0]);
                $nama = trim($data[1]);
                $jk   = trim($data[2]);
                $username_raw = isset($data[3]) ? trim($data[3]) : null;
                $kelas_input  = isset($data[4]) ? trim($data[4]) : null;

                // Cek Duplikasi NISN di database agar tidak crash
                $isDuplicate = Siswa::where('nisn', $nisn)->exists();
                if ($isDuplicate) {
                    $skippedCount++;
                    continue;
                }

                // Normalisasi Jenis Kelamin
                $jk_clean = (strpos(strtolower($jk), 'perempuan') !== false || strtoupper($jk) == 'P') ? 'P' : 'L';

                // Cari kelas (Bisa berupa angka ID atau teks Nama Kelas jika menggunakan 'like')
                $kelasId = null;
                if (!empty($kelas_input)) {
                    if (is_numeric($kelas_input)) {
                        $kelas = Kelas::find($kelas_input);
                        $kelasId = $kelas ? $kelas->id : null;
                    } else {
                        $kelas = Kelas::where('nama_kelas', 'like', '%' . $kelas_input . '%')->first();
                        $kelasId = $kelas ? $kelas->id : null;
                    }
                }

                // Generate Username otomatis jika kolom username kosong di CSV
                $username = !empty($username_raw) ? strtolower($username_raw) : strtolower(explode(' ', $nama)[0]) . rand(10, 99);

                // Pastikan username unik
                if (Siswa::where('username', $username)->exists()) {
                    $username = $username . rand(1, 9);
                }

                // Buat Siswa Baru
                $siswaBaru = Siswa::create([
                    'nisn'         => $nisn,
                    'nama'         => strtoupper($nama),
                    'jk'           => $jk_clean,
                    'username'     => $username,
                    'password'     => Hash::make('12345678'), // Default password aman
                    'kelas_id'     => $kelasId,
                    'role'         => 'siswa',
                    'tahun'        => date('Y'),
                    'nama_ayah'    => '-',
                    'no_telepon'   => '-',
                    'asal_sekolah' => '-',
                    'alamat'       => '-',
                ]);

                // Generasikan Tagihan Jika Siswa memiliki Kelas
                if ($siswaBaru->kelas_id) {
                    $tagihanBerlaku = DB::table('pembayarans')
                        ->where(function($q) use ($siswaBaru) {
                            $q->whereNull('kelas_id')
                              ->orWhere('kelas_id', $siswaBaru->kelas_id);
                        })->get();

                    if ($tagihanBerlaku->isNotEmpty()) {
                        $insertData = [];
                        foreach ($tagihanBerlaku as $tagihan) {
                            $insertData[] = [
                                'pembayaran_id'   => $tagihan->id,
                                'siswa_id'        => $siswaBaru->id,
                                'nominal_dibayar' => 0,
                                'status'          => 'Belum Lunas',
                                'created_at'      => now(),
                                'updated_at'      => now(),
                            ];
                        }
                        DB::table('pembayaran_siswas')->insert($insertData);
                    }
                }
                $importedCount++;
            }

            fclose($handle);
            DB::commit();

            return redirect()->back()->with('success', "$importedCount data siswa berhasil diimport. ($skippedCount data dilewati/duplikat).");

        } catch (\Exception $e) {
            fclose($handle);
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }

    public function updatesemua(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nisn'       => 'required|numeric|unique:siswas,nisn,' . $id,
            'nama'       => 'required|string|max:255',
            'jk'         => 'required|in:L,P',
            'username'   => 'required|alpha_num|unique:siswas,username,' . $id . '|max:255',
            'password'   => 'nullable|string|min:6',
            'kelas_id'   => 'required|exists:kelas,id',
            'tahun'      => 'required|numeric|digits:4',
            'nama_ayah'  => 'required|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'alamat'     => 'nullable|string',
        ]);

        $data = [
            'nisn'       => $request->nisn,
            'nama'       => strtoupper($request->nama),
            'jk'         => $request->jk,
            'username'   => strtolower($request->username),
            'kelas_id'   => $request->kelas_id,
            'tahun'      => $request->tahun,
            'nama_ayah'  => strtoupper($request->nama_ayah),
            'no_telepon' => $request->no_telepon,
            'alamat'     => $request->alamat ?? '-',
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $siswa->update($data);

        return redirect()->back()->with('success', 'Data siswa ' . $siswa->nama . ' berhasil diperbarui!');
    }

    public function exportPdfsemua(Request $request)
    {
        // 1. Jalankan logika query dengan Join Tabel Kelas
        $query = Siswa::query()
            ->select('siswas.*') // Ambil kolom milik siswa saja agar ID tidak bentrok
            ->join('kelas', 'siswas.kelas_id', '=', 'kelas.id')
            ->where('siswas.role', 'siswa')
            ->with('kelas');

        if ($request->filled('kelas_id')) {
            $query->where('siswas.kelas_id', $request->kelas_id);
        }

        // UBAH BARIS INI: Urutkan dari kelas terkecil (X 1) ke terbesar, lalu urutkan nama siswanya
        $siswas = $query->orderBy('kelas.nama_kelas', 'asc')
                        ->orderBy('siswas.nama', 'asc')
                        ->get();

        // 2. Load view khusus untuk cetak PDF
        $pdf = Pdf::loadView('admin.siswa.semuasiswapdf', compact('siswas'));

        // 3. Download file PDF-nya
        return $pdf->download('laporan-data-siswa-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcelsemua(Request $request)
    {
        ini_set('max_execution_time', 300);

        // Ambil kelas_id dari request jika ada filter yang aktif
        $kelas_id = $request->get('kelas_id');

        // Beri nama file otomatis dengan tanggal hari ini
        $nama_file = 'laporan-data-siswa-' . now()->format('Y-m-d') . '.xlsx';

        // Proses download excel menggunakan class SiswaExport yang membawa parameter filter
        return Excel::download(new SemuaExport($kelas_id), $nama_file);
    }

// =================== KALENDER AKADEMIK ===================
    public function indexkalender()
    {
        // Menggunakan select() untuk menghemat memori server jika data sudah ribuan
        $agendas = KalenderAkademik::select(['id', 'kegiatan', 'tanggal_mulai', 'tanggal_selesai', 'keterangan', 'warna_kategori'])
            ->orderBy('tanggal_mulai', 'asc')
            ->get();

        return view('admin.main.kalender', compact('agendas'));
    }

    // Proses Simpan Agenda Baru
    public function storekalender(Request $request)
    {
        $validated = $request->validate([
            'kegiatan'        => 'required|string|max:255',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'keterangan'      => 'nullable|string|max:1000',
            'warna_kategori'  => 'required|string|in:bg-primary,bg-success,bg-danger,bg-warning text-dark', // Keamanan: kunci pilihan warna
        ], [
            'kegiatan.required'        => 'Nama kegiatan wajib diisi.',
            'tanggal_mulai.required'   => 'Tanggal mulai harus ditentukan.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh mendahului tanggal mulai.',
            'warna_kategori.required'  => 'Label warna wajib dipilih.'
        ]);

        // Mengatasi bug string kosong "" menjadi NULL agar MySQL tidak crash
        $validated['tanggal_selesai'] = $request->filled('tanggal_selesai') ? $request->tanggal_selesai : null;

        // Aman dari manipulasi mass-assignment karena hanya menyimpan yang lolos validasi
        KalenderAkademik::create($validated);

        return redirect()->back()->with('success', 'Agenda Kalender Akademik berhasil ditambahkan!');
    }

    // Proses Update Agenda
    public function updatekalender(Request $request, $id)
    {
        $agenda = KalenderAkademik::findOrFail($id);

        $validated = $request->validate([
            'kegiatan'        => 'required|string|max:255',
            'tanggal_mulai'   => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'keterangan'      => 'nullable|string|max:1000',
            'warna_kategori'  => 'required|string|in:bg-primary,bg-success,bg-danger,bg-warning text-dark',
        ], [
            'kegiatan.required'        => 'Nama kegiatan wajib diisi.',
            'tanggal_mulai.required'   => 'Tanggal mulai harus ditentukan.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh mendahului tanggal mulai.'
        ]);

        // Sinkronisasi data tanggal kosong ke null
        $validated['tanggal_selesai'] = $request->filled('tanggal_selesai') ? $request->tanggal_selesai : null;

        $agenda->update($validated);

        return redirect()->back()->with('success', 'Agenda Kalender berhasil diperbarui!');
    }

    // Proses Hapus Agenda
    public function destroykalender($id)
    {
        $agenda = KalenderAkademik::findOrFail($id);
        $agenda->delete();

        return redirect()->back()->with('success', 'Agenda Kalender berhasil dihapus!');
    }

   public function importSiswa(Request $request)
    {
        // 1. Validasi file yang diunggah wajib berupa format excel/csv
        $request->validate([
            'file_siswa' => 'required|mimes:xlsx,xls,csv|max:2048'
        ], [
            'file_siswa.mimes' => 'Format file harus berupa .xlsx, .xls, atau .csv',
            'file_siswa.max' => 'Ukuran file maksimal adalah 2MB'
        ]);

        try {
            // 2. 🟢 BYPASS LIMITASI WAKTU & RAM (Agar tidak error 30 detik meskipun mengunggah > 100 data)
            if (function_exists('set_time_limit')) {
                @set_time_limit(0); // Set tanpa batas waktu eksekusi
            }
            @ini_set('max_execution_time', 0);
            @ini_set('memory_limit', '512M'); // Sediakan ruang RAM yang cukup

            // 3. 🟢 TURUNKAN ROUNDS BCRYPT (Membuat proses hash password NISN secepat kilat)
            config(['hashing.bcrypt.rounds' => 4]);

            // 4. Eksekusi import data menggunakan class SiswaImport
            Excel::import(new SiswaImport, $request->file('file_siswa'));

            return redirect()->back()->with('success', 'Data siswa berhasil di-import massal!');
        } catch (\Exception $e) {
            // Menangkap error jika struktur excel berantakan atau ada gangguan database
            return redirect()->back()->with('error', 'Terjadi kesalahan saat import data: ' . $e->getMessage());
        }
    }

    public function importGuru(Request $request)
    {
        // Validasi input file sesuai name="file_guru" di modal
        $request->validate([
            'file_guru' => 'required|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file_guru.required' => 'Pilih file terlebih dahulu!',
            'file_guru.mimes'    => 'Format file harus berekstensi .xlsx, .xls, atau .csv',
            'file_guru.max'      => 'Ukuran file maksimal adalah 2MB',
        ]);

        try {
            // Proses import file lewat class GuruImport
            Excel::import(new GuruImport, $request->file('file_guru'));

            return redirect()->back()->with('success', 'Massal data guru berhasil di-import! Username & Password akun log masuk telah dibuat otomatis.');

        } catch (\Exception $e) {
            // Jika gagal (misal struktur kolom excel salah)
            return redirect()->back()->withErrors(['error' => 'Gagal membaca file. Pastikan format kolom sesuai ketentuan. Error: ' . $e->getMessage()]);
        }
    }

    public function indexbrod()
    {
        $broadcasts = Broadcast::latest()->get();
        return view('admin.broadcast.index', compact('broadcasts'));
    }

    // 2. Simpan Data Broadcast Baru dari Modal Popup
    public function storebrod(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:150',
            'isi'   => 'required|string',
        ], [
            'judul.required' => 'Judul broadcast tidak boleh kosong!',
            'isi.required'   => 'Isi pesan broadcast tidak boleh kosong!',
        ]);

        try {
            Broadcast::create([
                'judul' => $request->judul,
                'isi'   => $request->isi,
            ]);

            return redirect()->route('admin.broadcast.index')->with('success', 'Pesan broadcast berhasil dikirim ke seluruh guru!');
        } catch (\Exception $e) {
            Log::error('Gagal broadcast: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat mengirim pesan.');
        }
    }

    // 3. Hapus Riwayat Broadcast
    public function destroybrod($id)
    {
        try {
            $broadcast = Broadcast::findOrFail($id);
            $broadcast->delete();

            return redirect()->route('admin.broadcast.index')->with('success', 'Riwayat broadcast berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Gagal hapus broadcast: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data.');
        }
    }

    public function absenpiketadmin(Request $request)
    {
        // 1. Tangkap input rentang tanggal (default: awal bulan ini s/d hari ini)
        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

        // 2. Ambil data absensi piket
        $laporanTerlambat = AbsensiPiket::with(['siswa.kelas', 'guru'])
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // 3. Proses data untuk menghitung "Lama Keterlambatan", "Nama Hari", & "Nilai"
        foreach ($laporanTerlambat as $row) {
            $jamMasukSekolah = Carbon::parse($row->tanggal)->setTime(7, 0, 0);
            $jamDicatat = Carbon::parse($row->created_at);

            // Hitung selisih menit jika jam dicatat lebih dari jam masuk sekolah
            if ($jamDicatat->greaterThan($jamMasukSekolah)) {
                $selisihMenit = $jamMasukSekolah->diffInMinutes($jamDicatat);
                $menitBulat = round($selisihMenit);

                $row->lama_keterlambatan = $menitBulat . ' Menit';

                // LOGIKA PENILAIAN BARU:
                if ($menitBulat >= 0 && $menitBulat <= 5) {
                    $row->nilai_keterlambatan = 0.5;
                } elseif ($menitBulat >= 6 && $menitBulat <= 10) {
                    $row->nilai_keterlambatan = 1;
                } elseif ($menitBulat >= 11 && $menitBulat <= 30) {
                    $row->nilai_keterlambatan = 1.5;
                } else { // di atas 30 menit
                    $row->nilai_keterlambatan = 2;
                }

            } else {
                $row->lama_keterlambatan = 'Tepat Waktu';
                $row->nilai_keterlambatan = 0; // Nilai jika tidak terlambat
            }

            // Terjemahkan nama hari ke Bahasa Indonesia
            $namaHariEnglish = Carbon::parse($row->tanggal)->format('l');
            $daftarHari = [
                'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
            ];
            $row->nama_hari = $daftarHari[$namaHariEnglish] ?? $namaHariEnglish;
        }

        return view('admin.laporan.terlambat', compact('laporanTerlambat', 'tanggalMulai', 'tanggalSelesai'));
    }

    public function exportExcelabsenpiket(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

        return Excel::download(
            new LaporanTerlambatExport($tanggalMulai, $tanggalSelesai),
            "Laporan-Keterlambatan_{$tanggalMulai}_to_{$tanggalSelesai}.xlsx"
        );
    }

    public function exportPdfabsenpiket(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
        $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

        $laporanTerlambat = AbsensiPiket::with(['siswa.kelas', 'guru'])
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Proses data (sama persis dengan fungsi index utama Anda)
        foreach ($laporanTerlambat as $row) {
            $jamMasukSekolah = Carbon::parse($row->tanggal)->setTime(7, 0, 0);
            $jamDicatat = Carbon::parse($row->created_at);

            if ($jamDicatat->greaterThan($jamMasukSekolah)) {
                $menitBulat = round($jamMasukSekolah->diffInMinutes($jamDicatat));
                $row->lama_keterlambatan = $menitBulat . ' Menit';

                if ($menitBulat >= 0 && $menitBulat <= 5) { $row->nilai_keterlambatan = 0.5; }
                elseif ($menitBulat >= 6 && $menitBulat <= 10) { $row->nilai_keterlambatan = 1; }
                elseif ($menitBulat >= 11 && $menitBulat <= 30) { $row->nilai_keterlambatan = 1.5; }
                else { $row->nilai_keterlambatan = 2; }
            } else {
                $row->lama_keterlambatan = 'Tepat Waktu';
                $row->nilai_keterlambatan = 0;
            }

            $namaHariEnglish = Carbon::parse($row->tanggal)->format('l');
            $daftarHari = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
            $row->nama_hari = $daftarHari[$namaHariEnglish] ?? $namaHariEnglish;
        }

        // Load view khusus cetak PDF dengan orientasi Landscape
        $pdf = Pdf::loadView('admin.laporan.pdf_terlambat', compact('laporanTerlambat', 'tanggalMulai', 'tanggalSelesai'))
                ->setPaper('a4', 'landscape');

        return $pdf->download("Laporan-Keterlambatan_{$tanggalMulai}_to_{$tanggalSelesai}.pdf");
    }
}
