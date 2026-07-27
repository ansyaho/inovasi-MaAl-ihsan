@extends('admin.main.layout')
@section('title')
    Kenaikan kelas
@endsection
@section('kontenAdmin')
<div class="container-fluid px-4 py-3">

    <main class="pc-container">
        <section class="sambutan">
            <div class="container py-4">

<div class="container-fluid px-4 py-3">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kenaikan Kelas & Kelulusan Siswa</h3>
            <p class="text-muted mb-0">Atur tujuan kelas tiap tingkatan, lalu tekan tombol proses di bawah.</p>
        </div>
        <div>
            <span class="badge bg-primary px-3 py-2 fs-6">
                Tahun Ajaran Aktif: <strong>{{ $tahunAktif ? $tahunAktif->tahun_pelajaran : 'Belum Set' }}</strong>
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
        </div>
    @endif

    <!-- FORM UTAMA PEMBUNGKUS HALAMAN -->
    <form action="{{ route('kenaikan-kelas.proses') }}" method="POST" id="formKenaikanKelasUtama">
        @csrf

        <!-- Container Hidden Input yang di-generate dari Modal -->
        <div id="hidden-inputs-container"></div>

        <!-- Card Pilihan Tahun Ajaran Baru -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <label for="tahun_ajaran_baru_id" class="form-label fw-bold">Target Tahun Ajaran Baru <span class="text-danger">*</span></label>
                        <select name="tahun_ajaran_baru_id" id="tahun_ajaran_baru_id" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Tahun Ajaran Tujuan --</option>
                            @foreach($daftarTahunAjaran as $ta)
                                <option value="{{ $ta->id }}" {{ ($tahunAktif && $ta->id == $tahunAktif->id) ? 'disabled' : '' }}>
                                    {{ $ta->tahun_pelajaran }} (Semester {{ ucfirst($ta->semester) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grid Cards Daftar Kelas -->
        <div class="row">
            @foreach($daftarKelas as $kelas)
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100" id="card-kelas-{{ $kelas->id }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-bold mb-0 text-primary">{{ $kelas->nama_kelas }}</h5>
                                <span class="badge bg-secondary status-badge" id="badge-status-{{ $kelas->id }}">Belum Diatur</span>
                            </div>
                            <p class="text-muted fs-7 mb-3" id="info-tujuan-{{ $kelas->id }}">Klik tombol di bawah untuk mengatur siswa & tujuan kelas.</p>

                            <button type="button"
                                    class="btn btn-outline-primary btn-sm w-100 btn-buka-modal"
                                    data-kelas-id="{{ $kelas->id }}"
                                    data-nama-kelas="{{ $kelas->nama_kelas }}">
                                <i class="bi bi-gear-fill me-1"></i> Atur Kelas Ini
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- TOMBOL UTAMA SUBMIT SERENTAK -->
        <div class="card border-0 shadow-sm mt-3 bg-light">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="fw-bold mb-1 text-dark">Sudah selesai mengatur semua kelas?</h6>
                    <small class="text-muted">Pastikan seluruh kelas telah dikonfigurasi sebelum mengirim data.</small>
                </div>
                <button type="submit" class="btn btn-success btn-lg fw-bold px-4" id="btnSubmitSerentak">
                    <i class="bi bi-rocket-takeoff-fill me-2"></i> Kirim & Proses Semua Kenaikan Kelas
                </button>
            </div>
        </div>
    </form>

    <!-- MODAL POPUP (DRAFT SETTING KELAS) -->
    <div class="modal fade" id="modalKenaikanKelas" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content border-0 shadow">

                <div class="modal-header bg-light">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalTitle">Atur Kelas</h5>
                        <small class="text-muted">Uncheck (hilangkan centang) bagi siswa yang <strong>Tinggal Kelas</strong>.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="temp_kelas_asal_id">
                    <input type="hidden" id="temp_nama_kelas_asal">

                    <div class="p-3 bg-light rounded mb-3 border">
                        <label for="temp_kelas_tujuan_id" class="form-label fw-bold">Pilih Tujuan Kelas Baru / Status:</label>
                        <select id="temp_kelas_tujuan_id" class="form-select fw-bold">
                            <option value="" disabled selected>-- Pilih Kelas Tujuan --</option>
                            <option value="lulus" class="text-success fw-bold">🎓 Lulus (Siswa Menjadi Alumni)</option>
                            <optgroup label="Pilihan Kelas:">
                                @foreach($daftarKelas as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </optgroup>
                        </select>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                        <span class="fw-bold text-muted fs-7">Daftar Siswa Terdaftar:</span>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="checkAllSiswa" checked>
                            <label class="form-check-label fw-bold fs-7" for="checkAllSiswa">Pilih Semua (Naik Kelas)</label>
                        </div>
                    </div>

                    <div class="table-responsive border rounded">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;" class="text-center">#</th>
                                    <th>NISN</th>
                                    <th>Nama Siswa</th>
                                    <th>L/P</th>
                                </tr>
                            </thead>
                            <tbody id="modalTableSiswaBody">
                                <!-- Data Siswa dimuat via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary fw-bold px-4" id="btnSimpanDraftKelas">
                        <i class="bi bi-check2-circle me-1"></i> Terapkan Pengaturan Kelas
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>
          </div>
        </section>
    </main>

<!-- JAVASCRIPT LOGIC BATCHING -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalElement = new bootstrap.Modal(document.getElementById('modalKenaikanKelas'));
    const modalTitle = document.getElementById('modalTitle');
    const tempKelasAsalId = document.getElementById('temp_kelas_asal_id');
    const tempNamaKelasAsal = document.getElementById('temp_nama_kelas_asal');
    const tempKelasTujuan = document.getElementById('temp_kelas_tujuan_id');
    const modalTableBody = document.getElementById('modalTableSiswaBody');
    const checkAllSiswa = document.getElementById('checkAllSiswa');
    const hiddenContainer = document.getElementById('hidden-inputs-container');
    const formUtama = document.getElementById('formKenaikanKelasUtama');

    // Store data pengaturan kelas secara sementara di Javascript
    let draftPengaturan = {};

    // 1. Event Buka Modal
    document.querySelectorAll('.btn-buka-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            const tahunBaruVal = document.getElementById('tahun_ajaran_baru_id').value;
            if (!tahunBaruVal) {
                alert('Silakan pilih Target Tahun Ajaran Baru terlebih dahulu di bagian atas!');
                return;
            }

            const kelasId = this.getAttribute('data-kelas-id');
            const namaKelas = this.getAttribute('data-nama-kelas');

            tempKelasAsalId.value = kelasId;
            tempNamaKelasAsal.value = namaKelas;
            modalTitle.innerText = `Atur Kenaikan Kelas: ${namaKelas}`;

            // Jika kelas 12, default ke lulus
            if (namaKelas.includes('12') || namaKelas.includes('XII')) {
                tempKelasTujuan.value = 'lulus';
            } else {
                tempKelasTujuan.value = draftPengaturan[kelasId]?.kelas_tujuan_id || '';
            }

            modalTableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4"><div class="spinner-border text-primary" role="status"></div><br><small>Memuat data siswa...</small></td></tr>';
            modalElement.show();

            fetch(`{{ url('/kenaikan-kelas/get-siswa') }}/${kelasId}`)
                .then(res => res.json())
                .then(res => {
                    if (res.success && res.data.length > 0) {
                        let html = '';
                        let savedNaikIds = draftPengaturan[kelasId]?.siswa_ids || null;

                        res.data.forEach(siswa => {
                            let isChecked = savedNaikIds ? savedNaikIds.includes(siswa.id.toString()) : true;
                            let jkLabel = siswa.jk === 'L' ? 'Laki-laki' : (siswa.jk === 'P' ? 'Perempuan' : '-');

                            html += `
                                <tr>
                                    <td class="text-center">
                                        <input type="hidden" class="all-id-item" value="${siswa.id}">
                                        <input class="form-check-input checkbox-siswa" type="checkbox" value="${siswa.id}" ${isChecked ? 'checked' : ''}>
                                    </td>
                                    <td class="text-muted fw-semibold">${siswa.nisn ?? '-'}</td>
                                    <td class="fw-bold text-dark">${siswa.nama}</td>
                                    <td><span class="badge bg-light text-dark border">${jkLabel}</span></td>
                                </tr>
                            `;
                        });
                        modalTableBody.innerHTML = html;
                        checkAllSiswa.checked = true;
                    } else {
                        modalTableBody.innerHTML = '<tr><td colspan="4" class="text-center py-4 text-muted">Tidak ada siswa aktif di kelas ini.</td></tr>';
                    }
                })
                .catch(err => {
                    modalTableBody.innerHTML = `<tr><td colspan="4" class="text-center py-4 text-danger">Gagal memuat data: ${err.message}</td></tr>`;
                });
        });
    });

    // Check All Checkbox Logic
    checkAllSiswa.addEventListener('change', function () {
        document.querySelectorAll('.checkbox-siswa').forEach(cb => cb.checked = this.checked);
    });

    // 2. Event Tombol "Terapkan Pengaturan Kelas" di dalam Modal
    document.getElementById('btnSimpanDraftKelas').addEventListener('click', function () {
        const kelasAsalId = tempKelasAsalId.value;
        const kelasTujuanId = tempKelasTujuan.value;
        const namaKelasAsal = tempNamaKelasAsal.value;

        if (!kelasTujuanId) {
            alert('Silakan pilih Kelas Tujuan / Status Lulus!');
            return;
        }

        const allIds = [];
        document.querySelectorAll('.all-id-item').forEach(el => allIds.push(el.value));

        const naikIds = [];
        document.querySelectorAll('.checkbox-siswa:checked').forEach(el => naikIds.push(el.value));

        // Simpan ke Object Javascript State
        draftPengaturan[kelasAsalId] = {
            kelas_tujuan_id: kelasTujuanId,
            all_siswa_ids: allIds,
            siswa_ids: naikIds
        };

        // Update UI Card di Halaman Utama
        const badge = document.getElementById(`badge-status-${kelasAsalId}`);
        const info = document.getElementById(`info-tujuan-${kelasAsalId}`);
        const card = document.getElementById(`card-kelas-${kelasAsalId}`);

        let tujuanText = kelasTujuanId === 'lulus' ? '🎓 LULUS (Alumni)' : tempKelasTujuan.options[tempKelasTujuan.selectedIndex].text;

        badge.className = 'badge bg-success status-badge';
        badge.innerText = '✅ Siap Diproses';
        info.innerHTML = `<strong>Tujuan:</strong> ${tujuanText} <br><small class="text-success">${naikIds.length} Siswa Naik/Lulus</small>, <small class="text-danger">${allIds.length - naikIds.length} Tinggal</small>`;
        card.classList.add('border-success');

        modalElement.hide();
    });

    // 3. Render Hidden Inputs ke Form Utama saat Submit
    formUtama.addEventListener('submit', function (e) {
        if (Object.keys(draftPengaturan).length === 0) {
            e.preventDefault();
            alert('Anda belum mengatur kelas satupun! Klik "Atur Kelas Ini" pada kelas yang ingin diproses.');
            return;
        }

        hiddenContainer.innerHTML = ''; // Clear container

        // Susun Hidden Inputs ke HTML Form
        for (const [kelasAsalId, data] of Object.entries(draftPengaturan)) {
            // Hidden Input: Kelas Tujuan
            hiddenContainer.innerHTML += `<input type="hidden" name="pengaturan_kelas[${kelasAsalId}][kelas_tujuan_id]" value="${data.kelas_tujuan_id}">`;

            // Hidden Input: All Siswa IDs
            data.all_siswa_ids.forEach(id => {
                hiddenContainer.innerHTML += `<input type="hidden" name="pengaturan_kelas[${kelasAsalId}][all_siswa_ids][]" value="${id}">`;
            });

            // Hidden Input: Siswa IDs (Naik/Lulus)
            data.siswa_ids.forEach(id => {
                hiddenContainer.innerHTML += `<input type="hidden" name="pengaturan_kelas[${kelasAsalId}][siswa_ids][]" value="${id}">`;
            });
        }
    });
});
</script>




<!-- JAVASCRIPT LOGIC -->

@endsection
