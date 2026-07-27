@extends('siswa.akun.layout')
@section('title')
    Home
@endsection
@section('kontenSiswa')
    <!-- [ Main Content ] start -->
    <div class="pc-container" style="top:99px">
        <section class="sambutan">
            <div class="container pc-content">
            <!-- [ Main Content ] start -->
                <div class="row">
                    <!-- [ sample-page ] start -->
                    <div class="col-xl-8 col-md-12">
                        <div class="card bg-primary-dark tg dashnum-card text-white overflow-hidden">
                            <span class="round small"></span>
                            <span class="round big"></span>
                            <div class="card-body">
                                @if (auth('siswa')->user()->role == 'pending')
                                    <h2 class="text-white"><b>Hai' {{ auth('siswa')->user()->nama }}</b> Selamat ya kamu sudah
                                        berhasil <b>LOLOS</b> tes awal.</h2><br>
                                    <p>Segera lakukan daftar ulang ke bagian Administrasi MA AL-IHSAN.</p><br>
                                    <p>Berkas yang perlu dibawa:</p><br>
                                    <p>1. Fotocopy Ijazah SMP. <br>
                                        2. Fotocopy Akta Kelahiran. <br>
                                        3. Fotocopy Karti Keluarga.</p> <br>
                                    <p>Sekali lagi Selamat ya {{ auth('siswa')->user()->nama }}, aku tunggu di MA AL-IHSAN.</p>
                                @elseif(auth('siswa')->user()->role == 'siswa')
                                    <h2 class="text-white"><b>Selamat bergabung {{ auth('siswa')->user()->nama }}</b>, kamu masuk di kelas {{ auth('siswa')->user()->kelas->nama_kelas ?? '-' }}.</h2><br>
                                    <h3 class="text-white">Terus cek kalender akademik untuk mengetahui informasi.</h3>
                                    <br>
                                    <p>
                                        Selamat Datang di Dashboard Siswa MA Al-Ihsan.
    Tempat di mana ilmu dunia dikejar, dan bekal akhirat ditata. Mari bersama-sama mengukir prestasi, memperdalam pengetahuan, dan senantiasa menghiasi diri dengan Akhlakul Karimah demi masa depan yang gemilang dan berkah.
                                    </p>
                                @endif
                            </div>
                        </div>
                            {{-- 🌟 CEK APAKAH ROLE SISWA MASIH PENDING --}}
                            @if($siswa->role == 'pending')
                                <div class="alert alert-warning text-center my-4 py-4" role="alert">
                                    <i class="ti ti-alert-triangle fs-1 d-block mb-2 text-warning"></i>
                                    <h5 class="fw-bold text-dark">Akun Anda Belum Aktif (Status: Pending)</h5>
                                    <p class="mb-0 text-muted">Informasi tagihan pembayaran dan kalender akademik sekolah akan otomatis muncul di sini setelah akun Anda dikonfirmasi dan diaktifkan oleh Admin.</p>
                                </div>
                            @else
                                {{-- 🌟 JIKA ROLE SUDAH 'SISWA' (AKTIF), TAMPILKAN SEMUA DATA --}}

                                <div class="card mt-4">
                                    <div class="card-header bg-white py-3">
                                        <h5 class="mb-0 fw-bold text-dark"><i class="ti ti-receipt text-success me-2"></i> Status Informasi Pembayaran & Iuran Sekolah</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Jenis Pembayaran</th>
                                                        <th>Total Tagihan</th>
                                                        <th>Sudah Dibayar</th>
                                                        <th>Batas Waktu</th>
                                                        <th class="text-center">Status Anda</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($tagihan_saya as $ts)
                                                    <tr>
                                                        <td class="fw-bold text-dark">{{ $ts->pembayaran->nama_pembayaran }}</td>
                                                        <td>Rp {{ number_format($ts->pembayaran->nominal, 0, ',', '.') }}</td>
                                                        <td class="text-success fw-bold">Rp {{ number_format($ts->nominal_dibayar, 0, ',', '.') }}</td>
                                                        <td>
                                                            <span class="text-muted small">
                                                                s/d {{ \Carbon\Carbon::parse($ts->pembayaran->tanggal_selesai)->translatedFormat('d M Y') }}
                                                            </span>
                                                        </td>
                                                        <td class="text-center">
                                                            @if($ts->status == 'Lunas')
                                                                <span class="badge bg-success px-3 py-2 fs-6"><i class="ti ti-circle-check"></i> LUNAS</span>
                                                            @elseif($ts->status == 'Dicicil')
                                                                <span class="badge bg-warning text-dark px-3 py-2 fs-6"><i class="ti ti-clock"></i> DICICIL (Belum Lunas)</span>
                                                            @else
                                                                <span class="badge bg-danger px-3 py-2 fs-6"><i class="ti ti-alert-circle"></i> BELUM BAYAR</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="5" class="text-center text-muted py-4">Tidak ada tagihan pembayaran aktif saat ini.</td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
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

                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        var calendarEl = document.getElementById('calendar-academic');

                                        // Menyiapkan data agenda dari Laravel Eloquent ke objek Array JavaScript
                                        var eventsData = [
                                            @foreach($kalender_sekolah as $agenda)
                                            {
                                                title: '{{ $agenda->kegiatan }}',
                                                start: '{{ $agenda->tanggal_mulai }}',
                                                // FullCalendar membaca tanggal selesai eksklusif, kita tambahkan +1 hari jika ada tanggal selesai agar visualisasi penuh
                                                @if($agenda->tanggal_selesai)
                                                    end: '{{ \Carbon\Carbon::parse($agenda->tanggal_selesai)->addDay()->format("Y-m-d") }}',
                                                @endif

                                                // Konversi class bootstrap badge Anda menjadi kode warna Hexadecimal asli untuk FullCalendar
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
                                            initialView: 'dayGridMonth', // Tampilan bulanan otomatis default
                                            locale: 'id', // Set bahasa ke Indonesia
                                            firstDay: 1, // Memulai minggu dari hari Senin (0 untuk hari Minggu)
                                            headerToolbar: {
                                                left: 'prev,next today', // Tombol navigasi bulan selanjutnya/sebelumnya dan tombol kembali ke hari ini
                                                center: 'title', // Judul Nama Bulan & Tahun di tengah
                                                right: '' // Mengosongkan bagian kanan agar rapi
                                            },
                                            buttonText: {
                                                today: 'Bulan Ini'
                                            },
                                            editable: false,
                                            selectable: false,
                                            events: eventsData // Memasukkan data agenda sekolah
                                        });

                                        calendar.render();
                                    });
                                </script>
                            @endif
                    </div>
                    <div class="col-xl-4 col-md-12">
                        <div class="d-flex flex-column flex-sm-row gap-4 align-items-center justify-content-center flex-wrap">
                            @if($siswa->role == 'pending')
                                <div class="alert alert-warning text-center my-4 py-4" role="alert">
                                    <i class="ti ti-alert-triangle fs-1 d-block mb-2 text-warning"></i>
                                    <h5 class="fw-bold text-dark">Akun Anda Belum Aktif (Status: Pending)</h5>
                                    <p class="mb-0 text-muted">Kartu pelajar anda belom dapat ditampilkan</p>
                                </div>
                            @else
                                <!-- Style Khusus Cetak -->
                                <style>
                                    @media print {
                                        /* Sembunyikan seluruh elemen halaman web lain saat dicetak */
                                        body * {
                                            visibility: hidden;
                                        }

                                        /* Tampilkan hanya area kartu pelajar */
                                        #area-cetak-kartu, #area-cetak-kartu * {
                                            visibility: visible;
                                        }

                                        /* Atur posisi hasil cetak di pojok kiri atas kertas */
                                        #area-cetak-kartu {
                                            position: absolute;
                                            left: 0;
                                            top: 0;
                                            width: 100%;
                                            display: flex !important;
                                            flex-direction: row !important;
                                            flex-wrap: wrap !important;
                                            gap: 20px !important;
                                            justify-content: center !important;
                                        }

                                        /* Sembunyikan elemen dengan class no-print saat cetak */
                                        .no-print {
                                            display: none !important;
                                        }

                                        /* Menjaga agar background warna & gambar tetap muncul saat dicetak */
                                        .id-card-container {
                                            box-shadow: none !important;
                                            page-break-inside: avoid;
                                            -webkit-print-color-adjust: exact !important;
                                            print-color-adjust: exact !important;
                                        }
                                    }
                                </style>

                                <!-- Tombol Cetak (Tidak akan ikut terdaftar saat di-print) -->
                                <div class="mb-3 text-end no-print">
                                    <button type="button" onclick="window.print()" class="btn btn-success fw-bold px-4 py-2">
                                        <i class="bi bi-printer-fill me-1"></i> Cetak Kartu Pelajar
                                    </button>
                                </div>

                                <!-- Container Pembungkus Kartu (Depan & Belakang) -->
                                <div id="area-cetak-kartu" class="d-flex flex-wrap gap-3 justify-content-center align-items-center">

                                    <!-- KARTU DEPAN -->
                                    <div class="id-card-container" style="width: 100%; max-width: 480px; min-height: 260px; border: 2px solid #008f43; overflow: hidden; border-radius: 12px; position: relative; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.1); font-family: 'Arial', sans-serif; container-type: inline-size;">

                                        <div class="card-header-kop text-center text-white p-2" style="background: #008f43; position: relative; min-height: 75px;">
                                            <div class="d-flex align-items-center justify-content-center" style="padding-left: 50px; padding-right: 10px;">
                                                <img src="{{ asset('image/icon.png') }}" alt="Logo" style="width: 42px; height: auto; position: absolute; left: 12px; top: 50%; transform: translateY(-50%);">
                                                <div>
                                                    <h6 class="mb-0 text-uppercase" style="font-size: 9px; font-weight: bold; letter-spacing: 0.3px; line-height: 1.2;">KEMENTERIAN AGAMA REPUBLIK INDONESIA</h6>
                                                    <h6 class="mb-0 text-uppercase" style="font-size: 9px; font-weight: bold; line-height: 1.2;">KANTOR KEMENTERIAN AGAMA KABUPATEN JOMBANG</h6>
                                                    <h5 class="mb-0 my-0" style="font-size: 15px; font-weight: 900; color: #fff;">MA AL-IHSAN</h5>
                                                    <p class="mb-0 text-capitalize" style="font-size: 8px; font-weight: normal; line-height: 1.1; opacity: 0.9;">Jl.Anggrek No.22, Kalijaring, Kalikejambon, Kec.Tembelamg, Kabupaten Jombang, Jawa Timur</p>
                                                </div>
                                            </div>
                                            <div style="height: 5px; background: #f9d423; width: 100%; position: absolute; bottom: -5px; left: 0; z-index: 2;"></div>
                                        </div>

                                        <div class="card-body card-body-custom pt-2 pb-2 px-3">

                                            <div class="text-center mb-2">
                                                <span class="badge text-white px-3 py-1" style="background: #052c65; font-size: 11px; font-weight: bold; border-radius: 4px; letter-spacing: 1px;">KARTU PELAJAR</span>
                                            </div>

                                            <div class="d-flex align-items-start justify-content-between">
                                                <div style="width: 30%; text-align: center; flex-shrink: 0;">
                                                    <div class="profile-wrapper" style=" display: inline-block; background: #fff; border-radius: 4px; overflow: hidden;">
                                                        <img id="profile-preview"
                                                            src="{{ auth()->user()->foto ? asset('storage/profile/' . auth()->user()->foto) : asset('image/default.jpg') }}"
                                                            class="profile-img"
                                                            style="width: 100%; max-width: 90px; height: 100px; object-fit: cover; display: block; border-radius: 4px !important;">
                                                    </div>
                                                    <p class=" text-danger fw-bold text-center" style="font-size: 7px; line-height: 1.1; margin-bottom: 0;">* BERLAKU SELAMA MENJADI SISWA</p>
                                                </div>

                                                <div style="width: 67%; padding-left: 5px; position: relative;">
                                                    <table class="table table-borderless m-0 p-0 text-black fw-bold" style="font-size: 11px; line-height: 1.3; clear: both;">
                                                        <tr style="background: transparent;">
                                                            <td style="padding: 1px 0; background: transparent;">NISN</td>
                                                            <td style="padding: 1px 0; background: transparent;">:</td>
                                                            <td style="padding: 1px 0; background: transparent;">{{ auth('siswa')->user()->nisn ?? '-'}}</td>
                                                        </tr>
                                                        <tr style="background: transparent;">
                                                            <td style="width: 25%; padding: 1px 0; background: transparent;">Nama</td>
                                                            <td style="width: 5%; padding: 1px 0; background: transparent;">:</td>
                                                            <td style="padding: 1px 0; text-transform: uppercase; background: transparent;">
                                                                <div class="auto-shrink-text name-container text-uppercase">
                                                                {{ auth('siswa')->user()->nama ?? '-'}}
                                                            </div>
                                                        </td>
                                                        </tr>
                                                        <tr style="background: transparent;">
                                                            <td style="padding: 1px 0; vertical-align: top; background: transparent;">Alamat</td>
                                                            <td style="padding: 1px 0; vertical-align: top; background: transparent;">:</td>
                                                            <td style="padding: 1px 0; line-height: 1.2; font-weight: bold; background: transparent;">
                                                            <div class="auto-shrink-text address-container">
                                                                    {{ auth('siswa')->user()->alamat ?? '-' }}
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>

                                                    <div class="text-center" style="width: 120px; position: absolute; right: 0; bottom: -80px; line-height: 1.1; z-index: 10;">
                                                        <p class="mb-0" style="font-size: 7px; color: #000;">Jombang, 30 Juni 2026</p>
                                                        <p class="fw-bold mb-0" style="font-size: 7.5px; color: #000; letter-spacing: 0.2px;">Kepala Madrasah</p>

                                                        <div style="position: absolute; right: 40px; top: 15px; opacity: 0.85; pointer-events: none; z-index: -1;">
                                                            <img src="{{ asset('image/ttd_kepsek.png') }}" style="width: 35px; height: auto;">
                                                        </div>

                                                        <p class="fw-bold mb-0 text-decoration-underline" style="margin-top: 32px; font-size: 9px; color: #000;"><strong>M. Ma'mun Murod, S.E.I</strong></p>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div style="height: 12px; background: #008f43; width: 100%; position: absolute; bottom: 0; left: 0;"></div>
                                    </div>

                                    <!-- KARTU BELAKANG -->
                                    <div class="id-card-container" style="width: 100%; max-width: 480px; min-height: 260px; border: 2px solid #008f43; overflow: hidden; border-radius: 12px; position: relative; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.1); font-family: 'Arial', sans-serif;">

                                        <div class="card-header-kop text-center text-white p-2" style="background: #008f43; position: relative; min-height: 75px;">
                                            <div class="d-flex align-items-center justify-content-center" style="padding-left: 50px; padding-right: 10px;">
                                                <img src="{{ asset('image/icon.png') }}" alt="Logo" style="width: 42px; height: auto; position: absolute; left: 12px; top: 50%; transform: translateY(-50%);">
                                                <div>
                                                    <h6 class="mb-0 text-uppercase" style="font-size: 9px; font-weight: bold; letter-spacing: 0.3px; line-height: 1.2;">KEMENTERIAN AGAMA REPUBLIK INDONESIA</h6>
                                                    <h6 class="mb-0 text-uppercase" style="font-size: 9px; font-weight: bold; line-height: 1.2;">KANTOR KEMENTERIAN AGAMA KABUPATEN JOMBANG</h6>
                                                    <h5 class="mb-0 my-0" style="font-size: 15px; font-weight: 900; color: #fff;">MA AL-IHSAN</h5>
                                                    <p class="mb-0 text-capitalize" style="font-size: 8px; font-weight: normal; line-height: 1.1; opacity: 0.9;">Jl.Anggrek No.22, Kalijaring, Kalikejambon, Kec.Tembelamg, Kabupaten Jombang, Jawa Timur</p>
                                                </div>
                                            </div>
                                            <div style="height: 5px; background: #f9d423; width: 100%; position: absolute; bottom: -5px; left: 0; z-index: 2;"></div>
                                        </div>

                                        <div class="card-body card-body-custom pt-3 pb-4 px-3">

                                            <div class="text-center mb-2">
                                                <span class="badge text-white px-4 py-1" style="background: #052c65; font-size: 11px; font-weight: bold; border-radius: 4px; letter-spacing: 1px;">JANJI SISWA</span>
                                            </div>

                                            <ol class="text-black fw-bold ps-3 pe-2 m-0" style="font-size: 10.5px; text-align: justify; line-height: 1.4;">
                                                <li class="mb-1">Bertaqwa kepada Allah SWT.</li>
                                                <li class="mb-1">Hormat dan patuh pada orangtua dan guru.</li>
                                                <li class="mb-1">Rajin belajar dan giat beramal sholeh.</li>
                                                <li class="mb-1">Menjaga nama baik diri, sekolah, dan madrasah.</li>
                                                <li class="mb-1">Tidak mengotori, mencoret meja, kursi, tembok, dan fasilitas lain yang ada di madrasah.</li>
                                                <li class="mb-0">Sanggup mematuhi tata tertib madrasah dan sanggup menerima sanksi bila melanggar.</li>
                                            </ol>
                                        </div>

                                        <div style="height: 12px; background: #008f43; width: 100%; position: absolute; bottom: 0; left: 0;"></div>
                                    </div>

                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ sample-page ] end -->
                </div>
                <!-- [ Main Content ] end -->
            </div>
        </section>
    </div>
    @if (auth('siswa')->user()->role == 'ppdb')
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var myModal = new bootstrap.Modal(document.getElementById('ujianModal'));
                myModal.show();
            });
        </script>
    @endif
    <div class="modal fade" id="ujianModal" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('ujian.submit') }}" method="POST">
                    @csrf

                    <div class="modal-header text-white" style="background-color: #51BE8C">
                        <img src="/image/icon.png" alt="user-image" width="40"
                            style="background-color: #FFFFFF; border-radius: 50%; padding:5px;" />
                        <h5 class="modal-title text-white ms-2">Tes Ujian Masuk MA AL-IHSAN</h5>
                    </div>

                    <div class="modal-body">
                        @if (session()->has('error'))
                            <div class="alert alert-danger" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif
                        <p style="color: red;">
                            <b>Petunjuk Pengerjaan:</b> <br>
                            1. Kerjakan dengan sungguh-sungguh. <br>
                            2. Tidak ada batas waktu pengerjaan. <br>
                            3. Jangan menutup atau merifresh halaman ketika tes berlangsung.
                        </p>
                        <hr>
                        @php
                            $soal = [
                                [
                                    'pertanyaan' => 'Rukun Islam ada berapa?',
                                    'opsi' => ['3', '4', '5'],
                                ],
                                [
                                    'pertanyaan' => 'Rukun Islam pertama adalah?',
                                    'opsi' => ['Sholat', 'Syahadat', 'Zakat'],
                                ],
                                [
                                    'pertanyaan' => 'Rukun Islam kedua adalah?',
                                    'opsi' => ['Sholat', 'Puasa', 'Haji'],
                                ],
                                [
                                    'pertanyaan' => 'Puasa dilakukan pada bulan?',
                                    'opsi' => ['Ramadhan', 'Syawal', 'Muharram'],
                                ],
                                [
                                    'pertanyaan' => 'Zakat wajib bagi yang?',
                                    'opsi' => ['Mampu', 'Anak kecil', 'Musafir'],
                                ],
                                [
                                    'pertanyaan' => 'Haji dilaksanakan di kota?',
                                    'opsi' => ['Mekkah', 'Surabaya', 'Jakarta'],
                                ],
                                [
                                    'pertanyaan' => 'Syahadat adalah rukun Islam ke?',
                                    'opsi' => ['Pertama', 'Ketiga', 'Kelima'],
                                ],
                                [
                                    'pertanyaan' => 'Sholat wajib sehari berapa kali?',
                                    'opsi' => ['3 kali', '5 kali', '7 kali'],
                                ],
                                [
                                    'pertanyaan' => 'Sholat termasuk rukun Islam ke?',
                                    'opsi' => ['Kelima', 'Ketiga', 'Kedua'],
                                ],
                                [
                                    'pertanyaan' => 'Haji wajib bagi yang mampu secara?',
                                    'opsi' => ['Fisik dan finansial', 'Usia saja', 'Teman banyak'],
                                ],
                            ];
                        @endphp

                        @foreach ($soal as $index => $s)
                            <div class="mb-3">
                                <strong>{{ $index + 1 }}. {{ $s['pertanyaan'] }}</strong>

                                @foreach ($s['opsi'] as $key => $opsi)
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="jawaban[{{ $index }}]"
                                            value="{{ $opsi }}" required>
                                        <label class="form-check-label">
                                            {{ $opsi }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach


                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Kirim Jawaban</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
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
                    confirmButtonColor: '#dc3545' // Warna merah Bootstrap
                });
            });
        </script>
    @endif


@endsection






