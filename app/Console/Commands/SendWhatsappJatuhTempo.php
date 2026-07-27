<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PembayaranSiswa;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SendWhatsappJatuhTempo extends Command
{
    // Nama perintah yang akan dijalankan di terminal/cron job
    protected $signature = 'pembayaran:ingatkan-jatuh-tempo';

    // Deskripsi singkat command
    protected $description = 'Mengirim notifikasi WhatsApp otomatis ke siswa yang belum lunas saat jatuh tempo';

    public function handle()
    {
        // Mengambil tanggal hari ini (Format: YYYY-MM-DD)
        $hariIni = now()->format('Y-m-d');

        // 1. Ambil data pembayaran_siswa yang statusnya belum lunas/baru dicicil 
        // dan tanggal_selesai pada tabel pembayaran adalah HARI INI (Jatuh Tempo)
        $tagihans = PembayaranSiswa::with(['siswa', 'pembayaran'])
            ->whereIn('status', ['Belum Lunas', 'Dicicil'])
            ->whereHas('pembayaran', function ($query) use ($hariIni) {
                $query->whereDate('tanggal_selesai', $hariIni);
            })->get();

        if ($tagihans->isEmpty()) {
            $this->info('Tidak ada tagihan siswa yang jatuh tempo hari ini.');
            return 0;
        }

        foreach ($tagihans as $tagihan) {
            $siswa = $tagihan->siswa;
            $pembayaran = $tagihan->pembayaran;

            // 2. Validasi apakah data siswa dan field no_telepon tersedia
            if (!$siswa || empty($siswa->no_telepon)) {
                continue;
            }

            // 3. Hitung sisa kekurangan berdasarkan field di tabel Anda
            // Rumus: nominal (dari tabel pembayaran) - nominal_dibayar (dari tabel pembayaran_siswa)
            $sisaTagihan = $pembayaran->nominal - $tagihan->nominal_dibayar;
            
            // Format nomor telepon agar siap kirim via API WA (mengubah '08' menjadi '628')
            $nomorWa = $this->formatNomorWa($siswa->no_telepon);

            // 4. Draft Pesan WhatsApp Kontekstual
            $pesan = "Assalamualaikum Wr. Wb.\n\n";
            $pesan .= "Halo *{$siswa->nama}*,\n";
            $pesan .= "Mengingatkan bahwa hari ini adalah batas akhir (Jatuh Tempo) pembayaran untuk:\n\n";
            $pesan .= "📌 *Jenis Pembayaran:* {$pembayaran->nama_pembayaran}\n";
            $pesan .= "💰 *Total Tagihan:* Rp " . number_format($pembayaran->nominal, 0, ',', '.') . "\n";
            $pesan .= "📉 *Sisa Kekurangan:* Rp " . number_format($sisaTagihan, 0, ',', '.') . "\n\n";
            $pesan .= "Mohon untuk segera melakukan penyelesaian pembayaran melalui tata usaha sekolah. Jika Anda merasa sudah membayar atau melunasi, silakan abaikan pesan ini.\n\n";
            $pesan .= "Terima Terima Kasih.\n_MA Al-IHSAN_";

            // 5. Eksekusi pengiriman via API Gateway
            $this->kirimWhatsApp($nomorWa, $pesan);
        }

        $this->info('Proses pengiriman pesan pengingat jatuh tempo selesai.');
        return 0;
    }

    /**
     * Helper untuk merapikan format nomor HP agar diawali '62' (Standar internasional WhatsApp)
     */
    private function formatNomorWa($nomor)
    {
        // Hilangkan karakter selain angka (spasi, strip, dll)
        $nomor = preg_replace('/[^0-9]/', '', $nomor);
        
        // Jika diawali angka '0', ganti menjadi '62'
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        return $nomor;
    }

    /**
     * Fungsi integrasi ke Vendor API WhatsApp Gateway Pilihan Anda
     */
    private function kirimWhatsApp($nomor, $pesan)
    {
        try {
            // Contoh implementasi menggunakan Fonnte (Silakan sesuaikan endpoint & payload dengan vendor Anda)
            $response = Http::withHeaders([
                'Authorization' => 'Rw864CnRNbtZYccX8NZj', 
            ])->post('https://api.fonnte.com/send', [
                'target' => $nomor,
                'message' => $pesan,
                'countryCode' => '62',
            ]);

            if ($response->failed()) {
                Log::error("Gagal kirim kirim WhatsApp ke nomor {$nomor}: " . $response->body());
            }
        } catch (\Exception $e) {
            Log::error("Sistem gagal mengeksekusi API WhatsApp: " . $e->getMessage());
        }
    }
}