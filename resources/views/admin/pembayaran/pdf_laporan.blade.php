<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keuangan Siswa</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            color: #212529;
        }

        /* CONTAINER KOP SURAT */
        .header-container {
            width: 100%;
            margin-bottom: 10px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .logo-cell {
            width: 12%;
            vertical-align: middle;
            text-align: center;
        }
        .logo-img {
            width: 85px;
            height: auto;
        }
        .text-cell {
            width: 88%;
            text-align: center;
            vertical-align: top;
        }
        .yayasan-name {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .school-name {
            font-size: 22px;
            font-weight: 900;
            margin: 3px 0;
            text-transform: uppercase;
        }
        .meta-info {
            font-size: 11px;
            font-weight: bold;
            margin-top: 3px;
        }
        .meta-info span {
            margin: 0 8px;
        }
        .address-box {
            border: 1px solid black;
            padding: 4px;
            text-align: center;
            font-size: 10.5px;
            font-weight: bold;
            margin-top: 6px;
            width: 100%;
            box-sizing: border-box;
        }

        hr {
            border: 0;
            border-top: 2px solid #000;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        /* METRIK SUMMARY KEUANGAN RINGKAS */
        .summary-box-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .summary-box-table td {
            padding: 6px 10px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        .bg-blue { background-color: #e8f0fe; fw-bold }
        .bg-green { background-color: #e6f4ea; }
        .bg-red { background-color: #fce8e6; }

        /* STYLING TABEL UTAMA LAPORAN */
        .table-pdf {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
            table-layout: fixed;
        }
        .table-pdf th, .table-pdf td {
            border: 1px solid #000000;
            padding: 5px 4px;
            word-wrap: break-word;
            vertical-align: middle;
        }
        .table-pdf th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }

        .badge-status {
            font-weight: bold;
            text-transform: uppercase;
            font-size: 9px;
        }
    </style>
</head>
<body>

    <div class="header-container">
        <table class="header-table">
            <tr>
                <td class="logo-cell">
                    <img src="{{ public_path('image/icon.png') }}" class="logo-img" alt="Logo">
                </td>
                <td class="text-cell">
                    <div class="yayasan-name">YAYASAN PENDIDIKAN DAN SOSIAL AL-IHSAN</div>
                    <div class="school-name">MADRASAH ALIYAH</div>
                    <div class="school-name">"AL-IHSAN"</div>
                    <div class="meta-info">
                        <span>TERAKREDITASI : B</span>
                        <span>NSM : 131235170059</span>
                    </div>
                    <div class="meta-info">
                        <span>Email : maalihsankalijaring@gmail.com</span>
                        <span>Website : maalihsanjbg.sch.id</span>
                    </div>
                </td>
            </tr>
        </table>
        <div class="address-box">
            Alamat: Jln. Anggrek No 22 Kalijaring Kalikejambon Tembelang Jombang 61452 Telp/Fax : (0321) 863825
        </div>
    </div>

    <hr>

    <h4 style="text-align: center; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.5px;">LAPORAN REKAPITULASI TAGIHAN KEUANGAN SISWA</h4>

    <table class="summary-box-table">
        <tr>
            <td class="bg-blue" style="width: 33.33%;"><strong>Total Nilai Tagihan:</strong> Rp {{ number_format($total_tagihan, 0, ',', '.') }}</td>
            <td class="bg-green" style="width: 33.33%;"><strong>Total Dana Masuk:</strong> Rp {{ number_format($total_terbayar, 0, ',', '.') }}</td>
            <td class="bg-red" style="width: 33.33%;"><strong>Sisa Tunggakan (Piutang):</strong> Rp {{ number_format($total_piutang, 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="table-pdf">
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 20%;">Nama Siswa / Kelas</th>
                <th style="width: 20%;">Jenis Tagihan</th>
                <th style="width: 14%;">Total Tagihan</th>
                <th style="width: 14%;">Telah Dibayar</th>
                <th style="width: 14%;">Sisa Kekurangan</th>
                <th style="width: 14%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan_data as $index => $data)
                @php
                    $tagihan_master = $data->pembayaran->nominal ?? 0;
                    $kekurangan = $tagihan_master - $data->nominal_dibayar;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        <span class="fw-bold">{{ $data->siswa->nama ?? '-' }}</span><br>
                        <span style="font-size: 8.5px; color: #555;">Kelas: {{ $data->siswa->kelas->nama_kelas ?? '-' }}</span>
                    </td>
                    <td>
                        <span>{{ $data->pembayaran->nama_pembayaran ?? '-' }}</span><br>
                        <span style="font-size: 8.5px; color: #555;">Jatuh Tempo: {{ isset($data->pembayaran->tanggal_selesai) ? \Carbon\Carbon::parse($data->pembayaran->tanggal_selesai)->translatedFormat('d M Y') : '-' }}</span>
                    </td>
                    <td class="text-end">Rp {{ number_format($tagihan_master, 0, ',', '.') }}</td>
                    <td class="text-end" style="color: #155724;">Rp {{ number_format($data->nominal_dibayar, 0, ',', '.') }}</td>
                    <td class="text-end fw-bold {{ $kekurangan > 0 ? 'text-danger' : '' }}" style="{{ $kekurangan > 0 ? 'color: #721c24;' : '' }}">
                        Rp {{ number_format($kekurangan, 0, ',', '.') }}
                    </td>
                    <td class="text-center badge-status" style="
                        @if($data->status == 'Lunas') color: #155724;
                        @elseif($data->status == 'Dicicil') color: #856404;
                        @else color: #721c24; @endif">
                        {{ $data->status }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center" style="padding: 20px; color: #666;">Tidak ada data laporan keuangan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
