@extends('main.app')
@section('title')
    Sarana Prasarana
@endsection
@section('konten')
    <main>
        <section class="poster-sam">
            <div class="sambutan-bg-poster"></div>
            <div class="sam-ket">
                <h2 class="judul">Sarana Prasarana</h2>
                <p class="des">Madrasah Aliah AL-IHSAN</p>
            </div>
        </section>

        <section class="sambutan-isi mt-4">
            <div class="container">
                <div class="row">
                    
                    <div class="col-lg-8">
                        @if($sarana->count() > 0)
                            <div class="row" style="column-gap:10px; justify-content: center;">
                                
                                <div class="col-lg-4 dd" style="width:32%;">
                                    @foreach($sarana as $key => $item)
                                        @if($key % 3 == 0)
                                            <div class="row mb-4 photo-galeri position-relative" style="margin-left:0; margin-right:0;">
                                                <img src="{{ asset('storage/' . $item->foto) }}" class="galeri-item img-fluid" style="padding: 0; border-radius: 10px; width: 100%; height: auto; object-fit: cover;" alt="{{ $item->nama }}">
                                                <div class="p-2 text-center bg-white border border-top-0 rounded-bottom shadow-sm mt-1">
                                                    <span class="fw-bold text-dark small">{{ $item->nama }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <div class="col-lg-4 dd" style="width:32%;">
                                    @foreach($sarana as $key => $item)
                                        @if($key % 3 == 1)
                                            <div class="row mb-4 photo-galeri position-relative" style="margin-left:0; margin-right:0;">
                                                <img src="{{ asset('storage/' . $item->foto) }}" class="galeri-item img-fluid" style="padding: 0; border-radius: 10px; width: 100%; height: auto; object-fit: cover;" alt="{{ $item->nama }}">
                                                <div class="p-2 text-center bg-white border border-top-0 rounded-bottom shadow-sm mt-1">
                                                    <span class="fw-bold text-dark small">{{ $item->nama }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <div class="col-lg-4 dd" style="width:32%;">
                                    @foreach($sarana as $key => $item)
                                        @if($key % 3 == 2)
                                            <div class="row mb-4 photo-galeri position-relative" style="margin-left:0; margin-right:0;">
                                                <img src="{{ asset('storage/' . $item->foto) }}" class="galeri-item img-fluid" style="padding: 0; border-radius: 10px; width: 100%; height: auto; object-fit: cover;" alt="{{ $item->nama }}">
                                                <div class="p-2 text-center bg-white border border-top-0 rounded-bottom shadow-sm mt-1">
                                                    <span class="fw-bold text-dark small">{{ $item->nama }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                            </div>
                        @else
                            <div class="text-center py-5">
                                <p class="text-muted">Data sarana dan prasarana belum tersedia.</p>
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-4 ne">
                        <div class="induk">
                            <div class="flex">
                                <div class="garis-lurus"></div>
                            </div>
                            <div class="flex-2">
                                <div class="agenda">
                                    <h2 class="agenda-news">News</h2>
                                    <hr class="garis-news">
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        
                                        @forelse($beritas as $item)
                                            <div class="card mb-3" style="max-width: 100%; max-height: max-content; border: none;">
                                                <a href="{{ route('berita.show', $item->id) }}" class="text-decoration-none row g-0">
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
                                                                {{ Str::limit($item->judul, 60) }}
                                                            </h5>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                            
                                            @if(!$loop->last) 
                                                <hr class="my-2" style="opacity: 0.15;"> 
                                            @endif
                                        @empty
                                            <p class="text-muted text-center small py-3">Belum ada berita terbaru.</p>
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