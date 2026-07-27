@extends('admin.main.layout')
@section('title')
    Kenaikan kelas
@endsection
@section('kontenAdmin')
<div class="container-fluid px-4 py-3">

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">
<div class="container-fluid px-4 py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kelola Tahun Ajaran</h3>
            <p class="text-muted mb-0">Atur periode tahun ajaran berjalan dan semester aktif.</p>
        </div>
        <button type="button" class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambahTahun">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tahun Ajaran
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Daftar Tahun Ajaran -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Tahun Pelajaran</th>
                            <th>Semester</th>
                            <th>Status Aktif</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarTahunAjaran as $index => $ta)
                            <tr>
                                <td class="ps-4 fw-bold">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $ta->tahun_pelajaran }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ ucfirst($ta->semester) }}</span>
                                </td>
                                <td>
                                    @if($ta->is_aktif)
                                        <span class="badge bg-success px-3 py-2">⚡ SEDANG AKTIF</span>
                                    @else
                                        <span class="badge bg-light text-muted border">Tidak Aktif</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if(!$ta->is_aktif)
                                        <form action="{{ route('tahun-ajaran.set-aktif', $ta->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-success fw-bold" onclick="return confirm('Aktifkan Tahun Ajaran ini?')">
                                                Set Aktifkan
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-sm btn-success disabled" disabled>Aktif</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada data Tahun Ajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH TAHUN AJARAN -->
    <div class="modal fade" id="modalTambahTahun" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow">
                <form action="{{ route('tahun-ajaran.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Tahun Ajaran Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tahun_pelajaran" class="form-label fw-bold">Tahun Pelajaran</label>
                            <input type="text" name="tahun_pelajaran" id="tahun_pelajaran" class="form-control" placeholder="Contoh: 2026/2027" required>
                            <small class="text-muted">Format: YYYY/YYYY (misal: 2026/2027)</small>
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label fw-bold">Semester</label>
                            <select name="semester" id="semester" class="form-select" required>
                                <option value="ganjil">Ganjil</option>
                                <option value="genap">Genap</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary fw-bold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
            </div>
        </section>
    </main>
@endsection
