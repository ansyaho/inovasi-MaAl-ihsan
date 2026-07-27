<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekap Absensi Siswa</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        /* Style Kop Surat / Header */
        .kop-surat {
            border-bottom: 3px double #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .kop-surat h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
        }
        .kop-surat h3 {
            margin: 5px 0 0 0;
            font-size: 13px;
            text-transform: uppercase;
            font-weight: normal;
        }
        .kop-surat p {
            margin: 5px 0 0 0;
            font-size: 10px;
            font-style: italic;
        }

        /* Metadata Informasi Absensi */
        .info-table {
            width: 100%;
            margin-bottom: 15px;
        }
        .info-table td {
            padding: 3px 0;
            vertical-align: top;
        }

        /* Desain Kotak Ringkasan Statistik */
        .rekap-container {
            width: 100%;
            margin-bottom: 20px;
            border-spacing: 5px;
            border-collapse: separate;
        }
        .rekap-box {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
            background-color: #ffffff;
            border-radius: 4px;
        }
        .rekap-title {
            font-size: 9px;
            color: #666;
            text-transform: uppercase;
            font-weight: bold;
            display: block;
            margin-bottom: 3px;
        }
        .rekap-count {
            font-size: 14px;
            font-weight: bold;
            color: #000;
        }

        /* Style Tabel Absensi */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table-data th, .table-data td {
            border: 1px solid #666;
            padding: 6px 8px;
            text-align: left;
        }
        .table-data th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
        }
        .text-center {
            text-align: center;
        }

        /* Kolom Tanda Tangan */
        .ttd-section {
            margin-top: 40px;
            width: 100%;
        }
        .ttd-box {
            float: right;
            width: 200px;
            text-align: center;
        }
        .ttd-space {
            height: 60px;
        }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>Madrasah Aliyah Al-Ihsan</h2>
        <h3>Laporan Rekapitulasi Kehadiran Global Siswa</h3>
        <p>Jl. Raya Al-Ihsan No. 12, Lingkungan Pendidikan Islami</p>
    </div>

    @php
        // HITUNG TOTAL GLOBAL AKUMULASI STATISTIK
        $globalHadir = 0;
        $globalSakit = 0;
        $globalIzin  = 0;
        $globalAlfa  = 0;

        foreach($laporanAbsensi as $siswa) {
            $globalHadir += $siswa->detailsAbsensi->where('status', 'Hadir')->count();
            $globalSakit += $siswa->detailsAbsensi->where('status', 'Sakit')->count();
            $globalIzin  += $siswa->detailsAbsensi->where('status', 'Izin')->count();
            $globalAlfa  += $siswa->detailsAbsensi->where('status', 'Alfa')->count();
        }
    @endphp

    <table class="info-table">
        <tr>
            <td width="15%">Kelas Filter</td>
            <td width="2%">:</td>
            <td width="33%"><strong>{{ $kelas ? $kelas->nama_kelas : 'Semua Kelas' }}</strong></td>

            <td width="15%">Periode Jurnal</td>
            <td width="2%">:</td>
            <td width="33%">
                {{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d M Y') }}
                s.d
                {{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d M Y') }}
            </td>
        </tr>
        <tr>
            <td width="15%">Nama</td>
            <td width="2%">:</td>
            <td width="33%"><strong>{{ $nama }}</strong></td>
        </tr>
    </table>

    <table class="rekap-container">
        <tr>
            <td width="25%">
                <div class="rekap-box" style="background-color: #e8f5e9; border-color: #c8e6c9;">
                    <span class="rekap-title" style="color: #2e7d32;">Total Hadir</span>
                    <span class="rekap-count" style="color: #2e7d32;">{{ $globalHadir }}</span>
                </div>
            </td>
            <td width="25%">
                <div class="rekap-box" style="background-color: #e0f7fa; border-color: #b2ebf2;">
                    <span class="rekap-title" style="color: #00838f;">Total Sakit</span>
                    <span class="rekap-count" style="color: #00838f;">{{ $globalSakit }}</span>
                </div>
            </td>
            <td width="25%">
                <div class="rekap-box" style="background-color: #fff8e1; border-color: #ffe082;">
                    <span class="rekap-title" style="color: #ff8f00;">Total Izin</span>
                    <span class="rekap-count" style="color: #ff8f00;">{{ $globalIzin }}</span>
                </div>
            </td>
            <td width="25%">
                <div class="rekap-box" style="background-color: #ffebee; border-color: #ffcdd2;">
                    <span class="rekap-title" style="color: #c62828;">Total Alfa</span>
                    <span class="rekap-count" style="color: #c62828;">{{ $globalAlfa }}</span>
                </div>
            </td>
        </tr>
    </table>

    <table class="table-data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">NISN</th>
                <th>Nama Lengkap Siswa</th>
                <th width="15%">Kelas</th>
                <th width="10%" class="text-center">Hadir</th>
                <th width="10%" class="text-center">Sakit</th>
                <th width="10%" class="text-center">Izin</th>
                <th width="10%" class="text-center">Alfa</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporanAbsensi as $index => $siswa)
                @php
                    $hadir = $siswa->detailsAbsensi->where('status', 'Hadir')->count();
                    $sakit = $siswa->detailsAbsensi->where('status', 'Sakit')->count();
                    $izin  = $siswa->detailsAbsensi->where('status', 'Izin')->count();
                    $alfa  = $siswa->detailsAbsensi->where('status', 'Alfa')->count();
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $siswa->nisn ?? '-' }}</td>
                    <td><strong>{{ $siswa->nama }}</strong></td>
                    <td>{{ data_get($siswa, 'kelas.nama_kelas', '-') }}</td>
                    <td class="text-center" style="color: #2e7d32; font-weight: bold;">{{ $hadir }}</td>
                    <td class="text-center" style="color: #00838f; font-weight: bold;">{{ $sakit }}</td>
                    <td class="text-center" style="color: #ff8f00; font-weight: bold;">{{ $izin }}</td>
                    <td class="text-center" style="color: #c62828; font-weight: bold;">{{ $alfa }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data siswa untuk laporan ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="ttd-section">
        <div class="ttd-box">
            <p>Jombang, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p>Administrator,</p>
            <div class="ttd-space"></div>
            <p><strong><u>Tim Administrasi</u></strong></p>
        </div>
    </div>

</body>
</html>
