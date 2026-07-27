<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\SuratMasuk;
use App\Http\Controllers\Controller;
use App\Models\KlasifikasiSurat;
use App\Models\Guru;
use App\Models\Disposisi; // Pastikan model ini di-import

class SuratMasukController extends Controller
{
    public function index()
    {
        // Menggunakan latest() lebih ringkas daripada orderBy('created_at', 'desc')
        $suratMasuk = SuratMasuk::latest()->get();

        // Ambil data klasifikasi & guru untuk isi form modal
        $klasifikasi = KlasifikasiSurat::all();
        $gurus = Guru::all();

        return view('admin.surat_masuk.index', compact('suratMasuk', 'klasifikasi', 'gurus'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input Surat Masuk
        $request->validate([
            'no_surat'         => 'required|string|max:255',
            'asal_instansi'    => 'required|string|max:255',
            'perihal'          => 'required|string|max:255',
            'tanggal_surat'    => 'required|date',
            'tanggal_diterima' => 'required|date',
            'file_surat'       => 'nullable|mimes:pdf,jpg,jpeg,png|max:2048', // Maksimal 2MB
        ]);

        try {
            // 2. Logika Upload File Scan Surat
            $uploadedFilePath = null;
            if ($request->hasFile('file_surat')) {
                // File akan disimpan di dalam folder: storage/app/public/surat_masuk
                $uploadedFilePath = $request->file('file_surat')->store('surat_masuk', 'public');
            }

            // 3. Simpan ke Database menggunakan Eloquent
            SuratMasuk::create([
                'no_surat'         => $request->no_surat,
                'asal_instansi'    => $request->asal_instansi,
                'perihal'          => $request->perihal,
                'tanggal_surat'    => $request->tanggal_surat,
                'tanggal_diterima' => $request->tanggal_diterima,
                'file_surat'       => $uploadedFilePath,
            ]);

            return redirect()->back()->with('success', 'Data surat masuk baru berhasil disimpan ke sistem!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage());
        }
    }

    public function disposisi(Request $request, $id)
    {
        // 1. Validasi Input Disposisi
        $request->validate([
            'guru_id'           => 'required|exists:gurus,id', // Memastikan guru ada di database
            'sifat_disposisi'   => 'required|in:Biasa,Penting,Segera',
            'catatan_instruksi' => 'required|string',
        ]);

        try {
            // 2. Simpan ke Tabel disposisi menggunakan Eloquent
            Disposisi::create([
                'surat_masuk_id'    => $id,
                'guru_id'           => $request->guru_id,
                'catatan_instruksi' => $request->catatan_instruksi,
                'sifat_disposisi'   => $request->sifat_disposisi,
            ]);

            return redirect()->back()->with('success', 'Surat berhasil didisposisikan kepada Guru yang dituju!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mendisposisikan surat: ' . $e->getMessage());
        }
    }
}
