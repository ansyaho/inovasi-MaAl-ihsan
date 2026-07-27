@extends('siswa.akun.layout')

@section('title', 'Mengerjakan Tugas')

@section('kontenSiswa')
<div class="pc-container" style="top:99px">
    <section class="sambutan">
        <div class="container pc-content">
            <div class="card bg-light-primary border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="fw-bold text-dark mb-1">{{ $tugas->judul }}</h4>
                    <p class="text-muted mb-0 small text-dark">
                        <i class="ti ti-alert-circle me-1 text-warning"></i> Periksa kembali jawaban Anda dengan teliti sebelum menekan tombol submit akhir.
                    </p>
                </div>
            </div>

            {{-- Form Submit Jawaban ke Controller --}}
            <form action="{{ route('siswa.tugas.store', $tugas->id) }}" method="POST">
                @csrf

                @foreach($tugas->soal as $index => $soal)
                    <div class="card shadow-sm border-0 mb-4 text-dark">
                        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-primary">Soal Nomor {{ $index + 1 }}</span>
                            <span class="badge bg-light-secondary text-secondary fw-bold px-3 py-1">
                                {{-- Menentukan Tipe Soal Berdasarkan Kolom Pilihan --}}
                                Tipe: {{ !empty($soal->pilihan) ? 'Pilihan Ganda (PG)' : 'Esai' }}
                            </span>
                        </div>
                        <div class="card-body">
                            {{-- Teks Soal / Stimulus HOTS --}}
                            <p class="fs-5 text-dark mb-4" style="white-space: pre-line; line-height: 1.6;">{{ $soal->teks_soal }}</p>

                            {{-- 🔄 KONDISI: Jika kolom 'pilihan' tidak null/kosong, tampilkan PG --}}
                            {{-- 🔄 GANTI DENGAN KODE BARU INI: --}}
                            @if(!empty($soal->pilihan))
                                @php
                                    // Pastikan $pilihan adalah array. Jika masih string JSON, baru kita decode.
                                    $pilihan = $soal->pilihan;
                                    if (is_string($pilihan)) {
                                        $pilihan = json_decode($pilihan, true);
                                    }
                                @endphp

                                <div class="d-flex flex-column gap-3 ps-2">
                                    {{-- Mengakomodasi opsi huruf kecil maupun huruf kapital di dalam JSON --}}
                                    @foreach(['a', 'b', 'c', 'd', 'e'] as $opsi)
                                        @if(isset($pilihan[$opsi]) || isset($pilihan[strtoupper($opsi)]))
                                            @php $teksOpsi = $pilihan[$opsi] ?? $pilihan[strtoupper($opsi)]; @endphp
                                            <label class="p-3 border rounded d-flex align-items-center dynamic-option-label style-pointer mb-0" style="cursor: pointer; transition: 0.2s;">
                                                <input type="radio" name="jawaban[{{ $soal->id }}]" value="{{ strtoupper($opsi) }}" class="form-check-input me-3 my-0" required>
                                                <span class="fw-bold me-2">{{ strtoupper($opsi) }}.</span> {{ $teksOpsi }}
                                            </label>
                                        @endif
                                    @endforeach
                                </div>

                            {{-- 🔄 KONDISI: Jika kolom 'pilihan' kosong (null), tampilkan input Esai --}}
                            @else
                                <div class="form-group ps-2">
                                    <label class="form-label fw-bold mb-2 text-muted">Tulis Jawaban Analisis Anda:</label>
                                    <textarea name="jawaban[{{ $soal->id }}]" class="form-control" rows="5" placeholder="Ketik jawaban Anda secara lengkap dan logis di sini..." required></textarea>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                {{-- Tombol Kirim Jawaban Akhir --}}
                <div class="d-flex justify-content-end my-5">
                    <button type="submit" class="btn btn-success btn-lg px-5 fw-bold shadow-sm" onclick="return confirm('Apakah Anda yakin semua jawaban sudah benar dan siap dikirim?')">
                        <i class="ti ti-circle-check me-2"></i> Kumpulkan Jawaban
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>

{{-- CSS Tambahan agar visualisasi pilihan ganda lebih interaktif & modern --}}
<style>
    .dynamic-option-label:hover {
        background-color: #f1f3f5;
        border-color: #0AA05A !important;
    }
    /* Mengubah warna border dan background label saat radio button di dalamnya terpilih */
    .dynamic-option-label:has(input[type="radio"]:checked) {
        background-color: #e8f5e9 !important;
        border-color: #0AA05A !important;
        box-shadow: 0 0 0 1px #0AA05A;
    }
    /* Kustomisasi warna radio button bootstrap agar senada dengan hijau MA Al-Ihsan */
    .form-check-input:checked {
        background-color: #0AA05A;
        border-color: #0AA05A;
    }
</style>
@endsection
