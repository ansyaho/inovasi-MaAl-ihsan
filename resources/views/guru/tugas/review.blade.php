@extends('guru.main.layout')

@section('title', 'Review Draf Soal AI')

@section('kontenGuru')
<main class="pc-container">
    <section class="sambutan">
        <div class="container pc-content py-4">
            <div class="page-header mb-4 d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold"><i class="ti ti-edit text-warning me-2"></i> Review Draf Soal Groq AI</h3>
                    <p class="text-muted mb-0">Silakan koreksi atau sesuaikan redaksi kalimat soal dan kunci jawaban di bawah ini.</p>
                </div>
            </div>

            {{-- Menampilkan Pesan Sukses / Error jika ada --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('tugas.publish', $tugas->id) }}" method="POST">
                @csrf
                @method('PUT')

                @if($tugas->soal->isEmpty())
                    <div class="card shadow-sm border-0 mb-3 text-center py-5">
                        <div class="card-body">
                            <i class="ti ti-file-alert text-warning mb-2" style="font-size: 50px;"></i>
                            <h5 class="fw-bold text-dark">Belum ada soal yang berhasil dibuat.</h5>
                            <p class="text-muted">Proses generate AI gagal atau data kosong. Silakan kembali dan coba generate ulang.</p>
                            <a href="{{ route('tugas.index') }}" class="btn btn-secondary btn-sm mt-2">Kembali ke Daftar Tugas</a>
                        </div>
                    </div>
                @else
                    @foreach($tugas->soal as $index => $soal)
                        <div class="card shadow-sm border-0 mb-3 text-dark">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-2">
                                <span class="fw-bold text-primary">Nomor {{ $index + 1 }} (Tipe: {{ $soal->tipe_soal }})</span>
                            </div>
                            <div class="card-body">
                                {{-- Input Teks Soal --}}
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Pertanyaan / Soal</label>
                                    <textarea name="soal[{{ $soal->id }}][teks_soal]" class="form-control" rows="2" required>{{ $soal->teks_soal }}</textarea>
                                </div>

                                {{-- Kondisi jika Tipe Soal adalah Pilihan Ganda (PG) --}}
                                @if($soal->tipe_soal === 'PG' || !empty($soal->pilihan))
                                    @php
                                        // Pastikan data pilihan berupa array PHP (mengatasi auto-cast model maupun string mentah)
                                        $pilihan = is_string($soal->pilihan) ? json_decode($soal->pilihan, true) : $soal->pilihan;
                                    @endphp

                                    {{-- Input Pilihan A, B, C, D --}}
                                    <div class="row g-2 mb-3">
                                        @foreach(['a', 'b', 'c', 'd'] as $opsi)
                                            <div class="col-md-6">
                                                <div class="input-group">
                                                    {{-- Label huruf kapital (A, B, C, D) --}}
                                                    <span class="input-group-text fw-bold bg-white">{{ strtoupper($opsi) }}</span>

                                                    {{-- Input teks pilihan (mendukung index huruf kecil 'a' maupun kapital 'A' dari hasil AI) --}}
                                                    <input type="text" name="soal[{{ $soal->id }}][pilihan][{{ $opsi }}]" class="form-control"
                                                           value="{{ $pilihan[$opsi] ?? $pilihan[strtoupper($opsi)] ?? '' }}" required>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    {{-- Pilih Kunci Jawaban PG --}}
                                    <div class="col-md-4 mb-2">
                                        <label class="form-label fw-bold text-success">Kunci Jawaban Benar</label>
                                        <select name="soal[{{ $soal->id }}][kunci_jawaban]" class="form-select fw-bold">
                                            @foreach(['a', 'b', 'c', 'd'] as $opsi)
                                                <option value="{{ $opsi }}" {{ strtolower($soal->kunci_jawaban) == $opsi ? 'selected' : '' }}>
                                                    Opsi {{ strtoupper($opsi) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @else
                                    {{-- Kondisi jika Tipe Soal adalah Esai --}}
                                    <div class="mb-2">
                                        <label class="form-label fw-bold text-success">Pedoman Kata Kunci Jawaban Benar (Esai)</label>
                                        <input type="text" name="soal[{{ $soal->id }}][kunci_jawaban]" class="form-control" value="{{ $soal->kunci_jawaban }}" required>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    {{-- Tombol Aksi --}}
                    {{-- 🔄 KODE BARU: Menggunakan formaction agar tombol bisa mengirim data ke route berbeda --}}
                    <div class="d-flex justify-content-end gap-2 my-4">
                        {{-- Tombol Simpan Draf --}}
                        <button type="submit" formaction="{{ route('tugas.saveDraft', $tugas->id) }}" class="btn btn-light px-4 fw-bold border text-secondary">
                            <i class="ti ti-device-floppy me-1"></i> Simpan sebagai Draf
                        </button>

                        {{-- Tombol Rilis (menggunakan action default dari tag <form>) --}}
                        <button type="submit" class="btn btn-success px-5 shadow-sm fw-bold">
                            <i class="ti ti-send me-1"></i> Rilis & Kirim Ke Siswa
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </section>
</main>
@endsection
