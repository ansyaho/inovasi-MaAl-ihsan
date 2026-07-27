@extends('main.app')
@section('title')
    Ekstrakurikuler
@endsection
@section('konten')
<main>
    <!-- Hero Banner Section -->
    <section class="hero-page text-white py-5" style="background: linear-gradient(rgba(25, 135, 84, 0.9), rgba(25, 135, 84, 0.7)), url('https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=1200') no-repeat center center; background-size: cover;">
        <div class="container text-center py-4 mt-4">
            <h1 class="fw-bold display-5">Ekstrakurikuler</h1>
            <p class="lead mb-0">Wadah pengembangan minat, bakat, kepemimpinan, dan kreativitas siswa.</p>
            <nav aria-label="breadcrumb" class="d-flex justify-content-center mt-3">
                <ol class="breadcrumb mb-0 bg-transparent">
                    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-white text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item text-white-50" aria-current="page">Keunggulan</li>
                    <li class="breadcrumb-item active text-white fw-semibold" aria-current="page">Ekstrakurikuler</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Content Section -->
    <section class="ekskul-content py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold" style="color: #198754;">Daftar Ekstrakurikuler</h2>
                <p class="text-muted mx-auto" style="max-width: 600px;">Pilihlah kegiatan yang sesuai dengan minat dan potensi unikmu untuk mengukir prestasi non-akademik di luar ruang kelas.</p>
                <hr class="mx-auto" style="width: 70px; height: 3px; background-color: #198754; opacity: 1;">
            </div>

            <div class="row g-4 justify-content-center">
                
                <!-- 1. Khitobah -->
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center card-hover-effect p-3" style="border-radius: 15px;">
                        <div class="my-3 mx-auto p-3 rounded-circle d-flex align-items-center justify-content-center" style="background-color: #e8f5e9; color: #1b5e20; width: 80px; height: 80px;">
                            <i class="bi bi-mic-fill fs-2"></i>
                        </div>
                        <div class="card-body pt-0">
                            <h5 class="card-title fw-bold text-dark">Khitobah</h5>
                            <p class="card-text text-muted small">Pelatihan seni berpidato dan public speaking dalam berbagai bahasa untuk melatih mental kepemimpinan dan dakwah.</p>
                        </div>
                    </div>
                </div>

                <!-- 2. Pramuka -->
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center card-hover-effect p-3" style="border-radius: 15px;">
                        <div class="my-3 mx-auto p-3 rounded-circle d-flex align-items-center justify-content-center" style="background-color: #e8f5e9; color: #1b5e20; width: 80px; height: 80px;">
                            <i class="bi bi-compass-fill fs-2"></i>
                        </div>
                        <div class="card-body pt-0">
                            <h5 class="card-title fw-bold text-dark">Pramuka</h5>
                            <p class="card-text text-muted small">Pembentukan karakter mandiri, disiplin, kerja sama tim, cinta alam, serta keterampilan kepanduan yang solid.</p>
                        </div>
                    </div>
                </div>

                <!-- 3. Drumband -->
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center card-hover-effect p-3" style="border-radius: 15px;">
                        <div class="my-3 mx-auto p-3 rounded-circle d-flex align-items-center justify-content-center" style="background-color: #e8f5e9; color: #1b5e20; width: 80px; height: 80px;">
                            <i class="bi bi-music-note-beamed fs-2"></i>
                        </div>
                        <div class="card-body pt-0">
                            <h5 class="card-title fw-bold text-dark">Drumband</h5>
                            <p class="card-text text-muted small">Eksplorasi bakat seni musik perkusi dan tiup dalam keselarasan harmoni serta kedisiplinan baris berbaris.</p>
                        </div>
                    </div>
                </div>

                <!-- 4. PMR -->
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center card-hover-effect p-3" style="border-radius: 15px;">
                        <div class="my-3 mx-auto p-3 rounded-circle d-flex align-items-center justify-content-center" style="background-color: #e8f5e9; color: #1b5e20; width: 80px; height: 80px;">
                            <i class="bi bi-heart-pulse-fill fs-2"></i>
                        </div>
                        <div class="card-body pt-0">
                            <h5 class="card-title fw-bold text-dark">PMR</h5>
                            <p class="card-text text-muted small">Palang Merah Remaja melatih kesiapsiagaan pertolongan pertama, kesehatan remaja, dan jiwa kemanusiaan sosial.</p>
                        </div>
                    </div>
                </div>

                <!-- 5. Paskibra -->
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center card-hover-effect p-3" style="border-radius: 15px;">
                        <div class="my-3 mx-auto p-3 rounded-circle d-flex align-items-center justify-content-center" style="background-color: #e8f5e9; color: #1b5e20; width: 80px; height: 80px;">
                            <i class="bi bi-flag-fill fs-2"></i>
                        </div>
                        <div class="card-body pt-0">
                            <h5 class="card-title fw-bold text-dark">Paskibra</h5>
                            <p class="card-text text-muted small">Menanamkan kedisiplinan tinggi, ketegasan, rasa nasionalisme melalui latihan tata upacara dan baris-berbaris.</p>
                        </div>
                    </div>
                </div>

                <!-- 6. Al Banjari -->
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center card-hover-effect p-3" style="border-radius: 15px;">
                        <div class="my-3 mx-auto p-3 rounded-circle d-flex align-items-center justify-content-center" style="background-color: #e8f5e9; color: #1b5e20; width: 80px; height: 80px;">
                            <i class="bi bi-moon-stars-fill fs-2"></i>
                        </div>
                        <div class="card-body pt-0">
                            <h5 class="card-title fw-bold text-dark">Al Banjari</h5>
                            <p class="card-text text-muted small">Wadah seni rebana dan selawat klasik islami guna menyalurkan kecintaan seni musik religius dan spiritualitas.</p>
                        </div>
                    </div>
                </div>

                <!-- 7. Olahraga -->
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm text-center card-hover-effect p-3" style="border-radius: 15px;">
                        <div class="my-3 mx-auto p-3 rounded-circle d-flex align-items-center justify-content-center" style="background-color: #e8f5e9; color: #1b5e20; width: 80px; height: 80px;">
                            <i class="bi bi-dribbble fs-2"></i>
                        </div>
                        <div class="card-body pt-0">
                            <h5 class="card-title fw-bold text-dark">Olahraga</h5>
                            <p class="card-text text-muted small">Pengembangan kebugaran dan teknik cabang olahraga pilihan (Futsal, Voli, Badminton) untuk kompetisi sehat.</p>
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