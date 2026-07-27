@extends('guru.main.layout')

@section('title')
    Home Dashboard Guru
@endsection

@section('kontenGuru')
    <div class="pc-container" style="top:99px">
        <section class="sambutan">
            <div class="container pc-content">
                <div class="row">
                    <div class="col-xl-8 col-md-12">
                        <div class="card bg-primary-dark tg dashnum-card text-white overflow-hidden">
                            <span class="round small"></span>
                            <span class="round big"></span>
                            <div class="card-body">
                                <h2 class="text-white"><b>Assalamualaikum, {{ auth('guru')->user()->nama }}</b></h2>
                                <p class="mt-2 text-white-50">Selamat beraktivitas kembali di lingkungan civitas akademika.</p>
                                <hr style="border-top: 1px solid rgba(255,255,255,0.2)">
                                <p class="mb-0">
                                    Selamat Datang di Dashboard Guru MA Al-Ihsan.
                                    Tempat di mana ilmu dunia dikejar, dan bekal akhirat ditata. Mari bersama-sama mengukir prestasi, memperdalam pengetahuan, dan senantiasa menghiasi diri dengan Akhlakul Karimah demi masa depan yang gemilang dan berkah.
                                </p>
                            </div>
                        </div>

                        <div class="card mt-4 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                            <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 fw-bold text-dark">
                                    <i class="ti ti-calendar-event text-primary me-2"></i> Kalender Akademik Sekolah
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div id="calendar-academic"></div>
                            </div>
                        </div>

                        <div class="card mt-4 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                            <div class="card-header bg-light py-3">
                                <h6 class="mb-0 fw-bold text-secondary"><i class="ti ti-list text-secondary me-2"></i> Detail Keterangan Kegiatan</h6>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    @forelse($kalender_sekolah as $agenda)
                                        <div class="list-group-item p-3 border-start border-4" style="border-left-color:
                                            @if(str_contains($agenda->warna_kategori, 'bg-danger')) #dc3545
                                            @elseif(str_contains($agenda->warna_kategori, 'bg-warning')) #ffc107
                                            @elseif(str_contains($agenda->warna_kategori, 'bg-success')) #198754
                                            @elseif(str_contains($agenda->warna_kategori, 'bg-info')) #0dcaf0
                                            @else #0d6efd @endif !important;">

                                            <div class="d-flex w-100 justify-content-between align-items-center mb-1">
                                                <span class="badge {{ $agenda->warna_kategori }} px-2 py-1 small">
                                                    {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->translatedFormat('d M Y') }}
                                                    @if($agenda->tanggal_selesai)
                                                        - {{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->translatedFormat('d M Y') }}
                                                    @endif
                                                </span>
                                                <small class="text-muted">
                                                    {{ \Carbon\Carbon::parse($agenda->tanggal_mulai)->diffForHumans() }}
                                                </small>
                                            </div>
                                            <h6 class="mb-1 fw-bold text-dark mt-2">{{ $agenda->kegiatan }}</h6>
                                            @if($agenda->keterangan)
                                                <p class="mb-0 text-muted small">{{ $agenda->keterangan }}</p>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="p-4 text-center text-muted">
                                            <i class="ti ti-calendar-off d-block fs-2 mb-2"></i>
                                            Belum ada agenda sekolah dalam waktu dekat ini.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-md-12">
                        <div class="card shadow-sm" style="border-radius: 12px; overflow: hidden;">
                            <div class="card-header bg-dark text-white py-3">
                                <h5 class="mb-0 text-white fw-bold"><i class="ti ti-clock text-warning me-2"></i> Jadwal Mengajar Hari Ini</h5>
                                <small class="text-white-50">Hari: {{ $hariIni ?? 'Ditentukan' }}</small>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    @forelse($jadwal_hari_ini as $jadwal)
                                        <div class="list-group-item p-3 border-bottom">
                                            <div class="d-flex w-100 justify-content-between align-items-center">
                                                <span class="badge bg-light-primary text-primary fw-bold">
                                                    {{ date('H:i', strtotime($jadwal->waktu_mulai)) }} - {{ date('H:i', strtotime($jadwal->waktu_selesai)) }}
                                                </span>
                                                <span class="badge bg-secondary px-2 py-1 fs-6">
                                                    Kelas: {{ data_get($jadwal, 'kelas.nama_kelas', 'N/A') }}
                                                </span>
                                            </div>
                                            <h6 class="mt-2 mb-1 fw-bold text-dark">
                                                {{ data_get($jadwal, 'mapel.nama_mapel', 'Mata Pelajaran') }}
                                            </h6>

                                            {{-- TAMPILAN INDIKATOR STATUS ABSENSI --}}
                                            <div class="d-flex justify-content-between align-items-center mt-3">
                                                <p class="mb-0 small text-muted">
                                                    <i class="ti ti-map-pin me-1"></i> Ruang Kelas Terkait
                                                </p>

                                                @if($jadwal->sudah_absen)
                                                    <div class="text-end">
                                                        <span class="badge bg-light-success text-success border border-success px-2 py-1 small d-inline-block">
                                                            <i class="ti ti-circle-check me-1"></i> Sudah Absen
                                                        </span>
                                                        <small class="d-block text-muted mt-1" style="font-size: 10px;">
                                                            Oleh: {{ $jadwal->guru->nama }}
                                                        </small>
                                                    </div>
                                                @else
                                                    <span class="badge bg-light-danger text-danger border border-danger px-2 py-1 small">
                                                        <i class="ti ti-circle-x me-1"></i> Belum Absen
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-4 text-center text-muted py-5">
                                            <i class="ti ti-checkbox d-block text-success fs-1 mb-2"></i>
                                            <p class="mb-0 fw-bold text-dark">Alhamdulillah, Bebas Tugas!</p>
                                            <small class="text-muted">Tidak ada jadwal mengajar untuk Anda pada hari ini.</small>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar-academic');

            var eventsData = [
                @foreach($kalender_sekolah as $agenda)
                {
                    title: '{{ $agenda->kegiatan }}',
                    start: '{{ $agenda->tanggal_mulai }}',
                    @if($agenda->tanggal_selesai)
                        end: '{{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->addDay()->format("Y-m-d") }}',
                    @endif
                    className: '{{ $agenda->warna_kategori }}',
                    backgroundColor:
                        @if(str_contains($agenda->warna_kategori, 'bg-danger')) '#dc3545'
                        @elseif(str_contains($agenda->warna_kategori, 'bg-warning')) '#ffc107'
                        @elseif(str_contains($agenda->warna_kategori, 'bg-success')) '#198754'
                        @elseif(str_contains($agenda->warna_kategori, 'bg-info')) '#0dcaf0'
                        @else '#0d6efd' @endif,
                    textColor: @if(str_contains($agenda->warna_kategori, 'bg-warning')) '#000' @else '#fff' @endif
                },
                @endforeach
            ];

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                locale: 'id',
                firstDay: 1,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: ''
                },
                buttonText: {
                    today: 'Bulan Ini'
                },
                editable: false,
                selectable: false,
                events: eventsData
            });

            calendar.render();
        });
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                title: "Selamat!",
                text: "{{ session('success') }}",
                icon: "success",
            });
        </script>
    @endif

    @if ($errors->any())
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Ups! Data gagal disimpan karena:',
                    html: `
                        <ul style="text-align: left; list-style-type: disc; margin-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    `,
                    confirmButtonText: 'Perbaiki Data',
                    confirmButtonColor: '#dc3545'
                });
            });
        </script>
    @endif
@endsection
