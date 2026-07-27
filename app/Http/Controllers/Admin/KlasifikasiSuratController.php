<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\KlasifikasiSurat;
use App\Http\Controllers\Controller;

class KlasifikasiSuratController extends Controller
{
    public function index()
    {
        // Ambil semua data kode klasifikasi surat
        $klasifikasi = KlasifikasiSurat::orderBy('kode_klasifikasi', 'asc')->get();

        return view('admin.klasifikasi.index', compact('klasifikasi'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input (kode_klasifikasi harus unik di tabel klasifikasi_surats)
        $request->validate([
            'kode_klasifikasi' => 'required|string|unique:klasifikasi_surats,kode_klasifikasi|max:50',
            'nama_klasifikasi' => 'required|string|max:255',
        ], [
            'kode_klasifikasi.unique' => 'Kode klasifikasi tersebut sudah terdaftar di sistem!',
        ]);

        // 2. Simpan menggunakan DB Table agar aman dari mass assignment
        \DB::table('klasifikasi_surats')->insert([
            'kode_klasifikasi' => $request->kode_klasifikasi,
            'nama_klasifikasi' => $request->nama_klasifikasi,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return redirect()->back()->with('success', 'Kode klasifikasi surat baru berhasil ditambahkan!');
    }
}
