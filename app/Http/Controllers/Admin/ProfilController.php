<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Sambutan;
use App\Models\Visimisi;
use App\Models\Sejarah;
use App\Models\Struktur;
use App\Models\SiswaBerprestasi;
use App\Models\Saranaprasarana;
use App\Models\Berita;
use Illuminate\Support\Facades\Storage;
use App\Models\Kepala;

class ProfilController extends Controller
{
    public function awal()
    {
        // Ambil 4 berita terbaru (1 untuk banner besar, 3 untuk list samping)
        $beritas = Berita::orderBy('tanggal_upload', 'desc')->take(4)->get();
        $siswaBerprestasi = SiswaBerprestasi::latest()->get();

        return view('main.index', compact('beritas', 'siswaBerprestasi')); // Sesuaikan dengan nama file blade depan Anda
    }
    public function sambutan()
    {
        // 1. Query ambil data sambutan yang sudah ada sebelumnya
        $data = Sambutan::first(); // Sesuaikan dengan logika kode Anda sebelumnya

        // 2. KUNCI: Ambil 4 berita terbaru untuk di sidebar samping
        $beritas = Berita::orderBy('tanggal_upload', 'desc')->take(4)->get();

        // 3. Kirim kedua data tersebut ke view blade
        return view('profil.sambutan', compact('data', 'beritas'));
    }

    public function visimisi()
    {
        $data = Visimisi::first();
        $beritas = Berita::orderBy('tanggal_upload', 'desc')->take(4)->get();
        return view('profil.visimisi', compact('data', 'beritas'));
    }

    public function sejarah()
    {
        $data = Sejarah::first();
        $beritas = Berita::orderBy('tanggal_upload', 'desc')->take(4)->get();
        return view('profil.sejarah', compact('data', 'beritas'));
    }

    public function struktur()
    {
        $data = Struktur::first();
        $beritas = Berita::orderBy('tanggal_upload', 'desc')->take(4)->get();
        return view('profil.struktur', compact('data', 'beritas'));
    }

   public function kepala()
    {
        return view('profil.kepala', [
            'data' => Kepala::first()
        ]);
    }

// ============= HALAMAN ADMIN ==================
// ============= EDIT SAMBUTAN =============
    public function index()
    {
        return view('admin.editprofil.sambutan', [
            'data' => Sambutan::first()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'isi'   => 'required'
        ]);

        $data = Sambutan::first();
        if (!$data) {
            $data = new Sambutan();
        }

        // Langsung isi datanya tanpa perlu IF manual
        $data->isi = $request->isi;

        // Update foto jika ada file baru yang di-upload
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($data->foto && Storage::disk('public')->exists($data->foto)) {
                Storage::disk('public')->delete($data->foto);
            }

            $data->foto = $request->file('foto')->store('sambutan', 'public');
        }

        // Laravel otomatis mengecek apakah ada perubahan (isDirty).
        // Jika ada, dia akan simpan ke database.
        if ($data->isDirty() || $request->hasFile('foto')) {
            $data->save();
            return back()->with('success', 'Data berhasil diperbarui');
        }

        return back()->with('info', 'Tidak ada perubahan data');
    }

// ============= EDIT VISI MISI =================
    public function editvisimisi()
    {
        return view('admin.editprofil.visimisi', [
            'data' => Visimisi::first()
        ]);
    }

    public function storevisimisi(Request $request)
    {
        // 1. Ambil data yang lolos validasi
        $validated = $request->validate([
            'visi' => 'required',
            'misi' => 'required',
        ]);

        // 2. KUNCI OPTIMASI: Otomatis cari data pertama, jika tidak ada langsung buat baru
        Visimisi::updateOrCreate([], $validated);

        return back()->with('success', 'Visi & Misi berhasil disimpan');
    }

// ================ EDIT SEJARAH ===================
    public function editsejarah()
    {
        return view('admin.editprofil.sejarah', [
            'data' => Sejarah::first()
        ]);
    }


    public function storesejarah(Request $request)
    {
        // 1. Ambil data yang lolos validasi
        $validated = $request->validate([
            'sejarah' => 'required',
        ]);

        // 2. KUNCI OPTIMASI: Cari data pertama, jika tidak ada otomatis buat baru
        Sejarah::updateOrCreate([], $validated);

        return back()->with('success', 'Sejarah berhasil disimpan');
    }

// =================== EDIT STRUKTUR =================
    public function editstruktur()
    {
        return view('admin.editprofil.struktur', [
            'data' => Struktur::first()
        ]);
    }

    public function storestruktur(Request $request)
    {
        $request->validate([
            'gambar'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'keterangan' => 'required'
        ]);

        // 1. Ambil data pertama, jika belum ada otomatis siapkan objek baru
        $data = Struktur::firstOrNew([]);

        // 2. Set field keterangan
        $data->keterangan = $request->keterangan;

        // 3. Proses upload jika ada file gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari storage jika sebelumnya sudah ada
            if ($data->gambar && Storage::disk('public')->exists($data->gambar)) {
                Storage::disk('public')->delete($data->gambar);
            }

            // Simpan gambar baru ke folder 'struktur' di disk public
            $data->gambar = $request->file('gambar')->store('struktur', 'public');
        }

        // 4. KUNCI OPTIMASI: Laravel otomatis mendeteksi perubahan pada 'keterangan' atau 'gambar'
        if ($data->isDirty()) {
            $data->save();
            return back()->with('with', 'success')->with('success', 'Data berhasil diperbarui');
        }

        return back()->with('info', 'Tidak ada perubahan data');
    }

// ==================== EDIT PROFIL KEPALA SEKOLAH ==============================
    public function editkepala()
    {
        return view('admin.editprofil.kepala', [
            'data' => Kepala::first()
        ]);
    }

    public function storekepala(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'nama'        => 'nullable|string',
            'fotoutama'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'judul1'      => 'nullable|string',
            'foto1'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'judul2'      => 'nullable|string',
            'foto2'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'keterangan1' => 'nullable',
            'keterangan2' => 'nullable',
            'keterangan3' => 'nullable',
        ]);

        // 2. Ambil data pertama atau otomatis buat objek baru jika kosong
        $data = Kepala::firstOrNew([]);

        // 3. OPTIMASI TEKS: Isi field teks menggunakan perulangan array
        $textFields = ['nama', 'judul1', 'judul2', 'keterangan1', 'keterangan2', 'keterangan3'];
        foreach ($textFields as $field) {
            $data->$field = $request->$field;
        }

        // 4. OPTIMASI GAMBAR (DRY): Bungkus proses upload foto ke dalam satu perulangan
        $fileFields = ['fotoutama', 'foto1', 'foto2'];
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                // Hapus file lama jika tercatat di database dan fisiknya ada di storage
                if ($data->$field && Storage::disk('public')->exists($data->$field)) {
                    Storage::disk('public')->delete($data->$field);
                }
                // Simpan file baru secara dinamis sesuai nama field-nya
                $data->$field = $request->file($field)->store('profilks', 'public');
            }
        }

        // 5. KUNCI OPTIMASI: Cek apakah ada perubahan (baik teks maupun gambar baru)
        if ($data->isDirty()) {
            $data->save();
            return back()->with('success', 'Profil Kepala Sekolah berhasil diperbarui');
        }

        return back()->with('info', 'Tidak ada perubahan data');
    }

// ==================== SARANA ===================================
    public function sarana() {
        $sarana = Saranaprasarana::all();
        $beritas = Berita::orderBy('tanggal_upload', 'desc')->take(4)->get();
        return view('keunggulan.indexsarana', compact('sarana', 'beritas'));
    }

// ================== dETAIL bERITA =======================

    public function show($id)
    {
        // 1. Cari berita berdasarkan ID, jika tidak ada langsung munculkan 404
        $berita = Berita::findOrFail($id);

        // 2. Ambil berita lainnya untuk rekomendasi di sidebar (kecuali berita yang sedang dibaca)
        $beritas = Berita::where('id', '!=', $id)
                         ->orderBy('tanggal_upload', 'desc')
                         ->take(5)
                         ->get();

        // 3. Oper data ke halaman detail
        return view('profil.berita', compact('berita', 'beritas'));
    }
// ==================== MUATAN LOKAL ============================
    public function muatanlokal(){
        return view('keunggulan.muatanlokal');
    }

// ==================== EKSTRA KURIKULER =========================
    public function ekstra(){
        return view('keunggulan.ekstra');
    }
}
