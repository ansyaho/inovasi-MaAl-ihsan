@extends('admin.main.layout')
@section('title')
    Kelola Kalender Akademik
@endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="kalender">
            <div class="container pc-content">
                <div class="row">
                    <div class="col-12">
                        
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

                        <div class="card">
                            <div class="card-header d-flex align-items-center justify-content-between py-3">
                                <h5 class="mb-0 fw-bold text-primary">Daftar Kalender Akademik / Agenda Sekolah</h5>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAgenda">
                                    <i class="ti ti-plus"></i> Tambah Agenda Baru
                                </button>
                            </div>

                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="mytable" class="table table-bordered table-striped align-middle" style="width:100%">
                                        <thead class="table-dark">
                                            <tr>
                                                <th width="5%">No</th>
                                                <th>Nama Kegiatan / Agenda</th>
                                                <th>Tanggal Mulai</th>
                                                <th>Tanggal Selesai</th>
                                                <th>Keterangan</th>
                                                <th width="15%" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($agendas as $key => $agenda)
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>
                                                        <span class="badge {{ $agenda->warna_kategori }} me-2">&nbsp;</span>
                                                        <strong>{{ $agenda->kegiatan }}</strong>
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->translatedFormat('d F Y') }}</td>
                                                    <td>
                                                        {{ $agenda->tanggal_selesai ? \Carbon\Carbon::parse($agenda->tanggal_selesai)->translatedFormat('d F Y') : '-' }}
                                                    </td>
                                                    <td>{{ $agenda->keterangan ?? '-' }}</td>
                                                    <td class="text-center">
                                                        <div class="d-flex justify-content-center gap-2">
                                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditAgenda{{ $agenda->id }}">
                                                                <i class="ti ti-edit"></i> Edit
                                                            </button>
                                                            <form action="{{ url('admin/kalender/delete/' . $agenda->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus agenda ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm">
                                                                    <i class="ti ti-trash"></i> Hapus
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 🌟 MODAL EDIT AGENDA (DIPINDAHKAN KE SINI AGAR STRUKTUR DOM BERSIH DAN DATA TABLES LANCAR) --}}
            @foreach($agendas as $agenda)
                <div class="modal fade" id="modalEditAgenda{{ $agenda->id }}" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form action="{{ url('admin/kalender/update/' . $agenda->id) }}" method="POST" class="modal-content" onsubmit="disableButton(this)">
                            @csrf
                            <div class="modal-header bg-warning text-dark">
                                <h5 class="modal-title fw-bold">Edit Agenda</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3 text-start">
                                    <label class="form-label fw-bold">Nama Kegiatan / Agenda</label>
                                    <input type="text" name="kegiatan" class="form-control" value="{{ $agenda->kegiatan }}" required>
                                </div>
                                <div class="row text-start">
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-bold">Tanggal Mulai</label>
                                        <input type="date" name="tanggal_mulai" class="form-control" value="{{ $agenda->tanggal_mulai }}" required>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label class="form-label fw-bold">Tanggal Selesai</label>
                                        <input type="date" name="tanggal_selesai" class="form-control" value="{{ $agenda->tanggal_selesai }}">
                                    </div>
                                </div>
                                <div class="mb-3 text-start">
                                    <label class="form-label fw-bold">Label Warna Dashboard</label>
                                    <select name="warna_kategori" class="form-select" required>
                                        <option value="bg-primary" {{ $agenda->warna_kategori == 'bg-primary' ? 'selected' : '' }}>Biru (Utama/Umum)</option>
                                        <option value="bg-success" {{ $agenda->warna_kategori == 'bg-success' ? 'selected' : '' }}>Hijau (Ujian/Asesmen)</option>
                                        <option value="bg-danger" {{ $agenda->warna_kategori == 'bg-danger' ? 'selected' : '' }}>Merah (Libur Nasional)</option>
                                        <option value="bg-warning text-dark" {{ $agenda->warna_kategori == 'bg-warning text-dark' ? 'selected' : '' }}>Kuning (Acara Khusus)</option>
                                    </select>
                                </div>
                                <div class="mb-3 text-start">
                                    <label class="form-label fw-bold">Keterangan Tambahan</label>
                                    <textarea name="keterangan" class="form-control" rows="3">{{ $agenda->keterangan }}</textarea>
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

            {{-- MODAL TAMBAH AGENDA BARU --}}
            <div class="modal fade" id="modalTambahAgenda" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <form action="{{ url('admin/kalender/store') }}" method="POST" class="modal-content" onsubmit="disableButton(this)">
                        @csrf
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title fw-bold text-white">Form Agenda Baru</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama Kegiatan / Agenda</label>
                                <input type="text" name="kegiatan" class="form-control" placeholder="Contoh: Penilaian Tengah Semester (PTS)" required>
                            </div>
                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold">Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" class="form-control" required>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold">Tanggal Selesai</label>
                                    <input type="date" name="tanggal_selesai" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Label Warna Dashboard</label>
                                <select name="warna_kategori" class="form-select" required>
                                    <option value="bg-primary" selected>Biru (Utama/Umum)</option>
                                    <option value="bg-success">Hijau (Ujian/Asesmen)</option>
                                    <option value="bg-danger">Merah (Libur Sekolah/Nasional)</option>
                                    <option value="bg-warning text-dark">Kuning (Rapat/Acara Internal)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Keterangan Tambahan</label>
                                <textarea name="keterangan" class="form-control" placeholder="Tulis rincian informasi jika ada..." rows="3"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Publish Agenda</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>

    {{-- Script DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#mytable').DataTable({
                responsive: true,
                pageLength: 10,
                language: { search: "Cari Agenda:" }
            });
        });
    </script>
    <script>
    function disableButton(form) {
        const button = form.querySelector('button[type="submit"]');
        if (button) {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...';
        }
    }
    </script>
@endsection