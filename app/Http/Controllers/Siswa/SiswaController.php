<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Storage;
use App\Models\Ppdb;
use App\Models\Kelas;
use App\Models\PembayaranSiswa;
use App\Models\KalenderAkademik;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class SiswaController extends Controller
{
    public function indexBaru()
    {
        $siswas = Siswa::where('role', 'ppdb')->with('kelas')->get();
        $kelas = Kelas::all();

        return view('admin.siswa.siswabaru', compact('siswas', 'kelas'));
    }

    public function indexAktif()
    {
        $siswas = Siswa::where('role', 'siswa')->with('kelas')->get();
        $kelas = Kelas::all();
        return view('admin.siswa.aktif', compact('siswas', 'kelas'));
    }

    public function storeBaru(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jk' => 'required',
            'tahun' => 'required|numeric',
            'username' => 'required|unique:siswas,username|unique:users,email',
            'password' => 'required|min:6',
        ]);

        Siswa::create([
            'id_ppdb' => 'PPDB-' . $request->tahun . '-' . rand(1000, 9999),
            'nama' => $request->nama,
            'jk' => $request->jk,
            'tahun' => $request->tahun,
            'role' => 'ppdb',
            'nama_ayah' => $request->nama_ayah,
            'asal_sekolah' => $request->asal_sekolah,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success', 'Pendaftar Baru Berhasil Ditambahkan.');
    }

    public function storeAktif(Request $request)
    {
        $request->validate([
            'nisn' => 'required|unique:siswas,nisn',
            'nama' => 'required',
            'jk' => 'required',
            'kelas_id' => 'required',
            'tahun' => 'required|numeric',
            'username' => 'required|unique:siswas,username|unique:users,email',
            'password' => 'required|min:6',
        ]);

        // 1. Simpan data siswa baru
        $siswa = Siswa::create([
            'nisn' => $request->nisn,
            'nama' => $request->nama,
            'jk' => $request->jk,
            'kelas_id' => $request->kelas_id,
            'tahun' => $request->tahun,
            'role' => 'siswa',
            'nama_ayah' => $request->nama_ayah,
            'asal_sekolah' => $request->asal_sekolah,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        // 🌟 OPSI 2: OTOMATISASI TAGIHAN PEMBAYARAN SISWA BARU
        // Cari semua jenis pembayaran yang ditargetkan untuk kelas siswa ini ATAU pembayaran global (tanpa kelas)
        $pembayaranAktif = \App\Models\Pembayaran::whereHas('kelas', function($q) use ($siswa) {
            $q->where('kelas_id', $siswa->kelas_id);
        })->orWhereDoesntHave('kelas')->get();

        // Daftarkan siswa baru ini ke semua pembayaran tersebut
        foreach ($pembayaranAktif as $pembayaran) {
            PembayaranSiswa::create([
                'pembayaran_id' => $pembayaran->id,
                'siswa_id' => $siswa->id,
                'nominal_dibayar' => 0,
                'status' => 'Belum Lunas'
            ]);
        }

        return redirect()->back()->with('success', 'Siswa Aktif Berhasil Ditambahkan dan tagihan otomatis diterbitkan.');
    }

    public function terimaSiswa(Request $request, $id)
    {
        $request->validate([
            'nisn' => 'required|unique:siswas,nisn,' . $id,
            'kelas_id' => 'required'
        ]);

        $siswa = Siswa::findOrFail($id);
        $siswa->update([
            'nisn' => $request->nisn,
            'kelas_id' => $request->kelas_id,
            'role' => 'siswa'
        ]);

        // 🌟 OPSI 2: OTOMATISASI TAGIHAN PEMBAYARAN SAAT DISETUJUI
        $pembayaranAktif = \App\Models\Pembayaran::whereHas('kelas', function($q) use ($siswa) {
            $q->where('kelas_id', $siswa->kelas_id);
        })->orWhereDoesntHave('kelas')->get();

        foreach ($pembayaranAktif as $pembayaran) {
            // Cek dulu untuk menghindari duplikasi data (jika tidak sengaja ter-klik dua kali)
            $cek = PembayaranSiswa::where('pembayaran_id', $pembayaran->id)
                                  ->where('siswa_id', $siswa->id)
                                  ->exists();
            if (!$cek) {
                PembayaranSiswa::create([
                    'pembayaran_id' => $pembayaran->id,
                    'siswa_id' => $siswa->id,
                    'nominal_dibayar' => 0,
                    'status' => 'Belum Lunas'
                ]);
            }
        }

        return redirect()->back()->with('success', 'Siswa berhasil diterima, mendapatkan kelas, dan tagihan telah disinkronkan.');
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'jk' => 'required',
            'tahun' => 'required|numeric',
            'username' => 'required|unique:siswas,username,' . $id, // 🌟 Perbaikan bug: tambahkan koma sebelum $id agar tidak error saat validasi unique
        ]);

        $data = [
            'nisn' => $request->nisn,
            'id_ppdb' => $request->id_ppdb,
            'nama' => $request->nama,
            'jk' => $request->jk,
            'kelas_id' => $request->kelas_id,
            'tahun' => $request->tahun,
            'nama_ayah' => $request->nama_ayah,
            'asal_sekolah' => $request->asal_sekolah,
            'no_telepon' => $request->no_telepon,
            'alamat' => $request->alamat,
            'username' => $request->username,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $siswa->update($data);

        // 🌟 OPSI 2: JIKA ROLENYA SISWA, SINKRONISASI ULANG TAGIHAN PEMBAYARAN KELAS BARUNYA
        if ($siswa->role == 'siswa' && $siswa->kelas_id) {
            $pembayaranAktif = \App\Models\Pembayaran::whereHas('kelas', function($q) use ($siswa) {
                $q->where('kelas_id', $siswa->kelas_id);
            })->orWhereDoesntHave('kelas')->get();

            foreach ($pembayaranAktif as $pembayaran) {
                $cek = PembayaranSiswa::where('pembayaran_id', $pembayaran->id)
                                      ->where('siswa_id', $siswa->id)
                                      ->exists();
                if (!$cek) {
                    PembayaranSiswa::create([
                        'pembayaran_id' => $pembayaran->id,
                        'siswa_id' => $siswa->id,
                        'nominal_dibayar' => 0,
                        'status' => 'Belum Lunas'
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Data Siswa Berhasil Diperbarui.');
    }

    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data Siswa Berhasil Dihapus.');
    }

    public function pendaftaranSiswaBaru()
    {
        $cek = Carbon::today()->format('Y-m-d');
        $data = Ppdb::whereDate('tanggal_mulai', '<=', $cek)->whereDate('tanggal_selesai', '>=', $cek)->first();
        if (empty($data)) {
            $data = "";
        }
        $formDitutup = true;
        if ($data) {

            $jumlahPendaftar = Siswa::where('id_ppdb', $data->id)->count();

            if ($jumlahPendaftar < $data->kuota) {
                $formDitutup = false; // masih ada kuota
            }
        }
        return view('siswa.baru', [
            'string' => $data,
            'kuota' => $data ? $data->kuota : 0,
            'formDitutup' => $formDitutup
        ]);
    }
    public function searchSekolah(Request $request)
    {
        $search = $request->q;

        $data = Siswa::whereRaw('UPPER(asal_sekolah) LIKE ?', ['%' . strtoupper($search) . '%'])
            ->select('asal_sekolah')
            ->distinct()
            ->limit(10)
            ->get();


        $results = [];

        foreach ($data as $item) {
            $results[] = [
                'id' => $item->asal_sekolah,
                'text' => $item->asal_sekolah
            ];
        }

        return response()->json([
            'results' => $results
        ]);
    }

    public function prosesSiswaBaru(Request $request)
    {
        // 1. Validasi Input (Nama field disamakan dengan database & form blade)
        $validator = Validator::make($request->all(), [
            'nama'          => 'required|string|max:255',
            'jk'            => 'required|in:L,P',
            'asal_sekolah'  => 'required|string|max:255',
            'no_telepon'    => 'required|numeric',
            'alamat'        => 'required|string',
            'username' => 'required|unique:siswas,username|unique:users,email', // Sesuaikan nama tabel 'siswas'
            'password'      => 'required|string|min:6',
            'nama_ayah'     => 'required|string|max:255'
        ], [
            'nama.required'          => 'Nama tidak boleh kosong.',
            'jk.required'            => 'Jenis kelamin harus dipilih.',
            'username.required'      => 'Username tidak boleh kosong.',
            'username.unique'        => 'Username sudah digunakan oleh pendaftar lain.',
            'password.required'      => 'Password tidak boleh kosong.',
            'password.min'           => 'Password minimal harus 6 karakter.',
            'asal_sekolah.required'  => 'Asal sekolah tidak boleh kosong.',
            'no_telepon.required'    => 'No. Telepon tidak boleh kosong.',
            'nama_ayah.required'     => 'Nama ayah tidak boleh kosong.',
            'alamat.required'        => 'Alamat tidak boleh kosong.'
        ]);

        // 2. Cek jika validasi gagal
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Pendaftaran gagal. Silakan periksa kembali form Anda.');
        }

        // 3. Cek duplikasi data berdasarkan Nama dan No Telepon
        $cekDuplikasi = Siswa::where('nama', $request->nama)
            ->where('no_telepon', $request->no_telepon)
            ->exists();

        if ($cekDuplikasi) {
            return back()->withInput()->with('error', 'Data siswa dengan nama dan nomor telepon tersebut sudah terdaftar.');
        }

        // 4. Cari Gelombang/Periode PPDB yang Sedang Aktif saat ini
        $ppdbAktif = Ppdb::where('is_active', true)
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_selesai', '>=', now())
            ->first();

        if (!$ppdbAktif) {
            return back()->withInput()->with('error', 'Mohon maaf, pendaftaran belum dibuka atau sudah ditutup.');
        }

        // 5. Simpan ke Database (Nama kolom disesuaikan 100% dengan skema migrasi Anda)
        $data = new Siswa();
        $data->id_ppdb       = $ppdbAktif->id;
        $data->nama          = $request->nama;
        $data->jk            = $request->jk;
        $data->tahun         = date('Y'); // Mengisi kolom tahun (wajib karena NOT NULL)
        $data->role          = 'ppdb';    // Default sesuai migrasi
        $data->nama_ayah     = $request->nama_ayah;
        $data->asal_sekolah  = $request->asal_sekolah;
        $data->no_telepon    = $request->no_telepon;
        $data->alamat        = $request->alamat;
        $data->username      = $request->username;
        $data->password      = bcrypt($request->password); // Keamanan enskripsi password
        $data->skor          = 0;
        $data->save();

        return back()->with('success', 'Selamat! Pendaftaran berhasil dilakukan. Silakan melakukan login untuk mengakses akun peserta.');
    }

    public function index()
    {
        // 1. Ambil data siswa yang sedang login
        $siswa = auth()->guard('siswa')->user();

        // 2. Cek role siswa
        if ($siswa->role == 'pending') {
            // Jika masih pending, kosongkan semua data
            $tagihan_saya = collect();
            $kalender_sekolah = collect();
        } else {
            // Jika rolenya sudah 'siswa' (aktif), jalankan query seperti biasa
            $kalender_sekolah = KalenderAkademik::where('tanggal_mulai', '>=', now()->startOfMonth())
                                                ->orderBy('tanggal_mulai', 'asc')
                                                ->get();

            $tagihan_saya = PembayaranSiswa::with('pembayaran')
                                            ->where('siswa_id', $siswa->id)
                                            ->get();
        }

        // Ambil view sesuai path Anda (siswa.akun.index) dan sertakan variabel $siswa
        return view('siswa.akun.index', compact('kalender_sekolah', 'tagihan_saya', 'siswa'));
    }

    public function submit(Request $request)
    {
        $kunciJawaban = [
            "5",
            "Syahadat",
            "Sholat",
            "Ramadhan",
            "Mampu",
            "Mekkah",
            "Pertama",
            "5 kali",
            "Kedua",
            "Fisik dan finansial"
        ];

        $jawabanUser = $request->jawaban;
        $skor = 0;

        foreach ($kunciJawaban as $i => $kunci) {
            if (isset($jawabanUser[$i]) && $jawabanUser[$i] == $kunci) {
                $skor += 10;
            }
        }
        if ($skor >= 70) {
            /** @var \App\Models\Siswa $siswa */
            $siswa = auth('siswa')->user();
            $siswa->skor = $skor;
            $siswa->role = 'pending';
            $siswa->save();

            return redirect()->back()->with('success', 'Selamat ' . auth('siswa')->user()->nama . ' dinyatakan lulus. Segera melakukan daftar ulang ke kantor MA AL-IHSAN.');
        } else {
            return redirect()->back()->with('error', 'Maaf ' . auth('siswa')->user()->nama . ' Skor anda masih belum memenuhi, silahkan kerjakan kembali soal tes yang disediakan.');
        }
    }

    public function updateprofil(Request $request)
    {
        /** @var \App\Models\Siswa $user */
        $user = auth('siswa')->user();

        // 1. Validasi Input
        $request->validate([
            'nisn' => 'nullable|string|max:255',
            'nama' => 'required|string|max:255',
            'jk' => 'required',
            'nama_ayah' => 'required',
            'username' => 'required|string|max:255|unique:siswas,username,' . $user->id,
            'asal_sekolah' => 'nullable|string|max:255',
            'no_telepon' => 'required|string|max:20',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Batasi maks 2MB demi keamanan
        ]);

        // 2. Update Data Teks
        $user->nisn = $request->nisn;
        $user->nama = strtoupper($request->nama);
        $user->jk = $request->jk;
        $user->nama_ayah = strtoupper($request->nama_ayah);
        $user->username = $request->username;
        $user->asal_sekolah = strtoupper($request->asal_sekolah);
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
