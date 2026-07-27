@extends('guru.main.layout') {{-- ⚠️ Sesuaikan jika nama layout utama guru Anda berbeda, misal: guru.akun.layout --}}

@section('title', 'Daftar Pengumpulan Tugas')

@section('kontenGuru')
<main class="pc-container">
    <section class="sambutan">
    <div class="container pc-content py-4">
    <div class="mb-3">
        <a href="{{ route('tugas.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="ti ti-arrow-left me-1"></i> Kembali ke Tugas
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-4 bg-light text-dark">
        <div class="card-body p-4">
            <span class="badge bg-light-primary text-primary fw-bold px-3 py-2 mb-2">KELAS: {{ $tugas->kelas->nama_kelas }}</span>
            <h3 class="fw-bold mb-1 text-dark">{{ $tugas->judul }}</h3>
            <p class="text-muted mb-0">
                Tenggat Waktu: <strong>{{ \Carbon\Carbon::parse($tugas->tenggat_waktu)->translatedFormat('d M Y, H:i') }} WIB</strong>
            </p>

        </div>
        <div>
                    <form action="{{ route('tugas.kirim_walikelas', $tugas->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengirim rekap nilai kelas ini ke Wali Kelas?')">
                        @csrf
                        <button type="submit" class="btn btn-success fw-bold shadow-sm">
                            <i class="ti ti-brand-telegram me-1"></i> Kirim Nilai ke Wali Kelas
                        </button>
                    </form>
                </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0 text-dark">Status Pengumpulan Siswa</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4" style="width: 80px;">No</th>
                            <th>Nama Siswa</th>
                            <th>Status</th>
                            <th>Nilai Total</th>
                            <th class="text-end pe-4" style="width: 200px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarSiswa as $index => $siswa)
                            @php
                                // Cek apakah siswa ini sudah mengumpulkan tugas
                                $statusTugas = $pengumpulan->get($siswa->id);
                            @endphp
                            <tr>
                                <td class="ps-4">{{ $index + 1 }}</td>
                                <td>
                                    <span class="fw-semibold text-dark">{{ $siswa->nama }}</span>
                                    <small class="text-muted d-block">NISN: {{ $siswa->nisn ?? '-' }}</small>
                                </td>
                                <td>
                                    @if($statusTugas && $statusTugas->status === 'selesai')
                                        <span class="badge bg-light-success text-success fw-bold px-3 py-2">
                                            <i class="ti ti-circle-check me-1"></i> Sudah Mengumpulkan
                                        </span>
                                    @else
                                        <span class="badge bg-light-danger text-danger fw-bold px-3 py-2">
                                            <i class="ti ti-circle-clock me-1"></i> Belum Mengumpulkan
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($statusTugas && $statusTugas->status === 'selesai')
                                        <strong class="text-success fs-5">{{ $statusTugas->nilai_total }}</strong>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if($statusTugas && $statusTugas->status === 'selesai')
                                        {{-- Tombol Detail untuk melihat hasil koreksi AI dan PG --}}
                                        <a href="{{ route('tugas.pengumpulan', ['tugas_id' => $tugas->id, 'siswa_id' => $siswa->id]) }}" class="btn btn-primary btn-sm shadow-sm">
                                            <i class="ti ti-eye me-1"></i> Lihat Detail & Nilai
                                        </a>
                                    @else
                                        <button class="btn btn-light btn-sm text-muted" disabled>
                                            <i class="ti ti-lock me-1"></i> Belum Mengisi
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="ti ti-users fs-1 d-block mb-2 text-secondary"></i>
                                    Tidak ada siswa terdaftar di kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
    </section>
</main>
@endsection
