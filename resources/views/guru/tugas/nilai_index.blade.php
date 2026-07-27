@extends('guru.main.layout')

@section('title', 'Rekap Nilai Siswa')

@section('kontenGuru')
<main class="pc-container">
    <div class="container-fluid pc-content mt-4">
        <div class="mb-4">
            <h3 class="fw-bold text-dark"><i class="ti ti-award text-success me-2"></i> Rekap Nilai: {{ $tugas->judul }}</h3>
            <p class="text-muted">Pantau hasil pengerjaan evaluasi HOTS mandiri siswa.</p>
        </div>

        <div class="card shadow-sm border-0 text-dark">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Siswa</th>
                                <th>Waktu Kumpul</th>
                                <th class="text-center">Nilai PG (40%)</th>
                                <th class="text-center">Nilai Esai (60%)</th>
                                <th class="text-center fw-bold text-primary">Nilai Total</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($listNilai as $index => $nilai)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-bold">{{ $nilai->user->name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($nilai->dikirim_pada)->translatedFormat('d M Y, H:i') }} WIB</td>
                                    <td class="text-center"><span class="badge bg-light-secondary text-secondary fs-6">{{ $nilai->nilai_pg ?? '-' }}</span></td>
                                    <td class="text-center"><span class="badge bg-light-info text-info fs-6">{{ $nilai->nilai_esai ?? '-' }}</span></td>
                                    <td class="text-center"><span class="badge bg-primary text-white fs-5 fw-bold">{{ $nilai->nilai_total }}</span></td>
                                    <td class="text-center">
                                        <a href="{{ route('tugas.nilai.detail', [$tugas->id, $nilai->id]) }}" class="btn btn-sm btn-light-primary fw-bold border">
                                            <i class="ti ti-eye me-1"></i> Cek Lembar Jawab
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Belum ada siswa yang mengumpulkan tugas ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
