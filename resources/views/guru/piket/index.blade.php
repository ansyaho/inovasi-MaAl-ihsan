@extends('guru.main.layout')

@section('title')
   Absen Piket
@endsection

@section('kontenGuru')

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white py-3">
            <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i> Input Manual Siswa Terlambat</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('guru.piket.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="cari_siswa" class="form-label font-weight-bold">Cari Nama / NISN Siswa</label>
                        <input type="text" id="cari_siswa" class="form-control" placeholder="Ketik nama atau NISN..." required autocomplete="off">
                        <input type="hidden" name="siswa_id" id="siswa_id_hidden">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="keterangan" class="form-label font-weight-bold">Alasan / Keterangan Terlambat</label>
                        <input type="text" name="keterangan" id="keterangan" class="form-control" placeholder="Contoh: Kesiangan / Ban Bocor">
                    </div>
                </div>

                <div id="info_siswa" class="alert alert-info d-none py-2 mb-3">
                    <div class="row small">
                        <div class="col-sm-4"><strong>Nama:</strong> <span id="nama_terpilih">-</span></div>
                        <div class="col-sm-4"><strong>Kelas:</strong> <span id="kelas_terpilih">-</span></div>
                        <div class="col-sm-4"><strong>NISN:</strong> <span id="nisn_terpilih">-</span></div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-plus-circle me-1"></i> Catat Keterlambatan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white py-3">
            <h5 class="mb-0 text-white"><i class="bi bi-table me-2 text-white"></i> Daftar Siswa Terlambat Hari Ini ({{ date('d-m-Y') }})</h5>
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
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        // 1. Inisialisasi DataTables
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

        // 2. Integrasi Autocomplete Manual
        $("#cari_siswa").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "{{ route('guru.piket.cari_siswa') }}",
                    data: { term: request.term },
                    dataType: "json",
                    success: function(data) {
                        response(data);
                    },
                    error: function(xhr) {
                        console.log("Autocomplete Error: ", xhr.responseText);
                    }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                // Tampilkan info siswa terpilih secara mendetail
                $("#siswa_id_hidden").val(ui.item.id);
                $("#nama_terpilih").text(ui.item.nama);
                $("#kelas_terpilled").text(ui.item.kelas);
                $("#kelas_terpilih").text(ui.item.kelas);
                $("#nisn_terpilih").text(ui.item.nisn);
                $("#info_siswa").removeClass('d-none');
            }
        });
    });
</script>

@if(session('success'))
<script>Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}" });</script>
@endif
@if(session('error'))
<script>Swal.fire({ icon: 'error', title: 'Gagal!', text: "{{ session('error') }}" });</script>
@endif

@endsection
