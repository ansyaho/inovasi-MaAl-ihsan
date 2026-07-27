@extends('admin.main.layout')

@section('title')
    Data Siswa - MA Al-Ihsan
@endsection

{{-- Dorong CSS ke stack styles bawaan layout utama --}}
@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endpush

@section('kontenAdmin')
    <main class="pc-container">
        <section class="sambutan">
            <div class="container pc-content">
                <div class="row">
                    <div class="col-12">

                        {{-- NOTIFIKASI SYSTEM --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="ti ti-circle-check me-2"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="ti ti-alert-triangle me-2"></i> {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <h6 class="fw-bold"><i class="ti ti-alert-circle me-2"></i> Gagal Validasi File:</h6>
                                <ul class="mb-0 email-list ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        {{-- KARTU UTAMA DATA TABLES --}}
                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between py-3">
                                <h5 class="mb-0 fw-bold text-primary">Data Seluruh Siswa MA Al-Ihsan</h5>
                                <div>
                                    <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
                                        <i class="ti ti-plus"></i> Tambah Manual
                                    </button>
                                    <button class="btn btn-success me-4 d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalImportSiswa">
                                        <i class="ti ti-file-upload fs-5"></i> Import Excel/CSV
                                    </button>

                                    {{-- Tombol PDF --}}
                                    <a href="{{ url('siswasemua/export-pdf?kelas_id=' . request('kelas_id')) }}" class="btn btn-danger me-2">
                                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                                    </a>

                                    {{-- Tombol Excel Export --}}
                                    <a href="{{ url('siswasemua/export-excel?kelas_id=' . request('kelas_id')) }}" class="btn btn-success">
                                        <i class="bi bi-file-earmark-excel-fill"></i> Excel
                                    </a>
                                </div>
                            </div>

                            <div class="card-body">
                                {{-- FORM FILTER KELAS --}}
                                <form action="{{ url('admin/siswasemua') }}" method="GET" class="row g-3 mb-4 align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">Saring Berdasarkan Kelas :</label>
                                        <select name="kelas_id" class="form-select" onchange="this.form.submit()">
                                            <option value="">-- Tampilkan Semua Kelas --</option>
                                            @foreach($daftar_kelas as $kelas)
                                                <option value="{{ $kelas->id }}" {{ request('kelas_id') == $kelas->id ? 'selected' : '' }}>
                                                    {{ $kelas->nama_kelas }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <a href="{{ url('admin/siswasemua') }}" class="btn btn-secondary w-100">Reset Filter</a>
                                    </div>
                                </form>

                                {{-- TABEL DATA SISWA (MYTABLE) --}}
                                <div class="table-responsive">
                                    <table id="mytable" class="table table-bordered table-striped align-middle" style="width:100%">
                                        <thead class="table-dark">
                                            <tr>
                                                <th width="5%">No</th>
                                                <th>NISN</th>
                                                <th>Nama Siswa</th>
                                                <th width="5%">L/P</th>
                                                <th>Kelas</th>
                                                <th>Username</th>
                                                <th>Status Akun</th>
                                                <th width="10%" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($siswas as $key => $siswa)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td><code>{{ $siswa->nisn }}</code></td>
                                                    <td class="fw-bold">{{ $siswa->nama }}</td>
                                                    <td>
                                                        {{-- 🛠️ FIX: Mengubah $siswa->jk menjadi $siswa->jk --}}
                                                        <span class="badge {{ $siswa->jk == 'L' ? 'bg-info' : 'bg-danger' }}">
                                                            {{ $siswa->jk }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">
                                                            {{ $siswa->kelas->nama_kelas ?? 'Belum Ada Kelas' }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $siswa->username }}</td>
                                                    <td>
                                                        <span class="badge bg-success">Aktif ({{ ucfirst($siswa->role ?? 'siswa') }})</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditSiswa{{ $siswa->id }}">
                                                            <i class="ti ti-edit"></i> Edit
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div> {{-- Akhir dari table-responsive --}}

                                {{-- Kumpulan Modal Edit diletakkan di luar tabel agar HTML Valid --}}
                                @foreach($siswas as $siswa)
                                    <div class="modal fade" id="modalEditSiswa{{ $siswa->id }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <form action="{{ url('siswasemua/update/' . $siswa->id) }}" method="POST" class="modal-content">
                                                @csrf

                                                <div class="modal-header bg-warning text-dark">
                                                    <h5 class="modal-title fw-bold">Form Edit Data: {{ $siswa->nama }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body p-4 text-start">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">NISN</label>
                                                                <input type="text" name="nisn" class="form-control" value="{{ $siswa->nisn }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Nama Lengkap</label>
                                                                <input type="text" oninput="this.value = this.value.toUpperCase()" name="nama" class="form-control" value="{{ $siswa->nama }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                                                {{-- 🛠️ FIX: Mengubah name="jk" menjadi name="jk" --}}
                                                                <select name="jk" class="form-select" required>
                                                                    <option value="L" {{ $siswa->jk == 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                                                                    <option value="P" {{ $siswa->jk == 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Pilih Kelas</label>
                                                                <select name="kelas_id" class="form-select" required>
                                                                    @foreach($daftar_kelas as $kelas)
                                                                        <option value="{{ $kelas->id }}" {{ $siswa->kelas_id == $kelas->id ? 'selected' : '' }}>
                                                                            {{ $kelas->nama_kelas }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Alamat</label>
                                                                <textarea name="alamat" class="form-control" rows="3">{{ $siswa->alamat }}</textarea>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Tahun Ajaran / Angkatan</label>
                                                                <input type="number" name="tahun" class="form-control" value="{{ $siswa->tahun }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Nama Ayah Kandung</label>
                                                                <input type="text" oninput="this.value = this.value.toUpperCase()" name="nama_ayah" class="form-control" value="{{ $siswa->nama_ayah }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">No. Telepon / WhatsApp</label>
                                                                <input type="text" name="no_telepon" class="form-control" value="{{ $siswa->no_telepon }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Username Login</label>
                                                                <input type="text" name="username" class="form-control" value="{{ $siswa->username }}" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold text-danger">Ganti Password Baru</label>
                                                                <input type="password" name="password" class="form-control" placeholder="Masukkan password baru">
                                                                <small class="text-muted d-block mt-1">⚠️ *Kosongkan kolom password jika siswa tidak ingin mengganti password lamanya.</small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-warning text-dark fw-bold">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL 1: TAMBAH SISWA MANUAL --}}
            <div class="modal fade" id="modalTambahSiswa" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form action="{{ url('/admin/siswasemua/store') }}" method="POST" class="modal-content">
                        @csrf
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title fw-bold text-white">Form Input Siswa Manual</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">NISN</label>
                                        <input type="text" name="nisn" class="form-control" placeholder="Contoh: 0045231x" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nama Lengkap</label>
                                        <input type="text" oninput="this.value = this.value.toUpperCase()" name="nama" class="form-control" placeholder="Nama Siswa" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Jenis Kelamin</label>
                                        {{-- 🛠️ FIX: Mengubah name="jk" menjadi name="jk" --}}
                                        <select name="jk" class="form-select" required>
                                            <option value="L">Laki-laki (L)</option>
                                            <option value="P">Perempuan (P)</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Pilih Kelas</label>
                                        <select name="kelas_id" class="form-select" required>
                                            <option value="">-- Pilih Kelas Tujuan --</option>
                                            @foreach($daftar_kelas as $kelas)
                                                <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Alamat</label>
                                        <textarea name="alamat" class="form-control" placeholder="Alamat siswa..."></textarea>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tahun Ajaran / Angkatan</label>
                                        <input type="number" name="tahun" class="form-control" placeholder="Contoh: 2026" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nama Ayah Kandung</label>
                                        <input type="text" oninput="this.value = this.value.toUpperCase()" name="nama_ayah" class="form-control" placeholder="Masukkan nama ayah" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">No. Telepon / WhatsApp</label>
                                        <input type="text" name="no_telepon" class="form-control" placeholder="Contoh: 08123456xxx" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Username Login</label>
                                        <input type="text" name="username" class="form-control" placeholder="Contoh: niko123 (Boleh dikosongkan)">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Password</label>
                                        <input type="password" name="password" class="form-control" placeholder="Masukan Password (Boleh dikosongkan)">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Siswa</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- MODAL 2: IMPORT DATA LEWAT EXCEL/CSV --}}
            <div class="modal fade" id="modalImportSiswa" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalImportSiswaLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form action="{{ url('admin/siswasemua/import') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                        @csrf
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title" id="modalImportSiswaLabel">
                                <i class="ti ti-users me-2"></i>Import Massal Data Siswa
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">

                            <div class="alert alert-warning border-start border-warning border-4" role="alert">
                                <h6 class="alert-heading fw-bold text-dark mb-1">💡 Aturan Pembuatan File Excel / CSV:</h6>
                                <p class="text-muted small mb-3">
                                    Sistem mendukung file format <strong>.xlsx / .xls / .csv</strong>. Baris pertama wajib berupa header kolom dengan format huruf kecil seperti tabel di bawah ini:
                                </p>

                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered bg-white text-center mb-0" style="font-size: 0.8rem;">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>nisn</th>
                                                <th>nama_lengkap</th>
                                                <th>jk</th>
                                                <th>nama_kelas</th>
                                                <th>tahun</th>
                                                <th>nama_ayah</th>
                                                <th>no_telepon</th>
                                                <th>alamat</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-muted">1234567890</td>
                                                <td class="text-muted">Ahmad Faisal</td>
                                                <td class="text-muted">L</td>
                                                <td class="text-muted">X 1</td>
                                                <td class="text-muted">2025</td>
                                                <td class="text-muted">Hermawan</td>
                                                <td class="text-muted">081234...</td>
                                                <td class="text-muted">Jl. Mawar...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <ul class="mt-3 mb-0 text-dark small" style="padding-left: 20px;">
                                    <li><strong>Jenis Kelamin</strong> harus ditulis dengan tajuk kolom <code>jk</code> (Isi: <strong>L</strong> atau <strong>P</strong>).</li>
                                    <li><strong>nama_kelas</strong> harus sesuai dengan nama kelas yang sudah terdaftar di sistem.</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Pilih File Excel atau CSV</label>
                                <input type="file" name="file_siswa" class="form-control @error('file_siswa') is-invalid @enderror" accept=".xlsx, .xls, .csv" required>
                                <div class="form-text text-muted">Format yang didukung: .xlsx, .xls, .csv (Maks. 2MB)</div>
                                @error('file_siswa')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                        <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="ti ti-check me-1"></i>Mulai Import Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi DataTables terikat pada ID #mytable
            $('#mytable').DataTable({
                responsive: true,
                pageLength: 10,
                language: {
                    search: "Cari Siswa:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Data tidak ditemukan",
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
    </script>
@endsection

{{-- Dorong Javascript ke stack scripts bawaan layout utama --}}
@push('scripts')

@endpush
