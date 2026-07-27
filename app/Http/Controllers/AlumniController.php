<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;

class AlumniController extends Controller
{
    /**
     * Menampilkan Halaman Daftar Alumni
     */
    public function index()
    {
        // Ambil seluruh siswa dengan role 'alumni' beserta riwayat kelas terakhirnya
        $alumniList = Siswa::where('role', 'alumni')
            ->with(['anggotaKelas.kelas', 'anggotaKelas.tahunAjaran'])
            ->latest('updated_at')
            ->get();

        return view('admin.alumni.index', compact('alumniList'));
    }

    /**
     * Menghapus Data Alumni
     */
    public function destroy($id)
    {
        $siswa = Siswa::where('role', 'alumni')->findOrFail($id);
        $siswa->delete();

        return redirect()->back()->with('success', 'Data alumni berhasil dihapus!');
    }
}
