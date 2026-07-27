<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Siswa\SiswaController;
use App\Http\Controllers\Guru\TugasController;
use App\Http\Controllers\Siswa\SiswaTugasController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\GuruManagementController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\KenaikanKelasController;
use App\Http\Controllers\Admin\SiswaBerprestasiController;
use App\Http\Controllers\Admin\KeunggulanController;
use App\Http\Controllers\Admin\SuratMasukController;
use App\Http\Controllers\Admin\SuratKeluarController;
use App\Http\Controllers\Admin\KlasifikasiSuratController;
use App\Http\Controllers\Admin\SuratController;
use App\Http\Controllers\KurikulumController;
use App\Http\Controllers\Guru\AbsensiKelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use App\Exports\SiswaExport;

// Profil Halaman Publik
Route::get('/', [ProfilController::class, 'awal'])->name('asal');
Route::get('/sambutan', [ProfilController::class, 'sambutan']);
Route::get('/visimisi', [ProfilController::class, 'visimisi']);
Route::get('/sejarah', [ProfilController::class, 'sejarah']);
Route::get('/struktur', [ProfilController::class, 'struktur']);
Route::get('/kepala', [ProfilController::class, 'kepala']);
Route::get('/saranaprasarana', [ProfilController::class, 'sarana'])->name('saranaprasarana');
Route::get('/berita/{id}', [ProfilController::class, 'show'])->name('berita.show');
Route::get('/muatanlokal', [ProfilController::class, 'muatanlokal'])->name('muatanlokal');
Route::get('/ekstra', [ProfilController::class, 'ekstra'])->name('ekstra');
Route::get('/pendaftaranSiswaBaru', [SiswaController::class, 'pendaftaranSiswaBaru'])->name('pendaftaran');
Route::get('/search-sekolah', [SiswaController::class, 'searchSekolah'])
    ->name('search.sekolah');
Route::post('/prosesSiswaBaru', [SiswaController::class, 'prosesSiswaBaru']);

// Login
Route::middleware(['guest:web,siswa,guru'])->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
});

// ==================== HALAMAN ADMIN ====================
// Hanya bisa dibuka oleh yang login sebagai ADMIN (guard: web)
Route::middleware(['auth:web'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/get-siswa-count', [AdminController::class, 'getSiswaCount'])->name('admin.get_siswa_count');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout.admin');
    Route::get('/editsambutan', [ProfilController::class, 'index'])->name('edit.sambutan');
    Route::post('/simpan-sambutan', [ProfilController::class, 'store'])->name('simpan.sambutan');
    Route::get('/editvisimisi', [ProfilController::class, 'editvisimisi'])->name('edit.visimisi');
    Route::get('/ppdb', [AdminController::class, 'ppdb'])->name('ppdb');
    Route::post('/ppdbproses', [AdminController::class, 'ppdbproses'])->name('ppdbproses');
    Route::get('/lihat', [AdminController::class, 'lihat']);
    Route::put('/siswa/{id}', [AdminController::class, 'update'])->name('siswa.update');
    Route::get('siswasemua/export-excel', [AdminController::class, 'exportExcelsemua']);
    Route::get('siswasemua/export-pdf', [AdminController::class, 'exportPdfsemua']);
    Route::get('/admin/psb/{id}/export-pdf', [AdminController::class, 'exportPdf'])->name('admin.psb.export.pdf');
    Route::get('/admin/psb/{id}/export-excel', [AdminController::class, 'exportExcel'])->name('admin.psb.export.excel');
    Route::get('/export-excel/{id}', function ($id) {
        return Excel::download(new UsersExport($id), 'users.xlsx');
    })->name('admin.psb.export.excel');
    // kode export siswa baru
    Route::get('/admin/siswa/{id}/export-pdf', [AdminController::class, 'exportPdfSiswa'])->name('admin.siswa.export.pdf');
    Route::get('/admin/siswa/{id}/export-excel', [AdminController::class, 'exportExcelSiswa'])->name('admin.siswa.export.excel');
    Route::get('/export-excel/siswa/{id}', function ($id) {
        return Excel::download(new SiswaExport($id), 'siswa.xlsx');
    })->name('admin.siswa.export.excel');

    Route::get('/admin/siswa/{id}/export-excel', [AdminController::class, 'exportExcelSiswa'])
        ->name('admin.siswa.export.excel');
    Route::post('/psbProsesEdit/{Psb}', [AdminController::class, 'psbProsesEdit']);
    Route::post('/storevisimisi', [ProfilController::class, 'storevisimisi'])->name('simpan.visimisi');
    Route::get('/editsejarah', [ProfilController::class, 'editsejarah'])->name('edit.sejarah');
    Route::post('/storesejarah', [ProfilController::class, 'storesejarah'])->name('simpan.sejarah');
    Route::get('/editsruktur', [ProfilController::class, 'editstruktur'])->name('edit.struktur');
    Route::post('/storestruktur', [ProfilController::class, 'storestruktur'])->name('simpan.struktur');
    Route::get('/editkepala', [ProfilController::class, 'editkepala'])->name('edit.kepala');
    Route::post('/storekepala', [ProfilController::class, 'storekepala'])->name('simpan.kepala');
    Route::get('/admin/berita', [AdminController::class, 'berita'])->name('admin.berita');
    Route::post('/admin/berita', [AdminController::class, 'store_berita'])->name('admin.berita.store');
    Route::put('/admin/berita/{id}', [AdminController::class, 'update_berita'])->name('admin.berita.update');
    Route::delete('/admin/berita/{id}', [AdminController::class, 'destroy_berita'])->name('admin.berita.delete');
    Route::get('admin/keunggulan', [KeunggulanController::class, 'index'])->name('admin.keunggulan.index');
    Route::post('admin/keunggulan', [KeunggulanController::class, 'store'])->name('admin.keunggulan.store');
    Route::put('admin/keunggulan/{id}', [KeunggulanController::class, 'update'])->name('admin.keunggulan.update');
    Route::delete('admin/keunggulan/{id}', [KeunggulanController::class, 'destroy'])->name('admin.keunggulan.delete');
    Route::get('/admin/siswa-baru', [AdminController::class, 'dataSiswa'])
        ->name('admin.siswa');
    Route::post('/siswa/update-status', [AdminController::class, 'updateStatus'])
        ->name('siswa.updateStatus');
    Route::post('siswasemua/update/{id}', [AdminController::class, 'updatesemua'])->name('siswa.update.semua');
// ================ KALENDER AKADEMIK =======================
    Route::get('admin/kalender', [AdminController::class, 'indexkalender'])->name('admin.kalender.index');
    Route::post('admin/kalender/store', [AdminController::class, 'storekalender'])->name('admin.kalender.store');
    Route::post('admin/kalender/update/{id}', [AdminController::class, 'updatekalender'])->name('admin.kalender.update');
    Route::delete('admin/kalender/delete/{id}', [AdminController::class, 'destroykalender'])->name('admin.kalender.delete');

// ================== PEMBAYARAN ==============================
    Route::get('admin/pembayaran', [PembayaranController::class, 'indexAdmin'])->name('admin.pembayaran');
    Route::post('admin/pembayaran/store', [PembayaranController::class, 'store']);
    Route::get('admin/pembayaran/detail/{id}', [PembayaranController::class, 'detailPembayaran']);
    Route::post('admin/pembayaran/update-bayar/{id}', [PembayaranController::class, 'updateBayar']);
    // Letakkan di dalam grup middleware auth/admin Anda
    Route::get('/admin/laporan-pembayaran', [PembayaranController::class, 'laporanIndex'])->name('admin.laporan.index');
    Route::get('/admin/laporan-pembayaran/pdf', [PembayaranController::class, 'downloadPDF'])->name('admin.laporan.pdf');
    Route::get('/admin/laporan-pembayaran/excel', [PembayaranController::class, 'downloadExcel'])->name('admin.laporan.excel');

// ================== MODUL SURAT MENYURAT ==============================
    // 1. Rute Klasifikasi Surat (Master Kode)
    Route::get('admin/klasifikasi-surat', [KlasifikasiSuratController::class, 'index'])->name('admin.klasifikasi.index');
    Route::post('admin/klasifikasi-surat/store', [KlasifikasiSuratController::class, 'store'])->name('admin.klasifikasi.store');

    // 2. Rute Surat Masuk & Disposisi
    Route::get('admin/surat-masuk', [SuratMasukController::class, 'index'])->name('admin.surat-masuk.index');
    Route::post('admin/surat-masuk/store', [SuratMasukController::class, 'store'])->name('admin.surat-masuk.store');
    Route::post('admin/surat-masuk/{id}/disposisi', [SuratMasukController::class, 'disposisi'])->name('admin.surat-masuk.disposisi');

    // 3. Rute Surat Keluar
    Route::get('admin/surat-keluar', [SuratKeluarController::class, 'index'])->name('admin.surat-keluar.index');
    Route::post('admin/surat-keluar/store', [SuratKeluarController::class, 'store'])->name('admin.surat-keluar.store');
    Route::post('admin/surat-keluar/{id}/approve', [SuratKeluarController::class, 'approve'])->name('admin.surat-keluar.approve');
    Route::get('admin/surat-keluar/{id}/preview', [SuratKeluarController::class, 'previewPdf'])->name('admin.surat-keluar.preview');

    // Rute untuk menampilkan halaman edit surat (GET)
    Route::get('/surat-keluar/{id}/edit', [SuratKeluarController::class, 'edit'])->name('surat-keluar.edit');

    // Rute untuk memproses simpan hasil editan (PUT)
    Route::put('/surat-keluar/{id}/update', [SuratKeluarController::class, 'update'])->name('surat-keluar.update');

// =======================KURIKULUM & MAPEL==============================
    Route::resource('mapel', MataPelajaranController::class);

// ========================== JADWAL =====================================

    Route::get('/admin/jadwal', [JadwalController::class, 'index'])->name('admin.jadwal.index');
    Route::post('/admin/jadwal/generate', [JadwalController::class, 'generateOtomatis'])->name('admin.jadwal.generate');
    Route::put('/admin/jadwal/update/{id}', [JadwalController::class, 'update'])->name('admin.jadwal.update');
    Route::delete('/jadwal/bersihkan', [App\Http\Controllers\Admin\JadwalController::class, 'bersihkanJadwal'])->name('jadwal.bersihkan');

    // Route untuk proses Import Excel
    Route::post('/admin/jadwal/import', [JadwalController::class, 'importExcel'])->name('admin.jadwal.import');
    Route::post('/admin/gurusemua/import', [AdminController::class, 'importGuru']);

    //=====================acount setting =========================
    Route::put('/account/update', [AdminController::class, 'updateadmin'])->name('account.update');
// ===========================ABSEN-==================================
Route::get('/admin/laporan-keterlambatan', [AdminController::class, 'absenpiketadmin'])->name('admin.laporan.terlambat');
Route::get('/admin/laporan-keterlambatan/excel', [AdminController::class, 'exportExcelabsenpiket'])->name('admin.laporan.terlambat.excel');
Route::get('/admin/laporan-keterlambatan/pdf', [AdminController::class, 'exportPdfabsenpiket'])->name('admin.laporan.terlambat.pdf');

// ================== kenaikan kelas ====================
Route::get('/kenaikan-kelas', [KenaikanKelasController::class, 'index'])->name('kenaikan-kelas.index');
    Route::get('/kenaikan-kelas/get-siswa/{kelasId}', [KenaikanKelasController::class, 'getSiswaByKelas'])->name('kenaikan-kelas.get-siswa');
    Route::post('/kenaikan-kelas/proses', [KenaikanKelasController::class, 'proses'])->name('kenaikan-kelas.proses');

    // ======================Tahun Ajaran ==========================
    Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index'])->name('tahun-ajaran.index');
    Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store'])->name('tahun-ajaran.store');
    Route::post('/tahun-ajaran/set-aktif/{id}', [TahunAjaranController::class, 'setAktif'])->name('tahun-ajaran.set-aktif');

    // ======================Alumni=================================
    Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
    Route::delete('/alumni/{id}', [AlumniController::class, 'destroy'])->name('alumni.destroy');

    // ==================== EDIT DI WEB.PHP ====================
    Route::prefix('admin')->name('admin.')->group(function() {
        Route::resource('siswa-berprestasi', SiswaBerprestasiController::class)->except(['create', 'show', 'edit']);
        Route::resource('kelas', KelasController::class)->except(['create', 'show', 'edit']);
        Route::resource('guru', GuruManagementController::class)->except(['create', 'show', 'edit']);


        // 🌟 TAMBAHKAN ->name('siswasemua') DI SINI
        Route::get('/siswasemua', [AdminController::class, 'indexsemua'])->name('siswasemua');

        // Proses input manual siswa
        Route::post('/siswasemua/store', [AdminController::class, 'storesemua']);
        Route::get('/laporan-absensi', [App\Http\Controllers\Admin\LaporanAbsensiController::class, 'index'])->name('laporan.absensi');

        Route::get('/laporan-absensi/pdf', [App\Http\Controllers\Admin\LaporanAbsensiController::class, 'exportPdf'])->name('laporan.absensi.pdf');
        Route::get('/laporan-absensi/excel', [App\Http\Controllers\Admin\LaporanAbsensiController::class, 'exportExcel'])->name('laporan.absensi.excel');
        // Proses import data massal lewat CSV/Excel
        Route::post('/siswasemua/import', [AdminController::class, 'importSiswa']);
        Route::post('/mapel/import', [MataPelajaranController::class, 'import'])->name('mapel.import');
    });

});

// ==================== HALAMAN SISWA ====================
// Hanya bisa dibuka oleh yang login sebagai SISWA (guard: siswa)
Route::middleware(['auth:siswa'])->group(function () {
    Route::get('/siswa/dashboard', [SiswaController::class, 'index'])->name('siswa.dashboard');
    Route::post('/ujian-submit', [SiswaController::class, 'submit'])->name('ujian.submit');
    Route::post('/logout/siswa', [AuthController::class, 'logout'])->name('logout.siswa');
    Route::post('/siswa/update-profile', [SiswaController::class, 'updateprofil'])
        ->name('siswa.update.profile');
    Route::get('/absensi', [App\Http\Controllers\Siswa\AbsensiSiswaController::class, 'index'])->name('siswa.absensi.index');

    // ====================Tugas=============================

    // Route Siswa untuk Tugas
    Route::get('/siswa/tugas', [SiswaTugasController::class, 'index'])->name('siswa.tugas.index');
    Route::get('/siswa/tugas/{id}/kerjakan', [SiswaTugasController::class, 'kerjakan'])->name('siswa.tugas.kerjakan');

    // Route untuk menampung submit jawaban akhir siswa (Akan kita buat fungsi store di langkah berikutnya)
    Route::post('/siswa/tugas/{id}/store', [SiswaTugasController::class, 'store'])->name('siswa.tugas.store');
});

// ==================== HALAMAN GURU ====================
// Hanya bisa dibuka oleh yang login sebagai GURU (guard: guru)
Route::middleware(['auth:guru'])->group(function () {
    Route::get('/guru/dashboard', [GuruManagementController::class, 'indexguru'])->name('guru.dashboard');
    Route::get('/logout/guru', [AuthController::class, 'logout'])->name('logout.guru');
    // Route untuk mengarahkan ke halaman absensi piket baru
    Route::get('/guru/absensi-piket', [GuruManagementController::class, 'absenpiket'])->name('guru.piket.absensi');
    Route::get('/laporan-absensi/pdf', [App\Http\Controllers\Guru\AbsensiKelasController::class, 'exportPdf'])->name('guru.laporan.absensi.pdf');
        Route::get('/laporan-absensi/excel', [App\Http\Controllers\Guru\AbsensiKelasController::class, 'exportExcel'])->name('guru.laporan.absensi.excel');
    Route::get('/absensi-wali', [GuruManagementController::class, 'absenwali'])->name('guru.wali.absensi');
    Route::post('/guru/update-profile', [GuruManagementController::class, 'updateprofil'])
        ->name('guru.update.profile');
    Route::get('/guru/index', [AbsensiKelasController::class, 'index'])->name('guru.absen.kelas');
    Route::post('/guru/store-absen-kelas', [AbsensiKelasController::class, 'store'])->name('guru.absensi.store');
    // API untuk ambil data siswa (Autocomplete)
    Route::get('/guru/piket/cari-siswa', [GuruManagementController::class, 'cariSiswa'])->name('guru.piket.cari_siswa');

    // Simpan Absen Piket
    Route::post('/guru/piket/simpan-absen', [GuruManagementController::class, 'storeabsenpiket'])->name('guru.piket.store');

    // ======================tugas=================================
    Route::get('/tugas', [TugasController::class, 'index'])->name('tugas.index');

    // Proses menyimpan tugas baru & trigger generate soal via Groq AI
    Route::post('/tugas/simpan', [TugasController::class, 'store'])->name('tugas.store');

    // Halaman preview/detail soal yang berhasil dibuat/digenerate
    Route::get('/guru/tugas', [TugasController::class, 'index'])->name('tugas.index');
    Route::post('/guru/tugas/store', [TugasController::class, 'store'])->name('tugas.store');
    Route::get('/tugas/{id}/soal', [TugasController::class, 'showSoal'])->name('tugas.soal'); // Jika Anda memiliki method showSoal
    Route::get('/tugas/{id}/review', [TugasController::class, 'reviewSoal'])->name('tugas.review');
    Route::put('/tugas/{id}/publish', [TugasController::class, 'publishtugas'])->name('tugas.publish');
    Route::put('/tugas/{id}/save-draft', [TugasController::class, 'saveDraft'])->name('tugas.saveDraft');
Route::get('/walikelas/nilai-kelas', [TugasController::class, 'menuWaliKelas'])
    ->name('walikelas.nilai_kelas');
    Route::get('/walikelas/export-excel/{mapel_id}/{kelas_id}', [TugasController::class, 'exportExcelWaliKelas'])
    ->name('walikelas.export_excel');
    // 2. Monitoring Pengumpulan & Koreksi Lembar Kerja Siswa
    // Menampilkan daftar siswa yang mengumpulkan tugas berdasarkan ID Tugas
   // 🔄 KODE YANG BENAR (Mengirimkan ID Tugas DAN ID Siswa)
Route::post('/tugas/{tugas_id}/kirim-walikelas', [TugasController::class, 'kirimKeWaliKelas'])
    ->name('tugas.kirim_walikelas');
    // Route untuk melihat tabel daftar siswa satu kelas (Tombol dari halaman index utama)
Route::get('/tugas/{tugas_id}/list-pengumpulan', [TugasController::class, 'listPengumpulan'])
    ->name('tugas.list_pengumpulan');

// Route untuk melihat lembar detail jawaban siswa (Tombol dari halaman list pengumpulan)
Route::get('/tugas/{tugas_id}/pengumpulan/{siswa_id}', [TugasController::class, 'detailPengumpulan'])
    ->name('tugas.pengumpulan');

    // Halaman detail lembar jawaban siswa untuk dikoreksi manual/override nilai AI
    // 💡 Parameter URL disesuaikan dengan isi Controller ($tugasSiswaId)
    Route::get('/pengumpulan/{tugas_siswa_id}/koreksi', [TugasController::class, 'reviewJawaban'])->name('tugas.review_jawaban');

    // Proses update nilai secara manual oleh guru (Override)
    // 💡 Menggunakan PUT sesuai form override Anda dan mencocokkan parameter controller
    Route::put('/pengumpulan/{tugas_siswa_id}/update-nilai', [TugasController::class, 'updateNilaiManual'])->name('tugas.override_nilai');

    // 3. Rekapitulasi Nilai Akhir (Sudah Sesuai)
    Route::get('/guru/tugas/{id}/nilai', [TugasController::class, 'nilaiSiswa'])->name('tugas.nilai');
    Route::get('/guru/tugas/{tugas_id}/nilai/{tugas_siswa_id}/detail', [TugasController::class, 'detailNilaiSiswa'])->name('tugas.nilai.detail');
});

// ===================== GANTI PASSWORD ================================
Route::get('/forgot-password', [AuthController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
// Route untuk menampilkan halaman input password baru (Wajib bernama 'password.reset')
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
// Route untuk memproses update password baru ke database
Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');
