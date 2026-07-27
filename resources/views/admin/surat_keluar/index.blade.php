@extends('admin.main.layout')
@section('title')
    Surat Keluar
@endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">
                <div class="row mb-4 align-items-center">
                    <div class="col">
                        <h1 class="h3 text-gray-800">Manajemen Surat Keluar</h1>
                        <p class="mb-0">Registrasi draf surat keluar dan sistem penomoran otomatis.</p>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahSuratKeluar">
                            <i class="ti ti-plus me-1"></i> Buat Draf Surat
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
                        <strong>Peringatan:</strong> {{ session('error') }}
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
                                        <th>No. Surat Resmi</th>
                                        <th>Tujuan Surat</th>
                                        <th>Perihal</th>
                                        <th>Tanggal Keluar</th>
                                        <th>Status</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($suratKeluar as $index => $surat)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                @if($surat->no_surat)
                                                    <span class="badge bg-success px-2 py-1 fs-6 fw-bold">{{ $surat->no_surat }}</span>
                                                @else
                                                    <span class="text-warning"><i>Draft Pending</i></span>
                                                @endif
                                            </td>
                                            <td><strong>{{ $surat->tujuan_surat }}</strong></td>
                                            <td>{{ $surat->perihal }}</td>
                                            <td>{{ \Carbon\Carbon::parse($surat->tanggal_keluar)->translatedFormat('d F Y') }}</td>
                                            <td>
                                                @if($surat->status == 'Draft')
                                                    <span class="badge bg-warning text-dark px-3 py-2">Menunggu ACC</span>
                                                @else
                                                    <span class="badge bg-success px-3 py-2">Sah & Terkirim</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('admin.surat-keluar.preview', $surat->id) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                        <i class="ti ti-file-text"></i> PDF
                                                    </a>

                                                    @if($surat->status == 'Draft')
                                                        <button class="btn btn-sm btn-success flex-grow-1" data-bs-toggle="modal" data-bs-target="#modalApprove{{ $surat->id }}">
                                                            <i class="ti ti-check"></i> ACC
                                                        </button>
                                                    @else
                                                        <button class="btn btn-sm btn-light flex-grow-1" disabled><i class="ti ti-lock"></i> Terarsip</button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="modalApprove{{ $surat->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header bg-success text-white">
                                                        <h5 class="modal-title">Konfirmasi Persetujuan Surat</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('admin.surat-keluar.approve', $surat->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-body text-center py-4">
                                                            <i class="ti ti-discount-check text-success" style="font-size: 4rem;"></i>
                                                            <h4 class="mt-3">Setujui Surat Keluar Ini?</h4>
                                                            <p class="text-muted">Sistem akan menerbitkan nomor urut resmi otomatis dan membubuhkan tanda tangan digital Anda pada dokumen PDF.</p>
                                                        </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-success">Ya, Setujui & Beri TTD</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalTambahSuratKeluar" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Buat Surat Pintar AI</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.surat-keluar.store') }}" method="POST" onsubmit="disableButton(this)">
                            @csrf
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Pilih Jenis / Klasifikasi Surat</label>
                                        <select name="kode_klasifikasi" class="form-select" required>
                                            <option value="">-- Pilih Kode Klasifikasi --</option>
                                            @foreach($klasifikasi as $k)
                                                <option value="{{ $k->kode_klasifikasi }}">{{ $k->kode_klasifikasi }} - {{ $k->nama_klasifikasi }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Tanggal Surat</label>
                                        <input type="date" name="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Ditujukan Kepada (Penerima)</label>
                                        <input type="text" name="tujuan_surat" class="form-control" placeholder="Contoh: Orang Tua Wali Murid Kelas X" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">Perihal / Judul Kegiatan</label>
                                        <input type="text" name="perihal" class="form-control" placeholder="Contoh: Rapat Pembagian Raport Semester Ganjil" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Poin Penting Isi Surat (Akan disusun otomatis oleh AI)</label>
                                    <textarea name="poin_penting" class="form-control" rows="5" placeholder="Tuliskan detail inti surat di sini. Contoh:&#10;- Dilaksanakan Hari Sabtu, 20 Juni 2026 jam 08:00 WIB&#10;- Tempat di ruang kelas masing-masing wali kelas&#10;- Wajib membawa kartu ujian siswa" required></textarea>
                                    <small class="text-muted">*Tulis poin acak saja, AI sistem yang akan mengubahnya menjadi kalimat formal baku.</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary"><i class="ti ti-cpu me-1"></i> Generate Draf via AI</button>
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
                            "search": "Cari Surat:",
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
                function disableButton(form) {
        const button = form.querySelector('button[type="submit"]');
        if (button) {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
        }
    }
            </script>

        </section>
    </main>
@endsection
