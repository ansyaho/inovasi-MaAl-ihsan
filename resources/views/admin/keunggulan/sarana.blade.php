@extends('admin.main.layout')
@section('title')
    Edit-Sarana dan Prasarana
@endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="sarana">
            <div class="container-fluid py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="h4 mb-0 text-gray-800">Manajemen Sarana & Prasarana (Keunggulan)</h2>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Data
                    </button>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="tableKeunggulan" class="table table-hover align-middle" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="15%">Foto</th>
                                        <th>Nama Sarana/Keunggulan</th>
                                        <th>Deskripsi</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($data as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>
                                            @if($item->foto)
                                                <img src="{{ asset('storage/' . $item->foto) }}" class="rounded" style="width: 80px; height: 50px; object-fit: cover;">
                                            @else
                                                <span class="text-muted">No Image</span>
                                            @endif
                                        </td>
                                        <td><strong>{{ $item->nama }}</strong></td>
                                        <td>{{ Str::limit(strip_tags($item->deskripsi), 50) }}</td>
                                        <td>
                                            <button class="btn btn-warning btn-sm btn-edit"
                                                    data-id="{{ $item->id }}"
                                                    data-nama="{{ $item->nama }}"
                                                    data-deskripsi="{{ $item->deskripsi }}"
                                                    data-bs-toggle="modal" data-bs-target="#modalEdit">
                                                Edit
                                            </button>
                                            <form action="{{ route('admin.keunggulan.delete', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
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

            <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form action="{{ route('admin.keunggulan.store') }}" method="POST" enctype="multipart/form-data" onsubmit="disableButton(this)">
                            @csrf
                            <div class="modal-header">
                                <h5 class="modal-title">Tambah Sarana / Keunggulan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama Sarana / Keunggulan</label>
                                    <input type="text" name="nama" class="form-control" required placeholder="Contoh: Laboratorium Komputer Modern">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tulis deskripsi singkat fasilitas..."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Foto Fasilitas</label>
                                    <input type="file" name="foto" class="form-control" required accept="image/*">
                                    <small class="text-muted">Format: JPG, JPEG, PNG. Maks: 2MB</small>
                                </div>
                            </div>
                            <div class="modal-header bg-light justify-content-end">
                                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form id="formEdit" method="POST" enctype="multipart/form-data" onsubmit="disableButton(this)">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Sarana / Keunggulan</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Nama Sarana / Keunggulan</label>
                                    <input type="text" name="nama" id="edit_nama" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="4"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Ubah Foto (Opsional)</label>
                                    <input type="file" name="foto" class="form-control" accept="image/*">
                                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto lama.</small>
                                </div>
                            </div>
                            <div class="modal-header bg-light justify-content-end">
                                <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning">Perbarui Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

            <script>
                $(document).ready(function() {
                    // Inisialisasi DataTables otomatis
                    $('#tableKeunggulan').DataTable({
                        "pageLength": 10,
                        "language": {
                            "search": "Cari Data:",
                            "lengthMenu": "Tampilkan _MENU_ data per halaman",
                            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                            "paginate": {
                                "next": "Berikutnya",
                                "previous": "Sebelumnya"
                            }
                        }
                    });

                    // Script jQuery untuk memindahkan data baris tabel ke dalam field Input Modal Edit
                    $('.btn-edit').on('click', function() {
                        const id = $(this).data('id');
                        const nama = $(this).data('nama');
                        const deskripsi = $(this).data('deskripsi');

                        // Set Form action URL secara dinamis ke rute update id terkait
                        $('#formEdit').attr('action', `/admin/keunggulan/${id}`);

                        // Set values ke field modal edit
                        $('#edit_nama').val(nama);
                        $('#edit_deskripsi').val(deskripsi);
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
