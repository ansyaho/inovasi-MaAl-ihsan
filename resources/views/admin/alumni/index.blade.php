@extends('admin.main.layout') {{-- Sesuaikan dengan layout utama Anda --}}

@section('title')
    Data Alumni
@endsection

@section('kontenAdmin')
<main class="pc-container">
    <div class="pc-content">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1" style="color:#3f3a64;"><b>Data Alumni Sekolah</b></h2>
                <p class="text-muted mb-0">Daftar seluruh siswa yang telah dinyatakan lulus.</p>
            </div>
            <div>
                <span class="badge bg-success px-3 py-2 fs-6">
                    <i class="bi bi-mortarboard-fill me-1"></i> Total Alumni: <strong>{{ $alumniList->count() }}</strong>
                </span>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm" style="border-radius: 12px;">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="alumniTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>NISN</th>
                                <th>Nama Alumni</th>
                                <th>L/P</th>
                                <th>No. Telepon</th>
                                <th>Asal Sekolah / Alamat</th>
                                <th class="text-center" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($alumniList as $alumni)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="fw-semibold text-muted">{{ $alumni->nisn ?? '-' }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $alumni->nama }}</div>
                                        <span class="badge bg-success text-white fs-8">🎓 Alumni</span>
                                    </td>
                                    <td>
                                        @if($alumni->jk == 'L')
                                            <span class="badge bg-light-primary text-primary border border-primary">Laki-laki</span>
                                        @else
                                            <span class="badge bg-light-danger text-danger border border-danger">Perempuan</span>
                                        @endif
                                    </td>
                                    <td>{{ $alumni->no_telepon ?? '-' }}</td>
                                    <td>
                                        <small class="text-muted d-block">{{ $alumni->asal_sekolah ?? 'Asal Sekolah N/A' }}</small>
                                        <small class="text-secondary">{{ Str::limit($alumni->alamat, 30) ?? '-' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('alumni.destroy', $alumni->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data alumni ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger px-2" title="Hapus Alumni">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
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
</main>

<!-- Scripts DataTables -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#alumniTable').DataTable({
            pageLength: 10,
            lengthChange: true,
            ordering: true,
            responsive: true,
            language: {
                search: "Cari Alumni:",
                zeroRecords: "Tidak ada data alumni ditemukan",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ alumni",
                paginate: {
                    previous: "Sebelumnya",
                    next: "Berikutnya"
                }
            }
        });
    });
</script>
@endsection
