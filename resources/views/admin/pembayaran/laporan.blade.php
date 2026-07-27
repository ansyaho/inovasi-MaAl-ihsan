@extends('admin.main.layout')
@section('title', 'Kelola Jenis Pembayaran')
@section('kontenAdmin')

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<main class="pc-container">
    <div class="container pc-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 fw-bold text-dark">Laporan Tagihan & Keuangan Siswa</h4>
                <p class="text-muted small mb-0">Pantau rekapitulasi pembayaran dan sisa tunggakan siswa secara real-time.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.laporan.excel', request()->all()) }}" class="btn btn-success shadow-sm">
                    <i class="ti ti-file-type-pdf me-1"></i> Download Exel
                </a>

                <a href="{{ route('admin.laporan.pdf', request()->all()) }}" class="btn btn-danger shadow-sm">
                    <i class="ti ti-file-type-pdf me-1"></i> Download PDF
                </a>
            </div>
        </div>

        <div id="area-laporan">

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-1 opacity-75 fw-medium">Total Nilai Tagihan</p>
                                    <h3 class="mb-0 fw-bold">Rp {{ number_format($total_tagihan, 0, ',', '.') }}</h3>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-1 opacity-75 fw-medium">Total Dana Masuk</p>
                                    <h3 class="mb-0 fw-bold">Rp {{ number_format($total_terbayar, 0, ',', '.') }}</h3>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="mb-1 opacity-75 fw-medium">Sisa Piutang / Tunggakan</p>
                                    <h3 class="mb-0 fw-bold">Rp {{ number_format($total_piutang, 0, ',', '.') }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4 mb-4" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Filter Jenis Pembayaran</label>
                        <select name="pembayaran_id" class="form-select">
                            <option value="">-- Semua Pembayaran --</option>
                            @foreach($daftar_pembayaran as $p)
                                <option value="{{ $p->id }}" {{ request('pembayaran_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_pembayaran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Filter Kelas</label>
                        <select name="kelas_id" class="form-select">
                            <option value="">-- Semua Kelas --</option>
                            @foreach($daftar_kelas as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-secondary">Filter Status</label>
                        <select name="status" class="form-select">
                            <option value="">-- Semua Status --</option>
                            <option value="Belum Lunas" {{ request('status') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                            <option value="Dicicil" {{ request('status') == 'Dicicil' ? 'selected' : '' }}>Dicicil</option>
                            <option value="Lunas" {{ request('status') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-dark w-100"><i class="ti ti-search me-1"></i> Cari</button>
                        <a href="{{ route('admin.laporan.index') }}" class="btn btn-light w-100 text-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

            <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="tabel-laporan-data" class="table table-hover align-middle mb-0">
                            <thead class="bg-light text-secondary fw-bold" style="font-size: 13px;">
                                <tr>
                                    <th class="ps-4 py-3" style="width: 50px;">No</th>
                                    <th class="py-3">Siswa / Kelas</th>
                                    <th class="py-3">Jenis Tagihan</th>
                                    <th class="py-3 text-end">Total Tagihan</th>
                                    <th class="py-3 text-end">Telah Dibayar</th>
                                    <th class="py-3 text-end">Sisa Tunggakan</th>
                                    <th class="text-center py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 13.5px;">
                                @forelse($laporan_data as $index => $data)
                                    @php
                                        $tagihan_master = $data->pembayaran->nominal ?? 0;
                                        $kekurangan = $tagihan_master - $data->nominal_dibayar;
                                    @endphp
                                    <tr>
                                        <td class="ps-4 text-secondary">{{ $index + 1 }}</td>
                                        <td>
                                            <span class="fw-bold text-dark d-block mb-0">{{ $data->siswa->nama ?? '-' }}</span>
                                            <small class="text-muted text-uppercase mb-none-pdf" style="font-size: 11px;">Kelas: {{ $data->siswa->kelas->nama_kelas ?? '-' }}</small>
                                        </td>
                                        <td>
                                            <span class="fw-medium text-dark">{{ $data->pembayaran->nama_pembayaran ?? '-' }}</span>
                                            <small class="text-muted d-block mb-none-pdf" style="font-size: 11px;">Jatuh tempo: {{ isset($data->pembayaran->tanggal_selesai) ? \Carbon\Carbon::parse($data->pembayaran->tanggal_selesai)->translatedFormat('d M Y') : '-' }}</small>
                                        </td>
                                        <td class="text-end fw-medium text-dark">Rp {{ number_format($tagihan_master, 0, ',', '.') }}</td>
                                        <td class="text-end fw-medium text-success">Rp {{ number_format($data->nominal_dibayar, 0, ',', '.') }}</td>
                                        <td class="text-end fw-bold {{ $kekurangan > 0 ? 'text-danger' : 'text-secondary' }}">
                                            Rp {{ number_format($kekurangan, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill px-3 py-1
                                                @if($data->status == 'Lunas') bg-light-success text-success
                                                @elseif($data->status == 'Dicicil') bg-light-warning text-warning
                                                @else bg-light-danger text-danger @endif fw-bold" style="font-size: 11px;">
                                                {{ $data->status }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="ti ti-file-analytics d-block fs-1 mb-2"></i>
                                            Tidak ada data laporan keuangan yang cocok dengan kriteria filter.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>
</main>


<style>
    .bg-light-success { background-color: #e8f7ec !important; }
    .bg-light-warning { background-color: #fff8e6 !important; }
    .bg-light-danger { background-color: #fce8e6 !important; }
</style>
@endsection
