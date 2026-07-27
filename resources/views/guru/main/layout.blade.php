<!doctype html>
<html lang="en">
<!-- [Head] start -->

<head>
    <title>@yield('title')| MA AL-IHSAN</title>

    <!-- [Meta] -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description" content="Berry is trending dashboard template made using Bootstrap 5 design framework." />
    <meta name="keywords" content="Bootstrap admin template, Dashboard UI Kit" />
    <meta name="author" content="codedthemes" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" id="main-font-link" />
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

    <link rel="icon" href="{{ asset('image/icon.png') }}">

    <!-- Menggunakan asset() untuk font lokal -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/phosphor/duotone/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}" />

    <!-- Menggunakan asset() untuk CSS utama -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link" />
    <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style-ok.css') }}" />

    <style>
        /* Styling Kustom agar Tampilan Kalender Lebih Rapih & Modern */
        .fc {
            font-family: 'Arial', sans-serif;
            background: #fff;
            padding: 15px;
            border-radius: 0 0 12px 12px;
        }
        .fc-theme-standard td, .fc-theme-standard th {
            border: 1px solid #f1f3f5 !important;
        }
        .fc .fc-toolbar-title {
            font-size: 1.25rem !important;
            font-weight: bold;
            color: #212529;
            text-transform: capitalize;
        }
        .fc .fc-button-primary {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
            padding: 6px 12px;
            font-size: 13px;
        }
        .fc .fc-button-primary:hover {
            background-color: #0b5ed7 !important;
        }
        .fc .fc-col-header-cell-cushion {
            font-size: 13px;
            font-weight: 600;
            color: #495057;
            text-decoration: none;
            padding: 8px 0 !important;
        }
        .fc .fc-daygrid-day-number {
            font-size: 13px;
            font-weight: bold;
            color: #495057;
            text-decoration: none;
            padding: 6px !important;
        }
        .fc-day-sun .fc-daygrid-day-number {
            color: #dc3545 !important; /* Hari Minggu warna merah */
        }
        .fc .fc-daygrid-day.fc-day-today {
            background-color: #e8f0fe !important; /* Highlight hari ini */
        }
        /* Mengatur style event di dalam grid kalender */
        .fc-v-event, .fc-h-event {
            border: none !important;
            padding: 2px 4px !important;
            border-radius: 4px !important;
            font-size: 11px !important;
            font-weight: 500;
            margin-top: 2px !important;
        }
        .wa-container {
            position: fixed;
            bottom: 50px;
            right: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1054;
        }

        .wa-text {
            background: #f1f1f1;
            padding: 8px 14px;
            border-radius: 20px;
            font-size: 14px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
            font-family: Arial, sans-serif;
        }

        .wa-button {
            background-color: #25D366;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
            text-decoration: none;
            transition: 0.3s;
        }

        .wa-button:hover {
            transform: scale(1.1);
        }

        .swal2-html-container {
            text-align: left !important;
        }
    </style>
</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body>
    <!-- [ Pre-loader ] start -->
    <div class="loader-bg">
        <div class="loader-track">
            <div class="loader-fill"></div>
        </div>
    </div>
    <!-- [ Pre-loader ] End -->
    <!-- [ Sidebar Menu ] start -->
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="/admin" class="b-brand text-primary">
                    <img src="{{ asset('image/LOGOWEB.png') }}" alt="" style="width: 150px;" />
                </a>
            </div>
            <div class="container">
                <hr>
            </div>
            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item pc-caption">
                        <label>Dashboard</label>
                        <i class="ti ti-dashboard"></i>
                    </li>
                    <li class="pc-item">
                        <a href="{{ route('guru.dashboard') }}" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-dashboard"></i></span><span class="pc-mtext">Home</span></a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label>Siswa</label>
                        <i class="ti ti-news"></i>
                    </li>

                    <li class="pc-item">
                        <a class="pc-link" href="{{route('guru.absen.kelas')}}">
                            <span class="pc-micon"><i class="ti ti-lock"></i></span>
                            <span class="pc-mtext">Absensi</span>
                        </a>
                    </li>

                    <li class="pc-item">
                        <a class="pc-link" href="{{route('tugas.index')}}">
                            <span class="pc-micon"><i class="ti ti-lock"></i></span>
                            <span class="pc-mtext">Tugas</span>
                        </a>
                    </li>
                    @php
                        $isWaliKelas = \App\Models\Kelas::where('guru_id', auth('guru')->id())->exists();
                    @endphp

                    @if($isWaliKelas)
                        <li class="pc-item">
                        <a class="pc-link" href="{{ route('walikelas.nilai_kelas') }}">
                            <span class="pc-micon"><i class="ti ti-lock"></i></span>
                            <span class="pc-mtext">Nilai kelas Binaan</span>
                        </a>
                    </li>
                    <li class="pc-item">
                        <a class="pc-link" href="{{ route('guru.wali.absensi') }}">
                            <span class="pc-micon"><i class="ti ti-lock"></i></span>
                            <span class="pc-mtext">Absensi Kelas Binaan</span>
                        </a>
                    </li>
                    @endif

                    <li class="pc-item pc-caption">
                        <label>Piket</label>
                        <i class="ti ti-news"></i>
                    </li>

                    <li class="pc-item">
                        <a href="javascript:void(0)"
                           class="btn-absen-piket pc-link"
                           data-url="{{ route('guru.piket.absensi') }}">
                            <span class="pc-micon"><i class="bi bi-calendar-check me-2"></i></span>
                            <span>Absensi Piket</span>
                        </a>
                    </li>
                </ul>
                <div class="pc-navbar-card bg-primary rounded">
                    <img src="{{ asset('image/LOGOWEB.png') }}" alt="user-image" width="140"
                        style="background-color: white; border-radius: 5px; padding: 5px; margin-bottom: 15px;" />
                </div>
            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->
    <!-- [ Header Topbar ] start -->
    <header class="pc-header" style="background-color: #0AA05A; padding-top:10px; padding-bottom:10px;">
        <div class="header-wrapper">
            <div class="me-auto pc-mob-drp">
                <ul class="list-unstyled">
                    <li class="pc-h-item header-mobile-collapse">
                        <a href="#" class="pc-head-link head-link-secondary ms-0" id="sidebar-hide">
                            <i class="ti ti-menu-2"></i>
                        </a>
                    </li>
                    <li class="pc-h-item pc-sidebar-popup">
                        <a href="#" class="pc-head-link head-link-secondary ms-0" id="mobile-collapse">
                            <i class="ti ti-menu-2"></i>
                        </a>
                    </li>
                    <li class="pc-h-item">
                        <div class="ket ms-2">
                            <p class="mb-0" style="color:#FFFFFF;">SIM Pendaftaran</p>
                            <h3 style="color:#FFFFFF;">MA AL-IHSAN</h3>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="ms-auto">
                <ul class="list-unstyled">

                    <li class="dropdown pc-h-item header-user-profile">
                        <a class="head-link-primary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                            href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <img src="{{ auth('guru')->user()->foto
                                ? asset('storage/profile/' . auth('guru')->user()->foto)
                                : asset('image/default.jpg') }}"
                                alt="user-image" class="profile-img-avatar" />
                        </a>
                        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header">
                                <h4>Assalamualaikum,</h4>
                                <p class="text-muted">{{ Auth::guard('guru')->user()->nama }}</p>
                                <hr />
                                <div class="profile-notification-scroll position-relative" style="max-height: calc(100vh - 280px)">
                                    <button type="button" class="dropdown-item" id="btnAccountModal">
                                        <i class="ti ti-settings"></i>
                                        <span>Edit Profil</span>
                                    </button>
                                    <form action="{{ route('logout.guru') }}" method="get">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="ti ti-logout"></i>
                                            Logout
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <!-- [ Header ] end -->

    @yield('kontenGuru')

    <footer class="pc-footer">
        <div class="footer-wrapper container-fluid">
            <div class="row">
                <div class="col-sm-6 my-1">
                    <p class="m-0">&#169; 2025 MA AL-IHSAN IT Team</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==================== PERBAIKAN JS LOKAL (Menggunakan asset()) ==================== -->
    <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/icon/custom-font.js') }}"></script>
    <script src="{{ asset('assets/js/script.js') }}"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('btnAccountModal');
            const modalEl = document.getElementById('accountSettingModal');

            if(btn && modalEl) {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                });
            }
        });
    </script>

    <!-- Skrip Inisialisasi Tema Berry -->
    <script>
        if (typeof layout_change === 'function') layout_change('light');
        if (typeof font_change === 'function') font_change('Roboto');
        if (typeof change_box_container === 'function') change_box_container('false');
        if (typeof layout_caption_change === 'function') layout_caption_change('true');
        if (typeof layout_rtl_change === 'function') layout_rtl_change('false');
        if (typeof preset_change === 'function') preset_change('preset-1');
    </script>

    <!-- [Page Specific JS] -->
    <!-- Catatan: apexcharts & dashboard-default HANYA dimuat jika halaman ini adalah dashboard utama -->
    @if(Request::routeIs('guru.dashboard'))
        <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
        <script src="{{ asset('assets/js/pages/dashboard-default.js') }}"></script>
    @endif

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <!-- Modals (Profile & Cropper) -->
    <div class="modal fade" id="accountSettingModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Pengaturan Account</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('guru.update.profile') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12 text-center">
                            <div class="profile-wrapper">
                                <img id="preview-image"
                                     src="{{ auth('guru')->user() && auth('guru')->user()->foto ? asset('storage/profile/' . auth('guru')->user()->foto) : asset('image/default.jpg') }}"
                                     class="profile-img">
                                <label for="photo" class="camera-btn">
                                    <i class="ti ti-camera"></i>
                                </label>
                                <input type="file" name="foto" id="photo" hidden accept="image/*">
                            </div>
                            <div class="mt-3 mb-4">
                                <small class="text-muted">Klik icon kamera untuk mengganti foto <br>
                                    <p style="color:red;">*Harap pilih foto yang sesuai untuk KTS*</p>
                                </small>
                            </div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="nip" class="form-label mb-0"><strong>NIP</strong></label>
                            <input type="text" name="nip" class="form-control" id="nip"
                                value="{{ old('nip', auth('guru')->user()->nip ?? '') }}"
                                oninput="this.value = this.value.toUpperCase()" placeholder="Masukan Nomer NIP Anda">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="nama" class="form-label mb-0"><strong>Nama</strong></label>
                            <input type="text" name="nama" class="form-control" id="nama"
                                value="{{ old('nama', auth('guru')->user()->nama ?? '') }}"
                                oninput="this.value = this.value.toUpperCase()">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label><strong>Jenis Kelamin</strong></label>
                            <select name="jk" id="editJk" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jk', auth('guru')->user()->jk ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jk', auth('guru')->user()->jk ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="no_telepon" class="form-label mb-0"><strong>No.Telepon</strong></label>
                            <input type="number" name="no_telepon" class="form-control" id="no_telepon"
                                value="{{ old('no_telepon', auth('guru')->user()->no_telepon ?? '') }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label mb-0"><strong>Alamat</strong></label>
                            <textarea class="form-control" name="alamat" placeholder="Alamat lengkap peserta" id="exampleFormControlTextarea1"
                                rows="3">{{ old('alamat', auth('guru')->user()->alamat ?? '') }}</textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="username" class="form-label mb-0"><strong>Username</strong></label>
                            <input type="text" name="username" class="form-control" id="username"
                                value="{{ old('username', auth('guru')->user()->username ?? '') }}">
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cropModal" tabindex="-1" data-bs-backdrop="static" aria-labelledby="cropModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="cropModalLabel">Atur Posisi & Potong Foto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center bg-light">
                    <div style="max-height: 350px; overflow: hidden; max-width: 100%;">
                        <img id="image-to-crop" src="" style="max-width: 100%;">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="btn-crop-save">Potong & Gunakan</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cropper;
        const photoInput = document.getElementById('photo');
        const imageToCrop = document.getElementById('image-to-crop');
        const previewImage = document.getElementById('preview-image');
        const cropModalEl = document.getElementById('cropModal');

        if (cropModalEl) {
            const bootstrapCropModal = new bootstrap.Modal(cropModalEl);

            photoInput.addEventListener('change', function(event) {
                const files = event.target.files;
                if (files && files.length > 0) {
                    const file = files[0];
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        imageToCrop.src = e.target.result;
                        bootstrapCropModal.show();
                    };
                    reader.readAsDataURL(file);
                }
            });

            cropModalEl.addEventListener('shown.bs.modal', function() {
                cropper = new Cropper(imageToCrop, {
                    aspectRatio: 1,
                    viewMode: 1,
                    autoCropArea: 0.8,
                    responsive: true,
                });
            });

            cropModalEl.addEventListener('hidden.bs.modal', function() {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
            });

            document.getElementById('btn-crop-save').addEventListener('click', function() {
                if (!cropper) return;

                const canvas = cropper.getCroppedCanvas({
                    width: 500,
                    height: 500
                });

                previewImage.src = canvas.toDataURL();

                canvas.toBlob(function(blob) {
                    const originalFileName = photoInput.files[0] ? photoInput.files[0].name : 'profile.jpg';
                    const croppedFile = new File([blob], originalFileName, { type: 'image/jpeg' });

                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(croppedFile);
                    photoInput.files = dataTransfer.files;

                    bootstrapCropModal.hide();
                }, 'image/jpeg', 0.9);
            });
        }
    </script>

    @if (session('success'))
        <script>
            Swal.fire({
                title: "Berhasil!",
                text: "{{ session('success') }}",
                icon: "success",
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            Swal.fire({
                icon: "error",
                title: "Pendaftaran Gagal",
                html: "{!! session('error') !!}",
            });
        </script>
    @endif

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const btnPiket = document.querySelector('.btn-absen-piket');

            if (btnPiket) {
                btnPiket.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetUrl = this.dataset.url;

                    Swal.fire({
                        title: 'Konfirmasi Kehadiran',
                        text: 'Apakah Anda bertugas sebagai guru piket pada hari ini?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#198754',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Saya Piket',
                        cancelButtonText: 'Tidak',
                        reverseButtons: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            Swal.fire({
                                title: 'Dialihkan!',
                                text: 'Menuju ke halaman absensi piket...',
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });

                            setTimeout(function() {
                                window.location.href = targetUrl;
                            }, 1200);
                        } else if (result.dismiss === Swal.DismissReason.cancel) {
                            Swal.fire({
                                title: 'Akses Dibatalkan',
                                text: 'Halaman absensi piket hanya untuk guru yang bertugas hari ini.',
                                icon: 'info',
                                confirmButtonColor: '#198754'
                            });
                        }
                    });
                });
            }
        });
    </script>
</body>
<!-- [Body] end -->

</html>
