@extends('admin.main.layout')
@section('title')
    PPDB
@endsection
@section('kontenAdmin')

    <main class="pc-container">
        <section class="psb">
            <div class="pc-content">
                <h2 class="agenda-news mt-4" style="color:#3f3a64;"><b>Sistem Penerimaan Murid Baru</b></h2>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session()->has('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                <button type="button" class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    Formulir PPDB
                </button>

                <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                    <div class="card-body">
                        <div class="table-responsive">
                        <table class="table table-striped table-sm" id="siswaTable" style="background-color: white; border-radius: 5px;">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Periode</th>
                                    <th scope="col">Gelombang</th>
                                    <th scope="col">Kuota</th>
                                    <th scope="col">Pendaftar</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $o)
                                    <tr>
                                        <td scope="row">{{ $loop->iteration }}</td>
                                        <td>{{ $o->periode }}</td>
                                        <td>{{ $o->gelombang }}</td>
                                        <td>{{ $o->kuota }}</td>
                                        <td>{{ $o->siswas_count }}</td>
                                        <td>
                                            <button type="button" class="btn btn-warning" style="padding: 0.25rem !important;"
                                                data-bs-toggle="modal" data-bs-target="#edit{{ $o->id }}">
                                                <i class="bi bi-pencil-fill"></i>
                                            </button>

                                            <a href="/lihat?id={{ $o->id }}" class="btn btn-primary" style="padding: 0.25rem !important;">
                                                <i class="bi bi-eye-fill"></i>
                                            </a>

                                            <div class="modal fade" id="edit{{ $o->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-xl">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Data Gelombang</h1>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body text-start">
                                                            <form action="/psbProsesEdit/{{ $o->id }}" method="post" onsubmit="disableButton(this)">
                                                                @csrf
                                                                <div class="mb-3">
                                                                    <label class="form-label"><strong>Periode</strong></label>
                                                                    <input type="text" class="form-control" value="{{ old('periode', $o->periode) }}" name="periode">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label"><strong>Gelombang</strong></label>
                                                                    <select name="gelombang" class="form-select">
                                                                        <option value="Gelombang 1" {{ old('gelombang', $o->gelombang) == 'Gelombang 1' ? 'selected' : '' }}>Gelombang 1</option>
                                                                        <option value="Gelombang 2" {{ old('gelombang', $o->gelombang) == 'Gelombang 2' ? 'selected' : '' }}>Gelombang 2</option>
                                                                        <option value="Susulan" {{ old('gelombang', $o->gelombang) == 'Susulan' ? 'selected' : '' }}>Susulan</option>
                                                                    </select>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label"><strong>Tanggal Mulai</strong></label>
                                                                    <input type="date" value="{{ old('tanggal_mulai', $o->tanggal_mulai) }}" class="form-control" name="tanggal_mulai">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label"><strong>Tanggal Selesai</strong></label>
                                                                    <input type="date" class="form-control" value="{{ old('tanggal_selesai', $o->tanggal_selesai) }}" name="tanggal_selesai">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label"><strong>Kuota</strong></label>
                                                                    <input type="number" class="form-control" value="{{ old('kuota', $o->kuota) }}" name="kuota">
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label"><strong>Biaya Pendaftaran</strong></label>
                                                                    <input type="number" class="form-control" value="{{ old('biaya', $o->biaya) }}" name="biaya">
                                                                </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                        </div>
                                                            </form>
                                                    </div>
                                                </div>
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
        </section>
    </main>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Pembukaan Pendaftaran Siswa Baru</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('ppdbproses') }}" method="post" onsubmit="disableButton(this)">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label"><strong>Periode (Tahun Ajaran Tujuan)</strong></label>
                            <select name="periode" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Periode / Tahun Ajaran --</option>
                                @foreach($tahunAjaran as $ta)
                                    <option value="{{ $ta->tahun_pelajaran }}" {{ old('periode') == $ta->tahun_pelajaran ? 'selected' : '' }}>
                                        {{ $ta->tahun_pelajaran }} (Semester {{ ucfirst($ta->semester) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Gelombang</strong></label>
                            <select name="gelombang" class="form-select">
                                <option value="" selected disabled>Pilih Gelombang</option>
                                <option value="Gelombang 1" {{ old('gelombang') == 'Gelombang 1' ? 'selected' : '' }}>Gelombang 1</option>
                                <option value="Gelombang 2" {{ old('gelombang') == 'Gelombang 2' ? 'selected' : '' }}>Gelombang 2</option>
                                <option value="Susulan" {{ old('gelombang') == 'Susulan' ? 'selected' : '' }}>Susulan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Tanggal Mulai</strong></label>
                            <input type="date" value="{{ old('tanggal_mulai') }}" class="form-control" name="tanggal_mulai">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Tanggal Selesai</strong></label>
                            <input type="date" class="form-control" value="{{ old('tanggal_selesai') }}" name="tanggal_selesai">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Kuota</strong></label>
                            <input type="number" class="form-control" value="{{ old('kuota') }}" name="kuota" placeholder="Masukkan kuota siswa baru">
                        </div>
                        <div class="mb-3">
                            <label class="form-label"><strong>Biaya Pendaftaran</strong></label>
                            <input type="number" class="form-control" value="{{ old('biaya') }}" name="biaya" placeholder="Contoh penulisan 100000">
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Kirim</button>
                </div>
                    </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#siswaTable').DataTable({
                pageLength: 10,
                lengthChange: false,
                ordering: true,
                responsive: true,
                language: {
                    search: "Cari:",
                    zeroRecords: "Tidak ada data ditemukan",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                }
            });
        });
        // Fungsi proteksi klik ganda saat kirim formulir
        function disableButton(form) {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
            }
        }
    </script>
@endsection
