@extends('layouts.app')

@section('styles')
<style>
    :root {
        --void: #0A0E14;
        --surface: #11161F;
        --surface-raised: #161D29;
        --line: #232B38;
        --amber: #F4A340;
        --amber-dim: rgba(244,163,64,0.14);
        --blue: #3B82F6;
        --cyan-soft: #4FC3D9;
        --green: #3DBE7A;
        --red: #E2483D;
        --text: #E8EBF0;
        --text-dim: #6B7686;
        --text-mid: #9AA4B2;
    }

    .report-wrap {
        font-family: 'Inter', sans-serif;
        color: var(--text);
        max-width: 720px;
        margin: 0 auto;
    }

    .report-eyebrow {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--amber);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
    }
    .report-eyebrow::before { content: ""; width: 6px; height: 6px; background: var(--amber); border-radius: 1px; }

    .report-header h1 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 800;
        font-size: 1.7rem;
        color: var(--text);
        margin: 0 0 8px;
    }
    .report-header p {
        color: var(--text-mid);
        font-size: 0.95rem;
        margin: 0 0 28px;
        max-width: 520px;
    }

    .alert-success-custom {
        background: rgba(61,190,122,0.1);
        border: 1px solid rgba(61,190,122,0.3);
        color: var(--green);
        border-radius: 4px;
        padding: 13px 16px;
        font-size: 13px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ============ SECTION CARD ============ */
    .form-section {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        margin-bottom: 18px;
        overflow: hidden;
    }
    .form-section-head {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        border-bottom: 1px solid var(--line);
    }
    .section-num {
        width: 26px; height: 26px;
        flex-shrink: 0;
        border: 1.5px solid var(--line);
        border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        font-weight: 600;
        color: var(--text-dim);
    }
    .form-section.is-complete .section-num {
        border-color: var(--amber);
        color: var(--amber);
    }
    .form-section-head .titles h6 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 0.92rem;
        color: var(--text);
        margin: 0;
    }
    .form-section-head .titles span {
        font-size: 11px;
        color: var(--text-dim);
    }
    .form-section-body { padding: 20px; }

    /* ============ INPUTS ============ */
    .field-label {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--text-mid);
        margin-bottom: 8px;
        display: block;
    }
    .field-input, .field-textarea {
        width: 100%;
        background: var(--void) !important;
        border: 1px solid var(--line) !important;
        color: var(--text) !important;
        border-radius: 3px;
        padding: 11px 13px;
        font-size: 13.5px;
        font-family: 'Inter', sans-serif;
        transition: border-color .15s ease;
    }
    .field-input::placeholder, .field-textarea::placeholder { color: var(--text-dim); }
    .field-input:focus, .field-textarea:focus {
        border-color: var(--amber) !important;
        outline: none;
        box-shadow: 0 0 0 3px var(--amber-dim) !important;
    }

    .textarea-wrap { position: relative; }
    .char-counter {
        position: absolute;
        bottom: 10px;
        right: 13px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        color: var(--text-dim);
        background: var(--void);
        padding: 1px 4px;
        pointer-events: none;
    }
    .char-counter.warn { color: var(--amber); }

    /* ============ DROPZONE FOTO ============ */
    .dropzone {
        border: 1.5px dashed var(--line);
        border-radius: 4px;
        padding: 28px 20px;
        text-align: center;
        cursor: pointer;
        transition: all .15s ease;
        background: var(--void);
    }
    .dropzone:hover, .dropzone.is-dragover {
        border-color: var(--amber);
        background: var(--amber-dim);
    }
    .dropzone .ico { color: var(--text-dim); margin-bottom: 10px; }
    .dropzone .main-text { font-size: 13px; color: var(--text-mid); font-weight: 600; }
    .dropzone .sub-text { font-size: 11.5px; color: var(--text-dim); margin-top: 4px; }
    .dropzone input[type="file"] { display: none; }

    .file-preview {
        display: none;
        align-items: center;
        gap: 14px;
        padding: 12px 14px;
        background: var(--void);
        border: 1px solid var(--line);
        border-radius: 4px;
        margin-top: 12px;
    }
    .file-preview img {
        width: 52px; height: 52px;
        object-fit: cover;
        border-radius: 3px;
        flex-shrink: 0;
        border: 1px solid var(--line);
    }
    .file-preview .info { flex: 1; min-width: 0; }
    .file-preview .fname {
        font-size: 12.5px;
        color: var(--text);
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .file-preview .fsize {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        color: var(--text-dim);
        margin-top: 2px;
    }
    .file-preview .remove-file {
        background: transparent;
        border: 1px solid var(--line);
        color: var(--text-dim);
        border-radius: 3px;
        width: 26px; height: 26px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
    }
    .file-preview .remove-file:hover { color: var(--red); border-color: var(--red); }

    /* ============ LOKASI ============ */
    .locate-row {
        display: flex;
        gap: 10px;
    }
    .locate-row .field-input { flex: 1; }
    .btn-locate {
        flex-shrink: 0;
        background: var(--surface-raised);
        border: 1px solid var(--line);
        color: var(--text-mid);
        border-radius: 3px;
        padding: 0 16px;
        font-size: 12.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        transition: all .15s ease;
        white-space: nowrap;
    }
    .btn-locate:hover { border-color: var(--amber); color: var(--amber); }
    .btn-locate.is-loading { opacity: 0.6; pointer-events: none; }
    .btn-locate svg { flex-shrink: 0; }

    .locate-status {
        font-size: 11px;
        color: var(--text-dim);
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .locate-status.ok { color: var(--green); }
    .locate-status .dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }

    /* ============ SUBMIT ============ */
    .btn-submit-report {
        width: 100%;
        background: var(--amber);
        color: var(--void) !important;
        border: none;
        border-radius: 4px;
        padding: 14px;
        font-weight: 700;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        cursor: pointer;
        transition: all .15s ease;
    }
    .btn-submit-report:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(244,163,64,0.25);
    }

    .report-footnote {
        text-align: center;
        font-size: 11px;
        color: var(--text-dim);
        margin-top: 14px;
        font-family: 'JetBrains Mono', monospace;
    }
</style>
@endsection

@section('content')
<div class="report-wrap">

    <div class="report-header">
        <span class="report-eyebrow">Pengaduan Sarana &amp; Prasarana</span>
        <h1>Laporkan kerusakan fasilitas sekolah</h1>
        <p>Isi formulir ini sejelas mungkin. Foto dan titik lokasi membantu tim dinas menindaklanjuti laporan Anda lebih cepat.</p>
    </div>

    @if(session('success'))
        <div class="alert-success-custom">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('report.store') }}" method="POST" enctype="multipart/form-data" id="report-form">
        @csrf

        <!-- SECTION 1: APA -->
        <div class="form-section" id="section-1">
            <div class="form-section-head">
                <span class="section-num">1</span>
                <div class="titles">
                    <h6>Apa yang terjadi</h6>
                    <span>Judul singkat laporan</span>
                </div>
            </div>
            <div class="form-section-body">
                <label class="field-label">Judul laporan</label>
                <input type="text" name="title" id="input-title" class="field-input"
                       placeholder="Misal: Atap Laboratorium SDN 2 Rowosari Bocor" required>
            </div>
        </div>

        <!-- SECTION 2: DETAIL -->
        <div class="form-section" id="section-2">
            <div class="form-section-head">
                <span class="section-num">2</span>
                <div class="titles">
                    <h6>Rincian kejadian</h6>
                    <span>Kronologi dan kendala yang dialami</span>
                </div>
            </div>
            <div class="form-section-body">
                <label class="field-label">Deskripsi</label>
                <div class="textarea-wrap">
                    <textarea name="description" id="input-description" class="field-textarea" rows="5"
                              placeholder="Deskripsikan kondisi fasilitas secara detail: sejak kapan, seberapa parah, dan dampaknya bagi siswa/guru..."
                              maxlength="600" required></textarea>
                    <span class="char-counter" id="char-counter">0 / 600</span>
                </div>
            </div>
        </div>

        <!-- SECTION 3: BUKTI -->
        <div class="form-section" id="section-3">
            <div class="form-section-head">
                <span class="section-num">3</span>
                <div class="titles">
                    <h6>Bukti foto</h6>
                    <span>Opsional, tapi sangat membantu verifikasi</span>
                </div>
            </div>
            <div class="form-section-body">
                <div class="dropzone" id="dropzone">
                    <div class="ico">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg>
                    </div>
                    <div class="main-text">Seret foto ke sini, atau klik untuk memilih</div>
                    <div class="sub-text">JPG atau PNG, maksimal 5 MB</div>
                    <input type="file" name="image" id="input-image" accept="image/*">
                </div>
                <div class="file-preview" id="file-preview">
                    <img id="preview-img" src="" alt="Preview foto">
                    <div class="info">
                        <div class="fname" id="preview-name"></div>
                        <div class="fsize" id="preview-size"></div>
                    </div>
                    <button type="button" class="remove-file" id="remove-file" title="Hapus foto">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- SECTION 4: LOKASI -->
        <div class="form-section" id="section-4">
            <div class="form-section-head">
                <span class="section-num">4</span>
                <div class="titles">
                    <h6>Titik lokasi</h6>
                    <span>Koordinat geotagging fasilitas</span>
                </div>
            </div>
            <div class="form-section-body">
                <label class="field-label">Koordinat (lintang, bujur)</label>
                <div class="locate-row">
                    <input type="text" name="coordinates" id="input-coordinates" class="field-input"
                           placeholder="Contoh: -7.0984, 110.0461">
                    <button type="button" class="btn-locate" id="btn-locate">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg>
                        Gunakan lokasi saya
                    </button>
                </div>
                <div class="locate-status" id="locate-status" style="display:none;"></div>
            </div>
        </div>

        <button type="submit" class="btn-submit-report">
            Kirim laporan
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
        </button>
        <div class="report-footnote">LAPORAN AKAN DITINJAU TIM DINAS PENDIDIKAN KAB. KENDAL</div>
    </form>

</div>
@endsection

@section('scripts')
<script>
(function () {
    // ============ Section completion indicator ============
    function markComplete(sectionEl, isComplete) {
        sectionEl.classList.toggle('is-complete', isComplete);
    }

    var titleInput = document.getElementById('input-title');
    titleInput.addEventListener('input', function () {
        markComplete(document.getElementById('section-1'), titleInput.value.trim().length > 0);
    });

    // ============ Character counter ============
    var descInput = document.getElementById('input-description');
    var charCounter = document.getElementById('char-counter');
    descInput.addEventListener('input', function () {
        var len = descInput.value.length;
        charCounter.textContent = len + ' / 600';
        charCounter.classList.toggle('warn', len > 540);
        markComplete(document.getElementById('section-2'), len > 0);
    });

    // ============ Dropzone & preview foto ============
    var dropzone = document.getElementById('dropzone');
    var fileInput = document.getElementById('input-image');
    var filePreview = document.getElementById('file-preview');
    var previewImg = document.getElementById('preview-img');
    var previewName = document.getElementById('preview-name');
    var previewSize = document.getElementById('preview-size');
    var removeFileBtn = document.getElementById('remove-file');

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
    }

    function handleFile(file) {
        if (!file || !file.type.startsWith('image/')) return;
        var reader = new FileReader();
        reader.onload = function (e) {
            previewImg.src = e.target.result;
            previewName.textContent = file.name;
            previewSize.textContent = formatBytes(file.size);
            filePreview.style.display = 'flex';
            dropzone.style.display = 'none';
            markComplete(document.getElementById('section-3'), true);
        };
        reader.readAsDataURL(file);
    }

    dropzone.addEventListener('click', function () { fileInput.click(); });
    fileInput.addEventListener('change', function () {
        if (fileInput.files[0]) handleFile(fileInput.files[0]);
    });

    ['dragenter', 'dragover'].forEach(function (evt) {
        dropzone.addEventListener(evt, function (e) {
            e.preventDefault();
            dropzone.classList.add('is-dragover');
        });
    });
    ['dragleave', 'drop'].forEach(function (evt) {
        dropzone.addEventListener(evt, function (e) {
            e.preventDefault();
            dropzone.classList.remove('is-dragover');
        });
    });
    dropzone.addEventListener('drop', function (e) {
        var file = e.dataTransfer.files[0];
        if (file) {
            fileInput.files = e.dataTransfer.files;
            handleFile(file);
        }
    });

    removeFileBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        fileInput.value = '';
        filePreview.style.display = 'none';
        dropzone.style.display = 'block';
        markComplete(document.getElementById('section-3'), false);
    });

    // ============ Geolocation ============
    var coordInput = document.getElementById('input-coordinates');
    var locateBtn = document.getElementById('btn-locate');
    var locateStatus = document.getElementById('locate-status');

    locateBtn.addEventListener('click', function () {
        if (!navigator.geolocation) {
            locateStatus.style.display = 'flex';
            locateStatus.className = 'locate-status';
            locateStatus.textContent = 'Perangkat Anda tidak mendukung geolocation.';
            return;
        }

        locateBtn.classList.add('is-loading');
        locateStatus.style.display = 'flex';
        locateStatus.className = 'locate-status';
        locateStatus.innerHTML = '<span class="dot"></span> Mencari lokasi Anda...';

        navigator.geolocation.getCurrentPosition(function (pos) {
            var lat = pos.coords.latitude.toFixed(4);
            var lng = pos.coords.longitude.toFixed(4);
            coordInput.value = lat + ', ' + lng;
            locateBtn.classList.remove('is-loading');
            locateStatus.className = 'locate-status ok';
            locateStatus.innerHTML = '<span class="dot"></span> Lokasi ditemukan (akurasi ~' + Math.round(pos.coords.accuracy) + ' m)';
            markComplete(document.getElementById('section-4'), true);
        }, function () {
            locateBtn.classList.remove('is-loading');
            locateStatus.className = 'locate-status';
            locateStatus.innerHTML = '<span class="dot"></span> Tidak dapat menemukan lokasi. Pastikan izin lokasi aktif.';
        });
    });

    coordInput.addEventListener('input', function () {
        markComplete(document.getElementById('section-4'), coordInput.value.trim().length > 0);
    });

})();
</script>
@endsection
