@extends('admin.main.layout') @section('title')
    Laporan Keterlambatan Siswa
@endsection

@section('kontenAdmin')
<main class="pc-container">
        <section class="berita">
<div class="container-fluid px-4 mt-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Laporan Keterlambatan Siswa</h4>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body bg-light rounded">
            <form action="{{ route('admin.laporan.terlambat') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="tanggal_mulai" class="form-label small fw-bold">Dari Tanggal</label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control" value="{{ $tanggalMulai }}" required>
                </div>
                <div class="col-md-3">
                    <label for="tanggal_selesai" class="form-label small fw-bold">Sampai Tanggal</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control" value="{{ $tanggalSelesai }}" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-filter"></i> Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.laporan.terlambat.excel', request()->all()) }}" class="btn btn-success w-100">
                        <i class="bi bi-file-earmark-excel"></i> Excel
                    </a>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.laporan.terlambat.pdf', request()->all()) }}" class="btn btn-danger w-100">
                        <i class="bi bi-file-earmark-pdf"></i> PDF
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 text-white">
                <i class="bi bi-table me-2 text-white"></i>
                Data Keterlambatan Periode: <strong>{{ date('d/m/Y', strtotime($tanggalMulai)) }}</strong> s/d <strong>{{ date('d/m/Y', strtotime($tanggalSelesai)) }}</strong>
            </h6>
            <span class="badge bg-danger">{{ $laporanTerlambat->count() }} Total Kasus</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table id="guruTable" class="table table-hover align-middle mb-0 w-100">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th>Jam Catat</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Petugas</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Lama Keterlambatan</th>
                            <th>Nilai</th> </tr>
                    </thead>
                    <tbody>
                        @forelse($laporanTerlambat as $key => $row)
                            <tr>
                                <td class="text-center">{{ $key + 1 }}</td>
                                <td class="text-center">{{ $row->created_at->format('H:i') }} WIB</td>
                                <td class="text-center">{{ date('d-m-Y', strtotime($row->tanggal)) }}</td>
                                <td class="text-center">{{ $row->nama_hari }}</td>
                                <td>
                                    <i class="bi bi-person-badge me-1"></i>
                                    {{ data_get($row, 'guru.nama', 'N/A') }}
                                </td>
                                <td><strong>{{ data_get($row, 'siswa.nama') }}</strong></td>
                                <td class="text-center">{{ data_get($row, 'siswa.kelas.nama_kelas', 'Tanpa Kelas') }}</td>
                                <td class="text-center">
                                    @if($row->lama_keterlambatan == 'Tepat Waktu')
                                        <span class="badge bg-success">Tepat Waktu</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-clock me-1"></i>{{ $row->lama_keterlambatan }}</span>
                                    @endif
                                </td>
                                <td class="text-center fw-bold text-secondary">
                                    {{ $row->nilai_keterlambatan }}
                                </td>
                            </tr>
                        @empty
                            @endforelse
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
                    "search": "Cari Siswa Terlambat:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data siswa tidak ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data tersedia",
                    "infoFiltered": "(disaring dari _MAX_ total data)",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        });
</script>
@endsection
