<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\GroqService;
use App\Models\Tugas;
use App\Models\Soal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\WaliKelasTugasExport;
use App\Models\TugasSiswa;
use App\Models\DetailJawabanSiswa;

class TugasController extends Controller
{
    protected $groqService;

    public function __construct(GroqService $groqService)
    {
        $this->groqService = $groqService;
    }

    /**
     * 1. Halaman Utama: Daftar Tugas & Load Modal Popup
     */
    public function index()
    {
        $guruId = auth('guru')->id();
        $guru = auth('guru')->user();

        // Query Tugas dengan menghitung jumlah siswa yang sudah submit secara dinamis
        $daftarTugas = Tugas::with(['kelas'])
            ->withCount([
                'soal',
                'tugasSiswa as jumlah_mengerjakan' => function($query) {
                    $query->where('status', 'selesai');
                }
            ])
            ->where('guru_id', $guruId)
            ->orderBy('created_at', 'desc')
            ->get();

        $daftarKelas = Kelas::orderBy('nama_kelas', 'asc')->get();

        // Fallback Mapel yang sudah kita buat sebelumnya
        $daftarMapel = $guru->mataPelajarani()->orderBy('nama_mapel', 'asc')->get();
        if ($daftarMapel->isEmpty()) {
            $daftarMapel = \App\Models\MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        }

        return view('guru.tugas.index', compact('daftarTugas', 'daftarKelas', 'daftarMapel'));
    }

    /**
     * 2. Prosedur Simpan Tugas & Generate Campuran Soal (PG + Esai) via Groq AI
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'mata_pelajaran_id' => 'required|numeric',
            'kelas_id' => 'required',
            'jenis' => 'required',
            'jumlah_pg' => 'required|numeric|min:0',
            'jumlah_esai' => 'required|numeric|min:0',
            'tenggat_waktu' => 'required',
            'topik_ai' => 'required|string',
        ]);

        $tugas = Tugas::create([
            'judul' => $request->judul,
            'mata_pelajaran_id' => $request->mata_pelajaran_id,
            'kelas_id' => $request->kelas_id,
            'guru_id' => auth('guru')->id(),
            'jenis' => $request->jenis,
            'jumlah_pg' => $request->jumlah_pg,
            'jumlah_esai' => $request->jumlah_esai,
            'tenggat_waktu' => $request->tenggat_waktu,
            'is_published' => false,
        ]);

        // Generate Soal Pilihan Ganda
        if ($request->jumlah_pg > 0) {
            $dataPgRaw = $this->groqService->generateSoal($request->topik_ai, 'Pilihan Ganda', $request->jumlah_pg);
            $soalPgList = $dataPgRaw['soal_list'] ?? $dataPgRaw['soal'] ?? null;

            if (is_array($soalPgList)) {
                foreach ($soalPgList as $item) {
                    $pilihan = isset($item['pilihan']) ? (is_array($item['pilihan']) ? json_encode($item['pilihan']) : $item['pilihan']) : null;

                    Soal::create([
                        'tugas_id' => $tugas->id,
                        'teks_soal' => $item['soal'] ?? $item['pertanyaan'] ?? 'Pertanyaan tidak ter-generate',
                        'pilihan' => $pilihan,
                        'kunci_jawaban' => $item['kunci_jawaban'] ?? $item['jawaban_benar'] ?? 'a',
                        'tipe_soal' => 'PG'
                    ]);
                }
            } else {
                $tugas->delete();
                return redirect()->back()->withInput()->with('error', 'Gagal membuat soal Pilihan Ganda via AI.');
            }
        }

        // Generate Soal Esai
        if ($request->jumlah_esai > 0) {
            $dataEsaiRaw = $this->groqService->generateSoal($request->topik_ai, 'Esai', $request->jumlah_esai);
            $soalEsaiList = $dataEsaiRaw['soal_list'] ?? $dataEsaiRaw['soal'] ?? null;

            if (is_array($soalEsaiList)) {
                foreach ($soalEsaiList as $item) {
                    Soal::create([
                        'tugas_id' => $tugas->id,
                        'teks_soal' => $item['soal'] ?? $item['pertanyaan'] ?? 'Pertanyaan tidak ter-generate',
                        'pilihan' => null,
                        'kunci_jawaban' => $item['kunci_jawaban'] ?? $item['jawaban_benar'] ?? 'Jawaban esai belum disiapkan',
                        'tipe_soal' => 'Esai'
                    ]);
                }
            } else {
                if(Tugas::find($tugas->id)) {
                    $tugas->soal()->delete();
                    $tugas->delete();
                }
                return redirect()->back()->withInput()->with('error', 'Gagal membuat soal Esai via AI.');
            }
        }

        return redirect()->route('tugas.review', $tugas->id)->with('success', 'Draf soal berhasil disusun otomatis.');
    }

    /**
     * 3. Halaman Review Soal Hasil Generate AI Sebelum Publish
     */
    public function reviewSoal($id)
    {
        $tugas = Tugas::with('soal')->findOrFail($id);
        return view('guru.tugas.review', compact('tugas'));
    }

    /**
     * 4. Menyimpan Perubahan Edit Soal & Ubah Status Menjadi Published
     */
    public function publishtugas(Request $request, $id)
    {
        $request->validate([
            'soal' => 'required|array',
            'soal.*.teks_soal' => 'required|string',
            'soal.*.kunci_jawaban' => 'required|string',
        ]);

        $tugas = Tugas::findOrFail($id);

        foreach ($request->soal as $soalId => $dataSoal) {
            $soal = Soal::where('id', $soalId)->where('tugas_id', $tugas->id)->first();

            if ($soal) {
                $updateData = [
                    'teks_soal'     => $dataSoal['teks_soal'],
                    'kunci_jawaban' => $dataSoal['kunci_jawaban'],
                ];

                if ($soal->tipe_soal === 'PG' && isset($dataSoal['pilihan'])) {
                    $updateData['pilihan'] = $dataSoal['pilihan'];
                }

                $soal->update($updateData);
            }
        }

        $tugas->update(['is_published' => true]);

        return redirect()->route('tugas.index')->with('success', 'Tugas berhasil dirilis!');
    }

    /**
     * 5. 🟢 BARU: Halaman Daftar Status Pengumpulan Siswa di dalam Satu Kelas
     */
    public function listPengumpulan($tugas_id)
    {
        // Ambil data tugas beserta nama kelasnya
        $tugas = Tugas::with('kelas')->findOrFail($tugas_id);

        // Ambil semua siswa terdaftar di kelas tugas ini
        $daftarSiswa = $tugas->kelas->siswa;

        // Mapping jawaban siswa yang sudah mengumpulkan tugas ini
        $pengumpulan = TugasSiswa::where('tugas_id', $tugas_id)
            ->get()
            ->keyBy('siswa_id');

        return view('guru.tugas.list_pengumpulan', compact('tugas', 'daftarSiswa', 'pengumpulan'));
    }

    /**
     * 6. Halaman Hasil Pengumpulan Tugas Siswa per Individu
     */
    public function detailPengumpulan($tugas_id, $siswa_id)
    {
        $tugas = Tugas::findOrFail($tugas_id);

        $tugasSiswa = TugasSiswa::with('siswa')
            ->where('tugas_id', $tugas_id)
            ->where('siswa_id', $siswa_id)
            ->firstOrFail();

        $detailJawaban = DetailJawabanSiswa::with('soal')
            ->where('tugas_siswa_id', $tugasSiswa->id)
            ->get();

        return view('guru.tugas.pengumpulan', compact('tugas', 'tugasSiswa', 'detailJawaban'));
    }

    /**
     * 7. Halaman Review Lembar Jawaban Siswa & Evaluasi AI
     */
    public function reviewJawaban($tugasSiswaId)
    {
        $rekap = TugasSiswa::with(['siswa', 'tugas'])->findOrFail($tugasSiswaId);

        $details = DetailJawabanSiswa::with('soal')
            ->where('tugas_siswa_id', $tugasSiswaId)
            ->get();

        return view('guru.tugas.koreksi', compact('rekap', 'details'));
    }

    /**
     * 8. Fitur Override Nilai Manual oleh Guru
     */
    public function updateNilaiManual(Request $request, $tugasSiswaId)
    {
        $rekap = TugasSiswa::findOrFail($tugasSiswaId);

        if ($request->has('detail_nilai')) {
            foreach($request->input('detail_nilai') as $detailId => $nilaiBaru) {
                DetailJawabanSiswa::where('id', $detailId)->update([
                    'skor_soal' => $nilaiBaru
                ]);
            }
        }

        $totalNilaiBaru = DetailJawabanSiswa::where('tugas_siswa_id', $rekap->id)->sum('skor_soal');
        $jumlahSoal = DetailJawabanSiswa::where('tugas_siswa_id', $rekap->id)->count();

        $rekap->update([
            'nilai_total' => $jumlahSoal > 0 ? round($totalNilaiBaru / $jumlahSoal) : 0,
            'status' => 'selesai'
        ]);

        return redirect()->back()->with('success', 'Nilai lembar kerja siswa berhasil dikoreksi manual!');
    }

    /**
     * 9. Menyimpan Draf
     */
    public function saveDraft(Request $request, $id)
    {
        $request->validate([
            'soal' => 'required|array',
            'soal.*.teks_soal' => 'required|string',
            'soal.*.kunci_jawaban' => 'required|string',
        ]);

        $tugas = Tugas::findOrFail($id);

        foreach ($request->soal as $soalId => $dataSoal) {
            $soal = Soal::where('id', $soalId)->where('tugas_id', $tugas->id)->first();

            if ($soal) {
                $updateData = [
                    'teks_soal'     => $dataSoal['teks_soal'],
                    'kunci_jawaban' => $dataSoal['kunci_jawaban'],
                ];

                if ($soal->tipe_soal === 'PG' && isset($dataSoal['pilihan'])) {
                    $updateData['pilihan'] = $dataSoal['pilihan'];
                }

                $soal->update($updateData);
            }
        }

        return redirect()->route('tugas.index')->with('success', 'Perubahan draf soal berhasil disimpan!');
    }

    /**
     * 10. Menampilkan Indeks Nilai
     */
    public function nilaiSiswa($id)
    {
        $tugas = Tugas::findOrFail($id);

        $listNilai = TugasSiswa::where('tugas_id', $id)
                                ->with('siswa')
                                ->orderBy('nilai_total', 'desc')
                                ->get();

        return view('guru.tugas.nilai_index', compact('tugas', 'listNilai'));
    }

    /**
     * 11. Menampilkan Detail Nilai
     */
    public function detailNilaiSiswa($tugasId, $tugasSiswaId)
    {
        $tugas = Tugas::findOrFail($tugasId);

        $tugasSiswa = TugasSiswa::where('id', $tugasSiswaId)
                                ->where('tugas_id', $tugasId)
                                ->with(['detailJawaban.soal', 'siswa'])
                                ->firstOrFail();

        return view('guru.tugas.nilai_detail', compact('tugas', 'tugasSiswa'));
    }
    public function kirimKeWaliKelas($tugas_id)
    {
        $tugas = Tugas::findOrFail($tugas_id);

        // Set penanda menjadi true
        $tugas->update(['diserahkan_ke_wali' => true]);

        return redirect()->back()->with('success', 'Rekap nilai berhasil diserahkan ke Wali Kelas.');
    }

    public function menuWaliKelas()
    {
        $guruId = auth('guru')->id();

        // 1. Ambil kelas yang diwalii oleh guru ini
        $kelasWali = Kelas::where('guru_id', $guruId)->with('siswa')->get();

        if ($kelasWali->isEmpty()) {
            return redirect()->route('tugas.index')->with('error', 'Menu ini hanya dapat diakses oleh Wali Kelas.');
        }

        $kelasIds = $kelasWali->pluck('id');

        // 2. Ambil tugas yang sudah diserahkan, lalu kelompokkan berdasarkan mata_pelajaran_id dan kelas_id
        $daftarMapelSelesai = Tugas::whereIn('kelas_id', $kelasIds)
            ->where('is_published', true)
            ->where('diserahkan_ke_wali', true)
            ->with(['kelas', 'mataPelajaran', 'guru'])
            ->get()
            // Mengelompokkan berdasarkan Mapel + Kelas agar jika ada beberapa kelas binaan tidak bercampur
            ->unique(function ($item) {
                return $item->mata_pelajaran_id . '-' . $item->kelas_id;
            });

        return view('guru.walikelas.nilai_kelas', compact('kelasWali', 'daftarMapelSelesai'));
    }

    public function exportExcelWaliKelas($mapel_id, $kelas_id)
    {
        $kelas = Kelas::findOrFail($kelas_id);
        $mapel = MataPelajaran::findOrFail($mapel_id);

        $namaMapel = str_replace(' ', '_', $mapel->nama_mapel);
        $namaKelas = str_replace(' ', '_', $kelas->nama_kelas);
        $fileName = "Rekap_Nilai_{$namaMapel}_{$namaKelas}.xlsx";

        // Kirim data mapel_id dan kelas_id ke dalam class export
        return Excel::download(new WaliKelasTugasExport($mapel_id, $kelas_id), $fileName);
    }

}
