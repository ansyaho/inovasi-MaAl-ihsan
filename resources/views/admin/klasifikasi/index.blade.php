@extends('admin.main.layout')
@section('title')
    Edit-Sambutan
@endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">
                <div class="row mb-4 align-items-center">
                    <div class="col">
                        <h1 class="h3 text-gray-800">Klasifikasi Kode Surat</h1>
                        <p class="mb-0">Kelola master kode surat untuk standarisasi penomoran surat resmi.</p>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKlasifikasi">
                            <i class="ti ti-plus me-1"></i> Tambah Klasifikasi
                        </button>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle" id="mytable" width="100%" cellspacing="0">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="25%">Kode Klasifikasi</th>
                                        <th>Nama Klasifikasi / Jenis Surat</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($klasifikasi as $index => $k)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><span class="badge bg-secondary px-3 py-2 fs-6">{{ $k->kode_klasifikasi }}</span></td>
                                            <td><strong>{{ $k->nama_klasifikasi }}</strong></td>
                                            <td>
                                                <span class="text-muted">Master Data</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalTambahKlasifikasi" tabindex="-1" aria-labelledby="modalTambahKlasifikasiLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="modalTambahKlasifikasiLabel">Tambah Kode Klasifikasi Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.klasifikasi.store') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Kode Klasifikasi</label>
                                    <input type="text" name="kode_klasifikasi" class="form-control" placeholder="Contoh: 005 atau 420 atau 421.3" required>
                                    <small class="text-muted">*Harus unik/tidak boleh sama dengan kode yang sudah ada.</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Klasifikasi / Keterangan</label>
                                    <input type="text" name="nama_klasifikasi" class="form-control" placeholder="Contoh: Undangan / Kurikulum / Kesiswaan" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn-secondary btn" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Kode</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
            <script>
                $(document).ready(function() {
                    $('#mytable').DataTable({
                        "responsive": true,
                        "language": {
                            "search": "Cari Kode:",
                            "lengthMenu": "Tampilkan _MENU_ data per halaman",
                            "zeroRecords": "Data tidak ditemukan",
                            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                            "infoEmpty": "Tidak ada data tersedia",
                            "paginate": {
                                "next": "Selanjutnya",
                                "previous": "Sebelumnya"
                            }
                        }
                    });
                });
            </script>

        </section>
    </main>
@endsection
