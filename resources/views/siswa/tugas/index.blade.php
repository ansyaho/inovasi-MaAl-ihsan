@extends('siswa.akun.layout')

@section('title', 'Daftar Tugas Mandiri')

@section('kontenSiswa')
<div class="pc-container" style="top:99px">
    <section class="sambutan">
        <div class="container pc-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark"><i class="ti ti-books text-primary me-2"></i> Tugas & Evaluasi</h3>
                    <p class="text-muted mb-0">Daftar tugas active yang wajib Anda kerjakan.</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm mb-4">{{ session('error') }}</div>
            @endif

            <div class="row">
                @forelse($daftarTugas as $tugas)
                    @php
                        $statusPengerjaan = $tugas->tugasSiswa->first();
                        $sudahLewat = \Carbon\Carbon::parse($tugas->tenggat_waktu)->isPast();
                    @endphp
                    <div class="col-md-6 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body d-flex flex-column justify-content-between text-dark">
                                <div>
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-light-primary text-primary fw-bold px-3 py-2 rounded">
                                            {{ $tugas->jenis ?? $tugas->jenis_tugas ?? 'Tugas' }}
                                        </span>

                                        {{-- Status Badge --}}
                                        @if($statusPengerjaan)
                                            <span class="badge bg-success text-white">Selesai Dikerjakan</span>
                                        @elseif($sudahLewat)
                                            <span class="badge bg-danger text-white">Sudah Lewat Tenggat</span>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum Dikerjakan</span>
                                        @endif
                                    </div>

                                    {{-- 🔄 MENAMPILKAN NAMA MATA PELAJARAN --}}
                                    <div class="text-primary small fw-bold mb-1 mt-2">
                                        <i class="ti ti-user me-1"></i> Guru: {{ $tugas->guru->nama ?? 'Guru Pengampu' }}
                                    </div>
                                    {{-- 🔄 TAMPILKAN NAMA MATA PELAJARAN --}}
                                    <div class="text-primary small fw-bold mb-1 mt-2">
                                        <i class="ti ti-book me-1"></i>
                                        {{ $tugas->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}
                                    </div>

                                    <h4 class="fw-bold text-dark mb-1">{{ $tugas->judul }}</h4>
                                    <p class="text-muted small mb-3">
                                        <i class="ti ti-calendar-event me-1"></i> Batas Waktu:
                                        <span class="fw-bold text-danger">{{ \Carbon\Carbon::parse($tugas->tenggat_waktu)->translatedFormat('d F Y, H:i') }}</span>
                                    </p>
                                </div>

                                <div class="d-grid mt-3">
                                    @if($statusPengerjaan)
                                        <button class="btn btn-secondary py-2 fw-bold" disabled>
                                            <i class="ti ti-check me-1"></i> Sudah Dikumpulkan
                                        </button>
                                    @elseif($sudahLewat)
                                        <button class="btn btn-outline-danger py-2 fw-bold" disabled>
                                            <i class="ti ti-lock me-1"></i> Waktu Habis
                                        </button>
                                    @else
                                        <a href="{{ route('siswa.tugas.kerjakan', $tugas->id) }}" class="btn btn-primary py-2 fw-bold shadow-sm">
                                            <i class="ti ti-edit me-1"></i> Mulai Kerjakan Soal
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="ti ti-clipboard-off text-muted mb-3" style="font-size: 60px;"></i>
                        <h5 class="text-dark fw-bold">Belum ada tugas untuk kelas Anda</h5>
                        <p class="text-muted">Semua tugas Anda telah selesai dirampungkan atau guru belum merilis tugas baru.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</div>
@endsection
