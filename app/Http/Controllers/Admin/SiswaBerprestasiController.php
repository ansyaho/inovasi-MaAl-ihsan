<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiswaBerprestasi;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiswaBerprestasiController extends Controller
{
    public function index()
    {
        $siswa = SiswaBerprestasi::latest()->get();
        return view('admin.siswa.prestasi', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'prestasi' => 'required|string|max:255',
            // Tambahkan rule 'in' untuk mencegah user manipulasi elemen HTML
            'tingkat' => 'required|string|in:Kabupaten/Kota,Provinsi,Nasional,Internasional',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $fotoPath = $request->file('foto')->store('siswa-prestasi', 'public');

            SiswaBerprestasi::create([
                'nama' => $request->nama,
                'kelas' => $request->kelas,
                'prestasi' => $request->prestasi,
                'tingkat' => $request->tingkat,
                'foto' => $fotoPath,
            ]);

            return redirect()->back()->with('success', 'Data siswa berprestasi berhasil ditambahkan!');
        } catch (\Exception $e) {
            // Hapus file jika database gagal menyimpan
            if (isset($fotoPath) && Storage::disk('public')->exists($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'prestasi' => 'required|string|max:255',
            'tingkat' => 'required|string|in:Kabupaten/Kota,Provinsi,Nasional,Internasional',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        try {
            $siswa = SiswaBerprestasi::findOrFail($id);

            $data = [
                'nama' => $request->nama,
                'kelas' => $request->kelas,
                'prestasi' => $request->prestasi,
                'tingkat' => $request->tingkat,
            ];

            if ($request->hasFile('foto')) {
                // Hapus foto lama
                if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                    Storage::disk('public')->delete($siswa->foto);
                }
                // Simpan foto baru
                $data['foto'] = $request->file('foto')->store('siswa-prestasi', 'public');
            }

            $siswa->update($data);

            return redirect()->back()->with('success', 'Data siswa berprestasi berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $siswa = SiswaBerprestasi::findOrFail($id);

            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }

            $siswa->delete();

            return redirect()->back()->with('success', 'Data berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus: ' . $e->getMessage());
        }
    }
}
