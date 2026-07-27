@extends('admin.main.layout')
@section('title', 'Kelola Jenis Pembayaran')
@section('kontenAdmin')
<main class="pc-container">
    <div class="container pc-content">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold text-primary">Master Data Jenis Pembayaran Sekolah</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBayar">
                    <i class="ti ti-plus"></i> Buat Tagihan Pembayaran
                </button>
            </div>
            {{-- Menampilkan semua error validasi secara ringkas --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Terjadi kesalahan input:</strong>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- Menampilkan session success/error manual --}}
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                        {{-- Letakkan ini di bawah blok @if(session('success')) --}}
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
            <div class="card-body">
                <div class="table-responsive">
                    <table id="mytable" class="table table-bordered table-striped align-middle" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Pembayaran</th>
                                <th>Nominal</th>
                                <th>Target Kelas</th>
                                <th>Rentang Waktu (Deadline)</th>
                                <th width="20%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembayarans as $key => $p)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td class="fw-bold">{{ $p->nama_pembayaran }}</td>
                                <td>Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                                <td>
                                    {{-- Cek apakah data pembayaran ini memiliki relasi kelas di tabel pivot --}}
                                    @if($p->kelas && $p->kelas->count() > 0)
                                        {{-- Jika ada, lakukan perulangan untuk menampilkan semua kelas terpilih --}}
                                        @foreach($p->kelas as $kelasTerpilih)
                                            <span class="badge bg-info mb-1">{{ $kelasTerpilih->nama_kelas }}</span>
                                        @endforeach
                                    @else
                                        {{-- Jika kosong / tidak ada di tabel pivot, berarti berlaku untuk semua siswa --}}
                                        <span class="badge bg-primary">Semua Kelas (Global)</span>
                                    @endif
                                </td>
                                <td>
                                    <code>{{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d/m/Y') }}</code> s/d 
                                    <code>{{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d/m/Y') }}</code>
                                </td>
                                <td class="text-center">
                                    <a href="{{ url('admin/pembayaran/detail/'.$p->id) }}" class="btn btn-success btn-sm">
                                        <i class="ti ti-users"></i> Input Pembayaran Siswa
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahBayar" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ url('admin/pembayaran/store') }}" method="POST" class="modal-content" onsubmit="disableButton(this)">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold text-white">Buat Kategori Pembayaran Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Pembayaran / Iuran</label>
                        <input type="text" name="nama_pembayaran" class="form-control" placeholder="Contoh: SPP Bulan Juli 2026" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Nominal Tarif (Rp)</label>
                        <input type="number" name="nominal" class="form-control" placeholder="Contoh: 150000" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Target Kelas Terbuka</label>
                        
                        <select name="kelas_id[]" id="kelasSelect" class="form-select select2-multiple" multiple="multiple" data-placeholder="Pilih beberapa kelas...">
                            @foreach($daftar_kelas as $kelas)
                                <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">*Kosongkan jika iuran ini ditujukan bagi seluruh siswa sekolah (Semua Kelas).</small>
                    </div>

                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Batas Akhir (Deadline)</label>
                            <input type="date" name="tanggal_selesai" class="form-control" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Terbitkan Tagihan</button>
                </div>
            </form>
        </div>
    </div>
</main>

{{-- Tambahkan aset CSS pendukung tema jika belum ada di induk layout Anda --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

{{-- LOAD SCRIPT JAVASCRIPT --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // PERBAIKAN UTAMA: Hubungkan inisialisasi Select2 ke container Modal Bootstrap
        $('#kelasSelect').select2({
            theme: 'bootstrap-5',
            width: '100%',
            allowClear: true,
            dropdownParent: $('#modalTambahBayar') // 👈 Mengunci posisi dropdown agar tidak tenggelam di belakang modal
        });

        // Inisialisasi DataTables
        $('#mytable').DataTable({
            responsive: true,
            pageLength: 10,
            language: {
                search: "Cari Pembayaran:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Belum ada jenis pembayaran yang dibuat",
                info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                infoEmpty: "Tidak ada data tersedia",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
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