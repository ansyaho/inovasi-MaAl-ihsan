<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TahunAjaran;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\AnggotaKelas;
use Illuminate\Support\Facades\DB;
use Exception;

class KenaikanKelasController extends Controller
{
    public function index()
    {
        $tahunAktif = TahunAjaran::where('is_aktif', true)->first();
        $daftarTahunAjaran = TahunAjaran::orderBy('id', 'desc')->get();
        $daftarKelas = Kelas::all();

        return view('admin.kenaikan-kelas.index', compact('tahunAktif', 'daftarTahunAjaran', 'daftarKelas'));
    }

    public function getSiswaByKelas($kelasId)
    {
        try {
            $tahunAktif = TahunAjaran::where('is_aktif', true)->first();

            $siswaList = collect();
            if ($tahunAktif) {
                $siswaList = Siswa::whereHas('anggotaKelas', function ($q) use ($kelasId, $tahunAktif) {
                    $q->where('kelas_id', $kelasId)
                      ->where('tahun_ajaran_id', $tahunAktif->id);
                })->get(['id', 'nisn', 'nama', 'jk']);
            }

            if ($siswaList->isEmpty()) {
                $siswaList = Siswa::where('kelas_id', $kelasId)
                    ->where('role', 'siswa')
                    ->get(['id', 'nisn', 'nama', 'jk']);
            }

            return response()->json([
                'success' => true,
                'data'    => $siswaList
            ]);
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Memproses SELURUH Kenaikan Kelas secara Serentak
     */
    public function proses(Request $request)
    {
        $request->validate([
            'tahun_ajaran_baru_id' => 'required|exists:tahun_ajarans,id',
            'pengaturan_kelas'     => 'required|array|min:1', // Harus ada minimal 1 kelas yang diatur
        ], [
            'pengaturan_kelas.required' => 'Atur minimal 1 kelas terlebih dahulu sebelum menekan tombol Kirim!'
        ]);

        $tahunAktif = TahunAjaran::where('is_aktif', true)->first();
        $tahunBaruId = $request->tahun_ajaran_baru_id;

        DB::beginTransaction();
        try {
            // Loop seluruh kelas yang diatur dari halaman utama
            foreach ($request->pengaturan_kelas as $kelasAsalId => $config) {
                $kelasTujuanId = $config['kelas_tujuan_id'];
                $allSiswaIds   = $config['all_siswa_ids'] ?? [];
                $siswaNaikIds  = $config['siswa_ids'] ?? [];
                $siswaTinggal  = array_diff($allSiswaIds, $siswaNaikIds);

                // ==========================================
                // 🎓 KONDISI KELULUSAN (ALUMNI)
                // ==========================================
                if ($kelasTujuanId === 'lulus') {
                    if (!empty($siswaNaikIds)) {
                        Siswa::whereIn('id', $siswaNaikIds)->update([
                            'role'     => 'alumni',
                            'kelas_id' => null
                        ]);

                        if ($tahunAktif) {
                            AnggotaKelas::where('tahun_ajaran_id', $tahunAktif->id)
                                ->whereIn('siswa_id', $siswaNaikIds)
                                ->update(['status' => 'lulus']);
                        }
                    }

                    // Siswa Tinggal di Kelas 12
                    foreach ($siswaTinggal as $sId) {
                        AnggotaKelas::create([
                            'tahun_ajaran_id' => $tahunBaruId,
                            'kelas_id'        => $kelasAsalId,
                            'siswa_id'        => $sId,
                            'status'          => 'aktif'
                        ]);
                    }
                }
                // ==========================================
                // 🏫 KONDISI KENAIKAN KELAS BIASA
                // ==========================================
                else {
                    // Siswa Naik Kelas
                    foreach ($siswaNaikIds as $sId) {
                        Siswa::where('id', $sId)->update(['kelas_id' => $kelasTujuanId]);

                        AnggotaKelas::create([
                            'tahun_ajaran_id' => $tahunBaruId,
                            'kelas_id'        => $kelasTujuanId,
                            'siswa_id'        => $sId,
                            'status'          => 'aktif'
                        ]);
                    }

                    // Siswa Tinggal Kelas
                    foreach ($siswaTinggal as $sId) {
                        Siswa::where('id', $sId)->update(['kelas_id' => $kelasAsalId]);

                        AnggotaKelas::create([
                            'tahun_ajaran_id' => $tahunBaruId,
                            'kelas_id'        => $kelasAsalId,
                            'siswa_id'        => $sId,
                            'status'          => 'aktif'
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->back()->with('success', 'Berhasil memproses seluruh kenaikan kelas serentak!');

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses kenaikan kelas: ' . $e->getMessage());
        }
    }
}
