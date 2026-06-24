@extends('layouts.app')

@section('styles')
<link href="https://fonts.googleapis.com/css2?family=Archivo+Expanded:wght@600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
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

    .home-wrap {
        font-family: 'Inter', sans-serif;
        background: var(--void);
        border-radius: 4px;
        border: 1px solid var(--line);
        overflow: hidden;
        color: var(--text);
    }

    .hero-terrain {
        position: relative;
        padding: 72px 56px 0;
        overflow: hidden;
    }
    .hero-terrain .eyebrow {
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--amber);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
    }
    .hero-terrain .eyebrow::before {
        content: "";
        width: 6px; height: 6px;
        background: var(--amber);
        border-radius: 1px;
        flex-shrink: 0;
    }
    .hero-terrain h1 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 800;
        font-size: 2.6rem;
        line-height: 1.12;
        max-width: 680px;
        margin: 0;
        color: var(--text);
    }
    .hero-terrain h1 .hl { color: var(--amber); }
    .hero-terrain p.lede {
        margin: 22px 0 0;
        font-size: 1.02rem;
        line-height: 1.7;
        max-width: 580px;
        color: var(--text-mid);
    }
    .hero-terrain p.lede strong { color: var(--text); font-weight: 600; }
    .hero-ctas {
        display: flex;
        align-items: center;
        gap: 22px;
        margin-top: 32px;
        padding-bottom: 44px;
        position: relative;
        z-index: 3;
    }
    .btn-terrain-primary {
        background: var(--amber);
        color: var(--void);
        border: none;
        padding: 14px 26px;
        font-size: 0.92rem;
        font-weight: 700;
        border-radius: 3px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 9px;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .btn-terrain-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(244,163,64,0.25);
        color: var(--void);
    }
    .btn-terrain-secondary {
        font-size: 0.92rem;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-mid);
        border-bottom: 1px solid var(--line);
        padding-bottom: 4px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: color .15s ease, border-color .15s ease;
    }
    .btn-terrain-secondary:hover {
        color: var(--text);
        border-color: var(--text-mid);
    }
    .terrain-svg {
        display: block;
        width: 100%;
        height: 160px;
        position: relative;
        z-index: 1;
    }
    .terrain-tags {
        position: absolute;
        bottom: 14px;
        left: 56px;
        right: 56px;
        display: flex;
        justify-content: space-between;
        z-index: 3;
        pointer-events: none;
    }
    .terrain-tag {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 5px 10px;
        border-radius: 3px;
        background: rgba(10,14,20,0.55);
        backdrop-filter: blur(4px);
    }
    .terrain-tag.kota    { color: var(--blue);     border: 1px solid rgba(59,130,246,0.35); }
    .terrain-tag.pesisir { color: var(--cyan-soft); border: 1px solid rgba(79,195,217,0.35); }
    .terrain-tag.pegunungan { color: var(--green);  border: 1px solid rgba(61,190,122,0.35); }

    .zone-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        border-top: 1px solid var(--line);
    }
    .zone-card {
        padding: 32px 32px 30px;
        border-right: 1px solid var(--line);
        position: relative;
    }
    .zone-card:last-child { border-right: none; }
    .zone-card .zone-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 18px;
    }
    .zone-card .zone-label {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--text-dim);
    }
    .zone-card .elev-dot { width: 9px; height: 9px; border-radius: 2px; }
    .zone-card h3 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 1.3rem;
        margin: 0 0 12px;
        color: var(--text);
    }
    .zone-card p.desc {
        font-size: 0.92rem;
        line-height: 1.65;
        color: var(--text-mid);
        margin: 0 0 22px;
        min-height: 78px;
    }
    .zone-stat-row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        padding: 10px 0;
        border-top: 1px dashed var(--line);
    }
    .zone-stat-row .k { font-size: 11.5px; color: var(--text-dim); }
    .zone-stat-row .v {
        font-family: 'JetBrains Mono', monospace;
        font-size: 13px;
        font-weight: 600;
        color: var(--text);
    }
    .zone-card .main-issue {
        margin-top: 18px;
        padding: 12px 14px;
        border-radius: 3px;
        font-size: 11.5px;
        line-height: 1.5;
        display: flex;
        gap: 9px;
        align-items: flex-start;
    }
    .zone-card .main-issue .ico { flex-shrink: 0; margin-top: 1px; }
    .zone-card.kota      .main-issue { background: rgba(59,130,246,0.1);  color: #9CC0FA; }
    .zone-card.pesisir   .main-issue { background: rgba(79,195,217,0.1);  color: #A6E2EC; }
    .zone-card.pegunungan .main-issue { background: rgba(61,190,122,0.1); color: #9FE2BC; }

    .home-footnote {
        border-top: 1px solid var(--line);
        padding: 16px 32px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        color: var(--text-dim);
        letter-spacing: 0.04em;
        flex-wrap: wrap;
        gap: 8px;
    }
    .home-footnote a { color: var(--amber); text-decoration: none; }

    /* ===================================================
       TENTANG WEBGIS
       =================================================== */
    .about-section {
        border-top: 1px solid var(--line);
        padding: 56px;
    }
    .section-eyebrow {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--amber);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }
    .section-eyebrow::before {
        content: "";
        width: 6px; height: 6px;
        background: var(--amber);
        border-radius: 1px;
        flex-shrink: 0;
    }
    .about-section h2 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 1.7rem;
        margin: 0 0 16px;
        color: var(--text);
    }
    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        align-items: start;
        margin-top: 36px;
    }
    .about-text p {
        font-size: 0.95rem;
        line-height: 1.75;
        color: var(--text-mid);
        margin: 0 0 16px;
    }
    .about-text p strong { color: var(--text); }
    .about-features {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .about-feat-item {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 16px 18px;
        background: var(--surface-raised);
        border: 1px solid var(--line);
        border-radius: 4px;
    }
    .about-feat-item .feat-icon {
        width: 36px; height: 36px;
        border-radius: 3px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        font-size: 16px;
    }
    .about-feat-item .feat-icon.amber { background: var(--amber-dim); }
    .about-feat-item .feat-icon.blue  { background: rgba(59,130,246,0.12); }
    .about-feat-item .feat-icon.green { background: rgba(61,190,122,0.12); }
    .about-feat-item .feat-icon.cyan  { background: rgba(79,195,217,0.12); }
    .about-feat-item h4 {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text);
        margin: 0 0 4px;
    }
    .about-feat-item p {
        font-size: 0.85rem;
        color: var(--text-dim);
        margin: 0;
        line-height: 1.5;
    }

    /* ===================================================
       PERBANDINGAN WILAYAH — ALBUM FOTO
       =================================================== */
    .gallery-section {
        border-top: 1px solid var(--line);
        padding: 56px;
    }
    .gallery-section h2 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 1.7rem;
        margin: 0 0 10px;
        color: var(--text);
    }
    .gallery-section .sub {
        font-size: 0.95rem;
        color: var(--text-mid);
        margin: 0 0 36px;
        line-height: 1.6;
    }

    /* tab zona */
    .gallery-tabs {
        display: flex;
        gap: 4px;
        margin-bottom: 24px;
        border-bottom: 1px solid var(--line);
        padding-bottom: 0;
    }
    .gallery-tab {
        padding: 9px 18px 10px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        color: var(--text-dim);
        border-bottom: 2px solid transparent;
        margin-bottom: -1px;
        transition: color .15s, border-color .15s;
        font-family: 'Inter', sans-serif;
    }
    .gallery-tab:hover { color: var(--text); }
    .gallery-tab.active-kota      { color: var(--blue);     border-color: var(--blue); }
    .gallery-tab.active-pesisir   { color: var(--cyan-soft); border-color: var(--cyan-soft); }
    .gallery-tab.active-pegunungan{ color: var(--green);    border-color: var(--green); }

    /* grid foto */
    .gallery-panel { display: none; }
    .gallery-panel.active { display: block; }

    .photo-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }
    .photo-grid .photo-main {
        grid-column: span 2;
        grid-row: span 2;
    }
    .photo-item {
        position: relative;
        border-radius: 4px;
        overflow: hidden;
        border: 1px solid var(--line);
        background: var(--surface-raised);
        aspect-ratio: 4/3;
        cursor: pointer;
    }
    .photo-item.tall { aspect-ratio: unset; }
    .photo-item img {
        width: 100%; height: 100%;
        object-fit: cover;
        display: block;
        transition: transform .3s ease;
    }
    .photo-item:hover img { transform: scale(1.04); }
    .photo-item .photo-cap {
        position: absolute;
        bottom: 0; left: 0; right: 0;
        padding: 10px 12px;
        background: linear-gradient(to top, rgba(10,14,20,0.85), transparent);
        font-size: 11.5px;
        color: var(--text-mid);
        font-family: 'JetBrains Mono', monospace;
        letter-spacing: 0.04em;
    }

    /* placeholder jika foto belum ada */
    .photo-placeholder {
        width: 100%; height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: var(--text-dim);
        font-size: 12px;
        font-family: 'JetBrains Mono', monospace;
        min-height: 160px;
    }
    .photo-placeholder svg { opacity: 0.3; }

    /* info strip bawah foto */
    .gallery-info-strip {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        margin-top: 16px;
    }
    .gis-info-card {
        padding: 16px 18px;
        background: var(--surface-raised);
        border: 1px solid var(--line);
        border-radius: 4px;
    }
    .gis-info-card .gi-label {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--text-dim);
        margin-bottom: 6px;
    }
    .gis-info-card .gi-val {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 1.4rem;
        color: var(--text);
        line-height: 1;
    }
    .gis-info-card .gi-desc {
        font-size: 11.5px;
        color: var(--text-dim);
        margin-top: 4px;
    }

    /* lightbox */
    .lb-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.88);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(6px);
    }
    .lb-overlay.open { display: flex; }
    .lb-overlay img {
        max-width: 88vw;
        max-height: 88vh;
        border-radius: 4px;
        border: 1px solid var(--line);
        object-fit: contain;
    }
    .lb-close {
        position: absolute;
        top: 20px; right: 24px;
        font-size: 28px;
        color: var(--text-mid);
        cursor: pointer;
        line-height: 1;
    }
    .lb-close:hover { color: var(--text); }
    .lb-caption {
        position: absolute;
        bottom: 20px;
        left: 50%; transform: translateX(-50%);
        font-family: 'JetBrains Mono', monospace;
        font-size: 12px;
        color: var(--text-mid);
        text-align: center;
        white-space: nowrap;
    }

    @media (max-width: 900px) {
        .hero-terrain { padding: 48px 24px 0; }
        .hero-terrain h1 { font-size: 1.9rem; }
        .terrain-tags { left: 24px; right: 24px; }
        .zone-grid { grid-template-columns: 1fr; }
        .zone-card { border-right: none; border-bottom: 1px solid var(--line); }
        .about-section, .gallery-section { padding: 36px 24px; }
        .about-grid { grid-template-columns: 1fr; gap: 28px; }
        .photo-grid { grid-template-columns: 1fr 1fr; }
        .photo-grid .photo-main { grid-column: span 2; }
        .gallery-info-strip { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="home-wrap">

    <!-- ============ HERO TERRAIN ============ -->
    <div class="hero-terrain">
        <span class="eyebrow">SIG Pendidikan &middot; Kabupaten Kendal</span>

        <h1>Tiga wilayah, tiga kondisi.<br>Inilah <span class="hl">ketimpangan</span> yang terlihat di peta.</h1>

        <p class="lede">
            Sistem ini memetakan ketersediaan sarana dan prasarana sekolah di Kabupaten Kendal,
            dipecah per topografi: <strong>kota, pesisir, dan pegunungan</strong>. Tujuannya bukan
            sekadar menandai lokasi, tapi menunjukkan di mana kesenjangan itu nyata.
        </p>

        <div class="hero-ctas">
            <a href="{{ route('map.index') }}" class="btn-terrain-primary">
                Buka peta interaktif
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </a>
            <a href="{{ route('charts.index') }}" class="btn-terrain-secondary">
                Lihat grafik komparasi
            </a>
        </div>

        <svg class="terrain-svg" viewBox="0 0 1200 160" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="terrainFade" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#11161F" stop-opacity="0"/>
                    <stop offset="100%" stop-color="#11161F" stop-opacity="1"/>
                </linearGradient>
            </defs>
            <line x1="380" y1="118" x2="760" y2="118" stroke="#4FC3D9" stroke-width="1" stroke-dasharray="4 5" opacity="0.45"/>
            <path d="M0,150 L0,135 C60,132 120,130 180,128 C260,126 320,122 380,120 C460,118 520,124 600,126 C700,128 760,118 820,95 C880,70 930,40 1000,22 C1060,8 1130,4 1200,2 L1200,150 Z"
                  fill="url(#terrainFade)" stroke="none"/>
            <path d="M0,135 C60,132 120,130 180,128 C260,126 320,122 380,120 C460,118 520,124 600,126 C700,128 760,118 820,95 C880,70 930,40 1000,22 C1060,8 1130,4 1200,2"
                  fill="none" stroke="#374458" stroke-width="1.5"/>
            <circle cx="150" cy="129" r="4" fill="#3B82F6"/>
            <circle cx="560" cy="125" r="4" fill="#4FC3D9"/>
            <circle cx="1020" cy="20"  r="4" fill="#3DBE7A"/>
        </svg>

        <div class="terrain-tags">
            <span class="terrain-tag kota">Kota &middot; 8 mdpl</span>
            <span class="terrain-tag pesisir">Pesisir &middot; rawan rob</span>
            <span class="terrain-tag pegunungan">Pegunungan &middot; &gt;600 mdpl</span>
        </div>
    </div>

    <!-- ============ ZONE CARDS ============ -->
    <div class="zone-grid">
        <div class="zone-card kota">
            <div class="zone-top">
                <span class="zone-label">Zona 01</span>
                <span class="elev-dot" style="background:#3B82F6;"></span>
            </div>
            <h3>Kota</h3>
            <p class="desc">Kepadatan sekolah tertinggi di Kendal. Akses internet umumnya stabil dan distribusi guru relatif merata dibanding dua zona lainnya.</p>
            <div class="zone-stat-row"><span class="k">Internet stabil</span><span class="v">~82%</span></div>
            <div class="zone-stat-row"><span class="k">Rasio guru:siswa</span><span class="v">Merata</span></div>
            <div class="main-issue">
                <span class="ico">▲</span>
                <span>Kendala utama: kepadatan siswa per kelas di sekolah favorit.</span>
            </div>
        </div>
        <div class="zone-card pesisir">
            <div class="zone-top">
                <span class="zone-label">Zona 02</span>
                <span class="elev-dot" style="background:#4FC3D9;"></span>
            </div>
            <h3>Pesisir</h3>
            <p class="desc">Sekolah di pesisir utara Kendal menghadapi risiko fisik bangunan akibat rob air laut, yang berdampak langsung pada kondisi infrastruktur.</p>
            <div class="zone-stat-row"><span class="k">Rawan rob</span><span class="v">Tinggi</span></div>
            <div class="zone-stat-row"><span class="k">Kondisi bangunan</span><span class="v">Variatif</span></div>
            <div class="main-issue">
                <span class="ico">▲</span>
                <span>Kendala utama: kerusakan struktur bangunan akibat air laut pasang.</span>
            </div>
        </div>
        <div class="zone-card pegunungan">
            <div class="zone-top">
                <span class="zone-label">Zona 03</span>
                <span class="elev-dot" style="background:#3DBE7A;"></span>
            </div>
            <h3>Pegunungan</h3>
            <p class="desc">Topografi terjal membuat akses jalan dan sinyal jaringan nirkabel menjadi tantangan utama bagi sekolah di wilayah pegunungan Kendal.</p>
            <div class="zone-stat-row"><span class="k">Sinyal internet</span><span class="v">Terbatas</span></div>
            <div class="zone-stat-row"><span class="k">Akses jalan</span><span class="v">Terjal</span></div>
            <div class="main-issue">
                <span class="ico">▲</span>
                <span>Kendala utama: keterbatasan jaringan dan akses jalan menuju sekolah.</span>
            </div>
        </div>
    </div>

    <!-- ============ FOOTNOTE ============ -->
    <div class="home-footnote">
        <span>SUMBER DATA: DINAS PENDIDIKAN KAB. KENDAL</span>
        <span><a href="{{ route('map.index') }}">Lihat seluruh titik di peta →</a></span>
    </div>

    <!-- ============ TENTANG WEBGIS ============ -->
    <div class="about-section">
        <span class="section-eyebrow">Tentang Sistem</span>
        <h2>Apa itu EduLens Kendal?</h2>

        <div class="about-grid">
            <div class="about-text">
                <p>
                    <strong>EduLens Kendal</strong> adalah sistem informasi geografis berbasis web
                    yang dirancang untuk memvisualisasikan dan menganalisis kondisi sarana pendidikan
                    di Kabupaten Kendal, Jawa Tengah.
                </p>
                <p>
                    Sistem ini menggabungkan data spasial dengan data atribut sekolah — mulai dari
                    kondisi bangunan, ketersediaan internet, hingga rasio guru dan siswa — lalu
                    menyajikannya dalam peta interaktif yang dapat difilter berdasarkan
                    <strong>zona topografi</strong>.
                </p>
                <p>
                    Tujuan utamanya adalah membantu pemangku kebijakan, peneliti, dan masyarakat
                    umum untuk memahami <strong>di mana kesenjangan pendidikan paling terasa</strong>
                    dan wilayah mana yang paling membutuhkan perhatian.
                </p>
            </div>

            <div class="about-features">
                <div class="about-feat-item">
                    <div class="feat-icon amber">🗺️</div>
                    <div>
                        <h4>Peta Interaktif</h4>
                        <p>Visualisasi titik sekolah dengan filter zona, cluster marker, dan heatmap kesenjangan.</p>
                    </div>
                </div>
                <div class="about-feat-item">
                    <div class="feat-icon blue">📊</div>
                    <div>
                        <h4>Grafik Komparasi</h4>
                        <p>Perbandingan kondisi antar zona dalam bentuk grafik yang mudah dibaca.</p>
                    </div>
                </div>
                <div class="about-feat-item">
                    <div class="feat-icon green">📍</div>
                    <div>
                        <h4>Indeks Kesenjangan</h4>
                        <p>Skor 0–100 per sekolah berdasarkan kondisi bangunan dan akses internet.</p>
                    </div>
                </div>
                <div class="about-feat-item">
                    <div class="feat-icon cyan">🔍</div>
                    <div>
                        <h4>Pencarian Cepat</h4>
                        <p>Cari sekolah atau kecamatan langsung dari panel peta tanpa perlu scroll.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ PERBANDINGAN WILAYAH — ALBUM FOTO ============ -->
    <div class="gallery-section">
        <span class="section-eyebrow">Perbandingan Wilayah</span>
        <h2>Kondisi nyata di lapangan</h2>
        <p class="sub">
            Dokumentasi visual kondisi sekolah di tiga zona topografi Kabupaten Kendal.
            Pilih zona untuk melihat foto dan data ringkas masing-masing wilayah.
        </p>

        <!-- Tab zona -->
        <div class="gallery-tabs">
            <div class="gallery-tab active-kota"     onclick="switchTab('kota',this)">🏙 Kota</div>
            <div class="gallery-tab"                 onclick="switchTab('pesisir',this)">🌊 Pesisir</div>
            <div class="gallery-tab"                 onclick="switchTab('pegunungan',this)">⛰ Pegunungan</div>
        </div>

        <!-- ── PANEL KOTA ── -->
        <div class="gallery-panel active" id="panel-kota">
            <div class="photo-grid">
                <div class="photo-item photo-main tall" onclick="openLb(this)">
                    {{-- Simpan foto di: public/images/gallery/kota/foto1.jpg --}}
                    <img src="{{ asset('images/kota1.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Gedung Sekolah Kota')"
                         alt="Gedung sekolah zona kota">
                    <div class="photo-cap">Gedung Sekolah &middot; Zona Kota</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/kota2.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Ruang Kelas Kota')"
                         alt="Ruang kelas zona kota">
                    <div class="photo-cap">Akses Jalan</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/kota3.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Fasilitas Internet Kota')"
                         alt="Fasilitas internet zona kota">
                    <div class="photo-cap">Fasilitas Internet</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/kota4.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Lapangan Kota')"
                         alt="Lapangan zona kota">
                    <div class="photo-cap">Aula</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/kota5.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Perpustakaan Kota')"
                         alt="Perpustakaan zona kota">
                    <div class="photo-cap">Lapangan Sekolah</div>
                </div>
            </div>
            <div class="gallery-info-strip">
                <div class="gis-info-card">
                    <div class="gi-label">Internet stabil</div>
                    <div class="gi-val" style="color:#3B82F6;">82%</div>
                    <div class="gi-desc">sekolah memiliki akses internet baik</div>
                </div>
                <div class="gis-info-card">
                    <div class="gi-label">Kondisi bangunan</div>
                    <div class="gi-val" style="color:#3DBE7A;">Baik</div>
                    <div class="gi-desc">mayoritas bangunan dalam kondisi layak</div>
                </div>
                <div class="gis-info-card">
                    <div class="gi-label">Rasio guru:siswa</div>
                    <div class="gi-val" style="color:#F4A340;">1:28</div>
                    <div class="gi-desc">rata-rata zona kota</div>
                </div>
            </div>
        </div>

        <!-- ── PANEL PESISIR ── -->
        <div class="gallery-panel" id="panel-pesisir">
            <div class="photo-grid">
                <div class="photo-item photo-main tall" onclick="openLb(this)">
                    <img src="{{ asset('images/p1.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Gedung Sekolah Pesisir')"
                         alt="Gedung sekolah zona pesisir">
                    <div class="photo-cap">Gedung Sekolah &middot; Zona Pesisir</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/p2.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Dampak Rob')"
                         alt="Dampak rob pada bangunan sekolah">
                    <div class="photo-cap">Dampak Rob</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/p3.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Ruang Kelas Pesisir')"
                         alt="Ruang kelas zona pesisir">
                    <div class="photo-cap">Ruang Kelas</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/p4.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Kondisi Bangunan')"
                         alt="Kondisi bangunan zona pesisir">
                    <div class="photo-cap">Kegiatan siswa</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/p5.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Lingkungan Pesisir')"
                         alt="Lingkungan sekolah zona pesisir">
                    <div class="photo-cap">Lingkungan Sekolah</div>
                </div>
            </div>
            <div class="gallery-info-strip">
                <div class="gis-info-card">
                    <div class="gi-label">Risiko rob</div>
                    <div class="gi-val" style="color:#E2483D;">Tinggi</div>
                    <div class="gi-desc">wilayah pesisir utara Kendal</div>
                </div>
                <div class="gis-info-card">
                    <div class="gi-label">Kondisi bangunan</div>
                    <div class="gi-val" style="color:#F4A340;">Variatif</div>
                    <div class="gi-desc">sebagian mengalami kerusakan ringan–berat</div>
                </div>
                <div class="gis-info-card">
                    <div class="gi-label">Internet stabil</div>
                    <div class="gi-val" style="color:#F4A340;">54%</div>
                    <div class="gi-desc">masih banyak yang terbatas</div>
                </div>
            </div>
        </div>

        <!-- ── PANEL PEGUNUNGAN ── -->
        <div class="gallery-panel" id="panel-pegunungan">
            <div class="photo-grid">
                <div class="photo-item photo-main tall" onclick="openLb(this)">
                    <img src="{{ asset('images/g1.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Gedung Sekolah Pegunungan')"
                         alt="Gedung sekolah zona pegunungan">
                    <div class="photo-cap">Gedung Sekolah &middot; Zona Pegunungan</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/g2.webp') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Akses Jalan Pegunungan')"
                         alt="Akses jalan zona pegunungan">
                    <div class="photo-cap">Akses Jalan</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/g3.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Sinyal Terbatas')"
                         alt="Kondisi sinyal zona pegunungan">
                    <div class="photo-cap">Kondisi Sekolah</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/g4.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Ruang Kelas Pegunungan')"
                         alt="Ruang kelas zona pegunungan">
                    <div class="photo-cap">Ruang Kelas</div>
                </div>
                <div class="photo-item" onclick="openLb(this)">
                    <img src="{{ asset('images/g5.jpg') }}"
                         onerror="this.parentElement.innerHTML=placeholder('Lingkungan Pegunungan')"
                         alt="Lingkungan sekolah zona pegunungan">
                    <div class="photo-cap">Lingkungan Sekolah</div>
                </div>
            </div>
            <div class="gallery-info-strip">
                <div class="gis-info-card">
                    <div class="gi-label">Sinyal internet</div>
                    <div class="gi-val" style="color:#E2483D;">Terbatas</div>
                    <div class="gi-desc">sinyal lemah di banyak titik</div>
                </div>
                <div class="gis-info-card">
                    <div class="gi-label">Akses jalan</div>
                    <div class="gi-val" style="color:#E2483D;">Terjal</div>
                    <div class="gi-desc">jalan sempit dan berliku menuju sekolah</div>
                </div>
                <div class="gis-info-card">
                    <div class="gi-label">Elevasi rata-rata</div>
                    <div class="gi-val" style="color:#3DBE7A;">&gt;600 m</div>
                    <div class="gi-desc">di atas permukaan laut</div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- ============ LIGHTBOX ============ -->
<div class="lb-overlay" id="lightbox" onclick="closeLb(event)">
    <span class="lb-close" onclick="document.getElementById('lightbox').classList.remove('open')">&times;</span>
    <img id="lb-img" src="" alt="">
    <div class="lb-caption" id="lb-cap"></div>
</div>
@endsection

@section('scripts')
<script>
// ── TAB GALLERY ──
function switchTab(zone, el) {
    document.querySelectorAll('.gallery-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.gallery-tab').forEach(t => t.className = 'gallery-tab');
    document.getElementById('panel-' + zone).classList.add('active');
    el.classList.add('active-' + zone);
}

// ── PLACEHOLDER jika foto belum ada ──
function placeholder(label) {
    return `<div class="photo-placeholder">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
            <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/>
            <path d="M21 15l-5-5L5 21"/>
        </svg>
        <span>${label}</span>
        <span style="font-size:10px;opacity:.5;">Tambahkan foto di public/images/gallery/</span>
    </div>`;
}

// ── LIGHTBOX ──
function openLb(el) {
    var img = el.querySelector('img');
    if (!img || !img.src || img.src === window.location.href) return;
    var cap = el.querySelector('.photo-cap');
    document.getElementById('lb-img').src = img.src;
    document.getElementById('lb-cap').textContent = cap ? cap.textContent : '';
    document.getElementById('lightbox').classList.add('open');
}
function closeLb(e) {
    if (e.target === document.getElementById('lightbox')) {
        document.getElementById('lightbox').classList.remove('open');
    }
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') document.getElementById('lightbox').classList.remove('open');
});
</script>
@endsection
