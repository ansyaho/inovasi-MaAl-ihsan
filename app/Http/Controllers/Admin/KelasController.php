<?php

namespace App\Http\Controllers\Admin;

use App\Models\Kelas;
use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasController extends Controller
{
    public function index()
    {
        // Eager loading waliKelas untuk mencegah masalah N+1 query
        $kelas = Kelas::with('waliKelas')->orderBy('nama_kelas', 'asc')->get();
        $gurus = Guru::orderBy('nama', 'asc')->get();

        return view('admin.kelas.kelas', compact('kelas', 'gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas',
            // Memastikan guru_id valid di tabel gurus, dan belum digunakan di kelas manapun (jika diisi)
            'guru_id'    => 'nullable|exists:gurus,id|unique:kelas,guru_id',
        ], [
            'nama_kelas.unique' => 'Nama kelas ini sudah terdaftar.',
            'guru_id.unique'    => 'Guru yang Anda pilih sudah menjadi Wali Kelas di kelas lain.',
        ]);

        // Menggunakan hanya data yang tervalidasi agar aman dari manipulasi request
        Kelas::create($validated);

        return redirect()->back()->with('success', 'Kelas baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $validated = $request->validate([
            'nama_kelas' => 'required|string|max:50|unique:kelas,nama_kelas,' . $id,
            // Guru boleh menjadi wali jika dia belum memegang kelas lain, KECUALI kelas yang sedang diedit saat ini
            'guru_id'    => [
                'nullable',
                'exists:gurus,id',
                Rule::unique('kelas', 'guru_id')->ignore($id)
            ],
        ], [
            'nama_kelas.unique' => 'Nama kelas ini sudah digunakan.',
            'guru_id.unique'    => 'Guru yang Anda pilih sudah menjadi Wali Kelas di kelas lain.',
        ]);

        $kelas->update($validated);

        return redirect()->back()->with('success', 'Data kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return redirect()->back()->with('success', 'Kelas berhasil dihapus!');
    }
}
