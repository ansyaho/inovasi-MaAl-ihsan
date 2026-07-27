@extends('admin.main.layout')

@section('title')
    Manajemen Jadwal Pelajaran
@endsection

@section('kontenAdmin')

    @php
        // 1. DAFTAR PALET WARNA PASTEL JADWAL
        $paletWarna = [
            ['bg' => '#e3f2fd', 'text' => '#0d47a1'], // Biru Muda
            ['bg' => '#e8f5e9', 'text' => '#1b5e20'], // Hijau Muda
            ['bg' => '#fff3e0', 'text' => '#e65100'], // Oranye Muda
            ['bg' => '#ffebee', 'text' => '#b71c1c'], // Merah Muda
            ['bg' => '#f3e5f5', 'text' => '#4a148c'], // Ungu Muda
            ['bg' => '#e0f7fa', 'text' => '#006064'], // Cyan
            ['bg' => '#f9fbe7', 'text' => '#33691e'], // Lime
            ['bg' => '#fffde7', 'text' => '#f57f17'], // Kuning
            ['bg' => '#efebe9', 'text' => '#4e342e'], // Cokelat Muda
            ['bg' => '#eceff1', 'text' => '#263238'], // Grey Blue
        ];
        $daftarHari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    @endphp

    <main class="pc-container">
        <section class="sambutan">
            <div class="container-fluid py-4 px-md-4">

                <div class="d-flex align-items-center mb-4">
                    <div class="me-4">
                        <h3 class="fw-bold" style="color: #198754;">Manajemen Jadwal Pelajaran</h3>
                        <p class="text-muted small mb-0">Lihat, generate otomatis, atau sesuaikan jadwal pelajaran sekolah dengan mudah.</p>
                    </div>
                    <div class="ms-auto">
                        <button class="btn text-white me-2" style="background-color: #198754;" data-bs-toggle="modal" data-bs-target="#modalSettingGenerate">
                            <i class="bi bi-cpu-fill"></i>Generate Jadwal Otomatis
                        </button>
                        <!-- Tombol untuk membuka Pop-up Import Excel -->
                        <button type="button" class="btn btn-success d-inline-flex align-items-center " data-bs-toggle="modal" data-bs-target="#importExcelModal">
                            <i class="bi bi-file-earmark-excel"></i> <!-- Atau pakai FontAwesome: <i class="fas fa-file-excel"></i> -->
                            Import dari Excel
                        </button>
                    </div>

                </div>

                <form action="{{ route('jadwal.bersihkan') }}" method="POST" class="d-inline" onsubmit="return confirm('⚠️ PERINGATAN!\n\nApakah Anda yakin ingin menghapus SELURUH jadwal saat ini? Tindakan ini tidak dapat dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger fw-semibold mb-4 shadow-sm">
                        <i class="bi bi-trash3 me-1"></i> Bersihkan Jadwal
                    </button>
                </form>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="ti ti-circle-check me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="dismiss" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="ti ti-alert-triangle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="dismiss" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h6 class="fw-bold"><i class="ti ti-alert-circle me-2"></i> Gagal Validasi File:</h6>
                        <ul class="mb-0 email-list ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="dismiss" aria-label="Close"></button>
                    </div>
                @endif

                @if(count($hariTerpakai) > 0)

                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        @foreach($hariTerpakai as $index => $h)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-semibold {{ $index == 0 ? 'active' : '' }}" id="tab-{{ $h }}" data-bs-toggle="pill" data-bs-target="#content-{{ $h }}" type="button" role="tab">
                                    {{ $h }}
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <div class="tab-content" id="pills-tabContent">
                        @foreach($hariTerpakai as $index => $h)
                        <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="content-{{ $h }}" role="tabpanel">
                            <div class="table-responsive shadow-sm rounded-3">
                                <table class="table table-bordered align-middle text-center mb-0 bg-white">
                                    <thead class="table-dark text-white">
                                        <tr>
                                            <th style="width: 8%;">Jam Ke</th>
                                            <th style="width: 12%;">Waktu</th>
                                            @foreach($kelas as $k)
                                                <th>{{ $k->nama_kelas }}</th>
                                            @endforeach
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @for($jam = 1; $jam <= $maxJamKe; $jam++)
                                            @php
                                                $isJamIstirahat = false;
                                                $waktuMulai = null;
                                                $waktuSelesai = null;

                                                if(!empty($jadwalGrid[$h][$jam])) {
                                                    foreach($jadwalGrid[$h][$jam] as $kelasId => $slotData) {
                                                        $item = collect($slotData)->first();
                                                        if($item) {
                                                            // Cek berdasarkan kolom is_istirahat dari database
                                                            if(data_get($item, 'is_istirahat') == true) {
                                                                $isJamIstirahat = true;
                                                            }
                                                            if(!$waktuMulai) $waktuMulai = data_get($item, 'waktu_mulai');
                                                            if(!$waktuSelesai) $waktuSelesai = data_get($item, 'waktu_selesai');
                                                        }
                                                    }
                                                }
                                            @endphp

                                            <tr>
                                                <td class="fw-bold bg-light align-middle text-center" style="font-size: 0.9rem;">
                                                    {{ $isJamIstirahat ? 'ISTIRAHAT' : 'Jam ' . $jam }}
                                                </td>
                                                <td class="text-muted small bg-light font-monospace align-middle text-center">
                                                    @php
                                                        $waktuStr = '-';
                                                        if($waktuMulai && $waktuSelesai) {
                                                            $waktuStr = date('H:i', strtotime($waktuMulai)) . ' - ' . date('H:i', strtotime($waktuSelesai));
                                                        }
                                                    @endphp
                                                    {{ $waktuStr }}
                                                </td>

                                                @if($isJamIstirahat)
                                                    <td colspan="{{ count($kelas) }}" class="p-2">
                                                        <div class="p-2 rounded border-0 bg-warning bg-opacity-25 text-center d-flex align-items-center justify-content-center" style="min-height: 50px;">
                                                            <b class="text-dark" style="font-size: 1rem; letter-spacing: 2px;">
                                                                <i class="bi bi-cup-hot-fill me-2 text-warning"></i> WAKTU ISTIRAHAT
                                                            </b>
                                                        </div>
                                                    </td>
                                                @else
                                                    @foreach($kelas as $k)
                                                        @php
                                                            $dataJadwal = collect($jadwalGrid[$h][$jam][$k->id] ?? null)->first();

                                                            $warnaCell = ['bg' => '#ffffff', 'text' => '#212529'];
                                                            if ($dataJadwal) {
                                                                $mapelId = data_get($dataJadwal, 'mata_pelajaran_id', 0);
                                                                $indexWarna = $mapelId % count($paletWarna);
                                                                $warnaCell = $paletWarna[$indexWarna];
                                                            }
                                                        @endphp

                                                        <td class="position-relative text-start p-2 align-top" style="background-color: {{ $warnaCell['bg'] }}; min-height: 75px;">
                                                            @if($dataJadwal)
                                                                <b class="d-block text-wrap mb-1" style="font-size: 0.78rem; line-height: 1.2; color: {{ $warnaCell['text'] }};">
                                                                    {{ data_get($dataJadwal, 'mataPelajaran.nama_mapel', 'Mapel N/A') }}
                                                                </b>

                                                                <span class="d-block text-wrap mt-1 mb-4" style="font-size: 0.72rem; color: {{ $warnaCell['text'] }}; opacity: 0.8;">
                                                                    <i class="bi bi-person-fill me-1"></i>
                                                                    {{ data_get($dataJadwal, 'guru.nama', 'Guru Belum Set') }}
                                                                </span>

                                                                <button class="btn btn-link btn-sm p-0 position-absolute end-0 bottom-0 me-2 mb-2 edit-jadwal-btn"
                                                                        style="color: {{ $warnaCell['text'] }}; opacity: 0.7;"
                                                                        data-id="{{ data_get($dataJadwal, 'id') }}"
                                                                        data-hari="{{ data_get($dataJadwal, 'hari') }}"
                                                                        data-jam="{{ data_get($dataJadwal, 'jam_ke') }}"
                                                                        data-kelas="{{ $k->nama_kelas }}"
                                                                        data-guru="{{ data_get($dataJadwal, 'guru_id') }}"
                                                                        data-mapel="{{ data_get($dataJadwal, 'mata_pelajaran_id') }}"
                                                                        data-action="{{ route('admin.jadwal.update', data_get($dataJadwal, 'id', 0)) }}"
                                                                        title="Edit Jadwal">
                                                                    <i class="bi bi-pencil-square"></i>
                                                                </button>
                                                            @else
                                                                <span class="text-muted small text-center d-block py-2" style="opacity: 0.5;">-</span>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                @endif
                                            </tr>
                                        @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @endforeach
                    </div>

                @else
                    <div class="text-center py-5 bg-white rounded-3 shadow-sm">
                        <i class="bi bi-calendar2-x text-muted mb-3" style="font-size: 3.5rem;"></i>
                        <h5 class="fw-bold text-secondary">Belum Ada Jadwal Pelajaran</h5>
                        <p class="text-muted small mx-auto" style="max-width: 400px;">
                            Sistem tidak mendeteksi data jadwal aktif. Silakan tentukan waktu operasional sekolah lalu klik tombol <b>Generate Jadwal Otomatis</b>.
                        </p>
                    </div>
                @endif

            </div>
        </section>
    </main>

    <!-- MODAL SETTING GENERATE -->
    <div class="modal fade modal-xl" id="modalSettingGenerate" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-success"><i class="bi bi-cpu-fill me-2"></i> Konfigurasi Otomatis Smart-Scheduling</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="{{ route('admin.jadwal.generate') }}" method="POST" id="formGenerateJadwal" onsubmit="disableButton(this)">
                    @csrf
                    <div class="modal-body">
                        <ul class="nav nav-tabs mb-4" id="generateTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active fw-bold text-secondary" id="waktu-tab" data-bs-toggle="tab" data-bs-target="#waktu-pane" type="button" role="tab">
                                    <i class="bi bi-calendar-week me-2"></i>1. Waktu Operasional
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold text-secondary" id="guru-tab" data-bs-toggle="tab" data-bs-target="#guru-pane" type="button" role="tab">
                                    <i class="bi bi-person-x-fill me-2"></i>2. Batasan Hari Guru
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link fw-bold text-secondary" id="mapel-tab" data-bs-toggle="tab" data-bs-target="#mapel-pane" type="button" role="tab">
                                    <i class="bi bi-pin-angle-fill me-2"></i>3. Slot Khusus Mapel
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="generateTabContent">
                            <!-- TAB 1: WAKTU OPERASIONAL -->
                            <div class="tab-pane fade show active" id="waktu-pane" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table table-bordered align-middle text-center mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 5%;">Masuk</th>
                                                <th style="width: 12%;">Hari</th>
                                                <th style="width: 13%;">Jam Mulai (KBM)</th>
                                                <th style="width: 13%;">Jam Pulang</th>
                                                <th style="width: 12%;">Durasi Mapel</th>
                                                <th>Pengaturan Istirahat per Hari</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($daftarHari as $hari)
                                            <tr>
                                                <td>
                                                    <input class="form-check-input" type="checkbox" name="hari_masuk[]" value="{{ $hari }}" id="check_{{ $hari }}" checked>
                                                </td>
                                                <td class="text-start fw-bold">
                                                    <label for="check_{{ $hari }}">{{ $hari }}</label>
                                                </td>
                                                <td>
                                                    <input type="time" name="jam_mulai[{{ $hari }}]" class="form-control form-control-sm" value="07:00" required>
                                                </td>
                                                <td>
                                                    <input type="time" name="jam_pulang[{{ $hari }}]" class="form-control form-control-sm" value="{{ $hari == 'Jumat' ? '11:00' : '13:30' }}" required>
                                                </td>
                                                <td>
                                                    <input type="number" name="durasi_menit[{{ $hari }}]" class="form-control form-control-sm" value="40" min="15" required>
                                                </td>
                                                <td>
                                                    <div class="row g-1">
                                                        <div class="col-6">
                                                            <div class="input-group input-group-sm">
                                                                <span class="input-group-text bg-light text-primary small">Ist 1</span>
                                                                <input type="time" name="istirahat_mulai[{{ $hari }}][0]" class="form-control" value="09:40">
                                                                <input type="number" name="istirahat_durasi[{{ $hari }}][0]" class="form-control" value="30" placeholder="Menit" min="0">
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="input-group input-group-sm">
                                                                <span class="input-group-text bg-light text-success small">Ist 2</span>
                                                                <input type="time" name="istirahat_mulai[{{ $hari }}][1]" class="form-control" value="{{ in_array($hari, ['Jumat', 'Minggu']) ? '' : '' }}">
                                                                <input type="number" name="istirahat_durasi[{{ $hari }}][1]" class="form-control" value="{{ in_array($hari, ['Jumat', 'Minggu']) ? '0' : '0' }}" placeholder="Menit" min="0">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <!-- TAB 2: BATASAN HARI GURU -->
                            <div class="tab-pane fade" id="guru-pane" role="tabpanel">
                                <div class="alert alert-info border-0 small text-dark p-3 mb-3">
                                    <i class="bi bi-info-circle-fill me-2 text-primary"></i> Atur daftar guru yang <strong>berhalangan hadir/libur total</strong>, atau batasi agar mereka hanya bisa mengajar pada jam-jam tertentu.
                                </div>
                                <div id="wrapper-batasan-guru"></div>
                                <button type="button" class="btn btn-outline-success btn-sm fw-semibold mt-2" id="btn-tambah-guru-rule">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Batasan Guru
                                </button>
                            </div>

                            <!-- TAB 3: SLOT KHUSUS MAPEL -->
                            <div class="tab-pane fade" id="mapel-pane" role="tabpanel">
                                <div class="alert alert-info border-0 small text-dark p-3 mb-3">
                                    <i class="bi bi-info-circle-fill me-2 text-primary"></i> <strong>Kunci (Lock) Mata Pelajaran Khusus</strong>. Gunakan fitur ini untuk mengikat Mata Pelajaran tertentu ke Kelas, Hari, dan Rentang Jam Ke yang spesifik (Contoh: Upacara/Olahraga).
                                </div>
                                <div id="wrapper-slot-mapel"></div>
                                <button type="button" class="btn btn-outline-success btn-sm fw-semibold mt-2" id="btn-tambah-mapel-rule">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Slot Khusus Mapel
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-5 py-2 fw-bold" id="btnSubmitGenerate">⚡ Mulai Generate Jadwal Pintar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT JADWAL MANUAL -->
    <div class="modal fade" id="modalEditJadwal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold text-warning"><i class="bi bi-pencil-square me-2"></i>Penyesuaian Jadwal Manual</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formEditJadwal" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="alert alert-warning border-0 small text-dark p-3 mb-3" style="border-radius: 8px;">
                            <div class="row">
                                <div class="col-6 mb-1"><strong>Hari:</strong> <span id="text_hari"></span></div>
                                <div class="col-6 mb-1"><strong>Jam Ke:</strong> <span id="text_jam"></span></div>
                                <div class="col-12"><strong>Target Kelas:</strong> <span id="text_kelas" class="fw-bold text-success"></span></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Ubah Mata Pelajaran</label>
                            <select name="mata_pelajaran_id" id="edit_mata_pelajaran_id" class="form-select" required>
                                <option value="">-- Pilih Mata Pelajaran --</option>
                                @foreach($mapels as $mapel)
                                    <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }} ({{ $mapel->kode_mapel }})</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Ubah Guru Pengampu</label>
                            <select name="guru_id" id="edit_guru_id" class="form-select" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach($gurus as $guru)
                                    @php
                                        $mapelIds = $guru->mataPelajarans ? $guru->mataPelajarans->pluck('id')->implode(',') : '';
                                    @endphp
                                    <option value="{{ $guru->id }}" data-mapels="{{ $mapelIds }}">
                                        {{ $guru->nama }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="guru_warning" class="form-text text-danger d-none" style="font-size: 0.8rem;">
                                <i class="bi bi-info-circle"></i> Guru terpilih tidak tercatat mengajar mata pelajaran ini di sistem database.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning text-dark fw-semibold px-4" id="btnSubmitEdit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Pop-up Import Excel -->
    <div class="modal fade" id="importExcelModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="importExcelModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="importExcelModalLabel">
                        <i class="bi bi-cloud-arrow-up-fill me-2"></i>Import Jadwal via Excel
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Pastikan mengganti route sesuai dengan nama route import Anda -->
                <form action="{{ route('admin.jadwal.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">

                        <!-- KOTAK PERINGATAN STRUKTUR EXCEL -->
                        <div class="alert alert-warning border-start border-warning border-4" role="alert">
                            <div class="d-flex">
                                <div class="me-2">
                                    <i class="bi bi-exclamation-triangle-fill fs-4 text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="alert-heading fw-bold text-dark">PENTING: Perhatikan Format File Anda!</h6>
                                    <p class="mb-2 text-dark" style="font-size: 0.9rem;">
                                        Sistem hanya akan menerima file dengan format <strong>.xlsx / .xls / .csv</strong>. Baris pertama (Header) pada Excel Anda <strong>WAJIB</strong> ditulis dengan huruf kecil dan menggunakan format kolom berikut tanpa terkecuali:
                                    </p>
                                </div>
                            </div>

                            <!-- Format Kolom -->
                            <div class="table-responsive mt-2">
                                <table class="table table-sm table-bordered bg-white text-center mb-0" style="font-size: 0.85rem;">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>hari</th>
                                            <th>jam_ke</th>
                                            <th>waktu_mulai</th>
                                            <th>waktu_selesai</th>
                                            <th>kelas</th>
                                            <th>guru</th>
                                            <th>mata_pelajaran</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="text-muted">Senin</td>
                                            <td class="text-muted">1</td>
                                            <td class="text-muted">07:00</td>
                                            <td class="text-muted">07:45</td>
                                            <td class="text-muted">X IPA 1</td>
                                            <td class="text-muted">Budi, S.Pd</td>
                                            <td class="text-muted">Matematika</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Catatan Tambahan Validasi -->
                            <ul class="mt-3 mb-0 text-dark" style="font-size: 0.85rem; padding-left: 20px;">
                                <li>Nama <strong>kelas</strong>, <strong>guru</strong>, dan <strong>mata_pelajaran</strong> harus sama persis dengan yang terdaftar di sistem (termasuk spasi dan gelar jika ada).</li>
                                <li>Format waktu menggunakan standar 24 jam (Contoh: <strong>07:30</strong> atau <strong>13:15</strong>).</li>
                            </ul>
                        </div>

                        <!-- INPUT FILE -->
                        <div class="mb-3">
                            <label for="file_excel" class="form-label fw-bold">Pilih File Excel Template Jadwal</label>
                            <div class="input-group">
                                <input type="file" name="file_excel" id="file_excel" class="form-control @error('file_excel') is-invalid @enderror" accept=".xlsx, .xls, .csv" required>
                                <label class="input-group-text bg-light" for="file_excel">
                                    <i class="bi bi-file-earmark-spreadsheet"></i>
                                </label>
                            </div>
                            <div class="form-text text-muted">Maksimal ukuran file adalah 2MB.</div>
                            @error('file_excel')
                                <div class="text-danger mt-1 small">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>

                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success d-inline-flex align-items-center gap-1">
                            <i class="bi bi-check-circle-fill"></i> Mulai Unggah & Proses
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT JAVASCRIPT -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let guruCounter = 0;
            let mapelCounter = 0;

            const wrapperGuru = document.getElementById('wrapper-batasan-guru');
            const wrapperMapel = document.getElementById('wrapper-slot-mapel');

            // --- LOGIK TAB 2: TAMBAH BARIS BATASAN GURU ---
            document.getElementById('btn-tambah-guru-rule').addEventListener('click', function() {
                const html = `
                    <div class="row g-2 mb-3 align-items-end dynamic-row-guru" id="row-guru-${guruCounter}">
                        <div class="col-md-3">
                            <label class="small text-muted fw-semibold">Pilih Guru</label>
                            <select name="batasan_guru[${guruCounter}][guru_id]" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach($gurus as $guru)
                                    <option value="{{ $guru->id }}">{{ $guru->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="small text-muted fw-semibold">Hari</label>
                            <select name="batasan_guru[${guruCounter}][hari]" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach($daftarHari as $hari)
                                    <option value="{{ $hari }}">{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="small text-muted fw-semibold">Tipe Batasan</label>
                            <select name="batasan_guru[${guruCounter}][tipe]" class="form-select form-select-sm tipe-batasan-select" data-index="${guruCounter}" required>
                                <option value="berhalangan_total">Berhalangan Total (Libur)</option>
                                <option value="jam_tertentu">Hanya Jam Tertentu</option>
                            </select>
                        </div>
                        <div class="col-md-3 d-none container-jam-diizinkan" id="container-jam-${guruCounter}">
                            <label class="small text-muted fw-semibold">Jam Diizinkan (Koma)</label>
                            <input type="text" class="form-control form-control-sm input-jam-raw" data-index="${guruCounter}" placeholder="Contoh: 1,2,3">
                            <div class="hidden-inputs-jam-holder" id="hidden-jam-holder-${guruCounter}"></div>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-hapus-row"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>`;
                wrapperGuru.insertAdjacentHTML('beforeend', html);
                guruCounter++;
            });

            // Handle perubahan Tipe Batasan Guru (Show/Hide Input Jam)
            wrapperGuru.addEventListener('change', function(e) {
                if (e.target && e.target.classList.contains('tipe-batasan-select')) {
                    const idx = e.target.dataset.index;
                    const containerJam = document.getElementById(`container-jam-${idx}`);
                    const inputJamRaw = containerJam.querySelector('.input-jam-raw');

                    if (e.target.value === 'jam_tertentu') {
                        containerJam.classList.remove('d-none');
                        inputJamRaw.setAttribute('required', 'required');
                    } else {
                        containerJam.classList.add('d-none');
                        inputJamRaw.removeAttribute('required');
                        inputJamRaw.value = '';
                        document.getElementById(`hidden-jam-holder-${idx}`).innerHTML = '';
                    }
                }
            });

            // --- LOGIK TAB 3: TAMBAH BARIS SLOT KHUSUS MAPEL ---
            document.getElementById('btn-tambah-mapel-rule').addEventListener('click', function() {
                const html = `
                    <div class="row g-2 mb-3 align-items-end dynamic-row-mapel">
                        <div class="col-md-3">
                            <label class="small text-muted fw-semibold">Mata Pelajaran</label>
                            <select name="slot_khusus[${mapelCounter}][mata_pelajaran_id]" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Mapel --</option>
                                @foreach($mapels as $mapel)
                                    <option value="{{ $mapel->id }}">{{ $mapel->nama_mapel }} ({{ $mapel->kode_mapel }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="small text-muted fw-semibold">Hari</label>
                            <select name="slot_khusus[${mapelCounter}][hari]" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Hari --</option>
                                @foreach($daftarHari as $hari)
                                    <option value="{{ $hari }}">{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="small text-muted fw-semibold">Kelas</label>
                            <select name="slot_khusus[${mapelCounter}][kelas_id]" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach($kelas as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-1.5 col-sm-2">
                            <label class="small text-muted fw-semibold">Jam Mulai</label>
                            <input type="number" name="slot_khusus[${mapelCounter}][jam_mulai]" class="form-control form-control-sm" placeholder="Ex: 1" min="1" required>
                        </div>
                        <div class="col-md-1.5 col-sm-2">
                            <label class="small text-muted fw-semibold">Jam Selesai</label>
                            <input type="number" name="slot_khusus[${mapelCounter}][jam_selesai]" class="form-control form-control-sm" placeholder="Ex: 2" min="1" required>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-hapus-row"><i class="bi bi-trash"></i></button>
                        </div>
                    </div>`;
                wrapperMapel.insertAdjacentHTML('beforeend', html);
                mapelCounter++;
            });

            // --- EVENT DELEGATION UNTUK HAPUS BARIS DINAMIS ---
            document.body.addEventListener('click', function(e) {
                if(e.target && (e.target.classList.contains('btn-hapus-row') || e.target.closest('.btn-hapus-row'))) {
                    const row = e.target.closest('.row');
                    if(row) row.remove();
                }
            });

            // --- PARSING TEXT JAM DIKASIH KOMA MENJADI ARRAY SEBELUM SUBMIT ---
            document.getElementById('formGenerateJadwal').addEventListener('submit', function(e) {
                const rowsGuru = document.querySelectorAll('.dynamic-row-guru');

                rowsGuru.forEach(row => {
                    const selectTipe = row.querySelector('.tipe-batasan-select');
                    const idx = selectTipe.dataset.index;
                    const holder = document.getElementById(`hidden-jam-holder-${idx}`);
                    holder.innerHTML = ''; // bersihkan data lama

                    if (selectTipe.value === 'jam_tertentu') {
                        const rawInput = row.querySelector('.input-jam-raw');
                        if (rawInput && rawInput.value.trim() !== '') {
                            // Split berdasarkan koma, bersihkan whitespace, dan ambil angka valid saja
                            const nilaiJam = rawInput.value.split(',').map(item => item.trim()).filter(item => item !== '');

                            nilaiJam.forEach(jam => {
                                const hiddenInput = document.createElement('input');
                                hiddenInput.type = 'hidden';
                                hiddenInput.name = `batasan_guru[${idx}][jam_diizinkan][]`;
                                hiddenInput.value = jam;
                                holder.appendChild(hiddenInput);
                            });
                        }
                    }
                });

                // Efek Loading Spinner
                const btn = document.getElementById('btnSubmitGenerate');
                btn.disabled = true;
                btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Memproses Smart-Scheduling...`;
            });

            // --- TRIGGER MODAL EDIT MANUALLY ---
            const modalEdit = new bootstrap.Modal(document.getElementById('modalEditJadwal'));
            document.querySelectorAll('.edit-jadwal-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    document.getElementById('formEditJadwal').action = this.dataset.action;
                    document.getElementById('text_hari').innerText = this.dataset.hari;
                    document.getElementById('text_jam').innerText = this.dataset.jam;
                    document.getElementById('text_kelas').innerText = this.dataset.kelas;

                    document.getElementById('edit_mata_pelajaran_id').value = this.dataset.mapel;
                    document.getElementById('edit_guru_id').value = this.dataset.guru;

                    modalEdit.show();
                });
            });

            // --- VALIDASI HUBUNGAN MAPEL & GURU DI MODAL EDIT ---
            const selectMapel = document.getElementById('edit_mata_pelajaran_id');
            const selectGuru = document.getElementById('edit_guru_id');
            const warningGuru = document.getElementById('guru_warning');

            function validasiGuruMapel() {
                const mapelTerpilih = selectMapel.value;
                const guruOptionTerpilih = selectGuru.options[selectGuru.selectedIndex];

                if(!mapelTerpilih || selectGuru.value === "") {
                    warningGuru.classList.add('d-none');
                    return;
                }

                const daftarMapelGuru = guruOptionTerpilih.dataset.mapels ? guruOptionTerpilih.dataset.mapels.split(',') : [];
                if(!daftarMapelGuru.includes(mapelTerpilih)) {
                    warningGuru.classList.remove('d-none');
                } else {
                    warningGuru.classList.add('d-none');
                }
            }

            selectMapel.addEventListener('change', validasiGuruMapel);
            selectGuru.addEventListener('change', validasiGuruMapel);

            document.getElementById('formEditJadwal').addEventListener('submit', function() {
                const btn = document.getElementById('btnSubmitEdit');
                btn.disabled = true;
                btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...`;
            });
        });
    </script>
@endsection
