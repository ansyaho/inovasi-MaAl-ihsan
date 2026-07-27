@extends('admin.main.layout')

@section('title')
    Data Guru
@endsection

@section('kontenAdmin')

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">
                <div class="d-flex align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold" style="color: #198754;">Manajemen Data Pegawai</h3>
                        <p class="text-muted small mb-0">Kelola informasi biodata beserta akun akses log masuk Pegawai.</p>
                    </div>
                    <div class="ms-auto">
                        <button class="btn text-white me-2" style="background-color: #198754;" data-bs-toggle="modal" data-bs-target="#modalTambahGuru">
                            <i class="bi bi-plus-lg me-2"></i>Tambah Pegawai
                        </button>
                        <button class="btn btn-success me-4 d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalImportGuru">
                            <i class="ti ti-file-upload fs-5"></i> Import Excel/CSV
                        </button>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table id="guruTable" class="table table-hover align-middle mb-0 w-100">
                                <thead class="table-light text-secondary">
                                    <tr>
                                        <th class="ps-4" style="width: 70px;">No</th>
                                        <th>NIP</th>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Mata Pelajaran</th>
                                        <th>Username Akun</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($gurus as $index => $item)
                                    <tr>
                                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                        <td><span class="text-secondary font-monospace">{{ $item->nip ?? '-' }}</span></td>
                                        <td><b class="text-dark">{{ $item->kode_guru }}</b></td>
                                        <td><b class="text-dark">{{ $item->nama }}</b></td>
                                        <td>
                                            @if($item->mataPelajarans && $item->mataPelajarans->count() > 0)
                                                <span class="fw-semibold text-dark">
                                                    {{ $item->mataPelajarans->pluck('nama_mapel')->implode(', ') }}
                                                </span>
                                            @else
                                                <span class="badge bg-light-success text-success small">Staff</span>
                                            @endif
                                        </td>
                                        <td><span class="text-muted small">{{ $item->username }}</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-warning me-2 edit-guru-btn"
                                                    data-id="{{ $item->id }}"
                                                    data-kode="{{ $item->kode_guru }}"
                                                    data-nama="{{ $item->nama }}"
                                                    data-nip="{{ $item->nip }}"
                                                    data-username="{{ $item->username }}"
                                                    data-mapels="{{ $item->mataPelajarans->pluck('id') }}"
                                                    data-action="{{ route('admin.guru.update', $item->id) }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <form action="{{ route('admin.guru.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Menghapus data guru akan menghapus akun loginnnya juga. Yakin?')" >
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash-fill"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- MODAL 1: TAMBAH GURU MANUAL --}}
            <div class="modal fade" id="modalTambahGuru" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 15px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold" style="color: #198754;">Tambah Data Guru Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.guru.store') }}" method="POST" onsubmit="disableButton(this)">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Kode Guru</label>
                                    <input type="text" name="kode_guru" class="form-control @error('kode_guru') is-invalid @enderror" value="{{ old('kode_guru') }}" required placeholder="Contoh: BDU-01">
                                    @error('kode_guru') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Nama Lengkap & Gelar</label>
                                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}" required placeholder="Contoh: Budi Utomo, S.Pd">
                                    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">NIP / NIY (Boleh Kosong)</label>
                                    <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip') }}" placeholder="Contoh: 19820311...">
                                    @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted d-block mb-2">Mata Pelajaran yang Diampu (Bisa Pilih Lebih dari Satu)</label>
                                    <div class="p-3 border rounded bg-light" style="max-height: 150px; overflow-y: auto;">
                                        @forelse($mapels as $mapel)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input" type="checkbox" name="mapel_ids[]" value="{{ $mapel->id }}" id="tambah_mapel_{{ $mapel->id }}">
                                                <label class="form-check-label small" for="tambah_mapel_{{ $mapel->id }}">
                                                    <span class="badge bg-success bg-opacity-10 text-success me-2 font-monospace">{{ $mapel->kode_mapel }}</span>
                                                    <b>{{ $mapel->nama_mapel }}</b>
                                                </label>
                                            </div>
                                        @empty
                                            <span class="text-danger small"><i class="bi bi-exclamation-circle me-1"></i> Data mata pelajaran belum ada. Silakan isi menu mapel terlebih dahulu!</span>
                                        @endforelse
                                    </div>
                                </div>
                                <hr class="text-muted opacity-25">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-success">Username Untuk Login</label>
                                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required>
                                    @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-success">Password Awal</label>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="6" placeholder="Minimal 6 Karakter">
                                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn text-white px-4" style="background-color: #198754;">Simpan Guru</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- MODAL 2: EDIT GURU (DYNAMIC VIA JS) --}}
            <div class="modal fade" id="modalEditGuru" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 15px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold text-warning">Edit Data Guru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="formEditGuru" method="POST" onsubmit="disableButton(this)">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Kode Guru</label>
                                    <input type="text" name="kode_guru" id="edit_kode" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                                    <input type="text" name="nama" id="edit_nama" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">NIP / NIY</label>
                                    <input type="text" name="nip" id="edit_nip" class="form-control">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted d-block mb-2">Mata Pelajaran yang Diampu</label>
                                    <div class="p-3 border rounded bg-light" style="max-height: 150px; overflow-y: auto;">
                                        @foreach($mapels as $mapel)
                                            <div class="form-check mb-2">
                                                <input class="form-check-input edit-mapel-checkbox" type="checkbox" name="mapel_ids[]" value="{{ $mapel->id }}" id="edit_mapel_{{ $mapel->id }}">
                                                <label class="form-check-label small" for="edit_mapel_{{ $mapel->id }}">
                                                    <span class="badge bg-success bg-opacity-10 text-success me-2 font-monospace">{{ $mapel->kode_mapel }}</span>
                                                    <b>{{ $mapel->nama_mapel }}</b>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <hr class="text-muted opacity-25">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Username Login</label>
                                    <input type="text" name="username" id="edit_username" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Ganti Password (Kosongkan jika tidak ingin diganti)</label>
                                    <input type="password" name="password" class="form-control" minlength="6" placeholder="Isi hanya jika ingin mereset password">
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning text-dark fw-semibold px-4">Perbarui Guru</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- MODAL 3: IMPORT DATA GURU LEWAT EXCEL/CSV --}}
            <div class="modal fade" id="modalImportGuru" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalImportGuruLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form action="{{ url('admin/gurusemua/import') }}" method="POST" enctype="multipart/form-data" class="modal-content" style="border-radius: 15px;" onsubmit="disableButton(this)">
                        @csrf
                        <div class="modal-header bg-success text-white border-0" style="border-top-left-radius: 14px; border-top-right-radius: 14px;">
                            <h5 class="modal-title text-white" id="modalImportGuruLabel">
                                <i class="ti ti-file-upload me-2"></i>Import Massal Data Guru
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">

                            <div class="alert alert-warning border-start border-warning border-4" role="alert">
                                <h6 class="alert-heading fw-bold text-dark mb-1">💡 Aturan Pembuatan File Excel / CSV Guru:</h6>
                                <p class="text-muted small mb-3">
                                    Sistem mendukung format file <strong>.xlsx / .xls / .csv</strong>. Baris pertama wajib berupa header kolom dengan format huruf kecil seperti contoh tabel berikut:
                                </p>

                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered bg-white text-center mb-0" style="font-size: 0.8rem;">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Nip</th>
                                                <th>Kode Guru</th>
                                                <th>Nama</th>
                                                <th>Username</th>
                                                <th>Password</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-muted">198503112010...</td>
                                                <td class="text-muted">BD-01</td>
                                                <td class="text-muted">Dra. Siti Aminah, M.Pd</td>
                                                <td class="text-muted">Siti</td>
                                                <td class="text-muted">Siti123</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <ul class="mt-3 mb-0 text-dark small" style="padding-left: 20px;">
                                    <li>Kolom <strong>nip</strong> boleh dikosongkan jika guru yang bersangkutan belum memiliki NIP resmi.</li>
                                    <li>Kolom <strong>username & password</strong> boleh dikosongkan. <strong>password</strong> akan diganerate otomatis sama dengan <strong>username</strong></li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">Pilih File Excel atau CSV Guru</label>
                                <input type="file" name="file_guru" class="form-control @error('file_guru') is-invalid @enderror" accept=".xlsx, .xls, .csv" required>
                                <div class="form-text text-muted">Format yang didukung: .xlsx, .xls, .csv (Maksimal Batas File: 2MB)</div>
                                @error('file_guru')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                        <div class="modal-footer bg-light border-0" style="border-bottom-left-radius: 14px; border-bottom-right-radius: 14px;">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="ti ti-check me-1"></i>Mulai Import Data Guru
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- SCRIPTS LOGIC --}}
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const editButtons = document.querySelectorAll('.edit-guru-btn');
                    const modalEdit = new bootstrap.Modal(document.getElementById('modalEditGuru'));

                    editButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            const actionUrl = this.getAttribute('data-action');
                            const kode = this.getAttribute('data-kode');
                            const nama = this.getAttribute('data-nama');
                            const nip = this.getAttribute('data-nip');
                            const username = this.getAttribute('data-username');

                            // 1. Ambil data ID mapel (format array JSON) dari tombol edit
                            const mapelIds = JSON.parse(this.getAttribute('data-mapels') || '[]');

                            document.getElementById('formEditGuru').setAttribute('action', actionUrl);
                            document.getElementById('edit_kode').value = kode;
                            document.getElementById('edit_nama').value = nama;
                            document.getElementById('edit_nip').value = nip ? nip : '';
                            document.getElementById('edit_username').value = username;

                            // 2. Uncheck semua checkbox sebelum mencentang data yang baru
                            document.querySelectorAll('.edit-mapel-checkbox').forEach(cb => cb.checked = false);

                            // 3. Centang otomatis mapel yang diampu oleh guru ini
                            mapelIds.forEach(id => {
                                const checkbox = document.getElementById('edit_mapel_' + id);
                                if (checkbox) {
                                    checkbox.checked = true;
                                }
                            });

                            modalEdit.show();
                        });
                    });

                    // Auto open modal tambah jika terdapat eror validasi non-edit
                    @if ($errors->any() && !old('_method'))
                        const modalTambah = new bootstrap.Modal(document.getElementById('modalTambahGuru'));
                        modalTambah.show();
                    @endif
                });
            </script>
        </section>
    </main>

    {{-- DATATABLES DEPENDENCIES --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#guruTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [5, 10, 25, 50],
                "language": {
                    "search": "Cari Guru:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data guru tidak ditemukan",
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

        function disableButton(form) {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
            }
        }
    </script>
@endsection
