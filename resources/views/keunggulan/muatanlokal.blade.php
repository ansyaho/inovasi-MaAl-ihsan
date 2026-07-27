@extends('main.app')
@section('title')
    Muatan Lokal
@endsection
@section('konten')
<main>
    <!-- Hero Banner Section -->
    <section class="hero-page text-white py-5" style="background: linear-gradient(rgba(25, 135, 84, 0.9), rgba(25, 135, 84, 0.7)), url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1200') no-repeat center center; background-size: cover;">
        <div class="container text-center py-4 mt-4">
            <h1 class="fw-bold display-5">Muatan Lokal</h1>
            <p class="lead mb-0">Program unggulan pembekalan keterampilan praktis dan spiritual siswa.</p>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-3">
                <ol class="breadcrumb mb-0 bg-transparent">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item text-white-50" aria-current="page">Keunggulan</li>
                    <li class="breadcrumb-item active text-white fw-semibold" aria-current="page">Muatan Lokal</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Content Section -->
    <section class="mulok-content py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: #198754;">Program Muatan Lokal (Mulok)</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">Kami mengintegrasikan kesiapan dunia kerja modern dengan nilai-nilai luhur keagamaan demi mencetak lulusan yang kompeten dan berkarakter.</p>
                <hr class="mx-auto" style="width: 70px; height: 3px; background-color: #198754; opacity: 1;">
            </div>

            <div class="row g-4 justify-content-center">
                
                <!-- 1. Multimedia -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm card-hover-effect" style="border-radius: 15px; overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?w=600" class="card-img-top" alt="Multimedia" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="p-2 rounded bg-success bg-opacity-10 text-success me-3">
                                    <i class="bi bi-camera-reels-fill fs-4"></i>
                                </div>
                                <h4 class="card-title fw-bold mb-0" style="font-size: 18px;">Multimedia</h4>
                            </div>
                            <p class="card-text text-muted small">Pembelajaran kreatif mengenai desain grafis, editing video, fotografi, dan produksi konten digital guna mempersiapkan siswa menghadapi industri kreatif.</p>
                        </div>
                    </div>
                </div>

                <!-- 2. Otomotif -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm card-hover-effect" style="border-radius: 15px; overflow: hidden;">
                        <img src="image/oto.jpg" class="card-img-top" alt="Otomotif" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="p-2 rounded bg-success bg-opacity-10 text-success me-3">
                                    <i class="bi bi-wrench-adjustable fs-4"></i>
                                </div>
                                <h4 class="card-title fw-bold mb-0" style="font-size: 18px;">Otomotif</h4>
                            </div>
                            <p class="card-text text-muted small">Fokus pada penguasaan dasar-dasar mesin kendaraan, perawatan berkala, serta teknik perbaikan sistem mekanik dan kelistrikan kendaraan bermotor.</p>
                        </div>
                    </div>
                </div>

                <!-- 3. Administrasi Perkantoran -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm card-hover-effect" style="border-radius: 15px; overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1497215728101-856f4ea42174?w=600" class="card-img-top" alt="Administrasi Perkantoran" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="p-2 rounded bg-success bg-opacity-10 text-success me-3">
                                    <i class="bi bi-briefcase-fill fs-4"></i>
                                </div>
                                <h4 class="card-title fw-bold mb-0" style="font-size: 18px;">Administrasi Perkantoran</h4>
                            </div>
                            <p class="card-text text-muted small">Membekali siswa dengan manajemen kearsipan digital, kemampuan korespondensi bisnis, tata kelola administrasi, dan etika profesional perkantoran.</p>
                        </div>
                    </div>
                </div>

                <!-- 4. Tahfidz Quran -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm card-hover-effect" style="border-radius: 15px; overflow: hidden;">
                        <img src="image/tah.jpg" class="card-img-top" alt="Tahfidz Quran" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="p-2 rounded bg-success bg-opacity-10 text-success me-3">
                                    <i class="bi bi-journal-bookmark-fill fs-4"></i>
                                </div>
                                <h4 class="card-title fw-bold mb-0" style="font-size: 18px;">Tahfidz Qur'an</h4>
                            </div>
                            <p class="card-text text-muted small">Program bimbingan intensif menghafal Al-Qur'an dengan metode tartil, tajwid yang benar, sekaligus penanaman nilai karakter Qur'ani dalam kehidupan sehari-hari.</p>
                        </div>
                    </div>
                </div>

                <!-- 5. Kajian Kitab Salaf -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 border-0 shadow-sm card-hover-effect" style="border-radius: 15px; overflow: hidden;">
                        <img src="image/salaf.jpg" class="card-img-top" alt="Kajian Kitab Salaf" style="height: 200px; object-fit: cover;">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="p-2 rounded bg-success bg-opacity-10 text-success me-3">
                                    <i class="bi bi-book-half fs-4"></i>
                                </div>
                                <h4 class="card-title fw-bold mb-0" style="font-size: 18px;">Kajian Kitab Salaf</h4>
                            </div>
                            <p class="card-text text-muted small">Pendalaman literatur klasik islam (Kitab Kuning) meliputi bidang fiqih, akhlak, dan tauhid guna membentuk pondasi keagamaan yang kuat dan moderat.</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</main>

<style>
    .card-hover-effect {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card-hover-effect:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
    .breadcrumb-item + .breadcrumb-item::before {
        color: rgba(255, 255, 255, 0.5);
    }
</style>
@endsection