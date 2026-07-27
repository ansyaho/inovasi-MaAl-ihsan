<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\SuratKeluar;
use App\Http\Controllers\Controller;
use App\Models\KlasifikasiSurat;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratKeluarController extends Controller
{
    public function index()
    {
        $suratKeluar = \DB::table('surat_keluars')->orderBy('created_at', 'desc')->get();
        $klasifikasi = KlasifikasiSurat::all();

        return view('admin.surat_keluar.index', compact('suratKeluar', 'klasifikasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_klasifikasi' => 'required|string',
            'tujuan_surat'     => 'required|string|max:255',
            'perihal'          => 'required|string|max:255',
            'poin_penting'     => 'required|string',
            'tanggal_keluar'   => 'required|date',
        ]);

        $namaKlasifikasi = \DB::table('klasifikasi_surats')
            ->where('kode_klasifikasi', $request->kode_klasifikasi)
            ->value('nama_klasifikasi') ?? 'Surat Resmi';

        $isiSuratHtml = '';

        // Fungsi pembantu draf darurat (Mock) jika API Groq bermasalah
        $buatDrafDarurat = function() use ($request, $namaKlasifikasi) {
            return "
                <p>Dengan hormat,</p>
                <p>Sehubungan dengan adanya agenda sekolah yang bersifat penting, bersama surat ini kami bermaksud untuk menyampaikan hal terkait <strong>" . e($request->perihal) . "</strong> kepada Yth. " . e($request->tujuan_surat) . ".</p>
                <p>Adapun rincian informasi dan instruksi pelaksanaan adalah sebagai berikut:</p>
                <div style='background-color: #f8f9fa; padding: 10px; border-left: 3px solid #0d6efd; margin: 10px 0;'>
                    " . nl2br(e($request->poin_penting)) . "
                </div>
                <p>Demikian surat " . e($namaKlasifikasi) . " ini kami sampaikan. Atas perhatian, kerja sama, dan kehadiran Bapak/Ibu tepat pada waktunya, kami mengucapkan terima kasih.</p>
            ";
        };

        if (!env('GROQ_API_KEY')) {
            $isiSuratHtml = $buatDrafDarurat();
        } else {
            try {
                $prompt = "Anda adalah sekretaris sekolah profesional yang ahli dalam menyusun naskah dinas resmi.
                Tugas Anda adalah membuat ISI INTI (BODY) dari sebuah surat sekolah berdasarkan data berikut:
                - Jenis Surat: {$namaKlasifikasi} (Kode: {$request->kode_klasifikasi})
                - Perihal: {$request->perihal}
                - Ditujukan Kepada: {$request->tujuan_surat}
                - Poin/Inti Konten: {$request->poin_penting}

                KETENTUAN MUTLAK (WAJIB DIPATUHI):
                1. TITIK AWAL & AKHIR: Output HARUS dimulai langsung dari Salam Pembuka (contoh: 'Dengan hormat,' atau 'Assalamualaikum wr. wb,') dan diakhiri TEPAT pada Salam Penutup (contoh: '...terima kasih.').
                2. LARANGAN KERAS (DILARANG DOUBLE): JANGAN menuliskan kembali elemen-elemen berikut karena sudah ada di template aplikasi:
                   - JANGAN tulis tempat dan tanggal surat (seperti 'Jombang, ...')
                   - JANGAN tulis blok kata 'Nomor:', 'Sifat:', 'Lampiran:', atau 'Perihal:'
                   - JANGAN tulis alamat tujuan (seperti 'Kepada Yth...', 'di Tempat')
                   - JANGAN tulis bagian tanda tangan bawah, jabatan penutup, nama kepala sekolah, atau NIP.
                3. FORMAT KONTEN ACARA: Jika di dalam poin isi terdapat rincian (Hari, Tanggal, Waktu, Tempat, Acara), susunlah menggunakan tabel HTML bersih tanpa border agar rapi dan lurus saat di-render. Contoh formatnya:
                   <table>
                       <tr><td width='20%'>Hari, tanggal</td><td width='3%'>:</td><td>[Hari, Tanggal]</td></tr>
                       <tr><td>Waktu</td><td>:</td><td>[Waktu]</td></tr>
                       <tr><td>Tempat</td><td>:</td><td>[Tempat]</td></tr>
                       <tr><td>Acara</td><td>:</td><td>[Nama Acara/Agenda]</td></tr>
                   </table>
                4. SIFAT OUTPUT: Output harus berupa RAW HTML murni yang siap disisipkan. JANGAN bungkus output dengan penanda markdown seperti ```html atau ```. Cukup keluarkan tag <p> dan tag HTML terkait saja.";

                $apiKey = trim(env('GROQ_API_KEY'));
                $apiKey = str_replace(['"', "'"], '', $apiKey);
                $urlGroq = 'https://api.groq.com/openai/v1/chat/completions';

                $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                    ->withHeaders([
                        'Authorization' => 'Bearer ' . $apiKey,
                        'Content-Type'  => 'application/json',
                    ])->post($urlGroq, [
                        'model'    => 'llama-3.3-70b-versatile',
                        'messages' => [['role' => 'user', 'content' => $prompt]],
                        'temperature' => 0.3
                    ]);

                if ($response->successful()) {
                    $hasilAi = $response->json()['choices'][0]['message']['content'];
                    $isiSuratHtml = str_replace(['```html', '```'], '', $hasilAi);
                    $isiSuratHtml = trim($isiSuratHtml);
                } else {
                    $isiSuratHtml = $buatDrafDarurat();
                }

            } catch (\Exception $e) {
                $isiSuratHtml = $buatDrafDarurat();
            }
        }

        // Simpan data draf awal ke Database Menggunakan query builder insertGetId untuk menangkap ID surat
        $idSuratBaru = \DB::table('surat_keluars')->insertGetId([
            'no_surat'         => null,
            'kode_klasifikasi' => $request->kode_klasifikasi,
            'tujuan_surat'     => $request->tujuan_surat,
            'perihal'          => $request->perihal,
            'poin_penting'     => $request->poin_penting,
            'isi_surat_html'   => $isiSuratHtml, // Pastikan nama field disesuaikan di database
            'status'           => 'Draft',
            'tanggal_keluar'   => $request->tanggal_keluar,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        // 🌟 PERBAIKAN UTAMA: Otomatis berpindah (Redirect) ke halaman form edit bawa ID-nya
        return redirect()->route('surat-keluar.edit', $idSuratBaru)
                         ->with('success', 'Draf isi berhasil dibuat oleh AI. Silakan edit semua konten jika diperlukan.');
    }

    // 🌟 FUNGSI BARU: MENAMPILKAN FORM EDIT SEMUA KONTEN SURAT
    public function edit($id)
    {
        $surat = \DB::table('surat_keluars')->where('id', $id)->first();
        if (!$surat) abort(404);

        $klasifikasi = \DB::table('klasifikasi_surats')->get(); // Jika butuh opsi ganti klasifikasi

        return view('admin.surat_keluar.edit', compact('surat', 'klasifikasi'));
    }

    // 🌟 FUNGSI BARU: PROSES UPDATE HASIL EDITAN USER SEBELUM DISERAHKAN KE KEPALA SEKOLAH
    public function update(Request $request, $id)
    {
        $request->validate([
            'tujuan_surat'   => 'required|string|max:255',
            'perihal'        => 'required|string|max:255',
            'isi_surat_html' => 'required|string',
        ]);

        // Bersihkan teks nomor surat jika masih bawaan placeholder template kosong
        $noSurat = $request->no_surat;
        if (str_contains($noSurat, '[Klik untuk')) {
            $noSurat = null;
        }

        // Parsing teks tanggal indonesia (contoh: "22 Juni 2026") menjadi format database "2026-06-22"
        try {
            $tanggalClean = trim($request->tanggal_keluar);
            $tanggalDb = \Carbon\Carbon::parse($tanggalClean)->format('Y-m-d');
        } catch (\Exception $e) {
            $tanggalDb = now()->format('Y-m-d'); // fallback jika user merusak format tanggal text
        }

        // Update data dinamis dari lembar kertas digital ke database
        \DB::table('surat_keluars')->where('id', $id)->update([
            'no_surat'       => $noSurat,
            'tujuan_surat'   => trim($request->tujuan_surat),
            'perihal'        => trim($request->perihal),
            'tanggal_keluar' => $tanggalDb,
            'isi_surat_html' => $request->isi_surat_html, // Teks HTML hasil live CKEditor
            'updated_at'     => now(),
        ]);

        // Selesai simpan, kembalikan ke halaman daftar utama surat keluar
        return redirect()->route('admin.surat-keluar.index')
                         ->with('success', 'Perubahan surat berhasil disimpan langsung dari lembar kerja!');
    }

    public function approve($id)
    {
        $surat = \DB::table('surat_keluars')->where('id', $id)->first();
        if (!$surat) return redirect()->back();

        $tahunIni = date('Y');
        $jumlahSuratTahunIni = \DB::table('surat_keluars')
            ->where('status', 'Disetujui')
            ->whereYear('tanggal_keluar', $tahunIni)
            ->count();

        $nomorUrutNext = str_pad($jumlahSuratTahunIni + 1, 3, '0', STR_PAD_LEFT);
        $nomorSuratResmi = $nomorUrutNext . '/' . $surat->kode_klasifikasi . '/TU-SCH/' . $tahunIni;

        \DB::table('surat_keluars')->where('id', $id)->update([
            'no_surat'   => $nomorSuratResmi,
            'status'     => 'Disetujui',
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Surat resmi disetujui! Nomor surat: ' . $nomorSuratResmi . ' dan TTD digital telah ditempel.');
    }

    public function previewPdf($id)
    {
        $surat = \DB::table('surat_keluars')->where('id', $id)->first();
        if (!$surat) abort(404);

        $pdf = Pdf::loadView('admin.surat_keluar.pdf', compact('surat'))
                  ->setPaper('a4', 'portrait');

        $namaFile = 'Draft';
        if ($surat->no_surat) {
            $namaFile = str_replace('/', '-', $surat->no_surat);
        }

        return $pdf->stream('Surat_Keluar_' . $namaFile . '.pdf');
    }
}
