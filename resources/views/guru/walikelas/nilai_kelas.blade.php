@extends('guru.main.layout')

@section('title', 'Nilai Kelas Binaan')

@section('kontenGuru')
<main class="pc-container">
    <div class="container-fluid pc-content mt-4 text-dark">
        <div class="mb-4">
            <h3 class="fw-bold text-dark"><i class="ti ti-users text-warning me-2"></i> Pantauan Nilai Kelas Binaan</h3>
            <p class="text-muted">Halaman khusus Wali Kelas untuk mengunduh rekap nilai per Mata Pelajaran yang telah diserahkan oleh Guru Mapel.</p>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0 text-dark">Daftar Rekap Nilai Mata Pelajaran</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 60px;">No</th>
                                <th>Nama Mata Pelajaran</th>
                                <th>Guru Mapel</th>
                                <th>Kelas</th>
                                <th class="text-center" style="width: 250px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarMapelSelesai as $index => $tugas)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge bg-light-info text-info fw-bold fs-6">
                                            {{ $tugas->mataPelajaran->nama_mapel ?? 'Umum' }}
                                        </span>
                                    </td>
                                    <td><strong>{{ $tugas->guru->nama ?? 'Guru Mapel' }}</strong></td>
                                    <td><span class="badge bg-light-primary text-primary">{{ $tugas->kelas->nama_kelas }}</span></td>
                                    <td class="text-center">
                                        <a href="{{ route('walikelas.export_excel', ['mapel_id' => $tugas->mata_pelajaran_id, 'kelas_id' => $tugas->kelas_id]) }}" class="btn btn-sm btn-success shadow-sm fw-bold">
                                            <i class="ti ti-file-spreadsheet me-1"></i> Ekspor Excel Rekap Nilai
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        Belum ada rekap nilai mata pelajaran yang diserahkan oleh Guru Mapel.
                                    </td>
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
