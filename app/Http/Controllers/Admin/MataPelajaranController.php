<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\MataPelajaran;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Support\Facades\Hash;
use App\Imports\MataPelajaranImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\Rule;

class MataPelajaranController extends Controller
{
    public function index()
    {
        $mapels = MataPelajaran::latest()->get();
        $daftarKelas = Kelas::get();
        return view('admin.mapel.index', compact('mapels', 'daftarKelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mapel' => 'required|unique:mata_pelajarans,kode_mapel',
            'nama_mapel' => 'required',
            'kelas_ids' => 'required|array',
        ]);

        $mapel = MataPelajaran::create($request->except('kelas_ids'));

        // Simpan relasi ke tabel pivot
        $mapel->kelas()->sync($request->kelas_ids);

        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil disimpan');
    }

    public function update(Request $request, $id)
    {
        // 1. Cari data mata pelajaran berdasarkan ID
        $mapel = MataPelajaran::findOrFail($id);

        // 2. Validasi Input Data
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
            'beban_jam'  => 'required|integer|min:1', // Validasi angka positif untuk jam pelajaran
            'kode_mapel' => [
                'required',
                'string',
                'max:50',
                // Rule ini memastikan kode_mapel unik di tabel 'mata_pelajarans',
                // tetapi mengabaikan ID data yang sedang di-update agar tidak error saat disimpan ulang
                Rule::unique('mata_pelajarans', 'kode_mapel')->ignore($mapel->id)
            ],
        ], [
            // Custom pesan error bahasa Indonesia (Opsional)
            'nama_mapel.required' => 'Nama mata pelajaran wajib diisi.',
            'beban_jam.required'  => 'Beban jam wajib diisi.',
            'beban_jam.integer'   => 'Beban jam harus berupa angka.',
            'kode_mapel.required' => 'Kode mata pelajaran wajib diisi.',
            'kode_mapel.unique'   => 'Kode mata pelajaran sudah digunakan oleh mapel lain.',
        ]);

        // 3. Proses Update ke Database
        $mapel->update([
            'nama_mapel' => $request->nama_mapel,
            'beban_jam'  => $request->beban_jam,
            'kode_mapel' => $request->kode_mapel,
        ]);

        // 4. Redirect kembali dengan pesan sukses
        // Anda bisa mengarahkan ke halaman index mapel, atau ke route sebelumnya (back)
        return redirect()->route('mapel.index')->with('success', 'Mata pelajaran berhasil diperbarui!');
        // atau jika ingin tetap di halaman yang sama: return redirect()->back()->with('success', ...);
    }

    public function destroy($id)
    {
        MataPelajaran::find($id)->delete();
        return redirect()->route('mapel.index')->with('success', 'Mata Pelajaran berhasil dihapus!');
    }

    public function import(Request $request)
    {
        // Validasi input file
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:2048',
        ], [
            'file_excel.required' => 'Silakan pilih file Excel terlebih dahulu!',
            'file_excel.mimes'    => 'Format file harus berekstensi .xlsx, .xls, atau .csv',
            'file_excel.max'      => 'Ukuran file maksimal adalah 2MB',
        ]);

        try {
            // Proses import data
            Excel::import(new MataPelajaranImport, $request->file('file_excel'));

            return redirect()->back()->with('success', 'Data Mata Pelajaran berhasil di-import massal!');

        } catch (Throwable $e) {
            return redirect()->back()->withErrors(['error' => 'Terjadi kesalahan saat mengimport data: ' . $e->getMessage()]);
        }
    }
}
