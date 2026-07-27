<!doctype html>
<html lang="en">
<!-- [Head] start -->

<head>
    <title>@yield('title')| MA AL-IHSAN</title>

    <!-- [Meta] -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="description"
        content="Berry is trending dashboard template made using Bootstrap 5 design framework. Berry is available in Bootstrap, React, CodeIgniter, Angular,  and .net Technologies." />
    <meta name="keywords"
        content="Bootstrap admin template, Dashboard UI Kit, Dashboard Template, Backend Panel, react dashboard, angular dashboard" />
    <meta name="author" content="codedthemes" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <!-- [Favicon] icon -->
    <link rel="icon" href="/image/icon.png">
    <!-- [Google Font] Family -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap"
        id="main-font-link" />
    <!-- [phosphor Icons] https://phosphoricons.com/ -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/phosphor/duotone/style.css') }}" />
    <!-- [Tabler Icons] https://tablericons.com -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}" />
    <!-- [Feather Icons] https://feathericons.com -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}" />
    <!-- [Font Awesome Icons] https://fontawesome.com/icons -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}" />
    <!-- [Material Icons] https://fonts.google.com/icons -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}" />
    <!-- [Template CSS Files] -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link" />
    <link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style-ok.css') }}" />
    <!-- SweetAlert2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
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
                    <!-- ========   Change your logo from here   ============ -->
                    <img src="/image/LOGOWEB.png" alt="" style="width: 150px;" />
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
                        <a href="{{ route('siswa.dashboard') }}" class="pc-link"><span class="pc-micon"><i
                                    class="ti ti-dashboard"></i></span><span class="pc-mtext">Home</span></a>
                    </li>

                    <li class="pc-item pc-caption">
                        <label>Siswa</label>
                        <i class="ti ti-news"></i>
                    </li>
                    @if (Auth::guard('siswa')->check() && Auth::guard('siswa')->user()->role == 'pending')
                        <li class="pc-item">
                            <a class="pc-link" id="absensi" >
                                <span class="pc-micon"><i class="ti ti-lock"></i></span>
                                <span class="pc-mtext">Absensi</span>
                            </a>
                        </li>
                    @else
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('siswa.absensi.index') }}">
                                <span class="pc-micon"><i class="ti ti-lock"></i></span>
                                <span class="pc-mtext">Absensi</span>
                            </a>
                        </li>
                    @endif
                    @if (Auth::guard('siswa')->check() && Auth::guard('siswa')->user()->role == 'pending')
                        <li class="pc-item">
                            <a class="pc-link" id="pembayaran">
                                <span class="pc-micon"><i class="ti ti-lock"></i></span>
                                <span class="pc-mtext">Tugas</span>
                            </a>
                        </li>
                    @else
                        <li class="pc-item">
                            <a class="pc-link" href="{{route('siswa.tugas.index')}}">
                                <span class="pc-micon"><i class="ti ti-lock"></i></span>
                                <span class="pc-mtext">Tugas</span>
                            </a>
                        </li>
                    @endif

                </ul>
                <div class="pc-navbar-card bg-primary rounded">
                    <img src="/image/LOGOWEB.png" alt="user-image" width="140"
                        style="background-color: white;
    border-radius: 5px;
    padding: 5px;
    margin-bottom: 15px;" />

                </div>
                <div class="w-100 text-center">
                    <div class="badge theme-version badge rounded-pill bg-light text-dark f-12"></div>
                </div>
            </div>
        </div>
    </nav>
    <!-- [ Sidebar Menu ] end -->
    <!-- [ Header Topbar ] start -->
    <header class="pc-header" style="background-color: #0AA05A; padding-top:10px; padding-bottom:10px;">
        <div class="header-wrapper"><!-- [Mobile Media Block] start -->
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
            <!-- [Mobile Media Block end] -->
            <div class="ms-auto">
                <ul class="list-unstyled">

                    <li class="dropdown pc-h-item header-user-profile">
                        <a class="head-link-primary dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown"
                            href="#" role="button" aria-haspopup="false" aria-expanded="false">
                            <img src="{{ auth('siswa')->user()->foto
                                ? asset('storage/profile/' . auth('siswa')->user()->foto)
                                : asset('image/default.jpg') }}"
                                alt="user-image" class="profile-img-avatar" />
                        </a>
                        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header">
                                <h4>
                                    Assalamualaikum,
                                </h4>
                                <p class="text-muted">{{ Auth::guard('siswa')->user()->nama }}</p>
                                <hr />
                                <div class="profile-notification-scroll position-relative"
                                    style="max-height: calc(100vh - 280px)">

                                        <button type="button" class="dropdown-item" id="btnAccountModal">
                                            <i class="ti ti-settings"></i>
                                            <span>Edit Profil</span>
                                        </button>
                                    <form action="{{ route('logout.siswa') }}" method="post">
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


    @yield('kontenSiswa')

    <!-- [ Main Content ] end -->
    <footer class="pc-footer">
        <div class="footer-wrapper container-fluid">
            <div class="row">
                <div class="col-sm-6 my-1">
                    <p class="m-0">
                        &#169; 2025 MA AL-IHSAN IT Team

                    </p>
                </div>

            </div>
        </div>
    </footer>


    <!-- Required Js -->
   <!-- Required Js -->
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

            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation(); // 🔥 penting untuk Berry

                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            });
        });
    </script>


    <script>
        layout_change('light');
    </script>

    <script>
        font_change('Roboto');
    </script>

    <script>
        change_box_container('false');
    </script>

    <script>
        layout_caption_change('true');
    </script>

    <script>
        layout_rtl_change('false');
    </script>

    <script>
        preset_change('preset-1');
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const blockedBtn = document.getElementById("blockedProfileBtn");

            if (blockedBtn) {
                blockedBtn.addEventListener("click", function() {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Akses Ditolak',
                        text: 'Lakukan daftar ulang terlebih dahulu!',
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#3085d6'
                    });

                });
            }

            const blockedBtn1 = document.getElementById("absensi");

            if (blockedBtn1) {
                blockedBtn1.addEventListener("click", function() {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Akses Ditolak',
                        text: 'Anda tidak bisa mengakses halaman ini, Lakukan daftar ulang terlebih dahulu!',
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#3085d6'
                    });

                });
            }

             const blockedBtn7 = document.getElementById("pembayaran");

            if (blockedBtn7) {
                blockedBtn7.addEventListener("click", function() {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Akses Ditolak',
                        text: 'Anda tidak bisa mengakses halaman ini, Lakukan daftar ulang terlebih dahulu!',
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#3085d6'
                    });

                });
            }

            const blockedBtn2 = document.getElementById("nilai");

            if (blockedBtn2) {
                blockedBtn2.addEventListener("click", function() {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Akses Ditolak',
                        text: 'Anda tidak bisa mengakses halaman ini, Lakukan daftar ulang terlebih dahulu!',
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#3085d6'
                    });

                });
            }

            const blockedBtn3 = document.getElementById("nilai");

            if (blockedBtn3) {
                blockedBtn3.addEventListener("click", function() {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Akses Ditolak',
                        text: 'Anda tidak bisa mengakses halaman ini, Lakukan daftar ulang terlebih dahulu!',
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#3085d6'
                    });

                });
            }

        });
    </script>




    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->
    <!-- [Page Specific JS] start -->
    <!-- Apex Chart -->
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/pages/dashboard-default.js') }}"></script>

    <!-- [Page Specific JS] end -->
    <!-- AccountModal -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

    <div class="modal fade" id="accountSettingModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Pengaturan Account</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('siswa.update.profile') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="col-md-12 text-center">
                            <div class="profile-wrapper">
                                <img id="preview-image"
                                     src="{{ auth('siswa')->user() && auth('siswa')->user()->foto ? asset('storage/profile/' . auth('siswa')->user()->foto) : asset('image/default.jpg') }}"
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
                            <label for="nisn" class="form-label mb-0"><strong>NISN</strong></label>
                            <input type="text" name="nisn" class="form-control" id="nisn"
                                value="{{ old('nisn', auth('siswa')->user()->nisn ?? '') }}"
                                oninput="this.value = this.value.toUpperCase()" placeholder="Masukan Nomer NISN Anda">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="nama" class="form-label mb-0"><strong>Nama</strong></label>
                            <input type="text" name="nama" class="form-control" id="nama"
                                value="{{ old('nama', auth('siswa')->user()->nama ?? '') }}"
                                oninput="this.value = this.value.toUpperCase()">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label><strong>Jenis Kelamin</strong></label>
                            <select name="jk" id="editJk" class="form-select">
                                <option value="">-- Pilih --</option>
                                <option value="L" {{ old('jk', auth('siswa')->user()->jk ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jk', auth('siswa')->user()->jk ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="nama_ayah" class="form-label mb-0"><strong>Nama Ayah</strong></label>
                            <input type="text" name="nama_ayah" class="form-control" id="nama_ayah"
                                value="{{ old('nama_ayah', auth('siswa')->user()->nama_ayah ?? '') }}"
                                oninput="this.value = this.value.toUpperCase()">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="asal_sekolah" class="form-label mb-0"><strong>Asal Sekolah</strong></label>
                            <input type="text" name="asal_sekolah" class="form-control" id="asal_sekolah"
                                value="{{ old('asal_sekolah', auth('siswa')->user()->asal_sekolah ?? '') }}"
                                oninput="this.value = this.value.toUpperCase()">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="no_telepon" class="form-label mb-0"><strong>No.Telepon</strong></label>
                            <input type="number" name="no_telepon" class="form-control" id="no_telepon"
                                value="{{ old('no_telepon', auth('siswa')->user()->no_telepon ?? '') }}">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label mb-0"><strong>Alamat</strong></label>
                            <textarea class="form-control" name="alamat" placeholder="Alamat lengkap peserta" id="exampleFormControlTextarea1"
                                rows="3">{{ old('alamat', auth('siswa')->user()->alamat ?? '') }}</textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="username" class="form-label mb-0"><strong>Username</strong></label>
                            <input type="text" name="username" class="form-control" id="username"
                                value="{{ old('username', auth('siswa')->user()->username ?? '') }}">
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

    {{-- 🔄 MODAL KEDUA: KHUSUS UNTUK MEMOTONG/CROP FOTO (POPUP OTOMATIS) --}}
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

    {{-- ⚙️ SCRIPT JAVASCRIPT LOGIKA CROPPER --}}
    <script>
        let cropper;
        const photoInput = document.getElementById('photo');
        const imageToCrop = document.getElementById('image-to-crop');
        const previewImage = document.getElementById('preview-image');
        const cropModalEl = document.getElementById('cropModal');
        const bootstrapCropModal = new bootstrap.Modal(cropModalEl);

        // 1. Ketika Siswa memilih file foto dari komputernya/HP
        photoInput.addEventListener('change', function(event) {
            const files = event.target.files;
            if (files && files.length > 0) {
                const file = files[0];
                const reader = new FileReader();

                reader.onload = function(e) {
                    // Masukkan file foto ke dalam image khusus cropping
                    imageToCrop.src = e.target.result;

                    // Munculkan popup modal pemotong foto
                    bootstrapCropModal.show();
                };
                reader.readAsDataURL(file);
            }
        });

        // 2. Ketika Modal Pemotongan Foto Terbuka, Aktifkan Mesin Cropper.js
        cropModalEl.addEventListener('shown.bs.modal', function() {
            cropper = new Cropper(imageToCrop, {
                aspectRatio: 1, // Mengunci rasio 1:1 (Kotak Sempurna agar bulatnya simetris)
                viewMode: 1,    // Membatasi kotak potong tidak boleh keluar dari area gambar asli
                autoCropArea: 0.8,
                responsive: true,
            });
        });

        // 3. Ketika Modal Ditutup, Hancurkan (Destroy) Instance Cropper demi mencegah kebocoran memori
        cropModalEl.addEventListener('hidden.bs.modal', function() {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        });

        // 4. Ketika Siswa Klik "Potong & Gunakan"
        document.getElementById('btn-crop-save').addEventListener('click', function() {
            if (!cropper) return;

            // Ambil data gambar hasil potongan dengan resolusi max 500x500 agar hemat storage
            const canvas = cropper.getCroppedCanvas({
                width: 500,
                height: 500
            });

            // Tampilkan pratinjau hasil potongan di lingkaran avatar utama
            previewImage.src = canvas.toDataURL();

            // Konversi canvas potongan menjadi file Blob mentah untuk dikirim ke Laravel
            canvas.toBlob(function(blob) {
                // Mengambil nama file asli atau membuat nama file default baru
                const originalFileName = photoInput.files[0] ? photoInput.files[0].name : 'profile.jpg';

                // Bungkus blob menjadi objek File HTML asli
                const croppedFile = new File([blob], originalFileName, { type: 'image/jpeg' });

                // MASUKKAN FILE POTONGAN KE INPUT FILE UTAMA FORM (Trik DataTransfer)
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(croppedFile);
                photoInput.files = dataTransfer.files;

                // Tutup modal crop
                bootstrapCropModal.show(); // trik refresh trigger tutup bootstrap
                bootstrapCropModal.hide();
            }, 'image/jpeg', 0.9); // Kualitas gambar 90%
        });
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




</body>
<!-- [Body] end -->

</html>
