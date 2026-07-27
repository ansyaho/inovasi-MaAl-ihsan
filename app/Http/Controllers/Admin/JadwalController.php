<?php

namespace App\Http\Controllers\Admin;

use App\Models\Jadwal;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Guru;
use App\Models\TahunAjaran;
use App\Models\MataPelajaran;
use App\Models\AbsensiKelas;
use Illuminate\Http\Request;
use App\Imports\JadwalImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class JadwalController extends Controller
{
    // 1. TAMPILKAN HALAMAN UTAMA JADWAL
    public function index()
    {
        $jadwals = Jadwal::with(['kelas', 'guru', 'mataPelajaran'])->get();

        // Kelompokkan jadwal di memori berdasarkan Hari -> Jam Ke -> Kelas
        $jadwalGrid = $jadwals->groupBy(['hari', 'jam_ke', 'kelas_id']);

        $kelas = Kelas::orderBy('nama_kelas')->get();
        $gurus = Guru::with('mataPelajarans')->get();
        $mapels = MataPelajaran::all();
        $maxJamKe = Jadwal::max('jam_ke') ?? 8;

        // [DINAMIS] Ambil hari yang BENAR-BENAR ada jadwalnya di database saat ini
        $hariTerpilihDariDB = $jadwals->pluck('hari')->unique()->toArray();

        // Urutan master hari agar posisi tab tidak acak-acakan (tetap Senin, Selasa, dst)
        $masterHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        // Filter master hari, ambil yang hanya ada di DB saja
        $hariTerpakai = array_values(array_intersect($masterHari, $hariTerpilihDariDB));

        return view('admin.jadwal.index', compact('jadwalGrid', 'kelas', 'gurus', 'mapels', 'maxJamKe', 'hariTerpakai'));
    }

    // 2. FUNGSI EDIT MANUAL PER BARIS JADWAL
    public function update(Request $request, $id)
    {
        $request->validate([
            'guru_id' => 'required',
            'mata_pelajaran_id' => 'required',
        ]);

        // Cek apakah guru tersebut mengajar di kelas lain pada hari dan jam yang sama (Anti-Bentrok)
        $jadwalSekarang = Jadwal::findOrFail($id);

        $bentrok = Jadwal::where('hari', $jadwalSekarang->hari)
            ->where('jam_ke', $jadwalSekarang->jam_ke)
            ->where('guru_id', $request->guru_id)
            ->where('id', '!=', $id) // Abaikan baris ini sendiri
            ->exists();

        if ($bentrok) {
            return redirect()->back()->withErrors(['error' => 'Gagal mengubah! Guru tersebut sudah mengajar di kelas lain pada hari dan jam yang sama.']);
        }

        // Jika aman, simpan perubahan manual dari admin
        $jadwalSekarang->update([
            'guru_id' => $request->guru_id,
            'mata_pelajaran_id' => $request->mata_pelajaran_id
        ]);

        return redirect()->back()->with('success', 'Jadwal berhasil disesuaikan secara manual!');
    }

    // 3. FUNGSI ALGORITMA GENERATE OTOMATIS (UPGRADE: BATASAN JAM GURU & SLOT KHUSUS PER KELAS)
    public function generateOtomatis(Request $request)
{
    // 🚀 PERBAIKAN 1: Ambil Tahun Ajaran Aktif terlebih dahulu
    $tahunAktif = TahunAjaran::where('is_aktif', true)->first();

    if (!$tahunAktif) {
        return redirect()->back()->with('error', 'Gagal menjadwalkan: Belum ada Tahun Ajaran yang diaktifkan!');
    }

    // 1. Ambil input pengaturan waktu dari modal form
    $hariMasuk = $request->input('hari_masuk', []);
    $jamMulai = $request->input('jam_mulai', []);
    $jamPulang = $request->input('jam_pulang', []);
    $durasiMenit = $request->input('durasi_menit', []);

    $istirahatMulai = $request->input('istirahat_mulai', []);
    $istirahatDurasi = $request->input('istirahat_durasi', []);

    $daftarKelas = Kelas::all();

    DB::beginTransaction();
    try {
        // Kosongkan jadwal lama agar tidak duplikat berdasarkan tahun_ajaran_id aktif
        DB::table('jadwals')->where('tahun_ajaran_id', $tahunAktif->id)->delete();

        $matrixJadwal = [];

        // =======================================================
        // TAHAP 1: MEMBUAT GRID WAKTU (SLOT KBM & ISTIRAHAT)
        // =======================================================
        foreach ($hariMasuk as $hari) {
            $start = strtotime($jamMulai[$hari]);
            $end = strtotime($jamPulang[$hari]);
            $durasi = $durasiMenit[$hari] * 60;

            $jamKe = 1;
            $currentTime = $start;

            while ($currentTime + $durasi <= $end) {
                $isIstirahat = false;
                $durasiIstirahatAktif = 0;

                for ($i = 0; $i < 2; $i++) {
                    if (!empty($istirahatMulai[$hari][$i])) {
                        $istStart = strtotime($istirahatMulai[$hari][$i]);
                        $istDurasi = $istirahatDurasi[$hari][$i] * 60;

                        if ($currentTime >= $istStart && $currentTime < ($istStart + $istDurasi)) {
                            $isIstirahat = true;
                            $durasiIstirahatAktif = $istDurasi;
                            break;
                        }
                    }
                }

                if ($isIstirahat) {
                    foreach ($daftarKelas as $kelas) {
                        $matrixJadwal[$hari][$jamKe][$kelas->id] = [
                            'is_istirahat' => true,
                            'waktu_mulai' => date('H:i:s', $currentTime),
                            'waktu_selesai' => date('H:i:s', $currentTime + $durasiIstirahatAktif),
                            'mata_pelajaran_id' => null,
                            'guru_id' => null
                        ];
                    }
                    $currentTime += $durasiIstirahatAktif;
                    $jamKe++;
                    continue;
                }

                foreach ($daftarKelas as $kelas) {
                    $matrixJadwal[$hari][$jamKe][$kelas->id] = [
                        'is_istirahat' => false,
                        'waktu_mulai' => date('H:i:s', $currentTime),
                        'waktu_selesai' => date('H:i:s', $currentTime + $durasi),
                        'mata_pelajaran_id' => null,
                        'guru_id' => null
                    ];
                }

                $currentTime += $durasi;
                $jamKe++;
            }
        }

        // =======================================================
        // TAHAP 2: PERSIAPAN DATA & INDEXING LOKAL
        // =======================================================
        $sisaBeban = [];

        $alokasiMapelKelas = DB::table('kelas_mata_pelajaran')
            ->join('mata_pelajarans', 'kelas_mata_pelajaran.mata_pelajaran_id', '=', 'mata_pelajarans.id')
            ->select('kelas_mata_pelajaran.kelas_id', 'kelas_mata_pelajaran.mata_pelajaran_id', 'mata_pelajarans.beban_jam')
            ->orderBy('mata_pelajarans.beban_jam', 'desc')
            ->get();

        foreach ($alokasiMapelKelas as $row) {
            $sisaBeban[$row->kelas_id][$row->mata_pelajaran_id] = $row->beban_jam;
        }

        $semuaGuruMapel = DB::table('guru_mapel')->get();
        $guruKompeten = [];
        foreach ($semuaGuruMapel as $gm) {
            $guruKompeten[$gm->mata_pelajaran_id][] = $gm->guru_id;
        }

        // =======================================================
        // TAHAP 3: ALGORITMA PENJADWALAN OPTIMAL (STRICT MAX 2 JP/HARI)
        // =======================================================
        $mapelSebelumnya = []; // Pelacak jam berurutan: [$hari][$kelasId] => ['mapel_id', 'guru_id']
        $durasiHarian = [];    // Pelacak akumulasi JP per hari: [$hari][$kelasId][$mapelId]
        $guruBusyGrid = [];    // Grid ketersediaan guru O(1): [$hari][$jamKe][$guruId] = true

        foreach ($matrixJadwal as $hari => $daftarJam) {
            foreach ($daftarJam as $jamKe => $daftarKelasSlot) {
                foreach ($daftarKelasSlot as $kelasId => $slotInfo) {

                    // Jika jam istirahat, bersihkan pelacak jam berurutan
                    if ($slotInfo['is_istirahat']) {
                        unset($mapelSebelumnya[$hari][$kelasId]);
                        continue;
                    }

                    $matchFound = false;

                    if (isset($sisaBeban[$kelasId])) {
                        $sisaMapelKelas = $sisaBeban[$kelasId];
                        $mapelPrioritas = null;
                        $guruPrioritas = null;

                        // 🟢 1. CEK KELANJUTAN JAM BERURUTAN (Target 2 JP)
                        if (isset($mapelSebelumnya[$hari][$kelasId])) {
                            $prevMapel = $mapelSebelumnya[$hari][$kelasId]['mapel_id'];
                            $prevGuru = $mapelSebelumnya[$hari][$kelasId]['guru_id'];
                            $currentJpToday = $durasiHarian[$hari][$kelasId][$prevMapel] ?? 0;

                            // HANYA LENGKAPI jika baru 1 JP dan sisa beban masih ada
                            if ($currentJpToday < 2 && isset($sisaMapelKelas[$prevMapel]) && $sisaMapelKelas[$prevMapel] > 0) {
                                $mapelPrioritas = $prevMapel;
                                $guruPrioritas = $prevGuru;
                            }
                        }

                        // 🟢 2. SUSUN KANDIDAT MAPEL
                        $kandidatMapel = [];

                        if ($mapelPrioritas) {
                            // Utama: Lanjutkan mapel sebelumnya agar genap 2 JP
                            $kandidatMapel[] = $mapelPrioritas;
                        }

                        // Tambahkan mapel lain yang sisa bebannya > 0 dan BELUM 2 JP hari ini
                        $mapelBelumAdaHariIni = [];
                        $mapelSudahAdaHariIni = [];

                        foreach ($sisaMapelKelas as $mId => $sisaJam) {
                            if ($sisaJam <= 0) continue;
                            if ($mId == $mapelPrioritas) continue; // Sudah dimasukkan di atas

                            $jpHariIni = $durasiHarian[$hari][$kelasId][$mId] ?? 0;

                            // ⛔ KUNCI UTAMA: Batas Maksimal 2 JP Per Hari
                            if ($jpHariIni >= 2) continue;

                            if ($jpHariIni == 0) {
                                $mapelBelumAdaHariIni[] = $mId;
                            } else {
                                $mapelSudahAdaHariIni[] = $mId;
                            }
                        }

                        // Gabungkan kandidat: prioritaskan mapel yang belum diajarkan sama sekali hari ini
                        $kandidatMapel = array_merge($kandidatMapel, $mapelBelumAdaHariIni, $mapelSudahAdaHariIni);

                        // 🟢 3. EKSEKUSI PENCOCOKAN MAPEL & GURU
                        foreach ($kandidatMapel as $mapelId) {
                            $daftarGuru = $guruKompeten[$mapelId] ?? [];

                            // Jika melanjutkan jam blok, kunci hanya untuk guru sebelumnya
                            if ($mapelId == $mapelPrioritas && $guruPrioritas != null) {
                                $daftarGuru = [$guruPrioritas];
                            } else {
                                shuffle($daftarGuru); // Acak pemerataan guru
                            }

                            foreach ($daftarGuru as $guruId) {
                                // ⚡ Cek Bentrok Guru super cepat O(1)
                                if (isset($guruBusyGrid[$hari][$jamKe][$guruId])) {
                                    continue; // Guru sedang mengajar di kelas lain
                                }

                                // ✅ BEBAS BENTROK: Pasang ke Jadwal
                                $matrixJadwal[$hari][$jamKe][$kelasId]['mata_pelajaran_id'] = $mapelId;
                                $matrixJadwal[$hari][$jamKe][$kelasId]['guru_id'] = $guruId;

                                // Update Status
                                $sisaBeban[$kelasId][$mapelId]--;
                                $durasiHarian[$hari][$kelasId][$mapelId] = ($durasiHarian[$hari][$kelasId][$mapelId] ?? 0) + 1;
                                $guruBusyGrid[$hari][$jamKe][$guruId] = true;
                                $matchFound = true;

                                $totalJpToday = $durasiHarian[$hari][$kelasId][$mapelId];

                                // Jika sudah pas 2 JP, lepaskan pelacak agar jam berikutnya berganti mapel
                                if ($totalJpToday >= 2) {
                                    unset($mapelSebelumnya[$hari][$kelasId]);
                                } else {
                                    // Rekam untuk dilanjutkan ke JP ke-2 di jam berikutnya
                                    $mapelSebelumnya[$hari][$kelasId] = [
                                        'mapel_id' => $mapelId,
                                        'guru_id' => $guruId
                                    ];
                                }
                                break;
                            }

                            if ($matchFound) break;
                        }
                    }

                    // Jika di jam ini gagal mendapat mapel (bentrok), reset pelacak
                    if (!$matchFound) {
                        unset($mapelSebelumnya[$hari][$kelasId]);
                    }
                }
            }
        }

        // =======================================================
        // TAHAP 4: MASS INSERT DATA KE TABEL JADWAL
        // =======================================================

        $insertBuffer = [];
        foreach ($matrixJadwal as $hari => $daftarJam) {
            foreach ($daftarJam as $jamKe => $daftarKelasSlot) {
                foreach ($daftarKelasSlot as $kelasId => $data) {
                    $insertBuffer[] = [
                        'tahun_ajaran_id'  => $tahunAktif->id, // 🚀 PERBAIKAN 2: Simpan ID tahun ajaran aktif
                        'hari'              => $hari,
                        'jam_ke'            => $jamKe,
                        'waktu_mulai'       => $data['waktu_mulai'],
                        'waktu_selesai'     => $data['waktu_selesai'],
                        'kelas_id'          => $kelasId,
                        'guru_id'           => $data['guru_id'],
                        'mata_pelajaran_id' => $data['mata_pelajaran_id'],
                        'is_istirahat'      => $data['is_istirahat'] ? 1 : 0,
                        'created_at'        => now(),
                        'updated_at'        => now(),
                    ];
                }
            }
        }

        foreach (array_chunk($insertBuffer, 400) as $chunk) {
            Jadwal::insert($chunk);
        }

        // =======================================================
        // TAHAP 5: EVALUASI SISTEM DAN LAPORAN (PENGECEKAN SISA)
        // =======================================================
        $jamTidakTerjadwal = 0;
        foreach ($sisaBeban as $kelas => $mapels) {
            foreach ($mapels as $sisa) {
                $jamTidakTerjadwal += $sisa;
            }
        }

        DB::commit();

        if ($jamTidakTerjadwal > 0) {
            return redirect()->back()->with('warning', "Sebagian jadwal berhasil dibuat. Namun, ada $jamTidakTerjadwal Jam Pelajaran yang tidak tertampung karena keterbatasan jam/bentrok guru. Silakan cek dan sesuaikan secara manual.");
        }

        return redirect()->back()->with('success', '⚡ Smart-Scheduling Sukses! Semua jadwal berhasil dipetakan (maksimal 2 JP per mapel per hari).');

    } catch (\Exception $e) {
        if (DB::transactionLevel() > 0) {
            DB::rollback();
        }
        return redirect()->back()->with('error', 'Terjadi kesalahan sistem saat menjadwalkan: ' . $e->getMessage());
    }
}

    public function bersihkanJadwal()
    {
        DB::beginTransaction();
        try {
            // 1. Hapus data anak yang merujuk ke jadwal terlebih dahulu
            AbsensiKelas::query()->delete();

            // 2. Hapus data jadwal utama
            Jadwal::query()->delete();

            DB::commit();
            return redirect()->back()->with('success', 'Seluruh data jadwal dan absensi berhasil dibersihkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal membersihkan jadwal: ' . $e->getMessage());
        }
    }
    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            // Kosongkan jadwal lama sebelum import baru (opsional, tergantung kebutuhan)
            Jadwal::truncate();

            Excel::import(new JadwalImport, $request->file('file_excel'));

            return redirect()->back()->with('success', 'Jadwal dari Excel berhasil di-import!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal import file: ' . $e->getMessage());
        }
    }
}
