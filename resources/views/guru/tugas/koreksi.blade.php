@extends('guru.main.layout')

@section('title', 'Koreksi Lembar Jawaban Siswa')

@section('kontenGuru')
<main class="pc-container">
    <div class="container-fluid pc-content mt-4 text-dark">
        <div class="mb-4 mt-4">
            {{-- 🟢 PERBAIKAN 1: Mengarah ke list_pengumpulan agar tidak error parameter --}}
            <a href="{{ route('tugas.list_pengumpulan', $rekap->tugas_id) }}" class="btn btn-sm btn-light mb-3 border text-secondary">
                <i class="ti ti-arrow-left"></i> Kembali ke Daftar Pengumpulan
            </a>
            <h3 class="fw-bold text-dark"><i class="ti ti-file-analytics text-warning me-2"></i> Evaluasi Jawaban Siswa</h3>
            {{-- 🟢 PERBAIKAN 2: Menggunakan relasi $rekap->siswa->nama --}}
            <p class="text-muted">Nama Siswa: <strong>{{ $rekap->siswa->nama }}</strong> | Tugas: {{ $rekap->tugas->judul }}</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
        @endif

        {{-- 🟢 PERBAIKAN 3: Menyesuaikan nama nama route action ke tugas.update_nilai --}}
        <form action="{{ route('tugas.override_nilai', $rekap->id) }}" method="POST">
            @csrf
            {{-- Menggunakan POST sesuai spesifikasi router --}}
            @method('PUT')
            @foreach($details as $index => $detail)
                <div class="card shadow-sm border-0 mb-4 text-dark">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
                        <span class="fw-bold text-dark">Soal Nomor {{ $index + 1 }} (Tipe: {{ $detail->soal->tipe_soal }})</span>

                        {{-- Input Skor Per Nomor Soal --}}
                        <div class="d-flex align-items-center gap-2">
                            <label class="form-label mb-0 small text-muted fw-bold">Skor:</label>
                            <input type="number"
                                   name="detail_nilai[{{ $detail->id }}]"
                                   value="{{ $detail->skor_soal ?? 0 }}"
                                   class="form-control text-center fw-bold"
                                   style="width: 80px;"
                                   min="0"
                                   max="100"
                                   {{ $detail->soal->tipe_soal === 'PG' ? 'readonly' : '' }} required>
                            <span class="text-muted fw-bold">/ 100</span>
                        </div>
                    </div>
                    <div class="card-body">
                        {{-- Pertanyaan --}}
                        <p class="fs-6 text-dark fw-bold mb-3" style="white-space: pre-line;">{{ $detail->soal->teks_soal }}</p>

                        {{-- Jawaban Siswa --}}
                        <div class="p-3 bg-light rounded border mb-3">
                            <strong class="text-secondary d-block mb-1">Jawaban Siswa:</strong>
                            <p class="mb-0 text-dark">
                                @if($detail->soal->tipe_soal === 'PG')
                                    <span class="fw-bold text-primary">{{ strtoupper($detail->jawaban_pg) }}.</span>
                                @else
                                    {{ $detail->jawaban_esai ?? '(Siswa tidak mengisi jawaban esai)' }}
                                @endif
                            </p>
                        </div>

                        {{-- Pedoman / Kunci Jawaban Ideal --}}
                        <div class="p-3 bg-light-success rounded border">
                            <strong class="text-success d-block mb-1">
                                {{ $detail->soal->tipe_soal === 'PG' ? 'Kunci Jawaban Sistem:' : 'Pedoman Ideal Kunci Jawaban (AI):' }}
                            </strong>
                            <p class="mb-0 text-dark" style="white-space: pre-line;">{{ $detail->soal->kunci_jawaban }}</p>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Tombol Simpan Hasil Peninjauan Manual --}}
            <div class="d-flex justify-content-end my-5">
                <button type="submit" class="btn btn-success btn-lg px-5 fw-bold shadow-sm">
                    <i class="ti ti-device-floppy me-2"></i> Simpan & Perbarui Nilai Akhir
                </button>
            </div>
        </form>
    </div>
</main>
@endsection
