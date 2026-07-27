<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;

class TahunAjaranController extends Controller
{
    /**
     * Menampilkan daftar tahun ajaran
     */
    public function index()
    {
        $daftarTahunAjaran = TahunAjaran::orderBy('id', 'desc')->get();
        return view('admin.tahun-ajaran.index', compact('daftarTahunAjaran'));
    }

    /**
     * Menyimpan tahun ajaran baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'tahun_pelajaran' => 'required|string|max:9', // Contoh: 2026/2027
            'semester'        => 'required|in:ganjil,genap',
        ]);

        // Cek jika ini adalah data pertama, otomatis jadikan aktif
        $isFirstData = TahunAjaran::count() === 0;

        TahunAjaran::create([
            'tahun_pelajaran' => $request->tahun_pelajaran,
            'semester'        => $request->semester,
            'is_aktif'        => $isFirstData, // True jika data pertama
        ]);

        return redirect()->back()->with('success', 'Tahun Ajaran berhasil ditambahkan!');
    }

    /**
     * Mengganti Tahun Ajaran yang Aktif
     */
    public function setAktif($id)
    {
        DB::beginTransaction();
        try {
            // 1. Nonaktifkan seluruh tahun ajaran
            TahunAjaran::query()->update(['is_aktif' => false]);

            // 2. Aktifkan tahun ajaran yang dipilih
            $tahun = TahunAjaran::findOrFail($id);
            $tahun->update(['is_aktif' => true]);

            DB::commit();
            return redirect()->back()->with('success', "Tahun Ajaran {$tahun->tahun_pelajaran} ({$tahun->semester}) sekarang AKTIF!");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal mengubah status aktif: ' . $e->getMessage());
        }
    }
}
