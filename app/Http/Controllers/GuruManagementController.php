<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Carbon\Carbon;
use App\Models\AbsensiPiket;
use App\Models\Siswa;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;
use App\Models\Kelas;
use App\Models\MataPelajaran; // [BARU] Wajib dipanggil agar $mapels = MataPelajaran::all() tidak error
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Imports\GuruImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\Rule;
use App\Models\KalenderAkademik;

class GuruManagementController extends Controller
{
    public function index()
    {
        // Menggunakan eager loading 'mataPelajarans' agar query database lebih ringan
        $gurus = Guru::with('mataPelajarans')->latest()->get();
        $mapels = MataPelajaran::all(); // Ambil semua data mapel untuk isi checkbox

        return view('admin.guru.index', compact('gurus', 'mapels'));
    }

    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'kode_guru'        => 'required|string|max:255',
            'nama'        => 'required|string|max:255',
            'nip'         => 'nullable|string|max:50|unique:gurus,nip',
            'mapel_ids'   => 'nullable|array', // [DIUBAH] Validasi wajib berupa array checkbox
            'mapel_ids.*' => 'exists:mata_pelajarans,id', // [BARU] Pastikan ID mapel benar-benar ada di database
            'username'    => 'required|string|alpha_dash|max:50|unique:gurus,username',
            'password'    => 'required|string|min:6',
        ], [
            'username.unique'      => 'Username sudah digunakan oleh guru lain.',
            'username.alpha_dash'  => 'Username hanya boleh berisi huruf, angka, strip (-), dan garis bawah (_).',
            'nip.unique'           => 'NIP/NIY sudah terdaftar di sistem.',
            'mapel_ids.required'   => 'Silakan pilih minimal satu mata pelajaran.', // Pesan error custom
        ]);

        // Simpan data guru terlebih dahulu ke dalam variabel $guru
        $guru = Guru::create([
            'kode_guru'     => $request->kode_guru,
            'nama'     => $request->nama,
            'nip'      => $request->nip,
            // 'mapel' => $request->mapel, <-- [DIHAPUS] karena kolom ini sudah tidak dipakai
            'username' => strtolower($request->username),
            'password' => Hash::make($request->password),
        ]);

        if($request->mapel_ids != null){
            // [BARU] Simpan relasi/checkbox mapel ke tabel guru_mapel
            $guru->mataPelajarans()->sync($request->mapel_ids);
        }

        return redirect()->back()->with('success', 'Data Guru dan Akun berhasil dibuat!');
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'kode_guru'        => 'required|string|max:255',
            'nama'        => 'required|string|max:255',
            'nip'         => ['nullable', 'string', 'max:50', Rule::unique('gurus', 'nip')->ignore($guru->id)],
            'mapel_ids'   => 'nullable|array', // [DIUBAH] Validasi wajib berupa array
            'mapel_ids.*' => 'exists:mata_pelajarans,id',
            'username'    => ['required', 'string', 'alpha_dash', 'max:50', Rule::unique('gurus', 'username')->ignore($guru->id)],
            'password'    => 'nullable|string|min:6',
        ], [
            'mapel_ids.required' => 'Silakan pilih minimal satu mata pelajaran.',
        ]);

        $data = [
            'kode_guru'     => $request->kode_guru,
            'nama'     => $request->nama,
            'nip'      => $request->nip,
            // 'mapel' => $request->mapel, <-- [DIHAPUS]
            'username' => strtolower($request->username),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Update data biodata guru
        $guru->update($data);

        // [BARU] Sinkronisasi ulang relasi mapel di tabel guru_mapel
        // Fungsi sync() otomatis menghapus mapel lama dan menggantinya dengan centang yang baru
        $guru->mataPelajarans()->sync($request->mapel_ids);

        return redirect()->back()->with('success', 'Data Guru berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();
        // Catatan: relasi di tabel guru_mapel akan otomatis terhapus jika di migrasi Anda memakai onDelete('cascade')

        return redirect()->back()->with('success', 'Data Guru berhasil dihapus!');
    }

    public function indexguru()
    {
        $guruId = auth('guru')->id();

        // DEFINISIKAN variabel $sekarang terlebih dahulu agar bisa dipakai berulang
        $sekarang = \Carbon\Carbon::now();

        // Ambil hari ini dalam Bahasa Indonesia
        $daftarHari = [
            'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
        ];
        $hariIni = $daftarHari[$sekarang->format('l')]; // Menggunakan $sekarang

        // Ambil semua jadwal guru untuk hari ini
        $jadwal_hari_ini = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $guruId)
            ->where('hari', $hariIni)
            ->orderBy('waktu_mulai', 'asc')
            ->get();

        // Sekarang baris ini aman dari error undefined variable
        $tanggalHariIni = $sekarang->format('Y-m-d');

        foreach ($jadwal_hari_ini as $jadwal) {
            // Cari absensi berdasarkan kelas_id dan tanggal hari ini secara presisi
            $absenKelas = \App\Models\AbsensiKelas::with('guru')
                ->where('kelas_id', $jadwal->kelas_id)
                ->whereDate('tanggal', $tanggalHariIni)
                ->first();

            if ($absenKelas) {
                $jadwal->sudah_absen = true;
                $jadwal->diabsen_oleh = data_get($absenKelas, 'guru.nama', 'Guru');
            } else {
                $jadwal->sudah_absen = false;
                $jadwal->diabsen_oleh = null;
            }
        }

        $kalender_sekolah = \App\Models\KalenderAkademik::orderBy('tanggal_mulai', 'asc')->get();

        return view('guru.main.index', compact('kalender_sekolah', 'jadwal_hari_ini', 'hariIni'));
    }

    public function absenpiket()
    {
        // 2. Ambil data absensi piket
        $laporanTerlambat = AbsensiPiket::with(['siswa.kelas', 'guru'])
            ->where('tanggal', date('Y-m-d'))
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

        return view('guru.piket.index', compact('laporanTerlambat'));
    }
  // Fungsi Autocomplete dengan filter Role & include Kelas
    public function cariSiswa(Request $request)
    {
        $search = $request->get('term');

        // Cari siswa yang memiliki role 'siswa', relasikan dengan kelas
        $result = Siswa::with('kelas')
                        ->where(function($query) use ($search) {
                            $query->where('nama', 'LIKE', '%'. $search .'%')
                                  ->orWhere('nisn', 'LIKE', '%'. $search .'%');
                        })
                        ->where('role', 'siswa') // Aktifkan baris ini jika kolom role ada di tabel siswas
                        // Jika role ada di tabel users (melalui relasi), gunakan: ->whereHas('user', function($q){ $q->where('role', 'siswa'); })
                        ->take(10)
                        ->get();

        $response = [];
        foreach ($result as $siswa) {
            $namaKelas = $siswa->kelas ? $siswa->kelas->nama_kelas : 'Tanpa Kelas'; // Sesuaikan nama kolom kelas Anda (misal: nama_kelas / nama)
            $response[] = [
                'id' => $siswa->id,
                'value' => $siswa->nama,
                'label' => $siswa->nama . " (" . $namaKelas . " - " . $siswa->nisn . ")",
                'nama' => $siswa->nama,
                'nisn' => $siswa->nisn,
                'kelas' => $namaKelas
            ];
        }

        return response()->json($response);
    }

    public function storeabsenpiket(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required|exists:siswas,id',
            'keterangan' => 'nullable|string'
        ]);

        $guru = auth()->guard('guru')->user();

        if (!$guru) {
            return redirect()->back()->with('error', 'Sesi Anda telah habis. Silakan login kembali.');
        }

        $guruId = $guru->id; // Sesuaikan dengan login guru di sistem Anda

        // Cek apakah siswa sudah dicatat terlambat hari ini
        $sudahAbsen = AbsensiPiket::where('siswa_id', $request->siswa_id)
                                  ->where('tanggal', date('Y-m-d'))
                                  ->first();

        if ($sudahAbsen) {
            return redirect()->back()->with('error', 'Siswa tersebut sudah dicatat terlambat hari ini!');
        }

        // Karena ini khusus mencatat siswa terlambat masuk sekolah
        AbsensiPiket::create([
            'tanggal' => date('Y-m-d'),
            'guru_id' => $guruId,
            'siswa_id' => $request->siswa_id,
            'status' => 'Alfa', // Anda bisa set default 'Alfa' / 'Terlambat' sesuai enum tabel Anda
            'keterangan' => $request->keterangan ?? 'Terlambat masuk sekolah'
        ]);

        return redirect()->back()->with('success', 'Data siswa terlambat berhasil disimpan!');
    }

    public function absenwali(Request $request)
{
    $guru = auth()->guard('guru')->user();
    $guruId = $guru->id;

    // 1. Ambil data kelas yang diampu oleh guru ini (sebagai Wali Kelas)
    $daftarKelas = Kelas::where('guru_id', $guruId)->get();

    // Ambil semua ID kelas yang dimiliki guru ini untuk validasi query awal
    $kelasIds = $daftarKelas->pluck('id')->toArray();

    // Jika guru tersebut tidak mengampu kelas manapun, langsung kembalikan koleksi kosong
    if (empty($kelasIds)) {
        return view('guru.absensi.absenwali', [
            'daftarKelas' => collect([]),
            'laporanAbsensi' => collect([])
        ])->with('error', 'Anda tidak terdaftar sebagai wali kelas di kelas manapun.');
    }

    // 2. Inisialisasi Query Siswa (Default: Kunci hanya siswa milik wali kelas ini)
    $query = Siswa::query()->with('kelas')->whereIn('kelas_id', $kelasIds);

    // Jika filter kelas tertentu dipilih, pastikan kelas tersebut memang milik guru ini
    if ($request->filled('kelas_id')) {
        $query->where('kelas_id', $request->kelas_id);
    }

    // Ambil data rentang tanggal filter (default bulan ini jika tidak diisi)
    $tanggalMulai = $request->input('tanggal_mulai', date('Y-m-01'));
    $tanggalSelesai = $request->input('tanggal_selesai', date('Y-m-d'));

    // 3. Muat relasi detail absensi siswa yang di-filter berdasarkan rentang tanggal
    $query->with(['detailsAbsensi' => function ($q) use ($tanggalMulai, $tanggalSelesai) {
        // Asumsi relasi ke tabel absensi_kelas dinamakan 'absensiKelas' (sesuai kode Anda)
        $q->whereHas('absensiKelas', function ($subQ) use ($tanggalMulai, $tanggalSelesai) {
            $subQ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai]);
        });
    }]);

    // 4. Ambil data siswa diurutkan berdasarkan nama
    $laporanAbsensi = $query->orderBy('nama', 'asc')->get();

    return view('guru.absensi.absenwali', compact('daftarKelas', 'laporanAbsensi'));
}

    public function updateprofil(Request $request)
    {
        /** @var \App\Models\Siswa $user */
        $user = auth('guru')->user();

        // 1. Validasi Input
        $request->validate([
            'nip' => 'nullable|string|max:255',
            'nama' => 'required|string|max:255',
            'jk' => 'nullable',
            'username' => 'required|string|max:255|unique:gurus,username,' . $user->id,
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Batasi maks 2MB demi keamanan
        ]);

        // 2. Update Data Teks
        $user->nip = $request->nip;
        $user->nama = $request->nama;
        $user->jk = $request->jk;
        $user->username = $request->username;
        $user->no_telepon = $request->no_telepon;
        $user->alamat = $request->alamat;

        // 3. Proses Simpan Foto (Jika user mengunggah foto baru)
        if ($request->hasFile('foto')) {

            // Hapus foto lama di folder jika ada untuk menghemat ruang penyimpanan
            if ($user->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists('profile/' . $user->foto)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete('profile/' . $user->foto);
            }

            $file = $request->file('foto');

            // Buat nama file unik: contoh "171895000_5.jpg" (waktu_idSiswa.ekstensi)
            $namaFoto = time() . '_' . $user->id . '.' . $file->getClientOriginalExtension();

            // Simpan file fisik ke folder: storage/app/public/profile/
            $file->storeAs('profile', $namaFoto, 'public');

            // Masukkan nama file unik tersebut ke kolom foto di database
            $user->foto = $namaFoto;
        }

        // 4. Simpan perubahan ke Database
        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }
}
