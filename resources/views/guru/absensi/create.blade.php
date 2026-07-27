@extends('guru.main.layout')

@section('title', 'Isi Absensi Kelas')

@section('kontenGuru')
<main class="pc-container">
    <section class="sambutan">
        <div class="container py-4">
            <div class="container pc-content mt-4">

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0 text-white"><i class="ti ti-notebook me-2"></i> Lembar Absensi Kelas Aktif</h5>
                    </div>
                    {{-- NOTIFIKASI PENGUNCIAN ABSENSI --}}
                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show border-start border-info border-4 shadow-sm mb-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-info-circle fs-3 me-2 text-info"></i>
                                <div>
                                    <strong class="text-dark">Informasi Absensi:</strong> <br>
                                    {{ session('info') }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-danger alert-dismissible fade show border-start border-danger border-4 shadow-sm mb-4" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-alert-triangle fs-3 me-2 text-danger"></i>
                                <div>
                                    <strong class="text-dark">Berhasil</strong> <br>
                                    {{ session('success') }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card-body bg-light">
                        <div class="row text-dark g-3">
                            <div class="col-md-3"><strong>Mata Pelajaran:</strong> <br>{{ $jadwalAktif->mapel->nama_mapel }}</div>
                            <div class="col-md-3"><strong>Kelas:</strong> <br>{{ $jadwalAktif->kelas->nama_kelas }}</div>
                            <div class="col-md-3"><strong>Guru Pengajar:</strong> <br>{{ auth('guru')->user()->nama }}</div>
                            <div class="col-md-3"><strong>Jam Pelajaran:</strong> <br>{{ date('H:i', strtotime($jadwalAktif->waktu_mulai)) }} - {{ date('H:i', strtotime($jadwalAktif->waktu_selesai)) }} WIB</div>
                        </div>
                    </div>
                </div>

                <form action="{{ route('guru.absensi.store') }}" method="POST" id="formAbsen">
                    @csrf
                    {{-- Data Identitas untuk verifikasi di Controller --}}
                    <input type="hidden" name="jadwal_id" value="{{ $jadwalAktif->id }}">
                    <input type="hidden" name="kelas_id" value="{{ $jadwalAktif->kelas_id }}">
                    <input type="hidden" name="mata_pelajaran_id" value="{{ $jadwalAktif->mata_pelajaran_id }}">
                    <input type="hidden" name="guru_id" value="{{ auth('guru')->id() }}">

                    {{-- Form Pertemuan Ke- dan Materi Pembelajaran SUDAH DIHAPUS dari sini --}}

                    <div class="card shadow-sm border-0">
                        <div class="card-body p-2">
                            <div class="table-responsive">
                                <table id="kelasTable" class="table table-hover align-middle mb-0 w-100">
                                    <thead class="table-light text-secondary">
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th width="15%">NISN</th>
                                            <th width="35%">Nama Siswa</th>
                                            <th width="25%" class="text-center">Status Kehadiran</th>
                                            <th width="20%">Catatan/Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($daftarSiswa as $key => $siswa)
                                            <tr>
                                                <td class="text-center">{{ $key + 1 }}</td>
                                                <td>{{ $siswa->nisn }}</td>
                                                <td><strong>{{ $siswa->nama }}</strong></td>
                                                <!-- Cukup ganti bagian <td> Status Kehadiran dengan ini -->
                                                <td class="text-center">
                                                    <select name="status[{{ $siswa->id }}]" class="form-select form-select-sm">
                                                        <option value="Hadir" selected>Hadir</option>
                                                        <option value="Sakit">Sakit</option>
                                                        <option value="Izin">Izin</option>
                                                        <option value="Alfa">Alfa</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="keterangan[{{ $siswa->id }}]" class="form-control form-control-sm" placeholder="Opsional...">
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">Tidak ada siswa terdaftar di kelas ini.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer bg-white text-end py-3">
                            <button type="button" id="btnKirimAbsen" class="btn btn-success px-4"><i class="ti ti-device-floppy me-1"></i> Simpan Absensi Hari Ini</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    </section>
</main>

@if (session('error'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyimpan Absensi!',
                text: "{{ session('error') }}",
                confirmButtonText: 'Coba Lagi',
                confirmButtonColor: '#dc3545'
            });
        });
    </script>
@endif
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        // Inisialisasi DataTable
        var table = $('#kelasTable').DataTable({
            "pageLength": 100,
            "lengthMenu": [5, 10, 25, 50, 100],
            "language": {
                "search": "Cari Siswa:",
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

        // Ketika tombol kirim absen diklik
        $('#btnKirimAbsen').on('click', function(e) {
            var form = $('#formAbsen');
            var btnKirim = this;

            // Bersihkan hidden input lama jika ada (menghindari duplikasi saat klik ulang)
            form.find('.dt-hidden-input').remove();

            // Mengambil semua select dan input dari SELURUH data asli DataTable (termasuk yang tersembunyi)
            table.$('select, input[type="text"]').each(function() {
                // Jika elemen tersebut saat ini sedang TIDAK terlihat di layar/DOM akibat filter pencarian
                if (!$.contains(document, this)) {
                    // Buat hidden input baru dengan kelas penanda 'dt-hidden-input'
                    form.append(
                        $('<input>')
                            .attr('type', 'hidden')
                            .attr('class', 'dt-hidden-input')
                            .attr('name', this.name)
                            .val($(this).val())
                    );
                }
            });

            // Aktifkan loading spinner
            disableButton(btnKirim);

            // Kirim Form
            form.submit();
        });
    });

    function disableButton(buttonElement) {
        buttonElement.disabled = true;
        buttonElement.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
    }
</script>
@endsection
