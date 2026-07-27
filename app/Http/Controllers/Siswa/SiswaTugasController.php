<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\TugasSiswa;
use App\Models\DetailJawabanSiswa;
use App\Services\GroqService;
use Illuminate\Http\Request;
use Auth;

class SiswaTugasController extends Controller
{
    // untuk menampung service Groq AI
    protected $groqService;

    // Menghubungkan GroqService melalui Constructor
    public function __construct(GroqService $groqService)
    {
        $this->groqService = $groqService;
    }

    // 1. Menampilkan semua tugas yang sudah dirilis untuk kelas siswa
    public function index()
    {
        $siswa = auth()->user(); // atau auth('siswa')->user() sesuai guard Anda

        $daftarTugas = Tugas::where('is_published', true)
                            ->where('kelas_id', $siswa->kelas_id)
                            ->with([
                                'tugasSiswa' => function($query) use ($siswa) {
                                    $query->where('siswa_id', $siswa->id);
                                },
                                'mataPelajaran' // 🔄 TAUTKAN RELASI MATA PELAJARAN DI SINI
                            ])
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('siswa.tugas.index', compact('daftarTugas'));
    }

    // 2. Menampilkan lembar kerja soal AI
    public function kerjakan($id)
    {
        $tugas = Tugas::where('is_published', true)->with('soal')->findOrFail($id);
        $siswaId = Auth::id();

        // Cek apakah siswa sudah pernah mengerjakan tugas ini sebelumnya
        $sudahMengerjakan = TugasSiswa::where('tugas_id', $id)->where('siswa_id', $siswaId)->first();
        if ($sudahMengerjakan) {
            return redirect()->route('siswa.tugas.index')->with('error', 'Anda sudah mengerjakan tugas ini.');
        }

        return view('siswa.tugas.kerjakan', compact('tugas'));
    }

    // 3. Menyimpan dan mengoreksi otomatis jawaban siswa (PG & Esai)
    public function store(Request $request, $id)
    {
        $request->validate([
            'jawaban' => 'required|array',
        ]);

        $tugas = Tugas::with('soal')->findOrFail($id);
        $siswaId = Auth::id();

        $sudahAda = TugasSiswa::where('tugas_id', $id)->where('siswa_id', $siswaId)->first();
        if ($sudahAda) {
            return redirect()->route('siswa.tugas.index')->with('error', 'Anda sudah mengumpulkan tugas ini.');
        }

        // Buat data induk tugas siswa
        $tugasSiswa = TugasSiswa::create([
            'tugas_id' => $tugas->id,
            'siswa_id' => $siswaId,
            'status' => 'dikerjakan', // Dibuat proses terlebih dahulu, diselesaikan setelah loop berakhir
            'dikirim_pada' => now(),
        ]);

        $totalSoalPg = 0;
        $jawabanPgBenar = 0;

        $totalSoalEsai = 0;
        $totalSkorEsai = 0;

        // Loop & Koreksi menggunakan kombinasi Logika Sistem (PG) dan Groq AI (Esai)
        foreach ($tugas->soal as $soal) {
            $jawabanSiswa = $request->jawaban[$soal->id] ?? null;

            $detail = new DetailJawabanSiswa();
            $detail->tugas_siswa_id = $tugasSiswa->id;
            $detail->soal_id = $soal->id;

            // 🔄 Cek tipe soal berdasarkan isi kolom pilihan
            if (!empty($soal->pilihan)) {
                $totalSoalPg++;
                $detail->jawaban_pg = $jawabanSiswa;

                if (strtolower($soal->kunci_jawaban) === strtolower($jawabanSiswa)) {
                    $jawabanPgBenar++;
                    $detail->skor_soal = 100;
                } else {
                    $detail->skor_soal = 0;
                }
            } else {
                // 🤖 PROSES AUTO-GRADING ESAI OLEH AI
                $totalSoalEsai++;
                $detail->jawaban_esai = $jawabanSiswa;

                try {
                    // Panggil fungsi penilaian AI dari GroqService yang telah di-inject
                    $hasilAI = $this->groqService->nilaiEsaiDenganAI($soal->teks_soal, $soal->kunci_jawaban, $jawabanSiswa);

                    $skorIndividu = $hasilAI['skor'] ?? 0;
                    $detail->skor_soal = $skorIndividu;

                    // 🟢 SIMPAN CATATAN UMPAN BALIK AI AGAR MUNCUL DI DETAIL GURU
                    $detail->catatan_ai = $hasilAI['alasan'] ?? $hasilAI['catatan'] ?? 'Berhasil dinilai otomatis.';

                    $totalSkorEsai += $skorIndividu;
                } catch (\Exception $e) {
                    // ⚠️ JIKA TERJADI ERROR PADA AI, KITA TAMPILKAN ERROR NYA DULU UNTUK DEBBUGING
                    // Hapus data induk agar siswa bisa mengulang jika AI error total
                    $tugasSiswa->delete();

                    // Lemparkan pesan error asli dari API Groq/kodingan ke layar
                    return redirect()->back()->withInput()->with('error', 'Terjadi masalah pada sistem AI: ' . $e->getMessage());
                }
            }
            $detail->save();
        }

        // Kalkulasi Nilai Akhir
        $nilaiPgAkhir = $totalSoalPg > 0 ? round(($jawabanPgBenar / $totalSoalPg) * 100) : 0;
        $nilaiEsaiAkhir = $totalSoalEsai > 0 ? round($totalSkorEsai / $totalSoalEsai) : 0;

        // Formula Gabungan (PG bobot 40%, Esai bobot 60%)
        if ($totalSoalPg > 0 && $totalSoalEsai > 0) {
            $nilaiTotal = round(($nilaiPgAkhir * 0.4) + ($nilaiEsaiAkhir * 0.6));
        } else {
            $nilaiTotal = $totalSoalPg > 0 ? $nilaiPgAkhir : $nilaiEsaiAkhir;
        }

        // 🔄 UPDATE DATA AKHIR DENGAN STATUS SELESAI
        $tugasSiswa->update([
            'nilai_pg' => $totalSoalPg > 0 ? $nilaiPgAkhir : null,
            'nilai_esai' => $totalSoalEsai > 0 ? $nilaiEsaiAkhir : null,
            'nilai_total' => $nilaiTotal,
            'status' => 'selesai'
        ]);

        return redirect()->route('siswa.tugas.index')->with('success', 'Tugas Anda berhasil dikumpulkan.');
    }
}
