@extends('admin.main.layout')
@section('title')
    Kelas
@endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold" style="color: #198754;">Manajemen Data Kelas</h3>
                        <p class="text-muted small mb-0">Kelola daftar kelas dan penunjukan Wali Kelas.</p>
                    </div>
                    <button class="btn text-white px-4" style="background-color: #198754;" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Kelas
                    </button>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Gagal memproses data!</strong> Silakan periksa pesan kesalahan pada form.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table id="kelasTable" class="table table-hover align-middle mb-0 w-100">
                                <thead class="table-light text-secondary">
                                    <tr>
                                        <th class="ps-4" style="width: 80px;">No</th>
                                        <th>Nama Kelas</th>
                                        <th>Wali Kelas</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kelas as $index => $item)
                                    <tr>
                                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                        <td><b class="text-dark">{{ $item->nama_kelas }}</b></td>
                                        <td>
                                            @if($item->waliKelas)
                                                <span class="badge bg-success bg-opacity-10 text-success p-2">
                                                    <i class="bi bi-person-badge-fill me-1"></i> {{ $item->waliKelas->nama }}
                                                </span>
                                            @else
                                                <span class="text-danger small fst-italic">Belum ditentukan</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-warning me-2 edit-kelas-btn"
                                                    data-id="{{ $item->id }}"
                                                    data-nama="{{ $item->nama_kelas }}"
                                                    data-guru="{{ $item->guru_id }}"
                                                    data-action="{{ route('admin.kelas.update', $item->id) }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <form action="{{ route('admin.kelas.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Menghapus kelas akan berdampak pada relasi data siswa di dalamnya. Yakin?')">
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

            <div class="modal fade" id="modalTambahKelas" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 15px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold" style="color: #198754;">Tambah Kelas Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.kelas.store') }}" method="POST" onsubmit="disableButton(this)">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Nama Kelas</label>
                                    <input type="text" name="nama_kelas" class="form-control @error('nama_kelas') is-invalid @enderror" value="{{ old('nama_kelas') }}" required placeholder="Contoh: X MIPA 1 atau XII IPS 2">
                                    @error('nama_kelas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Pilih Wali Kelas (Opsional)</label>
                                    <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                                        <option value="">-- Pilih Guru (Bisa Kosong) --</option>
                                        @foreach($gurus as $guru)
                                            <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>{{ $guru->nama }}</option>
                                        @endforeach
                                    </select>
                                    @error('guru_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn text-white px-4" style="background-color: #198754;">Simpan Kelas</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalEditKelas" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 15px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold text-warning">Edit Data Kelas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="formEditKelas" method="POST" onsubmit="disableButton(this)">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Nama Kelas</label>
                                    <input type="text" name="nama_kelas" id="edit_nama_kelas" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Wali Kelas</label>
                                    <select name="guru_id" id="edit_guru_id" class="form-select">
                                        <option value="">-- Tanpa Wali Kelas --</option>
                                        @foreach($gurus as $guru)
                                            <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning text-dark fw-semibold px-4">Perbarui Kelas</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const editButtons = document.querySelectorAll('.edit-kelas-btn');
                    const modalEdit = new bootstrap.Modal(document.getElementById('modalEditKelas'));

                    editButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            const actionUrl = this.getAttribute('data-action');
                            const nama = this.getAttribute('data-nama');
                            const guruId = this.getAttribute('data-guru');

                            document.getElementById('formEditKelas').setAttribute('action', actionUrl);
                            document.getElementById('edit_nama_kelas').value = nama;
                            document.getElementById('edit_guru_id').value = guruId ? guruId : '';

                            modalEdit.show();
                        });
                    });

                    // Jaga modal tambah tetap muncul jika validasi input penambahan gagal
                    @if ($errors->any() && !old('_method'))
                        const modalTambah = new bootstrap.Modal(document.getElementById('modalTambahKelas'));
                        modalTambah.show();
                    @endif
                });
            </script>
        </section>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#kelasTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [5, 10, 25, 50],
                "language": {
                    "search": "Cari Kelas:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data kelas tidak ditemukan",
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
