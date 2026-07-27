<table>
    <thead>
        <tr>
            <th style="background-color: #f2f2f2; font-weight: bold; border: 1px solid #000000; text-align: center; vertical-align: middle;">
                Nama Siswa
            </th>
            @foreach($daftarTugas as $tugas)
                <th style="background-color: #d9edf7; font-weight: bold; border: 1px solid #000000; text-align: center;">
                    {{ $tugas->judul }}
                </th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($daftarSiswa as $siswa)
            <tr>
                <td style="border: 1px solid #000000; font-weight: bold;">
                    {{ $siswa->nama }}
                </td>

                @foreach($daftarTugas as $tugas)
                    @php
                        // Cari data nilai berdasarkan kombinasi "siswaId-tugasId"
                        $key = $siswa->id . '-' . $tugas->id;
                        $nilaiSiswa = $rekapJawaban->get($key);

                        $skor = ($nilaiSiswa && $nilaiSiswa->status === 'selesai') ? $nilaiSiswa->nilai_total : '-';
                    @endphp
                    <td style="border: 1px solid #000000; text-align: center;">
                        {{ $skor }}
                    </td>
                @endforeach
            </tr>
        @endforeach
    </tbody>
</table>
