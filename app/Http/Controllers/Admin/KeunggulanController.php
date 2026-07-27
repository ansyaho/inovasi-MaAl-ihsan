<?php

namespace App\Http\Controllers\Admin;

use App\Models\Saranaprasarana;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KeunggulanController extends Controller
{
    // Menampilkan halaman utama admin
    public function index()
    {
        $data = Saranaprasarana::orderBy('created_at', 'desc')->get();
        return view('admin.keunggulan.sarana', compact('data'));
    }

    // Proses Tambah Data
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $input = $request->all();

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('saranaprasarana', 'public');
            $input['foto'] = $path;
        }

        Saranaprasarana::create($input);
        return redirect()->back()->with('success', 'Data berhasil ditambahkan!');
    }

    // Proses Update Data
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $keunggulan = Saranaprasarana::findOrFail($id);
        $input = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($keunggulan->foto) {
                Storage::disk('public')->delete($keunggulan->foto);
            }
            // Simpan foto baru
            $path = $request->file('foto')->store('saranaprasarana', 'public');
            $input['foto'] = $path;
        }

        $keunggulan->update($input);
        return redirect()->back()->with('success', 'Data berhasil diperbarui!');
    }

    // Proses Hapus Data
    public function destroy($id)
    {
        $keunggulan = Saranaprasarana::findOrFail($id);

        if ($keunggulan->foto) {
            Storage::disk('public')->delete($keunggulan->foto);
        }

        $keunggulan->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus!');
    }
}
