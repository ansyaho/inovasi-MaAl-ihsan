@extends('siswa.akun.layout') {{-- Sesuaikan dengan nama file layout induk siswa Anda --}}

@section('title', 'Rekap Absensi Saya')

@section('kontenSiswa')
<main class="pc-container">
    <div class="container py-4">
        <div class="container pc-content mt-4 text-dark">

            <div class="d-flex align-items-center mb-4">
                <div class="p-2 bg-primary text-white rounded me-3">
                    <i class="ti ti-calendar-check fs-2"></i>
                </div>
                <div>
                    <h4 class="mb-0 fw-bold">Jurnal Kehadiran Saya</h4>
                    <small class="text-muted">Pantau data persentase dan riwayat absensi Anda secara realtime</small>
                </div>
            </div>

            <div class="row mb-4 text-center">
                <div class="col-6 col-md-4 col-lg-2 mb-3">
                    <div class="p-3 border rounded bg-white shadow-sm h-100">
                        <small class="text-muted d-block fw-bold">Kehadiran</small>
                        <span class="fs-3 fw-bold text-primary">{{ $persentase }}%</span>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-3">
                    <div class="p-3 border rounded bg-light-success border-success text-success shadow-sm h-100">
                        <small class="d-block fw-bold">Total Hadir</small>
                        <span class="fs-4 fw-bold">{{ $totalHadir }}</span>
                        <small class="d-block text-muted" style="font-size: 10px;">Hari</small>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-3">
                    <div class="p-3 border rounded bg-light-info border-info text-info shadow-sm h-100">
                        <small class="d-block fw-bold">Total Sakit</small>
                        <span class="fs-4 fw-bold">{{ $totalSakit }}</span>
                        <small class="d-block text-muted" style="font-size: 10px;">Hari</small>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-3">
                    <div class="p-3 border rounded bg-light-warning border-warning text-warning shadow-sm h-100">
                        <small class="d-block fw-bold">Total Izin</small>
                        <span class="fs-4 fw-bold">{{ $totalIzin }}</span>
                        <small class="d-block text-muted" style="font-size: 10px;">Hari</small>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-3">
                    <div class="p-3 border rounded bg-light-danger border-danger text-danger shadow-sm h-100">
                        <small class="d-block fw-bold">Total Alfa</small>
                        <span class="fs-4 fw-bold">{{ $totalAlfa }}</span>
                        <small class="d-block text-muted" style="font-size: 10px;">Hari</small>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 mb-3">
                    <div class="p-3 border rounded bg-secondary text-white shadow-sm h-100">
                        <small class="d-block fw-bold text-white-50">Total KBM</small>
                        <span class="fs-4 fw-bold">{{ $totalPertemuan }}</span>
                        <small class="d-block text-white-50" style="font-size: 10px;">Sesi</small>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="ti ti-history me-2 text-primary"></i>Log Riwayat Kehadiran Masuk Kelas</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th width="20%">Tanggal</th>
                                    <th>Guru Pengajar</th>
                                    <th width="15%" class="text-center">Status</th>
                                    <th width="25%">Catatan Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatAbsensi as $index => $row)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ \Carbon\Carbon::parse($row->absensiKelas->tanggal)->translatedFormat('d F Y') }}</strong>
                                        </td>
                                        <td>
                                            {{ data_get($row->absensiKelas, 'guru.nama', '-') }}
                                        </td>
                                        <td class="text-center">
                                            @if($row->status == 'Hadir')
                                                <span class="badge bg-success px-2 py-1">Hadir</span>
                                            @elseif($row->status == 'Sakit')
                                                <span class="badge bg-info px-2 py-1">Sakit</span>
                                            @elseif($row->status == 'Izin')
                                                <span class="badge bg-warning text-dark px-2 py-1">Izin</span>
                                            @else
                                                <span class="badge bg-danger px-2 py-1">Alfa</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="text-muted small">{{ $row->keterangan ?? '-' }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="ti ti-info-circle d-block fs-1 mb-2 text-warning"></i>
                                            Belum ada data absensi yang direkam untuk Anda.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>
@endsection
