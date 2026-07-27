<!DOCTYPE html>
<html>

<head>
    <title>Daftar Pendaftar</title>
    <style>
        /* Mengatur font agar mirip */
        body {
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* Container utama kop surat */
        .header-container {
            width: 100%;
            margin-bottom: 20px;
        }

        /* Tabel untuk membagi Logo dan Teks */
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Kolom Logo */
        .logo-cell {
            width: 15%;
            vertical-align: middle;
            text-align: center;
        }

        .logo-img {
            width: 85px; /* Sedikit disesuaikan agar proporsional */
            height: auto;
        }

        /* Kolom Teks */
        .text-cell {
            width: 85%;
            text-align: center;
            vertical-align: top;
            padding-left: 10px;
        }

        /* Styling Teks Judul */
        .yayasan-name {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }

        .school-name {
            font-size: 22px;
            font-weight: 900;
            margin: 5px 0;
            text-transform: uppercase;
        }

        .meta-info {
            font-size: 11px;
            font-weight: bold;
            margin-top: 3px;
        }

        .meta-info span {
            margin: 0 10px;
        }

        /* Bagian Alamat (Kotak di bawah) */
        .address-box {
            border: 1.5px solid black;
            padding: 6px;
            text-align: center;
            font-size: 10.5px;
            font-weight: bold;
            margin-top: 8px;
            width: 100%;
            box-sizing: border-box;
        }

        hr {
            border: none;
            border-top: 2px solid #000;
            margin-top: 15px;
            margin-bottom: 20px;
        }

        /* ======================================================= */
        /* STYLING TABEL DATA (STRIPED & FIXED WIDTH FIT TO PAGE)  */
        /* ======================================================= */
        
        .content {
            width: 100%;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed; /* 🌟 Kunci agar lebar kolom patuh pada % yang ditentukan */
            font-size: 11px;    /* Ukuran font standar berkas laporan PDF resmi */
        }

        .data-table th {
            background-color: #3f3a64; /* Menyamakan tema warna dashboard admin Anda */
            color: #ffffff;
            font-weight: bold;
            text-align: center;
            padding: 8px 5px;
            border: 1px solid #cbd5e1;
        }

        .data-table td {
            padding: 7px 5px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
            word-wrap: break-word; /* 🌟 Memaksa kalimat panjang otomatis ganti baris baru */
        }

        /* 🌟 Warna Abu-abu Selang-Seling (Zebra Striping) */
        .data-table tr:nth-child(even) {
            background-color: #f8fafc; 
        }

        /* Mengatur Alinyeman Kolom Tertentu */
        .text-center {
            text-align: center;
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

    <div class="content">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 22%;">Nama</th>
                    <th style="width: 20%;">Asal Sekolah</th>
                    <th style="width: 15%;">No. Tlp</th>
                    <th style="width: 23%;">Alamat</th>
                    <th style="width: 15%;">Tgl Daftar</th>
                    <th style="width: 15%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($siswa as $item => $s)
                    <tr>
                        <td class="text-center">{{ $item + 1 }}</td>
                        <td style="font-weight: bold;">{{ $s->nama }}</td>
                        <td>{{ $s->asal_sekolah }}</td>
                        <td class="text-center">{{ $s->no_telepon }}</td>
                        <td>{{ $s->alamat }}</td>
                        <td class="text-center">
                            {{ \Carbon\Carbon::parse($s->created_at)->format('d-m-Y') }}
                        </td>
                        <td class="text-center">
                            @if($s->role == 'ppdb')
                                Belum Tes
                            @else
                                Lulus Tes
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>

</html>