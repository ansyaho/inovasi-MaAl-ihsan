@extends('admin.main.layout')
@section('title')
    Manajemen Surat Masuk @endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">
                <div class="row mb-4 align-items-center">
                    <div class="col">
                        <h1 class="h3 text-gray-800">Manajemen Surat Masuk</h1>
                        <p class="mb-0">Kelola dokumen surat yang masuk ke instansi/sekolah.</p>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSurat">
                            <i class="ti ti-plus me-1"></i> Tambah Surat Masuk
                        </button>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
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
                                        <th>No. Surat</th>
                                        <th>Asal Instansi</th>
                                        <th>Perihal</th>
                                        <th>Tanggal Surat</th>
                                        <th>Diterima</th>
                                        <th>File</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($suratMasuk as $index => $surat)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><strong>{{ $surat->no_surat }}</strong></td>
                                            <td>{{ $surat->asal_instansi }}</td>
                                            <td>{{ $surat->perihal }}</td>
                                            <td>{{ \Carbon\Carbon::parse($surat->tanggal_surat)->translatedFormat('d F Y') }}</td>
                                            <td>{{ \Carbon\Carbon::parse($surat->tanggal_diterima)->translatedFormat('d F Y') }}</td>
                                            <td>
                                                @if($surat->file_surat)
                                                    <a href="{{ asset('storage/' . $surat->file_surat) }}" target="_blank" class="btn btn-sm btn-light-danger text-danger">
                                                        <i class="ti ti-file-text"></i> Lihat PDF
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalTambahSurat" tabindex="-1" aria-labelledby="modalTambahSuratLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="modalTambahSuratLabel">Input Surat Masuk Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.surat-masuk.store') }}" method="POST" enctype="multipart/form-data" onsubmit="disableButton(this)">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Nomor Surat Resmi</label>
                                        <input type="text" name="no_surat" class="form-control" placeholder="Contoh: 421.3/024/Disdik" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Asal Instansi Pengirim</label>
                                        <input type="text" name="asal_instansi" class="form-control" placeholder="Contoh: Dinas Pendidikan Kota" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Perihal / Isi Ringkas</label>
                                    <input type="text" name="perihal" class="form-control" placeholder="Contoh: Undangan Rapat Koordinasi BOS" required>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Tanggal Tertera di Surat</label>
                                        <input type="date" name="tanggal_surat" class="form-control" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Tanggal Diterima Sekolah</label>
                                        <input type="date" name="tanggal_diterima" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Scan File Surat (PDF / Gambar)</label>
                                    <input type="file" name="file_surat" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                    <small class="text-muted">*Format file disarankan: PDF (Maksimal 2MB)</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Surat Masuk</button>
                            </div>
                        </form>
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
            // Inisialisasi DataTables pada id mytable
            $('#mytable').DataTable({
                "responsive": true,
                "language": {
                    "search": "Cari Surat:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data tidak ditemukan",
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
        // Fungsi proteksi klik ganda saat kirim formulir
    function disableButton(form) {
        const button = form.querySelector('button[type="submit"]');
        if (button) {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
        }
    }
    </script>
@endsection
