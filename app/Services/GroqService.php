<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GroqService
{
    protected $apiKey;
    protected $apiUrl;

    public function __construct()
    {
        // Mengambil API Key dari file .env
        $this->apiKey = env('GROQ_API_KEY_SOAL');
        $this->apiUrl = 'https://api.groq.com/openai/v1/chat/completions';
    }

    /**
     * Generate Soal Berdasarkan Topik
     */
    public function generateSoal($topik, $tipe, $jumlah)
    {
        // Memperketat prompt agar AI wajib membuat soal HOTS sesuai topik
        $prompt = "Bertindaklah sebagai ahli pembuat soal kurikulum merdeka. Buatkan {$jumlah} soal {$tipe} yang mendalam mengenai topik/materi: '{$topik}'.\n";
        $prompt .= "Karakteristik Soal WAJIB:\n";
        $prompt .= "1. Harus berbasis HOTS (Higher Order Thinking Skills), menuntut analisis, penalaran kritis, dan pemecahan masalah (C3-C5), BUKAN sekadar hafalan.\n";
        $prompt .= "2. Berikan STIMULUS (seperti cerita pendek, kasus, data tabel, atau skenario) sebelum masuk ke inti pertanyaan.\n";
        $prompt .= "3. Sesuaikan tingkat kesulitan bahasa dan esensi materi dengan target kelas yang disebutkan pada topik.\n\n";

        if ($tipe == 'Pilihan Ganda') {
            $prompt .= "Format output WAJIB berupa objek JSON dengan satu key utama bernama 'soal_list' yang berisi array objek soal.\n";
            $prompt .= "Setiap objek di dalam array harus memiliki key exact: 'soal' (termasuk teks stimulusnya), 'pilihan' (objek dengan key a, b, c, d, e), dan 'kunci_jawaban' (berisi huruf a/b/c/d/e).\n";
        } else {
            $prompt .= "Format output WAJIB berupa objek JSON dengan satu key utama bernama 'soal_list' yang berisi array objek soal.\n";
            $prompt .= "Setiap objek di dalam array harus memiliki key exact: 'soal' (termasuk teks stimulusnya), dan 'kunci_jawaban' (pedoman/kata kunci penilaian analisis).\n";
        }

        return $this->callGroq($prompt, true);
    }

    /**
     * Koreksi Otomatis Jawaban Esai Siswa
     */
    public function nilaiEsaiDenganAI($soal, $pedomanKunci, $jawabanSiswa)
    {
        $prompt = "Bertindaklah sebagai Asesor/Guru Korektor profesional tingkat Madrasah Aliyah (MA).\n";
        $prompt .= "Tugas Anda adalah menilai jawaban esai siswa berdasarkan soal dan pedoman kunci jawaban yang disediakan.\n\n";

        $prompt .= "--- DATA EVALUASI ---\n";
        $prompt .= "Pertanyaan Soal: \"{$soal}\"\n";
        $prompt .= "Pedoman Kunci Jawaban (Ideal): \"{$pedomanKunci}\"\n";
        $prompt .= "Jawaban dari Siswa: \"{$jawabanSiswa}\"\n";
        $prompt .= "---------------------\n\n";

        $prompt .= "Kriteria Penilaian:\n";
        $prompt .= "1. Berikan skor angka bulat antara 0 sampai 100.\n";
        $prompt .= "2. Jika jawaban kosong atau sama sekali tidak nyambung, berikan skor 0.\n";
        $prompt .= "3. Jika jawaban memiliki inti penalaran yang mirip atau mendekati pedoman (walau bahasanya berbeda), berikan skor proporsional (misal 70-90).\n";
        $prompt .= "4. Berikan alasan/umpan balik singkat kenapa siswa mendapatkan skor tersebut.\n\n";

        $prompt .= "Format output WAJIB berupa JSON dengan struktur exact seperti ini:\n";
        $prompt .= "{\n";
        $prompt .= "  \"skor\": 85,\n";
        $prompt .= "  \"alasan\": \"Siswa memahami konsep X dengan baik, namun kurang menjelaskan bagian Y.\"\n";
        $prompt .= "}";

        // Panggil API Groq
        $responseArray = $this->callGroq($prompt, true);

        // 🔄 KODE FIX: Karena callGroq() sudah me-return Array PHP, langsung kembalikan datanya di sini.
        // Ditambahkan fallback array aman jika AI menghasilkan return null.
        return $responseArray ?? [
            'skor' => 0,
            'alasan' => 'Gagal mendapatkan penilaian dari AI.'
        ];
    }

    /**
     * Fungsi Inti Komunikasi Ke API Groq
     */
    private function callGroq($prompt, $jsonMode = false)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type'  => 'application/json',
            ])->post($this->apiUrl, [
                'model' => 'llama-3.3-70b-versatile',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'response_format' => $jsonMode ? ['type' => 'json_object'] : null,
                'temperature' => 0.2
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $rawContent = $result['choices'][0]['message']['content'] ?? '';

                // RegEx untuk memastikan teks yang diambil hanya blok JSON { ... }
                if (preg_match('/\{[\s\S]*\}/', $rawContent, $matches)) {
                    $cleanJson = $matches[0];
                } else {
                    $cleanJson = $rawContent;
                }

                // Melakukan decode JSON menjadi Array PHP di sini
                return json_decode($cleanJson, true);
            }

            Log::error('Groq API Error Status: ' . $response->status());
            return null;

        } catch (\Exception $e) {
            Log::error('Groq Service Exception: ' . $e->getMessage());
            return null;
        }
    }
}
