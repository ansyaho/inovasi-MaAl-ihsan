@extends('admin.main.layout')
@section('title')
    Siswa Berprestasi
@endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold" style="color: #198754;">Manajemen Siswa Berprestasi</h3>
                        <p class="text-muted small mb-0">Kelola data siswa-siswi yang membanggakan sekolah.</p>
                    </div>
                    <button class="btn text-white px-4" style="background-color: #198754;" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-lg me-2"></i>Tambah Siswa
                    </button>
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
                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body p-4"> 
                        <div class="table-responsive">
                            <table id="siswaTable" class="table table-hover align-middle mb-0 w-100">
                                <thead class="table-light text-secondary">
                                    <tr>
                                        <th class="ps-4">Foto</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Prestasi</th>
                                        <th>Tingkat</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($siswa as $item)
                                    <tr>
                                        <td class="ps-4">
                                            <img src="{{ asset('storage/' . $item->foto) }}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #198754;" alt="Foto {{ $item->nama }}">
                                        </td>
                                        <td><b class="text-dark">{{ $item->nama }}</b></td>
                                        <td>{{ $item->kelas }}</td>
                                        <td><span class="text-truncate d-inline-block" style="max-width: 250px;">{{ $item->prestasi }}</span></td>
                                        <td>
                                            <span class="badge {{ $item->tingkat == 'Internasional' ? 'bg-danger' : ($item->tingkat == 'Nasional' ? 'bg-primary' : ($item->tingkat == 'Provinsi' ? 'bg-info text-dark' : 'bg-success')) }}">
                                                {{ $item->tingkat }}
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-warning me-2 edit-btn" 
                                                    data-id="{{ $item->id }}"
                                                    data-nama="{{ $item->nama }}"
                                                    data-kelas="{{ $item->kelas }}"
                                                    data-prestasi="{{ $item->prestasi }}"
                                                    data-tingkat="{{ $item->tingkat }}"
                                                    data-action="{{ route('admin.siswa-berprestasi.update', $item->id) }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            
                                            <form action="{{ route('admin.siswa-berprestasi.destroy', $item->id) }}" method="POST" class="d-inline form-prevent-multiple-submits" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger btn-submit"><i class="bi bi-trash-fill"></i></button>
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
                    <div class="modal-content" style="border-radius: 15px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold" style="color: #198754;">Tambah Siswa Berprestasi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.siswa-berprestasi.store') }}" method="POST" enctype="multipart/form-data" class="form-prevent-multiple-submits">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                                    <input type="text" name="nama" class="form-control" required placeholder="Contoh: Ahmad Fauzi">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Kelas</label>
                                    <input type="text" name="kelas" class="form-control" required placeholder="Contoh: XII MIPA 2">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Prestasi Yang Diraih</label>
                                    <input type="text" name="prestasi" class="form-control" required placeholder="Contoh: Juara 1 Olimpiade Fisika">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Tingkat Prestasi</label>
                                    <select name="tingkat" class="form-select" required>
                                        <option value="" disabled selected>-- Pilih Tingkat --</option>
                                        <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                                        <option value="Provinsi">Provinsi</option>
                                        <option value="Nasional">Nasional</option>
                                        <option value="Internasional">Internasional</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Foto Siswa</label>
                                    <input type="file" name="foto" class="form-control" required accept="image/jpeg,image/png,image/jpg">
                                    <div class="form-text text-muted" style="font-size: 11px;">Format JPG/PNG, Maksimal 2MB.</div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn text-white px-4 btn-submit" style="background-color: #198754;">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content" style="border-radius: 15px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold text-warning">Edit Siswa Berprestasi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="formEdit" method="POST" enctype="multipart/form-data" class="form-prevent-multiple-submits">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Nama Lengkap</label>
                                    <input type="text" name="nama" id="edit_nama" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Kelas</label>
                                    <input type="text" name="kelas" id="edit_kelas" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Prestasi Yang Diraih</label>
                                    <input type="text" name="prestasi" id="edit_prestasi" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Tingkat Prestasi</label>
                                    <select name="tingkat" id="edit_tingkat" class="form-select" required>
                                        <option value="Kabupaten/Kota">Kabupaten/Kota</option>
                                        <option value="Provinsi">Provinsi</option>
                                        <option value="Nasional">Nasional</option>
                                        <option value="Internasional">Internasional</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Foto Siswa (Kosongkan jika tidak diganti)</label>
                                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/jpg">
                                    <div class="form-text text-muted" style="font-size: 11px;">Format JPG/PNG, Maksimal 2MB.</div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning text-dark fw-semibold px-4 btn-submit">Perbarui Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const editButtons = document.querySelectorAll('.edit-btn');
                    const modalEditElement = new bootstrap.Modal(document.getElementById('modalEdit'));
                    
                    editButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            const actionUrl = this.getAttribute('data-action');
                            const nama = this.getAttribute('data-nama');
                            const kelas = this.getAttribute('data-kelas');
                            const prestasi = this.getAttribute('data-prestasi');
                            const tingkat = this.getAttribute('data-tingkat');

                            document.getElementById('formEdit').setAttribute('action', actionUrl);
                            document.getElementById('edit_nama').value = nama;
                            document.getElementById('edit_kelas').value = kelas;
                            document.getElementById('edit_prestasi').value = prestasi;
                            document.getElementById('edit_tingkat').value = tingkat;

                            modalEditElement.show();
                        });
                    });

                    // SCRIPT MENCEGAH DOUBLE SUBMIT
                    const forms = document.querySelectorAll('.form-prevent-multiple-submits');
                    forms.forEach(form => {
                        form.addEventListener('submit', function() {
                            const button = this.querySelector('.btn-submit');
                            if (button) {
                                button.disabled = true;
                                // Simpan isi lama (optional)
                                const originalContent = button.innerHTML;
                                // Ganti isi text dengan loading state
                                button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
                            }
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
            $('#siswaTable').DataTable({
                "pageLength": 5, 
                "lengthMenu": [5, 10, 25, 50], 
                "language": {
                    "search": "Cari Siswa:",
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
        });
    </script>
@endsection