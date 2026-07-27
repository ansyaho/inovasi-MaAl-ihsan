@extends('admin.main.layout')
@section('title', 'Input Pembayaran Siswa')
@section('kontenAdmin')
<main class="pc-container">
    <div class="container pc-content">
        <div class="card">
            <div class="card-header bg-light py-3">
                <h5 class="mb-1 fw-bold text-dark">Data Penagihan: {{ $pembayaran->nama_pembayaran }}</h5>
                <p class="mb-0 text-muted">Total Tarif: <strong>Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</strong></p>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    {{-- 🌟 PERBAIKAN: Menambahkan id="mytable" dan style width 100% --}}
                    <table id="mytable" class="table table-bordered align-middle" style="width:100%">
                        <thead class="table-dark">
                            <tr>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Sudah Dibayar</th>
                                <th>Sisa Kekurangan</th>
                                <th>Status</th>
                                <th width="30%" class="text-center">Aksi Konfirmasi Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tagihan_siswa as $t)
                            @php $sisa = $pembayaran->nominal - $t->nominal_dibayar; @endphp
                            <tr>
                                <td class="fw-bold">{{ $t->siswa->nama }}</td>
                                <td>{{ $t->siswa->kelas->nama_kelas ?? '-' }}</td>
                                <td class="text-success">Rp {{ number_format($t->nominal_dibayar, 0, ',', '.') }}</td>
                                <td class="text-danger fw-bold">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                                <td>
                                    @if($t->status == 'Lunas')
                                        <span class="badge bg-success">Lunas</span>
                                    @elseif($t->status == 'Dicicil')
                                        <span class="badge bg-warning text-dark">Dicicil</span>
                                    @else
                                        <span class="badge bg-danger">Belum Bayar</span>
                                    @endif
                                </td>
                                <td>
                                    @if($t->status != 'Lunas')
                                    <div class="d-flex align-items-center gap-2 justify-content-center">
                                        <form action="{{ url('admin/pembayaran/update-bayar/'.$t->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="aksi_lunas" value="1">
                                            <button type="submit" class="btn btn-sm btn-success d-flex align-items-center gap-1" onclick="return confirm('Set siswa ini sebagai Lunas?')">
                                                <i class="ti ti-checkbox"></i> Centang Lunas
                                            </button>
                                        </form>

                                        <button class="btn btn-sm btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#modalCicil{{ $t->id }}">
                                            <i class="ti ti-wallet"></i> Cicil
                                        </button>
                                    </div>
                                    @else
                                        <div class="text-center text-success fw-bold"><i class="ti ti-circle-check"></i> Selesai</div>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @foreach($tagihan_siswa as $t)
                    @if($t->status != 'Lunas')
                    @php 
                        // Hitung sisa kekurangan untuk validasi batas maksimal di front-end
                        $sisa_kurang = $pembayaran->nominal - $t->nominal_dibayar; 
                    @endphp
                    <div class="modal fade" id="modalCicil{{ $t->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-sm">
                            {{-- 🌟 PERBAIKAN: Berikan ID atau Class khusus pada form untuk intercept Javascript --}}
                            <form action="{{ url('admin/pembayaran/update-bayar/'.$t->id) }}" method="POST" class="modal-content form-cicilan" data-siswa="{{ $t->siswa->nama }}" data-max="{{ $sisa_kurang }}" onsubmit="disableButton(this)">
                                @csrf
                                <div class="modal-header">
                                    <h6 class="modal-title fw-bold">Input Cicilan: {{ $t->siswa->nama }}</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body text-start">
                                    <p class="small text-muted mb-2">Kekurangan: Rp {{ number_format($sisa_kurang, 0, ',', '.') }}</p>
                                    <label class="form-label fw-bold">Nominal Cicilan Baru (Rp)</label>
                                    
                                    {{-- 🌟 PERBAIKAN INPUT: Ditambahkan min="1" dan max="$sisa_kurang" untuk pembatasan otomatis --}}
                                    <input type="number" 
                                           name="jumlah_cicilan" 
                                           class="form-control input-nominal" 
                                           min="1" 
                                           max="{{ $sisa_kurang }}" 
                                           placeholder="Masukkan angka uang masuk" 
                                           required>
                                    <small class="text-danger error-msg" style="display:none; font-size: 11px;"></small>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-warning btn-sm text-dark fw-bold">Simpan Cicilan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endif
                @endforeach

            </div>
        </div>
    </div>
</main>

{{-- 🌟 ASSETS & INITIALIZATION DATATABLES 🌟 --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#mytable').DataTable({
            responsive: true,
            pageLength: 10,
            language: {
                search: "Cari Siswa:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Tidak ada data siswa yang cocok",
                info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                infoEmpty: "Tidak ada data tersedia",
                paginate: {
                    first: "Pertama",
                    last: "Terakhir",
                    next: "Selanjutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
    // Fungsi proteksi klik ganda saat kirim formulir
    function disableButton(form) {
        const button = form.querySelector('button[type="submit"]');
        if (button) {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
        }
    }
</script>
<script>
    $(document).ready(function() {
        // Menggunakan delegasi event agar tidak berat jika data tabel berjumlah ribuan
        $(document).on('submit', '.form-cicilan', function(e) {
            var form = $(this);
            var inputNominal = form.find('.input-nominal').val();
            var maxNominal = parseFloat(form.data('max'));
            var namaSiswa = form.data('siswa');

            // 1. Validasi jika input kosong atau tidak valid
            if (!inputNominal || isNaN(inputNominal) || parseFloat(inputNominal) <= 0) {
                e.preventDefault();
                alert("Peringatan: Nominal cicilan harus berupa angka positif dan lebih besar dari Rp 0!");
                
                // Mengaktifkan kembali tombol yang ter-disabled oleh fungsi disableButton
                var btn = form.find('button[type="submit"]');
                btn.prop('disabled', false);
                btn.html('Simpan Cicilan');
                
                form.find('.input-nominal').focus();
                return false;
            }

            // 2. Validasi jika input melebihi batas sisa kekurangan pembayaran siswa
            if (parseFloat(inputNominal) > maxNominal) {
                e.preventDefault();
                alert("Peringatan: Nominal cicilan untuk " + namaSiswa + " melebihi sisa kekurangan!\nMaksimal cicilan yang diperbolehkan adalah Rp " + maxNominal.toLocaleString('id-ID'));
                
                // Mengaktifkan kembali tombol yang ter-disabled oleh fungsi disableButton
                var btn = form.find('button[type="submit"]');
                btn.prop('disabled', false);
                btn.html('Simpan Cicilan');

                form.find('.input-nominal').focus();
                return false;
            }
        });
    });
</script>
@endsection