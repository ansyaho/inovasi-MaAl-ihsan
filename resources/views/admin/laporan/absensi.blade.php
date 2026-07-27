@extends('admin.main.layout') {{-- Sesuaikan dengan nama layout admin Anda --}}

@section('title', 'Laporan Absensi Siswa')

@section('kontenAdmin')
<main class="pc-container">
    <section class="berita">
        <div class="container-fluid pc-content mt-4">
            <div class="page-header mb-4">
                <h3 class="fw-bold"><i class="ti ti-report-analytics text-primary me-2"></i> Laporan Rekap Absensi Siswa</h3>
            </div>

            <!-- CARD 1: FILTER LAPORAN -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-dark fw-bold"><i class="ti ti-filter me-1"></i> Filter Pencarian & Rentang Waktu</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.laporan.absensi') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Tanggal Mulai Jurnal</label>
                                <input type="date" name="tanggal_mulai" class="form-control" value="{{ request('tanggal_mulai', date('Y-m-01')) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Tanggal Selesai Jurnal</label>
                                <input type="date" name="tanggal_selesai" class="form-control" value="{{ request('tanggal_selesai', date('Y-m-d')) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Kelas</label>
                                <select name="kelas_id" class="form-control">
                                    <option value="">-- Semua Kelas --</option>
                                    @foreach($daftarKelas as $kelas)
                                        <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-12 d-flex justify-content-end gap-2 mt-3">
                                <a href="{{ route('admin.laporan.absensi') }}" class="btn btn-secondary px-4"><i class="ti ti-refresh me-1"></i> Reset Filter</a>
                                <button type="submit" class="btn btn-primary px-4"><i class="ti ti-search me-1"></i> Ambil Laporan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @php
                // HITUNG TOTAL AKUMULASI GLOBAL DARI SELURUH REKAP SISWA YANG DI-FILTER
                $globalHadir = 0;
                $globalSakit = 0;
                $globalIzin  = 0;
                $globalAlfa  = 0;

                foreach($laporanAbsensi as $siswa) {
                    $globalHadir += $siswa->detailsAbsensi->where('status', 'Hadir')->count();
                    $globalSakit += $siswa->detailsAbsensi->where('status', 'Sakit')->count();
                    $globalIzin  += $siswa->detailsAbsensi->where('status', 'Izin')->count();
                    $globalAlfa  += $siswa->detailsAbsensi->where('status', 'Alfa')->count();
                }
                $globalTotal = $globalHadir + $globalSakit + $globalIzin + $globalAlfa;
            @endphp

            <!-- CARD 2: RINGKASAN REKAP TOTAL GLOBAL -->
            <div class="row mb-4 text-center text-dark mx-0">
                <div class="col-md-12 px-0 mb-2 text-start">
                    <h6 class="fw-bold text-muted"><i class="ti ti-sum me-1"></i> Akumulasi Akumulatif Seluruh Kehadiran Berdasarkan Filter:</h6>
                </div>
                <div class="col-6 col-md-2 p-1">
                    <div class="p-3 border rounded bg-white shadow-sm">
                        <small class="text-muted d-block fw-bold">Total Kehadiran</small>
                        <span class="fs-4 fw-bold text-primary">{{ $globalTotal }}</span> <small class="text-muted text-xs">Sesi</small>
                    </div>
                </div>
                <div class="col-6 col-md-2 p-1">
                    <div class="p-3 border rounded bg-light-success border-success text-success shadow-sm">
                        <small class="d-block fw-bold">Total Hadir</small>
                        <span class="fs-4 fw-bold">{{ $globalHadir }}</span>
                    </div>
                </div>
                <div class="col-6 col-md-2 p-1">
                    <div class="p-3 border rounded bg-light-info border-info text-info shadow-sm">
                        <small class="d-block fw-bold">Total Sakit</small>
                        <span class="fs-4 fw-bold">{{ $globalSakit }}</span>
                    </div>
                </div>
                <div class="col-6 col-md-2 p-1">
                    <div class="p-3 border rounded bg-light-warning border-warning text-warning shadow-sm">
                        <small class="d-block fw-bold">Total Izin</small>
                        <span class="fs-4 fw-bold">{{ $globalIzin }}</span>
                    </div>
                </div>
                <div class="col-6 col-md-2 p-1">
                    <div class="p-3 border rounded bg-light-danger border-danger text-danger shadow-sm">
                        <small class="d-block fw-bold">Total Alfa</small>
                        <span class="fs-4 fw-bold">{{ $globalAlfa }}</span>
                    </div>
                </div>
                <div class="col-6 col-md-2 p-1">
                    <div class="p-3 border rounded bg-secondary text-white shadow-sm">
                        <small class="d-block fw-bold text-white-50">Filter Kelas</small>
                        <span class="fw-bold d-block text-truncate fs-6" title="{{ request('kelas_id') ? 'Aktif' : 'Semua Kelas' }}">
                            {{ request('kelas_id') ? $daftarKelas->where('id', request('kelas_id'))->first()->nama_kelas ?? '-' : 'Semua Kelas' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- CARD 3: TABEL UTAMA LAPORAN REKAP SISWA -->
            <div class="card shadow-sm border-0">
                <!-- PERUBAHAN: Menambahkan Header Card untuk menampung tombol Ekspor Luar tanpa Modal -->
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-dark fw-bold"><i class="ti ti-list me-1"></i> Data Kehadiran Siswa</h5>
                    <div>
                        <!-- Tombol Cetak PDF Global (Membawa Query String Filter yang sedang Aktif) -->
                        <a href="{{ route('admin.laporan.absensi.pdf', request()->query()) }}" class="btn btn-sm btn-danger text-white me-2" target="_blank">
                            <i class="ti ti-file-type-pdf me-1"></i> Cetak PDF Laporan
                        </a>
                        <!-- Tombol Ekspor Excel Global (Membawa Query String Filter yang sedang Aktif) -->
                        <a href="{{ route('admin.laporan.absensi.excel', request()->query()) }}" class="btn btn-sm btn-success text-white">
                            <i class="ti ti-file-spreadsheet me-1"></i> Ekspor Excel
                        </a>
                    </div>
                </div>

                <div class="card-body p-2">
                    <div class="table-responsive">
                        <table id="guruTable" class="table table-hover align-middle mb-0 w-100">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>NISN</th>
                                    <th>Nama Siswa</th>
                                    <th>Kelas</th>
                                    <th class="text-center">Akumulasi Absensi (H / S / I / A)</th>
                                    <th class="text-center" width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laporanAbsensi as $key => $siswa)
                                    @php
                                        $hadir = $siswa->detailsAbsensi->where('status', 'Hadir')->count();
                                        $sakit = $siswa->detailsAbsensi->where('status', 'Sakit')->count();
                                        $izin  = $siswa->detailsAbsensi->where('status', 'Izin')->count();
                                        $alfa  = $siswa->detailsAbsensi->where('status', 'Alfa')->count();
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $siswa->nisn ?? '-' }}</td>
                                        <td><strong>{{ $siswa->nama }}</strong></td>
                                        <td>
                                            <span class="badge bg-light-primary text-primary fw-bold">{{ data_get($siswa, 'kelas.nama_kelas', '-') }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-success" title="Hadir">{{ $hadir }} H</span>
                                            <span class="badge bg-info" title="Sakit">{{ $sakit }} S</span>
                                            <span class="badge bg-warning text-dark" title="Izin">{{ $izin }} I</span>
                                            <span class="badge bg-danger" title="Alfa">{{ $alfa }} A</span>
                                        </td>
                                        <td class="text-center">
                                            <!-- Tombol Detail Log Siswa (Modal) -->
                                            <button type="button" class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#detailModal{{ $siswa->id }}">
                                                <i class="ti ti-eye me-1"></i> Detail Log
                                            </button>

                                            <!-- MODAL DETAIL UNTUK TIAP SISWA (Hanya berisi riwayat log absen harian siswa, tombol unduhnya sudah pindah ke atas) -->
                                            <div class="modal fade" id="detailModal{{ $siswa->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $siswa->id }}" aria-hidden="true">
                                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-info text-white">
                                                            <h5 class="modal-title text-white" id="detailModalLabel{{ $siswa->id }}">
                                                                <i class="ti ti-user me-2"></i> Riwayat Absensi Jurnal - {{ $siswa->nama }}
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body p-4 text-start">
                                                            <div class="row mb-3 bg-light p-3 rounded mx-0 text-dark">
                                                                <div class="col-md-6 mb-2">
                                                                    <small class="text-muted d-block">Nama Lengkap</small>
                                                                    <strong class="text-dark">{{ $siswa->nama }}</strong>
                                                                </div>
                                                                <div class="col-md-6 mb-2">
                                                                    <small class="text-muted d-block">NISN / Kelas</small>
                                                                    <strong class="text-dark">{{ $siswa->nisn ?? '-' }} / {{ data_get($siswa, 'kelas.nama_kelas', '-') }}</strong>
                                                                </div>
                                                            </div>

                                                            <!-- KOTAK STATISTIK MINI -->
                                                            <div class="row mb-4 mx-0 text-center text-dark">
                                                                <div class="col-3 p-1">
                                                                    <div class="p-2 border rounded bg-light-success border-success text-success shadow-sm">
                                                                        <small class="d-block fw-bold">Hadir</small>
                                                                        <span class="fs-5 fw-bold">{{ $hadir }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="p-2 border rounded bg-light-info border-info text-info shadow-sm">
                                                                        <small class="d-block fw-bold">Sakit</small>
                                                                        <span class="fs-5 fw-bold">{{ $sakit }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="p-2 border rounded bg-light-warning border-warning text-warning shadow-sm">
                                                                        <small class="d-block fw-bold">Izin</small>
                                                                        <span class="fs-5 fw-bold">{{ $izin }}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-3 p-1">
                                                                    <div class="p-2 border rounded bg-light-danger border-danger text-danger shadow-sm">
                                                                        <small class="d-block fw-bold">Alfa</small>
                                                                        <span class="fs-5 fw-bold">{{ $alfa }}</span>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <!-- HISTORI RIWAYAT ABSENSI SISWA -->
                                                            <h6 class="fw-bold mb-2 text-dark"><i class="ti ti-history"></i> Log Riwayat Absensi Masuk:</h6>
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered table-striped align-middle mb-0">
                                                                    <thead class="table-light">
                                                                        <tr>
                                                                            <th width="8%" class="text-center">No</th>
                                                                            <th width="25%">Tanggal</th>
                                                                            <th>Guru Pengajar</th>
                                                                            <th width="20%" class="text-center">Status</th>
                                                                            <th>Catatan Keterangan</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        @forelse($siswa->detailsAbsensi as $index => $detail)
                                                                            <tr>
                                                                                <td class="text-center">{{ $index + 1 }}</td>
                                                                                <td>{{ \Carbon\Carbon::parse($detail->absensiKelas->tanggal)->translatedFormat('d M Y') }}</td>
                                                                                <td>{{ data_get($detail->absensiKelas, 'guru.nama', '-') }}</td>
                                                                                <td class="text-center">
                                                                                    @if($detail->status == 'Hadir')
                                                                                        <span class="badge bg-success px-2 py-1">Hadir</span>
                                                                                    @elseif($detail->status == 'Sakit')
                                                                                        <span class="badge bg-info px-2 py-1">Sakit</span>
                                                                                    @elseif($detail->status == 'Izin')
                                                                                        <span class="badge bg-warning text-dark px-2 py-1">Izin</span>
                                                                                    @else
                                                                                        <span class="badge bg-danger px-2 py-1">Alfa</span>
                                                                                    @endif
                                                                                </td>
                                                                                <td><span class="text-muted small">{{ $detail->keterangan ?? '-' }}</span></td>
                                                                            </tr>
                                                                        @empty
                                                                            <tr>
                                                                                <td colspan="5" class="text-center text-muted">Tidak ada riwayat absensi pada rentang waktu ini.</td>
                                                                            </tr>
                                                                        @endforelse
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>

                                                        <div class="modal-footer bg-light">
                                                            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#guruTable').DataTable({
            "pageLength": 10,
            "lengthMenu": [5, 10, 25, 50],
            "language": {
                "search": "Cari Cepat Siswa:",
                "lengthMenu": "Tampilkan _MENU_ baris data",
                "zeroRecords": "Siswa tidak ditemukan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ siswa",
                "infoEmpty": "Tidak ada data tersedia",
                "infoFiltered": "(disaring dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Berikutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });
</script>
@endsection
