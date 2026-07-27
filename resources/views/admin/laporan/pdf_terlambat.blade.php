<!DOCTYPE html>
<html>
<head>
    <title>Laporan Keterlambatan Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        .text-center { text-align: center; }
        .header { margin-bottom: 20px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #333; }
        th { background-color: #f2f2f2; padding: 8px; font-weight: bold; }
        td { padding: 6px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN KETERLAMBATAN SISWA</h2>
        <p>Periode Laporan: {{ date('d-m-Y', strtotime($tanggalMulai)) }} s/d {{ date('d-m-Y', strtotime($tanggalSelesai)) }}</p>
        <p>Acuan Jam Masuk Sekolah: 07:00 WIB</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th>Jam Catat</th>
                <th>Tanggal</th>
                <th>Hari</th>
                <th>Petugas</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Lama Keterlambatan</th>
                <th width="6%">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @foreach($laporanTerlambat as $key => $row)
                <tr>
                    <td class="text-center">{{ $key + 1 }}</td>
                    <td class="text-center">{{ $row->created_at->format('H:i') }} WIB</td>
                    <td class="text-center">{{ date('d-m-Y', strtotime($row->tanggal)) }}</td>
                    <td class="text-center">{{ $row->nama_hari }}</td>
                    <td>{{ data_get($row, 'guru.nama', 'N/A') }}</td>
                    <td><strong>{{ data_get($row, 'siswa.nama') }}</strong></td>
                    <td class="text-center">{{ data_get($row, 'siswa.kelas.nama_kelas', 'Tanpa Kelas') }}</td>
                    <td class="text-center">{{ $row->lama_keterlambatan }}</td>
                    <td class="text-center" style="font-weight: bold;">{{ $row->nilai_keterlambatan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
