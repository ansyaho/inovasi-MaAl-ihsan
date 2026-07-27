@extends('guru.main.layout')

@section('title', 'Detail Jawaban Siswa')

@section('kontenGuru')
<main class="pc-container">
    <div class="container-fluid pc-content mt-4">
        <div class="mb-4">
            <a href="{{ route('tugas.nilai', $tugas->id) }}" class="btn btn-sm btn-light mb-3 border text-secondary"><i class="ti ti-arrow-left"></i> Kembali ke Rekap</a>
            <h3 class="fw-bold text-dark">Lembar Evaluasi: {{ $tugasSwa->user->name }}</h3>
            <p class="text-muted">Nilai Akhir Gabungan: <span class="badge bg-primary fs-5">{{ $tugasSiswa->nilai_total }}</span></p>
        </div>

        @foreach($tugasSiswa->detailJawaban as $index => $detail)
            <div class="card shadow-sm border-0 mb-4 text-dark">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom">
                    <span class="fw-bold text-dark">Nomor {{ $index + 1 }} (Tipe: {{ $detail->soal->tipe_soal }})</span>
                    <span class="badge {{ $detail->skor_soal > 50 ? 'bg-light-success text-success' : 'bg-light-danger text-danger' }} fs-6 fw-bold">
                        Skor: {{ $detail->skor_soal ?? 0 }} / 100
                    </span>
                </div>
                <div class="card-body">
                    <p class="fs-6 text-dark fw-bold mb-3" style="white-space: pre-line;">{{ $detail->soal->teks_soal }}</p>

                    <div class="p-3 bg-light rounded border mb-3">
                        <strong class="text-secondary d-block mb-1">Jawaban Siswa:</strong>
                        <p class="mb-0 text-dark">
                            @if($detail->soal->tipe_soal === 'PG')
                                <span class="fw-bold text-primary">{{ strtoupper($detail->jawaban_pg) }}.</span>
                            @else
                                {{ $detail->jawaban_esai }}
                            @endif
                        </p>
                    </div>

                    <div class="p-3 bg-light-success rounded border">
                        <strong class="text-success d-block mb-1">
                            {{ $detail->soal->tipe_soal === 'PG' ? 'Kunci Jawaban Sistem:' : 'Pedoman Ideal Kunci Jawaban (AI):' }}
                        </strong>
                        <p class="mb-0 text-dark" style="white-space: pre-line;">{{ $detail->soal->kunci_jawaban }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</main>
@endsection
