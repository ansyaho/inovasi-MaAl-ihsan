@extends('admin.main.layout')
@section('title', 'Siswa Baru')
@section('kontenAdmin')

    <div class="pc-container">
        <div class="pc-content">

            <h4>Periode Aktif: {{ $periode }}</h4>
            @if(!empty($gel))
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="ms-auto">
                    <a href="{{ route('admin.siswa.export.pdf', ['id' => $gel->id]) }}" class="btn btn-danger me-2">
                        <i class="bi bi-file-earmark-pdf-fill"></i> PDF
                    </a>
                    <a href="{{ route('admin.siswa.export.excel', ['id' => $gel->id]) }}" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel-fill"></i> Excel
                    </a>
                </div>
            </div>
            @endif
            
            {{-- FORM FILTER PERIODE & GELOMBANG --}}
            <form method="GET" id="filterForm" class="mb-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Filter Periode</label>
                        {{-- 🌟 Ditambahkan ID agar bisa dipantau lewat JQuery JavaScript --}}
                        <select name="periode_id" id="filterPeriode" class="form-select">
                            <option value="">-- Pilih Periode --</option>
                            @foreach ($periodes as $p)
                                <option value="{{ $p->periode }}" {{ $periodeId == $p->periode ? 'selected' : '' }}>
                                    {{ $p->periode }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold small text-muted">Filter Gelombang</label>
                        <select name="gelombang" id="filterGelombang" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Pilih Semua Gelombang --</option>
                            @foreach ($gelombangs as $g)
                                <option value="{{ $g->id }}" {{ $gelombangId == $g->id ? 'selected' : '' }}>
                                    {{ $g->gelombang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="siswaTable1">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Asal Sekolah</th>
                            <th>No. Tlp</th>
                            <th>Alamat</th>
                            <th>Tgl Daftar</th>
                            <th>Skor</th>
                            <th>Status</th>
                            <th>Validasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($siswas as $i => $siswa)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $siswa->nama }}</td>
                                <td>{{ $siswa->asal_sekolah }}</td>
                                <td>{{ $siswa->no_telepon }}</td>
                                <td>{{ $siswa->alamat }}</td>
                                <td>{{ $siswa->updated_at->format('d/m/Y') }}</td>
                                <td>{{ $siswa->skor }}</td>

                                {{-- 🌟 Ditambahkan class & ID murni untuk penanda jQuery --}}
                                <td class="role-container" data-id="{{ $siswa->id }}">
                                    @if ($siswa->role === 'siswa')
                                        <span class="badge bg-success text-white">Siswa</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <input type="checkbox" class="form-check-input status-checkbox"
                                           data-id="{{ $siswa->id }}" 
                                           data-nama="{{ $siswa->nama }}" 
                                           data-skor="{{ $siswa->skor ?? 0 }}" 
                                           {{ $siswa->role === 'siswa' ? 'checked' : '' }}>
                                </td>

                                <td>
                                    <button class="btn btn-warning btn-pass" 
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalEdit" 
                                                data-id="{{ $siswa->id }}"
                                                data-nama="{{ $siswa->nama }}" 
                                                data-jk="{{ $siswa->jk }}" 
                                                data-nama_ayah="{{ $siswa->nama_ayah }}" 
                                                data-asal="{{ $siswa->asal_sekolah }}"
                                                data-tlp="{{ $siswa->no_telepon }}" 
                                                data-alamat="{{ $siswa->alamat }}"
                                                data-username="{{ $siswa->username }}">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- MODAL EDIT DATA --}}
    <div class="modal fade" id="modalEdit" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form method="POST" id="formEdit">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Data Siswa</h5>
                        <button class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body row g-2">
                        <div class="col-md-4">
                            <label>Nama</label>
                            <input type="text" oninput="this.value = this.value.toUpperCase()" name="nama" id="editNama" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label>Jenis Kelamin</label>
                            <select name="jk" id="editJk" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Nama Ayah</label>
                            <input type="text" oninput="this.value = this.value.toUpperCase()" name="nama_ayah" id="editNamaAyah" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label>Asal Sekolah</label>
                            <input type="text" oninput="this.value = this.value.toUpperCase()" name="asal_sekolah" id="editAsal" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label>No.telepon</label>
                            <input type="number" name="no_telepon" id="editTlp" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label>Alamat</label>
                            <textarea name="alamat" id="editAlamat" class="form-control"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label>Username</label>
                            <input type="text" name="username" id="editUsername" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold text-muted">Ganti Password (Kosongkan jika tidak ingin diganti)</label>
                            <input type="password" name="password" class="form-control" minlength="6" placeholder="Isi hanya jika ingin mereset password">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- SCRIPTS KONTROL --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(function() {
            // 🌟 Inisialisasi DataTables disimpan dalam variabel objek 'table'
            let table = $('#siswaTable1').DataTable({
                pageLength: 10,
                lengthChange: false,
                ordering: true,
                responsive: true,
                language: {
                    search: "Cari:",
                    zeroRecords: "Tidak ada data ditemukan",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
                }
            });

            // 🌟 PERBAIKAN RESET FILTER: Bila Periode diganti, hapus value Gelombang agar tidak tabrakan
            $('#filterPeriode').on('change', function() {
                $('#filterGelombang').val(''); // Kosongkan gelombang sebelum submit
                $('#filterForm').submit();
            });

            // Reusable Modal Binding
            $('.btn-pass').on('click', function() {
                let btn = $(this);
                $('#editNama').val(btn.data('nama'));
                $('#editNamaAyah').val(btn.data('nama_ayah'));
                $('#editJk').val(btn.data('jk'));             
                $('#editAsal').val(btn.data('asal'));
                $('#editTlp').val(btn.data('tlp'));
                $('#editAlamat').val(btn.data('alamat'));
                $('#editUsername').val(btn.data('username'));
                $('#formEdit').attr('action', `/siswa/${btn.data('id')}`);
            });

            // Update Status AJAX teroptimasi untuk DataTables cache
            $(document).on('change', '.status-checkbox', function() {
                let checkbox = $(this);
                let id = checkbox.data('id');
                let nama = checkbox.data('nama'); 
                let skor = parseFloat(checkbox.data('skor')) || 0; 
                let isChecked = this.checked;

                if (isChecked && skor < 70) {
                    alert(`Siswa bernama ${nama} gagal divalidasi karena skor ujian di bawah KKM 70 (Skor saat ini: ${skor})`);
                    checkbox.prop('checked', false); 
                    return; 
                }

                let role = isChecked ? 'siswa' : 'pending';

                fetch("{{ route('siswa.updateStatus') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                        "Content-Type": "application/json",
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({ id: id, role: role })
                })
                .then(async res => {
                    const data = await res.json().catch(() => ({}));
                    if (!res.ok) {
                        throw new Error(data.message || 'Server mengalami masalah.');
                    }
                    return data;
                })
                .then(res => {
                    if (res.success) {
                        // 🌟 PERBAIKAN UTAMA: Perbarui elemen cell melalui API DataTables agar search & sorting tidak rusak
                        let targetCell = checkbox.closest('tr').find('.role-container');
                        let badgeHtml = role === 'siswa' ? 
                            '<span class="badge bg-success text-white">Siswa</span>' : 
                            '<span class="badge bg-warning text-dark">Pending</span>';
                        
                        // Gunakan method cell DataTables
                        table.cell(targetCell).data(badgeHtml).draw(false);
                    } else {
                        alert('Gagal memperbarui status: ' + res.message);
                        checkbox.prop('checked', !isChecked); 
                    }
                })
                .catch(err => {
                    alert(err.message || 'Gagal menghubungi server.');
                    checkbox.prop('checked', !isChecked); 
                });
            });
        });
    </script>
@endsection