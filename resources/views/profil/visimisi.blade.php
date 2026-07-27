@extends('main.app')
@section('title')
    Visi & Misi
@endsection
@section('konten')
    <main>
        <section class="poster-sam">
            <div class="sambutan-bg-poster"></div>
            <div class="sam-ket">
                <h2 class="judul">VISI & MISI</h2>
                <p class="des">Madrasah Aliyah Al-Ihsan</p>
            </div>
        </section>

        <section class="visimisi mt-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="visi">
                            <h2 class="judul-news">
                                Visi
                            </h2>
                            <p class="motivation-action">
                                @if (!empty($data->visi))
                                    {{ $data->visi }}
                                @else
                                    <p style="color: red;">"Data Belum Tersedia"</p>
                                @endif
                            </p>
                        </div>
                        <div class="misi mb-4">
                            <h2 class="judul-news text-white">
                                Misi
                            </h2>
                            <p class="motivation-action text-white">
                                @if (!empty($data->misi))
                                    {!! $data->misi !!}
                                @else
                                    <p style="color: red;">"Data Belum Tersedia"</p>
                                @endif
                            </p>

                        </div>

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
                                        
                                        {{-- Looping Berita dari Database --}}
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
                                            
                                            {{-- Berikan garis pembatas kecuali pada berita terakhir --}}
                                            @if(!$loop->last) 
                                                <hr class="my-2" style="opacity: 0.15;"> 
                                            @endif

                                        @empty
                                            {{-- Tampilan jika database berita kosong --}}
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
