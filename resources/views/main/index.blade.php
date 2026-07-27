@extends('main.app')
@section('konten')
    <!-- main -->
    <!-- Modal -->
    <div class="modal fade" id="popupAwal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><b>Selamat Datang di MA AL-IHSAN</b></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <img src="/image/br.jpeg" class="img-doc img-fluid" alt="" srcset="">
                </div>
                <div class="modal-footer">
                    <a href="{{ route('pendaftaran') }}" class="btn btn-success button-daftar"><i class="bi bi-book"></i> Daftar Sekarang</a>
                </div>
            </div>
        </div>
    </div>
    <main>
        <section class="poster-section">
            <div class="poster">
                <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel"
                    data-bs-interval="3000">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="/image/bg.jpg" class="img-doc d-block image-poster" alt="...">
                        </div>
                        <div class="carousel-item">
                            <img src="/image/galeri-5.jpg" class="img-doc d-block image-poster" alt="...">
                        </div>
                    </div>
                </div>
            </div>
            <div class="keterangan-poster">
                <p class="judul-poster text-white">SELAMAT DATANG DI</p>
                <p class="sub-judul-poster">MA AL-IHSAN</p>
                <h2 class="isi-poster text-white"><b>MENCERDASKAN <br> BANGSA</b></h2>
                <a href="{{ route('pendaftaran') }}" class="btn btn-success button-daftar"><i class="bi bi-book"></i> Informasi
                    Penerimaan Siswa Baru</a>
            </div>
        </section>

        <!-- Action -->
        <section class="action container">
            <svg xmlns="http://www.w3.org/2000/svg" class="svg" viewBox="0 0 1440 320">
                <path fill="#fff" fill-opacity="1"
                    d="M0,256L30,250.7C60,245,120,235,180,234.7C240,235,300,245,360,245.3C420,245,480,235,540,234.7C600,235,660,245,720,245.3C780,245,840,235,900,218.7C960,203,1020,181,1080,154.7C1140,128,1200,96,1260,112C1320,128,1380,192,1410,224L1440,256L1440,320L1410,320C1380,320,1320,320,1260,320C1200,320,1140,320,1080,320C1020,320,960,320,900,320C840,320,780,320,720,320C660,320,600,320,540,320C480,320,420,320,360,320C300,320,240,320,180,320C120,320,60,320,30,320L0,320Z">
                </path>
            </svg>
            <div class="isi-action container">
                <h3 class="judul-action">MADRASAH ALIYAH AL-IHSAN</h3>
                <div class="s-j">
                    <h2 class="sub-judul-action">
                        Selalu Terdepan dan <b class="mark-action"> Memberi Solusi </b> Dalam Mewujudkan SDM Unggul
                    </h2>
                </div>
                <h6 class="motivation-action">
                    Wisdom of the week: "
                    <b class="em"><i> Pengetahuan yang baik adalah yang memberi manfaat, bukan yang hanya diingat
                        </i></b>
                    "
                </h6>
                <h6 class="motivation-people">~Muhammad Ma'mun Murod, S.E.I~</h6>

                <div class="row row-action">
                    <div class="col-md-6">
                        <a href="#" class="card-btn-action" data-bs-toggle="modal" data-bs-target="#modalMulok">
                            <div class="card card-action">
                                <i class="bi bi-person-workspace icon-action"></i>
                                <h3 class="heading"><b>Muatan Lokal</b></h3>
                                <p class="description">Pemilihan Muatan Lokal di MA AL-IHSAN</p>
                                <p class="btn-action">Selengkapnya -></p>
                            </div>
                        </a>

                        <div class="modal fade" id="modalMulok" tabindex="-1" aria-labelledby="modalMulokLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalMulokLabel">Pilihan Muatan Lokal (Mulok)</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    
                                    <div class="modal-body">
                                        <p class="motivation-action mb-3">Berikut adalah program Muatan Lokal yang tersedia di MA AL-IHSAN:</p>
                                        
                                        <div class="list-group">
                                            <div class="list-group-item list-group-item-action p-3">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <h5 class="mb-1 fw-bold em"><i class="bi bi-camera-video me-2"></i>Multimedia</h5>
                                                </div>
                                                <p class="mb-1 text-secondary">Fokus pada desain grafis, editing video, fotografi, dan pengelolaan media digital.</p>
                                            </div>
                                            
                                            <div class="list-group-item list-group-item-action p-3 mt-2">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <h5 class="mb-1 fw-bold em"><i class="bi bi-gear me-2"></i>Otomotif</h5>
                                                </div>
                                                <p class="mb-1 text-secondary">Fokus pada pemeliharaan mesin kendaraan, kelistrikan otomotif, dan teknik dasar perbengkelan.</p>
                                            </div>

                                            <div class="list-group-item list-group-item-action p-3 mt-2">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <h5 class="mb-1 fw-bold em"><i class="bi bi-briefcase me-2"></i>Administrasi Perkantoran</h5>
                                                </div>
                                                <p class="mb-1 text-secondary">Melatih keterampilan manajemen dokumen, korespondensi bisnis, kearsipan, dan penggunaan aplikasi perkantoran modern.</p>
                                            </div>

                                            <div class="list-group-item list-group-item-action p-3 mt-2">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <h5 class="mb-1 fw-bold em"><i class="bi bi-journal-bookmark-fill me-2"></i>Tahfidzul Qur'an</h5>
                                                </div>
                                                <p class="mb-1 text-secondary">Program bimbingan intensif menghafal Al-Qur'an dengan tajwid yang benar serta menjaga hafalan (murajaah).</p>
                                            </div>

                                            <div class="list-group-item list-group-item-action p-3 mt-2">
                                                <div class="d-flex w-100 justify-content-between">
                                                    <h5 class="mb-1 fw-bold em"><i class="bi bi-book-half me-2"></i>Kajian Kitab Salaf</h5>
                                                </div>
                                                <p class="mb-1 text-secondary">Pendalaman ilmu agama melalui pembelajaran kitab-kitab kuning (fikih, akidah, akhlak, dan tata bahasa Arab/Nahwu-Shorof).</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <a href="#" class="card-btn-action" data-bs-toggle="modal" data-bs-target="#modalEkskul">
                            <div class="card card-action">
                                <i class="bi bi-building icon-action"></i>
                                <h3 class="heading"><b>Ekstrakurikuler</b></h3>
                                <p class="description">Memiliki sejumlah ekstrakurikuler untuk menunjang bakat dan minat siswa</p>
                                <p class="btn-action">Selengkapnya -></p>
                            </div>
                        </a>

                        <div class="modal fade" id="modalEkskul" tabindex="-1" aria-labelledby="modalEkskulLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg"> <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="modalEkskulLabel">Daftar Ekstrakurikuler MA AL-IHSAN</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    
                                    <div class="modal-body">
                                        <p class="motivation-action mb-4">Silakan pilih atau ikuti kegiatan ekstrakurikuler yang sesuai dengan bakat dan minatmu:</p>
                                        
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="p-3 border rounded h-100 d-flex align-items-center">
                                                    <i class="bi bi-mic-fill em fs-3 me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold em">Khitobah</h6>
                                                        <small class="text-secondary">Melatih kemampuan public speaking dan pidato keagamaan.</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="p-3 border rounded h-100 d-flex align-items-center">
                                                    <i class="bi bi-compass-fill em fs-3 me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold em">Pramuka</h6>
                                                        <small class="text-secondary">Membentuk karakter disiplin, mandiri, dan jiwa kepemimpinan.</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="p-3 border rounded h-100 d-flex align-items-center">
                                                    <i class="bi bi-music-note-beamed em fs-3 me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold em">Drumband</h6>
                                                        <small class="text-secondary">Mengembangkan bakat seni musik dan kekompakan tim.</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="p-3 border rounded h-100 d-flex align-items-center">
                                                    <i class="bi bi-heart-pulse-fill em fs-3 me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold em">PMR (Palang Merah Remaja)</h6>
                                                        <small class="text-secondary">Edukasi kesehatan, pertolongan pertama, dan jiwa sosial.</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="p-3 border rounded h-100 d-flex align-items-center">
                                                    <i class="bi bi-flag-fill em fs-3 me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold em">Paskibra</h6>
                                                        <small class="text-secondary">Pelatihan baris-berbaris dan penanaman rasa nasionalisme.</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="p-3 border rounded h-100 d-flex align-items-center">
                                                    <i class="bi bi-moon-stars-fill em fs-3 me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold em">Al-Banjari</h6>
                                                        <small class="text-secondary">Seni selawat dan musik rebana islami.</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="p-3 border rounded h-100 d-flex align-items-center">
                                                    <i class="bi bi-trophy-fill em fs-3 me-3"></i>
                                                    <div>
                                                        <h6 class="mb-1 fw-bold em">Olahraga</h6>
                                                        <small class="text-secondary">Futsal, Voli, Badminton, dan cabang olahraga prestasi lainnya.</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Doc -->
        <section class="documentation">
            <div class="bg"></div>
            <svg xmlns="http://www.w3.org/2000/svg" class="svg-action-2" viewBox="0 0 1440 320">
                <path fill="#fff" fill-opacity="1" d="M0,0L480,64L960,160L1440,64L1440,0L960,0L480,0L0,0Z"></path>
            </svg>
            <div class="container">
                <div class="row">
                    <div class="col-md-4 mt">
                        <img src="/image/brosur.jpg" height="530" class="img-doc" alt="" srcset="">
                    </div>
                    <div class="col-md-8 mt ps">
                        <h2 class="judul-doc"><b>SEGERA DAFTAR</b>
                            <div class="mark-doc">Sebelum Kuota Penuh!</div>
                        </h2>
                        <p class="description-doc mt-4">
                            Pendidikan merupakan sebuah tools untuk mencetak generasi penerus bangsa yang berkualitas.
                            Persatuan Guru Republik Indonesia (PGRI) sebagai organisasi perjuangan,
                            ketenagakerjaan, dan profesi guru yang menjadi mitra strategis pemerintah di bidang pendidikan.
                        </p>
                        <iframe class="video" src="https://www.youtube.com/embed/cmIJJfK_Zfo" title="YouTube video player"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                        </iframe>

                    </div>
                </div>
            </div>
        </section>



        <!-- news -->
        <section class="news">
            <div class="container news-content">
                <hr>
                <h2 class="judul-news">School News</h2>
                
                @if($beritas->count() > 0)
                    <div class="row">
                        
                        @php $terbaru = $beritas->first(); @endphp
                        <div class="col-lg-8">
                            <div class="card main-card-news" style="width: 100%">
                                <img src="{{ asset('storage/' . $terbaru->foto) }}" class="card-img-top image-news" alt="{{ $terbaru->judul }}" style="object-fit: cover; height: 400px;">
                                
                                <div class="card-body col-news">
                                    <h5 class="card-title"><b>{{ strtoupper($terbaru->judul) }}</b></h5>
                                    
                                    <h6 class="time-news">
                                        <i class="bi bi-calendar3"></i> 
                                        {{ \Carbon\Carbon::parse($terbaru->tanggal_upload)->translatedFormat('F d, Y') }}
                                    </h6>
                                    
                                    <p class="card-text">
                                        {{ Str::limit(strip_tags($terbaru->isi), 250) }}
                                    </p>
                                    
                                    <a href="{{ route('berita.show', $terbaru->id) }}" class="btn btn-success button-daftar">Read More..</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="agenda">
                                <h2 class="agenda-news">Hot News</h2>
                                <hr class="garis-news">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    
                                    @forelse($beritas->skip(1) as $item)
                                        <div class="card mb-3" style="max-width: 100%; max-height: max-content">
                                            <div class="row g-0">
                                                <div class="col-md-3" style="padding: 10px; display: flex; align-items: center;">
                                                    <img src="{{ asset('storage/' . $item->foto) }}" 
                                                         style="width: 100%; height: 70px; object-fit: cover;"
                                                         class="img-fluid rounded" alt="{{ $item->judul }}">
                                                </div>
                                                
                                                <div class="col-md-9">
                                                    <div class="card-body" style="padding: 10px 15px;">
                                                        <h5 class="card-title text-muted mb-1" style="font-size: 14px; line-height: 1.3;">
                                                            <b>{{ Str::limit($item->judul, 20) }}</b>
                                                        </h5>
                                                        
                                                        <p style="margin: 0;" class="card-text">
                                                            <small class="text-muted">
                                                                <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($item->tanggal_upload)->diffForHumans() }}
                                                            </small>
                                                        </p>
                                                        
                                                        <p class="card-text small text-secondary mt-1 mb-2">
                                                            {{ Str::limit(strip_tags($item->isi), 20) }}
                                                        </p>
                                                        
                                                        <a href="{{ route('berita.show', $item->id) }}" class="btn btn-success btn-sm button-daftar" style="font-size: 11px; padding: 2px 8px;">Read More..</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if(!$loop->last) <hr class="my-2"> @endif
                                    @empty
                                        <p class="text-muted text-center py-3">Tidak ada berita lama lainnya.</p>
                                    @endforelse

                                </div>
                            </div>
                        </div>

                    </div>
                @else
                    <div class="text-center py-5">
                        <p class="text-muted">Belum ada berita sekolah yang diterbitkan saat ini.</p>
                    </div>
                @endif
            </div>
        </section>

        <!-- siswa berprestasi -->
        <section class="prestasi py-5 bg-light">
            <div class="container">
                <hr>
                <div class="text-center mb-5">
                    <h2 class="judul-news fw-bold" style="color: #198754;">Siswa Berprestasi</h2>
                    <p class="text-muted">Apresiasi bagi generasi penerus bangsa yang mengukir prestasi luar biasa.</p>
                    <hr class="mx-auto" style="width: 70px; height: 3px; background-color: #198754; opacity: 1;">
                </div>

                <div class="row g-4 justify-content-center">
                    @forelse($siswaBerprestasi ?? [] as $item)
                        {{-- Bagian ini aktif jika data dikirim dari Controller --}}
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm text-center card-hover-effect" style="border-radius: 15px;">
                                <div class="p-4">
                                    <img src="{{ asset('storage/' . $item->foto) }}" 
                                         class="card-img-top rounded-circle mx-auto" 
                                         alt="{{ $item->nama }}"
                                         style="width: 130px; height: 130px; object-fit: cover; border: 4px solid #198754;">
                                </div>
                                <div class="card-body pt-0">
                                    <h5 class="card-title fw-bold text-dark mb-1" style="font-size: 16px;">
                                        {{ $item->nama }}
                                    </h5>
                                    <p class="text-success small fw-semibold mb-2">{{ $item->kelas }}</p>
                                    
                                    <div class="p-2 rounded mb-2 text-wrap" style="font-size: 12px; background-color: #e8f5e9; color: #1b5e20; min-height: 55px; display: flex; align-items: center; justify-content: center;">
                                        <span><i class="bi bi-trophy-fill me-1"></i> {{ $item->prestasi }}</span>
                                    </div>
                                    
                                    <p class="card-text text-muted small mb-0">
                                        Tingkat: <span class="badge bg-success">{{ $item->tingkat }}</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                    @empty
                        {{-- TEMPLATE DUMMY (Akan otomatis hilang jika database kamu isi) --}}
                        <!-- Siswa Dummy 1 -->
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm text-center card-hover-effect" style="border-radius: 15px;">
                                <div class="p-4">
                                    <img src="image/pres.jpeg" class="card-img-top rounded-circle mx-auto" alt="Siswa 1" style="width: 130px; height: 130px; object-fit: cover; border: 4px solid #198754;">
                                </div>
                                <div class="card-body pt-0">
                                    <h5 class="card-title fw-bold text-dark mb-1" style="font-size: 16px;">Grup Gerak Jalan Putra</h5>
                                    <p class="text-success small fw-semibold mb-2">MA AL-IHSAN</p>
                                    <div class="p-2 rounded mb-2 text-wrap" style="font-size: 12px; background-color: #e8f5e9; color: #1b5e20; min-height: 55px; display: flex; align-items: center; justify-content: center;">
                                        <span><i class="bi bi-trophy-fill me-1"></i> Juara 1 Lomba Gerak Jalan Putra</span>
                                    </div>
                                    <p class="card-text text-muted small mb-0">Tingkat: <span class="badge bg-primary">Kabupaten</span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Siswa Dummy 2 -->
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm text-center card-hover-effect" style="border-radius: 15px;">
                                <div class="p-4">
                                    <img src="image/pres.jpeg" class="card-img-top rounded-circle mx-auto" alt="Siswa 1" style="width: 130px; height: 130px; object-fit: cover; border: 4px solid #198754;">
                                </div>
                                <div class="card-body pt-0">
                                    <h5 class="card-title fw-bold text-dark mb-1" style="font-size: 16px;">Grup Gerak Jalan Putri</h5>
                                    <p class="text-success small fw-semibold mb-2">MA AL-IHSAN</p>
                                    <div class="p-2 rounded mb-2 text-wrap" style="font-size: 12px; background-color: #e8f5e9; color: #1b5e20; min-height: 55px; display: flex; align-items: center; justify-content: center;">
                                        <span><i class="bi bi-trophy-fill me-1"></i> Juara 1 Lomba Gerak Jalan Putri</span>
                                    </div>
                                    <p class="card-text text-muted small mb-0">Tingkat: <span class="badge bg-primary">Kabupaten</span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Siswa Dummy 3 -->
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm text-center card-hover-effect" style="border-radius: 15px;">
                                <div class="p-4">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400" class="card-img-top rounded-circle mx-auto" alt="Siswa 3" style="width: 130px; height: 130px; object-fit: cover; border: 4px solid #198754;">
                                </div>
                                <div class="card-body pt-0">
                                    <h5 class="card-title fw-bold text-dark mb-1" style="font-size: 16px;">Budi Pratama</h5>
                                    <p class="text-success small fw-semibold mb-2">Kelas X-3</p>
                                    <div class="p-2 rounded mb-2 text-wrap" style="font-size: 12px; background-color: #e8f5e9; color: #1b5e20; min-height: 55px; display: flex; align-items: center; justify-content: center;">
                                        <span><i class="bi bi-trophy-fill me-1"></i> Medali Emas Kejuaraan Karate</span>
                                    </div>
                                    <p class="card-text text-muted small mb-0">Tingkat: <span class="badge bg-danger">Internasional</span></p>
                                </div>
                            </div>
                        </div>
                        <!-- Siswa Dummy 4 -->
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="card h-100 border-0 shadow-sm text-center card-hover-effect" style="border-radius: 15px;">
                                <div class="p-4">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400" class="card-img-top rounded-circle mx-auto" alt="Siswa 3" style="width: 130px; height: 130px; object-fit: cover; border: 4px solid #198754;">
                                </div>
                                <div class="card-body pt-0">
                                    <h5 class="card-title fw-bold text-dark mb-1" style="font-size: 16px;">Budi Pratama</h5>
                                    <p class="text-success small fw-semibold mb-2">Kelas X-3</p>
                                    <div class="p-2 rounded mb-2 text-wrap" style="font-size: 12px; background-color: #e8f5e9; color: #1b5e20; min-height: 55px; display: flex; align-items: center; justify-content: center;">
                                        <span><i class="bi bi-trophy-fill me-1"></i> Medali Emas Kejuaraan Karate</span>
                                    </div>
                                    <p class="card-text text-muted small mb-0">Tingkat: <span class="badge bg-danger">Internasional</span></p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- Galeri -->
        <section class="galeri">
            <div class="container">
                <hr>
                <h2 class="judul-news">Galeri Foto</h2>
                <div class="row" style="column-gap:10px; justify-content: center;">
                    <div class="col-lg-4 dd" style="width:30%;">
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-8.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-10.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-4.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-11.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                    </div>
                    <div class="col-lg-4 dd" style="width:30%;">
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-1.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-3.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-2.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                    </div>
                    <div class="col-lg-4 dd" style="width:30%;">
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-6.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-5.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-7.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>
                        <div class="row mb-4 photo-galeri">
                            <img src="/image/galeri-9.jpg" class="galeri-item" style="padding: 0; border-radius: 10px;"
                                alt="">
                        </div>

                    </div>
                </div>
                <hr>
            </div>
        </section>
    </main>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (!localStorage.getItem("popupSudahMuncul")) {
                var myModal = new bootstrap.Modal(document.getElementById('popupAwal'));
                myModal.show();
                localStorage.setItem("popupSudahMuncul", "yes");
            }
        });
    </script>
@endsection
