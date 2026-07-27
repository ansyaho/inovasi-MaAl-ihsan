@extends('admin.main.layout')
@section('title', 'Detail Pendaftar PPDB')
@section('kontenAdmin')
    <main class="pc-container">
        <section>
            <div class="container pc-content">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <a href="{{ route('admin.psb.export.pdf', ['id' => $gel->id]) }}" class="btn btn-danger me-2">
                            <i class="bi bi-file-earmark-pdf-fill"></i> Ekspor PDF
                        </a>
                        <a href="{{ route('admin.psb.export.excel', ['id' => $gel->id]) }}" class="btn btn-success">
                            <i class="bi bi-file-earmark-excel-fill"></i> Ekspor Excel
                        </a>
                    </div>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                @if (session()->has('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong><i class="bi bi-x-circle-fill me-2"></i> Gagal memperbarui data pendaftar:</strong>
                        <ul class="mb-0 mt-1 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <h2 class="agenda-news mt-4" style="color:#3f3a64;">
                    Data Pendaftar <b>{{ $gel->gelombang }}</b> Periode <b>{{ $gel->periode }}</b>
                </h2>
                <p class="text-muted mb-1">
                    <i class="bi bi-calendar-range me-1"></i> Rentang Waktu: {{ \Carbon\Carbon::parse($gel->tanggal_mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($gel->tanggal_selesai)->format('d/m/Y') }}
                </p>
                <p class="text-dark fw-semibold">Total Pendaftar Pada Gelombang ini: <span class="badge bg-primary fs-6">{{ $totalSiswa }}</span> Pendaftar</p>

                <div class="card border-0 shadow-sm mt-3" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0" id="siswaTable" style="width: 100%;">
                                <thead class="table-dark">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>Nama</th>
                                        <th>Asal Sekolah</th>
                                        <th>No. Tlp</th>
                                        <th>Alamat</th>
                                        <th>Tgl Daftar</th>
                                        <th>Status</th>

                                    </tr>
                                </thead>
                                <tbody id="siswaBody">
                                    @foreach ($siswa as $index => $s)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td class="fw-bold text-dark">{{ $s->nama }}</td>
                                            <td>{{ $s->asal_sekolah }}</td>
                                            <td><span class="font-monospace text-secondary">{{ $s->no_telepon }}</span></td>
                                            <td>{{ \Str::limit($s->alamat, 40) }}</td>
                                            <td>
                                                {{ \Carbon\Carbon::parse($s->created_at)->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                @if($s->role == 'ppdb')
                                                    <span class="badge bg-secondary p-2"><i class="bi bi-hourglass-split me-1"></i> Belum Tes</span>
                                                @else
                                                    <span class="badge bg-success p-2"><i class="bi bi-patch-check-fill me-1"></i> Lulus Tes</span>
                                                @endif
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



    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#siswaTable').DataTable({
                pageLength: 10,
                ordering: true,
                responsive: true,
                language: {
                    search: "Cari Siswa:",
                    zeroRecords: "Tidak ada pendaftar yang cocok",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ pendaftar",
                    paginate: {
                        previous: "Sebelumnya",
                        next: "Berikutnya"
                    }
                }
            });


        });

        // Proteksi klik ganda submit data
        function disableButton(form) {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Memproses...';
            }
        }
    </script>
@endsection
