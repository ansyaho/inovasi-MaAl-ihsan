@extends('admin.main.layout')
@section('title') Home @endsection

@section('kontenAdmin')
<div class="pc-container">
    <div class="pc-content">

        <div class="row">
            <div class="col-xl-4 col-md-6">
                <div class="card dashnum-card text-white overflow-hidden shadow-sm mb-4" style="background-color: #51BE8C;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h3 class="text-white mb-0">Total Siswa</h3>
                            <i class="ti ti-users text-white opacity-50" style="font-size: 2rem;"></i>
                        </div>

                        <span id="displayTotalSiswa" class="text-white d-block f-34 f-w-500 my-2">
                            {{ \App\Models\Siswa::where('role', 'siswa')->count() }} Siswa
                        </span>

                        <div class="mt-3 pt-2 border-top border-white border-opacity-25">
                            <small class="opacity-75">Filter per tingkat:</small>
                            <div class="d-flex gap-3 mt-1 small">
                                <span style="cursor: pointer; text-decoration: underline;" onclick="updateSiswaCount('all')" class="text-white fw-bold">Semua</span>
                                <span style="cursor: pointer; text-decoration: underline;" onclick="updateSiswaCount('X')" class="text-white">Kelas X</span>
                                <span style="cursor: pointer; text-decoration: underline;" onclick="updateSiswaCount('XI')" class="text-white">Kelas XI</span>
                                <span style="cursor: pointer; text-decoration: underline;" onclick="updateSiswaCount('XII')" class="text-white">Kelas XII</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6">
                <div class="card text-white dashnum-card overflow-hidden shadow-sm mb-4" style="background-color: #51BE8C;">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h3 class="text-white mb-4">Aset Akademik</h3>
                            <i class="ti ti-building text-white opacity-50" style="font-size: 2rem;"></i>
                        </div>

                        <div class="row text-center mt-2">
                            <div class="col-4 border-end border-secondary">
                                <h4 class="text-white mb-0">{{ $totalGuru }}</h4>
                                <small class="text-white opacity-75 text-xs">Guru Aktif</small>
                            </div>
                            <div class="col-4 border-end border-secondary">
                                <h4 class="text-white mb-0">{{ $totalKelas }}</h4>
                                <small class="text-white opacity-75 text-xs">Rombel</small>
                            </div>
                            <div class="col-4">
                                <h4 class="text-white mb-0">{{ $totalMapel }}</h4>
                                <small class="text-white opacity-75 text-xs">Mapel</small>
                            </div>
                        </div>


                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-12">
                <div class="card text-white dashnum-card overflow-hidden shadow-sm mb-4" style="background-color: #51BE8C;">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="avtar avtar-lg bg-white bg-opacity-25"><i class="text-white ti ti-id"></i></div>
                            <div class="ms-3">
                                <h3 class="text-white mb-0 f-w-500">{{ $totalPendaftarAplikasi }} Pendaftar</h3>
                                <p class="mb-0 opacity-75 text-sm">Siswa Baru Terverifikasi</p>
                            </div>
                        </div>
                        <div class="mt-3 pt-2 border-top border-white border-opacity-10 d-flex justify-content-between align-items-center">
                            <small class="opacity-75">Total Kuota Pendaftaran:</small>
                            <span class="badge bg-light text-dark fw-bold">{{ $totalPendaftar }} Form</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-12 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100 bg-light">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fw-bold text-dark mb-0">🗓️ Jadwal Hari Ini ({{ $hariIni }})</h5>
                                <a href="{{ url('/admin/jadwal') }}" class="btn text-white btn-sm fw-bold px-2 py-1" style="font-size: 0.75rem; background-color: #51BE8C !important;">
                                    Kelola Semua
                                </a>
                            </div>
                            <p class="text-muted small mb-3">Memantau kegiatan belajar mengajar yang berlangsung pada hari ini.</p>

                            <div class="table-responsive" style="max-height: 200px; overflow-y: auto;">
                                <table class="table table-sm table-hover table-borderless align-middle mb-0">
                                    <thead class="table-light sticky-top" style="font-size: 0.8rem;">
                                        <tr>
                                            <th>Jam</th>
                                            <th>Kelas</th>
                                            <th>Mapel / Guru</th>
                                        </tr>
                                    </thead>
                                    <tbody style="font-size: 0.85rem;">
                                        @forelse($jadwalHariIni as $jadwal)
                                        <tr class="border-bottom border-light">
                                            <td class="fw-bold text-primary">Ke-{{ $jadwal->jam_ke }}</td>
                                            <td><span class="badge bg-secondary text-white">{{ $jadwal->kelas->nama_kelas ?? 'N/A' }}</span></td>
                                            <td>
                                                <div class="fw-semibold text-dark">{{ $jadwal->mapel->nama_mapel ?? 'N/A' }}</div>
                                                <small class="text-muted">{{ $jadwal->guru->nama ?? 'N/A' }}</small>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4 small">
                                                @if($statusJadwal == 'Belum Dibuat')
                                                    ⚠️ Jadwal induk belum di-generate.
                                                @else
                                                    🏖️ Tidak ada jadwal pelajaran untuk hari ini.
                                                @endif
                                            </td>
                                        </tr>

                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="mt-3 pt-2 border-top border-light d-flex justify-content-between align-items-center small">
                            <span class="text-muted">Status Sistem:</span>
                            @if($statusJadwal == 'Sudah Dibuat')
                                <span class="text-success fw-bold">✅ Jadwal Aktif</span>
                            @else
                                <span class="text-danger fw-bold">⚠️ Data Kosong</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8 col-md-12 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="fw-bold text-dark mb-0">Pendaftaran Siswa Baru MA Al-IHSAN</h4>
                                <small class="text-muted">Grafik persebaran data pendaftar per gelombang masuk</small>
                            </div>
                            @if(isset($tahunAktif))
                                <span class="badge bg-light-primary text-primary fw-bold">
                                    TA {{ $tahunAktif->tahun_pelajaran }} ({{ ucfirst($tahunAktif->semester) }})
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <div style="position: relative; height: 260px; width: 100%;">
                            <canvas id="chartGelombang"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-12 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                        <h4 class="fw-bold text-dark mb-0">Asal Sekolah</h4>
                        <small class="text-muted">Top sekolah penyumbang pendaftar</small>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <ul class="list-group list-group-flush">
                            @forelse($dataAsalSekolah as $item)
                            <li class="list-group-item px-0 py-2 border-bottom border-light">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h6 class="mb-0 text-dark fw-semibold">{{ $item->asal_sekolah }}</h6>
                                    </div>
                                    <div class="col-auto">
                                        <span class="badge bg-light-secondary text-dark fw-bold">{{ $item->total }} Siswa</span>
                                    </div>
                                </div>
                            </li>
                            @empty
                            <li class="list-group-item text-center text-muted small py-4">Belum ada data terekam</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 🟢 Didaftarkan secara global ke `window` agar selalu bisa dibaca oleh onclick=""
    window.updateSiswaCount = function(level) {
        const display = document.getElementById('displayTotalSiswa');
        if (display) {
            display.innerHTML = '<small class="fs-6">Loading...</small>';
        }

        fetch(`{{ route('admin.get_siswa_count') }}?level=${level}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (display) {
                    display.innerHTML = `${data.total} Siswa`;
                }
            })
            .catch(error => {
                console.error('Error saat mengambil data siswa:', error);
                if (display) {
                    display.innerHTML = '<small class="fs-6 text-warning">Gagal memuat</small>';
                }
            });
    };

    // Render Chart setelah DOM siap
    document.addEventListener('DOMContentLoaded', function () {
        const canvasGelombang = document.getElementById('chartGelombang');
        if (canvasGelombang) {
            const ctx = canvasGelombang.getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($dataGelombang->pluck('gelombang')) !!},
                    datasets: [{
                        label: 'Jumlah Pendaftar',
                        data: {!! json_encode($dataGelombang->pluck('total')) !!},
                        backgroundColor: '#4680ff',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { display: false }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>

@endsection
