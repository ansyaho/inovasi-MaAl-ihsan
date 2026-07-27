@extends('admin.main.layout')
@section('title')
    Data Mata Pelajaran
@endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="fw-bold" style="color: #198754;">Manajemen Data Mata Pelajaran</h3>
                        <p class="text-muted small mb-0">Kelola master data mata pelajaran sekolah untuk kebutuhan penjadwalan.</p>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importMapelModal">
                            <i class="ti ti-file-upload fs-5"></i>Import Excel
                        </button>

                        <button class="btn text-white px-4" style="background-color: #198754;" data-bs-toggle="modal" data-bs-target="#modalTambahMapel">
                            <i class="bi bi-plus-lg me-2"></i>Tambah Mapel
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
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Gagal menyimpan data!</strong> Silakan periksa kembali form isian Anda.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table id="mapelTable" class="table table-hover align-middle mb-0 w-100">
                                <thead class="table-light text-secondary">
                                    <tr>
                                        <th class="ps-4" style="width: 70px;">No</th>
                                        <th>Kode Mapel</th>
                                        <th>Nama Mata Pelajaran</th>
                                        <th>Berlaku di Kelas</th>
                                        <th>Beban Jam/Minggu</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($mapels as $index => $item)
                                    <tr>
                                        <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success p-2 font-monospace">{{ $item->kode_mapel }}</span></td>
                                        <td><b class="text-dark">{{ $item->nama_mapel }}</b></td>
                                        <td>
                                            @if($item->kelas->isEmpty())
                                                <span class="text-muted small italic">Belum diatur</span>
                                            @else
                                                @foreach($item->kelas as $k)
                                                    <span class="badge bg-primary bg-opacity-10 text-primary mb-1">{{ $k->nama_kelas }}</span>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td><span class="badge bg-secondary bg-opacity-10 text-secondary p-2">{{ $item->beban_jam }} Jam</span></td>
                                        <td class="text-end pe-4">
                                            <button class="btn btn-sm btn-outline-warning me-2 edit-mapel-btn"
                                                    data-id="{{ $item->id }}"
                                                    data-kode="{{ $item->kode_mapel }}"
                                                    data-nama="{{ $item->nama_mapel }}"
                                                    data-beban="{{ $item->beban_jam }}"
                                                    data-kelas="{{ json_encode($item->kelas->pluck('id')->toArray()) }}"
                                                    data-action="{{ route('mapel.update', $item->id) }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>

                                            <form action="{{ route('mapel.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?')" >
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

            {{-- MODAL TAMBAH MAPEL --}}
            <div class="modal fade" id="modalTambahMapel" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="border-radius: 15px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold" style="color: #198754;">Tambah Mata Pelajaran Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('mapel.store') }}" method="POST" onsubmit="disableButton(this)">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Kode Mata Pelajaran</label>
                                    <input type="text" name="kode_mapel" class="form-control @error('kode_mapel') is-invalid @enderror" value="{{ old('kode_mapel') }}" required placeholder="Contoh: MTK-01">
                                    @error('kode_mapel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Nama Mata Pelajaran</label>
                                    <input type="text" name="nama_mapel" class="form-control @error('nama_mapel') is-invalid @enderror" value="{{ old('nama_mapel') }}" required placeholder="Contoh: Matematika Wajib">
                                    @error('nama_mapel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Beban Jam Pelajaran (Per Minggu)</label>
                                    <input type="number" name="beban_jam" class="form-control @error('beban_jam') is-invalid @enderror" value="{{ old('beban_jam', 2) }}" min="1" max="10" required placeholder="Contoh: 3">
                                    <div class="form-text small text-muted">Berapa jam pelajaran mapel ini dialokasikan untuk tiap kelas dalam seminggu.</div>
                                    @error('beban_jam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Berlaku untuk Kelas:</label>
                                    <div class="row g-2">
                                        @foreach($daftarKelas as $kelas)
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="kelas_ids[]" value="{{ $kelas->id }}" id="kelas_{{ $kelas->id }}"
                                                    {{ (is_array(old('kelas_ids')) && in_array($kelas->id, old('kelas_ids'))) ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="kelas_{{ $kelas->id }}">
                                                        {{ $kelas->nama_kelas }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn text-white px-4" style="background-color: #198754;">Simpan Mapel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- MODAL EDIT MAPEL --}}
            <div class="modal fade" id="modalEditMapel" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="border-radius: 15px;">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold text-warning">Edit Mata Pelajaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="formEditMapel" method="POST" onsubmit="disableButton(this)">
                            @csrf
                            @method('PUT')
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Kode Mata Pelajaran</label>
                                    <input type="text" name="kode_mapel" id="edit_kode_mapel" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Nama Mata Pelajaran</label>
                                    <input type="text" name="nama_mapel" id="edit_nama_mapel" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold text-muted">Beban Jam Pelajaran (Per Minggu)</label>
                                    <input type="number" name="beban_jam" class="form-control" id="edit_beban_jam" min="1" max="10" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-bold text-muted">Berlaku untuk Kelas:</label>
                                    <div class="row g-2">
                                        @foreach($daftarKelas as $kelas)
                                            <div class="col-md-3">
                                                <div class="form-check">
                                                    <input class="form-check-input edit-kelas-checkbox" type="checkbox" name="kelas_ids[]" value="{{ $kelas->id }}" id="edit_kelas_{{ $kelas->id }}">
                                                    <label class="form-check-label" for="edit_kelas_{{ $kelas->id }}">
                                                        {{ $kelas->nama_kelas }}
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning text-dark fw-semibold px-4">Perbarui Mapel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

           <div class="modal fade" id="importMapelModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="modalImportMapelLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('admin.mapel.import') }}" method="POST" enctype="multipart/form-data" class="modal-content" style="border-radius: 15px;" onsubmit="disableButton(this)">
                        @csrf

                        <div class="modal-header bg-success text-white border-0" style="border-top-left-radius: 14px; border-top-right-radius: 14px;">
                            <h5 class="modal-title text-white" id="modalImportMapelLabel">
                                <i class="ti ti-file-upload me-2"></i>Import Massal Data Mata Pelajaran
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body p-4">

                            <div class="alert alert-warning border-start border-warning border-4" role="alert">
                                <h6 class="alert-heading fw-bold text-dark mb-1">💡 Aturan Pembuatan File Excel / CSV Mata Pelajaran:</h6>
                                <p class="text-muted small mb-3">
                                    Sistem mendukung format file <strong>.xlsx / .xls / .csv</strong>. Baris pertama wajib berupa header kolom dengan format huruf kecil (snake_case) persis seperti contoh tabel berikut:
                                </p>

                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered bg-white text-center mb-0" style="font-size: 0.8rem;">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>nama_mapel</th>
                                                <th>beban_jam</th>
                                                <th>kode_mapel</th>
                                                <th>target_kelas</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td class="text-muted">Matematika</td>
                                                <td class="text-muted">4</td>
                                                <td class="text-muted">MTK-01</td>
                                                <td class="text-muted">X-1,X-2,XII-IPA</td>
                                            </tr>
                                            <tr>
                                                <td class="text-muted">Bahasa Indonesia</td>
                                                <td class="text-muted">3</td>
                                                <td class="text-muted">BIN-02</td>
                                                <td class="text-muted">X-1,X-2</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <ul class="mt-3 mb-0 text-dark small" style="padding-left: 20px;">
                                    <li>Kolom <strong>nama_mapel</strong> wajib diisi (tidak boleh kosong).</li>
                                    <li>Kolom <strong>beban_jam</strong> opsional, jika kosong otomatis diatur ke nilai <code>0</code>.</li>
                                    <li>Kolom <strong>kode_mapel</strong> opsional, jika kosong akan dibuatkan kode acak unik oleh sistem.</li>
                                </ul>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small text-muted">Pilih File Excel atau CSV Mata Pelajaran</label>
                                <input type="file" name="file_excel" class="form-control @error('file_excel') is-invalid @enderror" accept=".xlsx, .xls, .csv" required>
                                <div class="form-text text-muted">Format yang didukung: .xlsx, .xls, .csv (Maksimal Batas File: 2MB)</div>

                                @error('file_excel')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="modal-footer bg-light border-0" style="border-bottom-left-radius: 14px; border-bottom-right-radius: 14px;">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success px-4">
                                <i class="ti ti-check me-1"></i>Mulai Import Data Mapel
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const editButtons = document.querySelectorAll('.edit-mapel-btn');
                    const modalEdit = new bootstrap.Modal(document.getElementById('modalEditMapel'));

                    editButtons.forEach(button => {
                        button.addEventListener('click', function() {
                            const actionUrl = this.getAttribute('data-action');
                            const kode = this.getAttribute('data-kode');
                            const nama = this.getAttribute('data-nama');
                            const beban = this.getAttribute('data-beban');
                            const kelasIds = JSON.parse(this.getAttribute('data-kelas') || '[]');

                            document.getElementById('formEditMapel').setAttribute('action', actionUrl);
                            document.getElementById('edit_kode_mapel').value = kode;
                            document.getElementById('edit_nama_mapel').value = nama;
                            document.getElementById('edit_beban_jam').value = beban;

                            // Reset semua checkbox kelas di modal edit terlebih dahulu
                            document.querySelectorAll('.edit-kelas-checkbox').forEach(checkbox => {
                                checkbox.checked = false;
                            });

                            // Centang checkbox sesuai data kelas terdaftar
                            kelasIds.forEach(id => {
                                const targetCheckbox = document.getElementById(`edit_kelas_${id}`);
                                if (targetCheckbox) {
                                    targetCheckbox.checked = true;
                                }
                            });

                            modalEdit.show();
                        });
                    });

                    @if ($errors->any() && !old('_method'))
                        const modalTambah = new bootstrap.Modal(document.getElementById('modalTambahMapel'));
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
            $('#mapelTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [5, 10, 25, 50],
                "language": {
                    "search": "Cari Mapel:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data mata pelajaran tidak ditemukan",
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
