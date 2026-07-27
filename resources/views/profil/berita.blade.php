@extends('main.app')

@section('title')
    {{ $berita->judul }}
@endsection

@section('konten')
    <main>
        <section class="poster-sam">
            <div class="sambutan-bg-poster"></div>
            <div class="sam-ket">
                <h2 class="judul" style="font-size: 28px;">Detail Berita</h2>
                <p class="des">Madrasah Aliah AL-IHSAN</p>
            </div>
        </section>

        <section class="sambutan-isi mt-4">
            <div class="container">
                <div class="row">
                    
                    <div class="col-lg-8 mb-4">
                        <div class="card p-4 shadow-sm" style="border: none; border-radius: 12px;">
                            
                            <h1 class="text-dark fw-bold mb-2" style="font-size: 26px; line-height: 1.4;">
                                {{ $berita->judul }}
                            </h1>

                            <p class="text-muted small mb-4">
                                <i class="bi bi-calendar3 me-2"></i>Diposting pada: 
                                {{ \Carbon\Carbon::parse($berita->tanggal_upload)->translatedFormat('d F Y') }}
                                <span class="mx-2">|</span>
                                <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($berita->tanggal_upload)->diffForHumans() }}
                            </p>

                            @if($berita->foto)
                                <div class="mb-4 text-center">
                                    <img src="{{ asset('storage/' . $berita->foto) }}" 
                                         class="img-fluid rounded" 
                                         style="width: 100%; max-height: 450px; object-fit: cover;" 
                                         alt="{{ $berita->judul }}">
                                </div>
                            @endif

                            <div class="text-dark" style="line-height: 1.8; font-size: 16px; text-align: justify;">
                                {!! nl2br(e($berita->isi)) !!} 
                                {{-- Catatan: Ganti $berita->isi sesuai nama kolom text berita di database Anda (misal: isi, deskripsi, atau konten) --}}
                            </div>

                            <div class="mt-5">
                                <a href="javascript:history.back()" class="btn btn-secondary btn-sm">
                                    <i class="bi bi-arrow-left me-1"></i> Kembali
                                </a>
                            </div>

                        </div>
                    </div>

                    <div class="col-lg-4 ne">
                        <div class="induk">
                            <div class="flex">
                                <div class="garis-lurus"></div>
                            </div>
                            <div class="flex-2">
                                <div class="agenda">
                                    <h2 class="agenda-news">Berita Terbaru</h2>
                                    <hr class="garis-news">
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        
                                        @forelse($beritas as $item)
                                            <div class="card mb-3" style="max-width: 100%; max-height: max-content; border: none;">
                                                <a href="/berita/{{ $item->id }}" class="text-decoration-none row g-0">
                                                    <div class="col-md-3 d-flex align-items-center">
                                                        <img src="{{ asset('storage/' . $item->foto) }}" 
                                                             style="width: 100%; height: 65px; object-fit: cover;"
                                                             class="img-fluid rounded" alt="{{ $item->judul }}">
                                                    </div>
                                                    
                                                    <div class="col-md-9">
                                                        <div class="card-body py-1 px-3">
                                                            <p style="margin: 0;" class="card-text">
                                                                <small class="text-muted small">
                                                                    <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($item->tanggal_upload)->diffForHumans() }}
                                                                </small>
                                                            </p>
                                                            <h5 class="card-title text-dark mt-1" style="font-size: 14px; line-height: 1.3; font-weight: 600;">
                                                                {{ Str::limit($item->judul, 50) }}
                                                            </h5>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            
                                            @if(!$loop->last) 
                                                <hr class="my-2" style="opacity: 0.15;"> 
                                            @endif
                                        @empty
                                            <p class="text-muted text-center small py-3">Belum ada berita lainnya.</p>
                                        @endforelse

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>
@endsection