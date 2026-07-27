@extends('guru.main.layout') {{-- Sesuaikan dengan nama layout guru Anda --}}

@section('title', 'Detail Pengumpulan Siswa')

@section('kontenGuru')
<main class="pc-container">
    <section class="sambutan">
    <div class="container pc-content py-4">
    <div class="mb-3">
        <a href="{{ route('tugas.list_pengumpulan', $tugas->id) }}" class="btn btn-secondary btn-sm shadow-sm">
    <i class="ti ti-arrow-left me-1"></i> Kembali ke List Pengumpulan
</a>
    </div>

    <div class="card border-0 shadow-sm mb-4 text-dark">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <span class="badge bg-light-success text-success fw-bold px-3 py-2 mb-2">TUGAS SELESAI</span>
                    <h3 class="fw-bold mb-1">{{ $tugas->judul }}</h3>
                    <p class="text-muted mb-0">
                        Nama Siswa: <strong>{{ $tugasSiswa->siswa->nama ?? 'Siswa' }}</strong> |
                        Waktu Kirim: {{ \Carbon\Carbon::parse($tugasSiswa->dikirim_pada)->format('d M Y, H:i') }} WIB
                    </p>
                </div>

                <div class="col-md-5 text-md-end mt-3 mt-md-0">
                    <div class="d-inline-block text-center border-start ps-4 me-3">
                        <span class="text-muted small d-block">Nilai PG (40%)</span>
                        <h4 class="fw-bold text-primary mb-0">{{ $tugasSiswa->nilai_pg ?? '-' }}</h4>
                    </div>
                    <div class="d-inline-block text-center border-start ps-4 me-3">
                        <span class="text-muted small d-block">Nilai Esai (60%)</span>
                        <h4 class="fw-bold text-warning mb-0">{{ $tugasSiswa->nilai_esai ?? '-' }}</h4>
                    </div>
                    <div class="d-inline-block text-center border-start ps-4 bg-light-primary p-2 rounded">
                        <span class="text-muted small d-block">Nilai Total</span>
                        <h3 class="fw-bold text-success mb-0">{{ $tugasSiswa->nilai_total }}</h3>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('tugas.review_jawaban', $tugasSiswa->id) }}" class="btn btn-warning btn-md fw-bold shadow-sm w-100">
                            <i class="ti ti-edit me-1"></i> Koreksi Manual & Edit Nilai
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h4 class="fw-bold text-dark mb-3">Lembar Jawaban Siswa</h4>

    @foreach($detailJawaban as $index => $detail)
        <div class="card border-0 shadow-sm mb-4 text-dark">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <span class="fw-bold text-primary">Soal Nomor {{ $index + 1 }}</span>
                @if(!empty($detail->soal->pilihan))
                    <span class="badge bg-info">Pilihan Ganda</span>
                @else
                    <span class="badge bg-warning">Esai (Dinilai AI)</span>
                @endif
            </div>
            <div class="card-body">
                <p class="fs-5 mb-4 text-dark" style="white-space: pre-line; line-height: 1.6;">
                    {{ $detail->soal->teks_soal }}
                </p>

                @if(!empty($detail->soal->pilihan))
                    @php
                        $pilihan = $detail->soal->pilihan;
                        if (is_string($pilihan)) {
                            $pilihan = json_decode($pilihan, true);
                        }
                    @endphp

                    <div class="mb-4">
                        <label class="fw-bold text-muted mb-2">Pilihan Jawaban:</label>
                        <div class="d-flex flex-column gap-2 ps-2">
                            @foreach(['a', 'b', 'c', 'd', 'e'] as $opsi)
                                @if(isset($pilihan[$opsi]) || isset($pilihan[strtoupper($opsi)]))
                                    @php
                                        $teksOpsi = $pilihan[$opsi] ?? $pilihan[strtoupper($opsi)];
                                        $isKunci = strtoupper($opsi) === strtoupper($detail->soal->kunci_jawaban);
                                        $isJawabanSiswa = strtoupper($opsi) === strtoupper($detail->jawaban_pg);
                                    @endphp

                                    <div class="p-3 border rounded d-flex align-items-center
                                        {{ $isKunci ? 'bg-light-success border-success text-success fw-bold' : '' }}
                                        {{ $isJawabanSiswa && !$isKunci ? 'bg-light-danger border-danger text-danger' : '' }}">

                                        <span class="fw-bold me-2">{{ strtoupper($opsi) }}.</span> {{ $teksOpsi }}

                                        @if($isKunci)
                                            <span class="badge bg-success ms-auto"><i class="ti ti-check"></i> Kunci Jawaban</span>
                                        @endif
                                        @if($isJawabanSiswa)
                                            <span class="badge {{ $isKunci ? 'bg-success' : 'bg-danger' }} ms-2">Jawaban Siswa</span>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded d-flex justify-content-between align-items-center">
                        <div>
                            <span>Skor Soal ini:</span>
                            <strong class="{{ $detail->skor_soal == 100 ? 'text-success' : 'text-danger' }}">
                                {{ $detail->skor_soal }} / 100
                            </strong>
                        </div>
                        <div>
                            @if($detail->skor_soal == 100)
                                <span class="badge bg-success"><i class="ti ti-circle-check"></i> BENAR</span>
                            @else
                                <span class="badge bg-danger"><i class="ti ti-circle-x"></i> SALAH</span>
                            @endif
                        </div>
                    </div>

                @else
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h6 class="fw-bold text-muted mb-2">Jawaban Siswa:</h6>
                                    <p class="mb-0 fs-6 text-dark" style="white-space: pre-line;">
                                        {{ $detail->jawaban_esai ?? 'Siswa tidak mengisi jawaban.' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card bg-light-primary border-0">
                                <div class="card-body">
                                    <h6 class="fw-bold text-primary mb-2">Pedoman Kunci Jawaban Ideal:</h6>
                                    <p class="mb-0 fs-6 text-dark" style="white-space: pre-line;">
                                        {{ $detail->soal->kunci_jawaban }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card border-warning bg-light-warning mt-2 text-dark">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-warning mb-0">
                                    <i class="ti ti-cpu me-1"></i> Analisis & Penilaian Groq AI
                                </h6>
                                <span class="badge bg-warning text-dark fw-bold px-3 py-1">
                                    Skor: {{ $detail->skor_soal }} / 100
                                </span>
                            </div>
                            <p class="mb-0 text-dark" style="font-style: italic;">
                                <strong>Umpan Balik AI:</strong> "{{ $detail->catatan_ai ?? 'Analisis AI berhasil disimpan secara otomatis.' }}"
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</div>
    </section>
</main>
@endsection
