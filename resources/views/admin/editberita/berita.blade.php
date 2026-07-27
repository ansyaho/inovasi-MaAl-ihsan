@extends('admin.main.layout')
@section('title')
    Edit-Berita Sekolah
@endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="berita">
            <div class="container-fluid pt-4 px-4">
                <div class="bg-white rounded h-100 p-4 shadow-sm">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h6 class="mb-0 text-dark fw-bold">Kelola Berita Sekolah</h6>
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                            <i class="bi bi-plus-circle-fill"></i>Tambah Berita
                        </button>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="myTable" class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Foto</th>
                                    <th>Judul Berita</th>
                                    <th width="15%">Tanggal Upload</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($beritas as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $item->foto) }}" class="rounded" style="width: 80px; height: 50px; object-fit: cover;">
                                    </td>
                                    <td><strong class="text-dark">{{ $item->judul }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_upload)->translatedFormat('d F Y') }}</td>
                                    <td>
                                        <button type="button"
                                                class="btn btn-warning btn-sm text-white btn-edit"
                                                data-id="{{ $item->id }}"
                                                data-judul="{{ $item->judul }}"
                                                data-tanggal="{{ $item->tanggal_upload }}"
                                                data-isi="{{ $item->isi }}"
                                                data-foto="{{ asset('storage/' . $item->foto) }}"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>

                                        <form action="{{ route('admin.berita.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"><i class="bi bi-trash-fill"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            <!-- MODAL TAMBAH BERITA -->
            <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data" onsubmit="disableButton(this)">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Tambah Berita Sekolah</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Judul Berita</label>
                                    <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul') }}" placeholder="Masukkan judul berita...">
                                    @error('judul')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tanggal Upload</label>
                                        <input type="date" name="tanggal_upload" class="form-control @error('tanggal_upload') is-invalid @enderror" value="{{ old('tanggal_upload', date('Y-m-d')) }}">
                                        @error('tanggal_upload')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Foto Berita</label>
                                        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                                        <small class="text-muted d-block mt-1">Format: JPG, JPEG, PNG (Maks 2MB)</small>
                                        @error('foto')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Isi Berita</label>
                                    <textarea name="isi" class="form-control @error('isi') is-invalid @enderror" rows="6" placeholder="Tulis konten berita di sini...">{{ old('isi') }}</textarea>
                                    @error('isi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="modal-content-footer p-3 border-top text-end">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Terbitkan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- MODAL EDIT BERITA -->
            <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form id="formEditBerita" method="POST" enctype="multipart/form-data" onsubmit="disableButton(this)">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Berita Sekolah</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Judul Berita</label>
                                    <input type="text" name="judul" id="edit_judul" class="form-control @error('judul', 'update') is-invalid @enderror">
                                    @error('judul', 'update')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Tanggal Upload</label>
                                        <input type="date" name="tanggal_upload" id="edit_tanggal" class="form-control @error('tanggal_upload', 'update') is-invalid @enderror">
                                        @error('tanggal_upload', 'update')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Ubah Foto <small class="text-muted">(Kosongkan jika tidak diganti)</small></label>
                                        <input type="file" name="foto" class="form-control @error('foto', 'update') is-invalid @enderror" accept="image/*">
                                        @error('foto', 'update')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div class="mt-2">
                                            <small class="d-block text-muted">Preview Foto Saat Ini:</small>
                                            <img id="edit_preview_foto" src="" class="img-thumbnail mt-1" style="height: 80px;">
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Isi Berita</label>
                                    <textarea name="isi" id="edit_isi" class="form-control @error('isi', 'update') is-invalid @enderror" rows="6"></textarea>
                                    @error('isi', 'update')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="modal-content-footer p-3 border-top text-end">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning text-white">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const editButtons = document.querySelectorAll('.btn-edit');

                    editButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            const id = this.getAttribute('data-id');
                            const judul = this.getAttribute('data-judul');
                            const tanggal = this.getAttribute('data-tanggal');
                            const isi = this.getAttribute('data-isi');
                            const fotoUrl = this.getAttribute('data-foto');

                            document.getElementById('formEditBerita').action = `/admin/berita/${id}`;
                            document.getElementById('edit_judul').value = judul;
                            document.getElementById('edit_tanggal').value = tanggal;
                            document.getElementById('edit_isi').value = isi;
                            document.getElementById('edit_preview_foto').src = fotoUrl;
                        });
                    });
                });
            </script>
        </section>
    </main>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#myTable').DataTable({
                "pageLength": 5,
                "lengthMenu": [5, 10, 25, 50],
                "language": {
                    "search": "Cari Berita:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Berita tidak ditemukan",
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

    @if ($errors->any())
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var myModal = new bootstrap.Modal(document.getElementById('modalTambah'));
            myModal.show();
        });
    </script>
    @endif
@endsection
