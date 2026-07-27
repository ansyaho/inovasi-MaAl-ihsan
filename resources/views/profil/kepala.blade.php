@extends('main.app')
@section('title')
    Profile Kepala Sekolah
@endsection
@section('konten')
    <main>
        <section class="poster-sam">
            <div class="sambutan-bg-poster"></div>
            <div class=" container sam-ket">
                <h2 class="judul">PROFIL KEPALA SEKOLAH MA AL-IHSAN</h2>
                @if (!empty($data))
                    <p class="des">{{ $data->nama }}</p>

            </div>
        </section>

        <section class="profilkepala mt-4">
            
            <div class="container">
                <div class="row" style="gap: 20px;">
                    <div class="col-lg-4">
                        <div class="card p-2" style="box-shadow: 6px 6px 5px rgba(0, 0, 0, 0.27);">
                            <img src="/storage/{{ $data->fotoutama }}" alt="">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h1 class="judul-kepala">{{ $data->nama }}</h1>
                        <hr class="garis-sambutan" style="width:100%">
                        <h5 class="judul-kepala">Kepala Sekolah Madrasah Aliyah Al-Ihsan</h5>
                        <h2 class="judul-kepala mt-4" style="color:#20ad96;">Jadikan MA Al-Ihsan Berorientasi Global</h2>
                        <p class="isi-sambutan">
                            {{ $data->keterangan1 }}
                        </p>
                    </div>
                </div>
                <div class="history mb-4">
                    <div class="qualification__data">
                        <div style="justify-self: end;">
                            <h2 class="judul-kepala" style="color:#20ad96;">{{ $data->judul1 }}</h2>
                            <img src="/storage/{{ $data->foto1 }}" class="img-fluid" alt="">
                        </div>

                        <div>
                            <span class="qualification__rounder"></span>
                            <span class="qualification__line"></span>
                        </div>

                        <div class="">
                            <p class="isi-sambutan">
                                {{ $data->keterangan2 }}
                            </p>
                        </div>
                    </div>
                    <!--==================== QUALIFICATION 2 ====================-->
                    <div class="qualification__data data2">
                        <div class="" style="justify-self: end;">
                            <p class="isi-sambutan">
                                {{ $data->keterangan2 }}
                            </p>
                        </div>
                        <div>
                            <span class="qualification__rounder"></span>
                            <!-- <span class="qualification__line"></span> -->
                        </div>
                        <div>
                            <h2 class="judul-kepala" style="color:#20ad96;">{{ $data->judul2 }}</h2>
                            <img src="/storage/{{ $data->foto2 }}" class="img-fluid" alt="">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
