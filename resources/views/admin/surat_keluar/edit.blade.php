@extends('admin.main.layout')
@section('title')
    Edit-Sambutan
@endsection
@section('kontenAdmin')

<div class="container py-4 d-flex justify-content-center">
    <div class="shadow-lg p-5 bg-white" style="width: 210mm; min-height: 297mm; font-family: 'Times New Roman', Times, serif; color: #000; line-height: 1.5; box-sizing: border-box;">

        <div class="alert alert-info d-flex justify-content-between align-items-center d-print-none mb-4" style="font-family: sans-serif;">
            <div>
                <strong class="text-dark">Mode Edit Langsung (Live Preview):</strong>
                <span class="text-secondary">Silakan klik langsung pada bagian teks surat mana saja untuk mengubah isinya.</span>
            </div>
            <span class="badge bg-warning text-dark text-uppercase">Status: {{ $surat->status }}</span>
        </div>

        <form id="form-update-surat" action="{{ route('surat-keluar.update', $surat->id) }}" method="POST" onsubmit="disableButton(this)">
            @csrf
            @method('PUT')
            <input type="hidden" name="no_surat" id="hidden_no_surat">
            <input type="hidden" name="tanggal_keluar" id="hidden_tanggal_keluar">
            <input type="hidden" name="tujuan_surat" id="hidden_tujuan_surat">
            <input type="hidden" name="perihal" id="hidden_perihal">
            <input type="hidden" name="isi_surat_html" id="hidden_isi_surat_html">
        </form>

        <div class="text-center" style="border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px;">
            <table style="width: 100%;">
                <tr>
                    <td style="width: 15%; text-align: center; vertical-align: middle;">
                        <img src="{{ asset('image/icon.png') }}" style="width: 80px; height: auto;" alt="Logo">
                    </td>
                    <td style="width: 85%; text-align: center; line-height: 1.2;">
                        <div style="font-size: 13pt; font-weight: bold; text-transform: uppercase;">YAYASAN PENDIDIKAN DAN SOSIAL AL-IHSAN</div>
                        <div style="font-size: 16pt; font-weight: bold; text-transform: uppercase;">MADRASAH ALIYAH</div>
                        <div style="font-size: 18pt; font-weight: bold; text-transform: uppercase;">"AL-IHSAN"</div>
                        <div style="font-size: 10pt;">TERAKREDITASI : B &nbsp;&nbsp;|&nbsp;&nbsp; NSM : 131235170059</div>
                        <div style="font-size: 10pt; font-style: italic;">Jl. Anggrek No. 22 Kalijaring, Kalikejambon, Tembelang, Jombang 61452</div>
                    </td>
                </tr>
            </table>
        </div>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 25px; font-size: 11pt;">
            <tr>
                <td style="width: 12%; vertical-align: top;">Nomor</td>
                <td style="width: 2%; vertical-align: top;">:</td>
                <td style="width: 48%; vertical-align: top;" contenteditable="true" id="live_no_surat" class="editable-field">{{ $surat->no_surat ?? '[Klik untuk mengisi nomor surat]' }}</td>

            </tr>
            <tr>
                <td>Sifat</td>
                <td>:</td>
                <td>Penting</td>
                <td></td>
            </tr>
            <tr>
                <td>Lampiran</td>
                <td>:</td>
                <td>-</td>
                <td></td>
            </tr>
            <tr>
                <td style="vertical-align: top;">Perihal</td>
                <td style="vertical-align: top;">:</td>
                <td style="vertical-align: top; font-weight: bold;" contenteditable="true" id="live_perihal" class="editable-field">{{ $surat->perihal }}</td>
                <td></td>
            </tr>
        </table>

        <div style="margin-bottom: 30px; font-size: 11pt; line-height: 1.4;">
            Kepada Yth.<br>
            <strong contenteditable="true" id="live_tujuan_surat" class="editable-field">{{ $surat->tujuan_surat }}</strong><br>
            di<br>
            <span>Tempat</span>
        </div>

        <div class="mb-5 p-2" style="text-align: justify; font-size: 11pt; border: 1px dashed #ced4da; min-height: 200px;">
            <div id="live_isi_surat_html" contenteditable="true" style="outline: none;">
                {!! $surat->isi_surat_html !!}
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 11pt;">
            <tr>
                <td style="width: 60%;"></td>
                <td style="width: 40%;">
                    <div>
                        <p style="margin: 0; padding-bottom: 2px;">
                            Kalikejambon, {{ \Carbon\Carbon::parse($surat->tanggal_keluar)->translatedFormat('d F Y') }}
                        </p>
                        <p style="margin: 0; padding-bottom: 5px;">Kepala Madrasah,</p>
                        <div style="height: 80px; position: relative;">
                            @if($surat->status == 'Disetujui')
                                <img src="{{ asset('image/ttd_kepsek.png') }}" style="width: 130px; position: absolute; top: 0; left: 0;">
                            @endif
                        </div>
                        <p style="margin: 0; line-height: 1.3;">
                            <strong><u>M. Ma'mun Murod, S.E.I</u></strong><br>
                        </p>
                    </div>
                </td>
            </tr>
        </table>

        <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-5 d-print-none" style="font-family: sans-serif;">
            <a href="{{ url()->previous() }}" class="btn btn-secondary px-4">Batal</a>
            <button type="button" onclick="submitLiveEditor()" class="btn btn-success px-4 fw-bold">
                Simpan Semua Perubahan Konten
            </button>
        </div>

    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/47.1.0/classic/ckeditor.js"></script>

<script>
    let editorSurat;

    // Inisialisasi CKEditor pada area isi surat
    ClassicEditor
        .create(document.querySelector('#live_isi_surat_html'), {
            // Kita batasi toolbar agar ringan dan tidak merusak layout kertas
            toolbar: [ 'heading', '|', 'bold', 'italic', 'bulletedList', 'numberedList', 'insertTable', '|', 'undo', 'redo' ]
        })
        .then(editor => {
            editorSurat = editor;
            console.log("CKEditor berhasil dimuat dan siap digunakan!");
        })
        .catch(error => {
            console.error("Gagal memuat CKEditor, menggunakan mode edit teks bawaan browser.", error);
        });

    // Fungsi Pengirim Data Saat Tombol Klik "Simpan"
    function submitLiveEditor() {
        try {
            // 1. Ambil teks biasa dari elemen meta surat (contenteditable)
            // Menggunakan .innerText dan trim() agar spasi sisa tidak ikut terbawa
            document.getElementById('hidden_no_surat').value = document.getElementById('live_no_surat').innerText.trim();
            document.getElementById('hidden_tujuan_surat').value = document.getElementById('live_tujuan_surat').innerText.trim();
            document.getElementById('hidden_perihal').value = document.getElementById('live_perihal').innerText.trim();

            // 2. Ambil data HTML dari CKEditor jika berhasil dimuat,
            // Jika CKEditor gagal/error, sistem otomatis mengambil HTML mentah dari div (fallback aman)
            if (editorSurat) {
                document.getElementById('hidden_isi_surat_html').value = editorSurat.getData();
            } else {
                document.getElementById('hidden_isi_surat_html').value = document.getElementById('live_isi_surat_html').innerHTML;
            }

            // 3. Eksekusi pengiriman Form asli ke Controller
            console.log("Mengirim data perubahan ke server...");
            document.getElementById('form-update-surat').submit();

        } catch (err) {
            // Jika ada error di atas, browser akan memunculkan pesan peringatan di layar Anda
            alert("Terjadi kesalahan saat menyusun data: " + err.message);
        }
    }
    function disableButton(form) {
        const button = form.querySelector('button[type="submit"]');
        if (button) {
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';
        }
    }
</script>

<style>
    /* Menghilangkan border kotak bawaan CKEditor agar menyatu mulus dengan kertas putih */
    .ck.ck-editor__main>.ck-editor__editable {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
    }
    .ck-editor__top {
        border: none !important;
        box-shadow: none !important;
    }
</style>
@endsection
