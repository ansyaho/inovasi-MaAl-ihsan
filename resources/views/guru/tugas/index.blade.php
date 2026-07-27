@extends('guru.main.layout')

@section('title', 'Manajemen Tugas')

@section('kontenGuru')
<main class="pc-container">
    <section class="sambutan">
    <div class="container pc-content py-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="ti ti-circle-check me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 text-dark fw-bold"><i class="ti ti-books me-1"></i> Daftar Tugas & Ujian</h5>
                <button type="button" class="btn btn-primary btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#modalBuatTugas">
                    <i class="ti ti-wand me-1"></i> Buat Tugas (AI Generator)
                </button>
            </div>
            <div class="card-body p-2">
                <div class="table-responsive">
                    <table id="kelasTable" class="table table-hover align-middle mb-0 w-100">
                        <thead class="table-light">
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th>Judul Tugas</th>
                                <th>Target Kelas</th>
                                <th>Kategori</th>
                                <th class="text-center">Komposisi Soal</th>
                                <th>Tenggat Waktu</th>
                                <th class="text-center">Status Pengerjaan Kelas</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($daftarTugas as $key => $tugas)
                                @php
                                    // Hitung status kelengkapan kelas
                                    $totalSiswaSatuKelas = $tugas->kelas->siswa->count();
                                    $siswaSudahMengerjakan = $tugas->jawabanSiswa->count();
                                    $isLengkap = ($totalSiswaSatuKelas > 0) && ($totalSiswaSatuKelas === $siswaSudahMengerjakan);
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $key + 1 }}</td>
                                    <td>
                                        <strong>{{ $tugas->judul }}</strong>
                                        @if(!$tugas->is_published)
                                            <span class="badge bg-secondary ms-1">Draf</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-light-primary text-primary fw-bold">{{ $tugas->kelas->nama_kelas }}</span></td>
                                    <td><span class="badge bg-info">{{ $tugas->jenis }}</span></td>
                                    <td class="text-center">
                                        <small class="fw-bold text-success">{{ $tugas->jumlah_pg }} PG</small> /
                                        <small class="fw-bold text-warning">{{ $tugas->jumlah_esai }} Esai</small>
                                    </td>
                                    <td><small class="text-muted">{{ \Carbon\Carbon::parse($tugas->tenggat_waktu)->translatedFormat('d M Y, H:i') }} WIB</small></td>
                                    <td class="text-center">
                                        @php
                                            // Mengambil total siswa yang terdaftar di kelas tersebut
                                            $totalSiswaDiKelas = $tugas->kelas->siswa->count();
                                            // Mengambil jumlah siswa yang sudah selesai mengerjakan
                                            $siswaSelesai = $tugas->jumlah_mengerjakan ?? 0;
                                        @endphp

                                        @if($siswaSelesai == 0)
                                            <span class="badge bg-light-warning text-warning fw-bold">
                                                Proses ({{ $siswaSelesai }}/{{ $totalSiswaDiKelas }} Siswa)
                                            </span>
                                        @elseif($siswaSelesai < $totalSiswaDiKelas)
                                            <span class="badge bg-light-primary text-primary fw-bold">
                                                Proses ({{ $siswaSelesai }}/{{ $totalSiswaDiKelas }} Siswa)
                                            </span>
                                        @else
                                            <span class="badge bg-light-success text-success fw-bold">
                                                Selesai ({{ $siswaSelesai }}/{{ $totalSiswaDiKelas }} Siswa)
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if(!$tugas->is_published)
                                            <a href="{{ route('tugas.review', $tugas->id) }}" class="btn btn-sm btn-warning text-dark fw-bold">
                                                <i class="ti ti-edit"></i> Cek Draf Soal
                                            </a>
                                        @else

    {{-- Diarahkan ke list pengumpulan kelas dulu, hanya butuh $tugas->id --}}
    <a href="{{ route('tugas.list_pengumpulan', $tugas->id) }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="ti ti-eye me-1"></i> Lihat Status & Nilai
    </a>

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

<div class="modal fade" id="modalBuatTugas" data-bs-backdrop="static" tabindex="-1" aria-labelledby="modalBuatTugasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white" id="modalBuatTugasLabel"><i class="ti ti-cpu me-2"></i> Buat Tugas Baru dengan Groq AI</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('tugas.store') }}" method="POST" id="formBuatTugas">
                @csrf
                <div class="modal-body p-4 text-dark text-start">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Judul Tugas / Ulangan</label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Penilaian Harian Struktur Bumi" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Target Kelas</label>
                            <select name="kelas_id" class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($daftarKelas as $kelas)
                                    <option value="{{ $kelas->id }}">{{ $kelas->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- 🔄 TAMBAHAN: DROPDOWN PILIHAN MATA PELAJARAN DI DALAM MODAL GURU --}}
                       <select class="form-select" name="mata_pelajaran_id" required>
                            <option value="" selected disabled>-- Pilih Mata Pelajaran --</option>
                            @foreach($daftarMapel as $mapel)
                                <option value="{{ $mapel->id }}">
                                    {{ $mapel->nama_mapel }} {{-- 🔄 Dipastikan memanggil nama_mapel --}}
                                </option>
                            @endforeach
                        </select>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jenis Kategori</label>
                            <select name="jenis" class="form-select" required>
                                <option value="Tugas">Tugas Harian</option>
                                <option value="Ulangan">Ulangan</option>
                                <option value="Ujian">Ujian / Asesmen</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jumlah Soal Pilihan Ganda (PG)</label>
                            <input type="number" name="jumlah_pg" class="form-control" min="0" value="5" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Jumlah Soal Esai / Uraian</label>
                            <input type="number" name="jumlah_esai" class="form-control" min="0" value="2" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">Batas Waktu Pengumpulan (Tenggat)</label>
                            <input type="datetime-local" name="tenggat_waktu" class="form-control" required>
                        </div>
                        <div class="col-md-12 bg-light p-3 rounded border border-primary-subtle">
                            <label class="form-label fw-bold text-primary"><i class="ti ti-keyphrase"></i> Kisi-Kisi Topik Pembelajaran Materi untuk AI</label>
                            <textarea name="topik_ai" class="form-control bg-white" rows="2" placeholder="Contoh: Karakteristik lapisan bumi (Kerak, Mantel, Inti) serta komponen batuan penyusunnya" required></textarea>
                            <small class="text-muted text-xs">Groq AI akan merangkai kombinasi soal PG & Esai berdasarkan instruksi materi ini.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4" id="btnProsesAi">
                        <i class="ti ti-wand me-1"></i> Mulai Generate Soal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('formBuatTugas').addEventListener('submit', function() {
        var btn = document.getElementById('btnProsesAi');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Groq AI sedang merancang draf soal...';
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#kelasTable').DataTable({
                "pageLength": 5,
                "lengthMenu": [5, 10, 25, 50],
                "language": {
                    "search": "Cari:",
                    "lengthMenu": "Tampilkan _MENU_ data per halaman",
                    "zeroRecords": "Data kelas tidak ditemukan",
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
