@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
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

    #map-wrapper {
        position: relative;
        height: 700px;
        width: 100%;
        background: var(--void);
        border-radius: 4px;
        overflow: hidden;
        border: 1px solid var(--line);
        font-family: 'Inter', sans-serif;
        display: flex;
    }

    #map {
        flex: 1;
        height: 100%;
        background: #060911;
    }

    /* ===================================================
       DOCK KIRI — toolbar vertikal ala perangkat GIS
       =================================================== */
    .gis-dock {
        width: 256px;
        flex-shrink: 0;
        background: var(--surface);
        border-right: 1px solid var(--line);
        display: flex;
        flex-direction: column;
        z-index: 900;
        position: relative;
    }

    .dock-header {
        padding: 18px 18px 14px;
        border-bottom: 1px solid var(--line);
    }

    .dock-header .label {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--amber);
        font-weight: 600;
    }

    .dock-header h5 {
        font-family: 'Archivo Expanded', sans-serif;
        font-size: 15px;
        font-weight: 700;
        color: var(--text);
        margin: 6px 0 0;
        line-height: 1.3;
    }

    /* search di dalam dock */
    .dock-search {
        padding: 14px 18px;
        border-bottom: 1px solid var(--line);
        position: relative;
    }
    .dock-search-input-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--void);
        border: 1px solid var(--line);
        border-radius: 4px;
        padding: 8px 10px;
    }
    .dock-search-input-wrap:focus-within { border-color: var(--amber); }
    .dock-search-input-wrap svg { flex-shrink: 0; opacity: 0.5; }
    .dock-search input {
        background: transparent;
        border: none;
        outline: none;
        color: var(--text);
        font-size: 12.5px;
        width: 100%;
        font-family: 'Inter', sans-serif;
    }
    .dock-search input::placeholder { color: var(--text-dim); }

    #search-results {
        position: absolute;
        top: 100%;
        left: 18px;
        right: 18px;
        background: var(--surface-raised);
        border: 1px solid var(--line);
        border-top: none;
        max-height: 240px;
        overflow-y: auto;
        display: none;
        z-index: 950;
    }
    .search-result-item {
        padding: 9px 12px;
        font-size: 12px;
        color: var(--text);
        cursor: pointer;
        border-bottom: 1px solid var(--line);
    }
    .search-result-item:hover { background: var(--amber-dim); }
    .search-result-item small { display: block; color: var(--text-dim); margin-top: 2px; font-size: 10.5px; }

    /* sections dalam dock */
    .dock-section {
        padding: 16px 18px;
        border-bottom: 1px solid var(--line);
    }
    .dock-section .label {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--text-dim);
        margin-bottom: 10px;
        display: block;
    }

    .filter-row {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }
    .filter-opt {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 7px 10px;
        border-radius: 3px;
        cursor: pointer;
        font-size: 12.5px;
        color: var(--text-mid);
        border: 1px solid transparent;
        transition: all .12s ease;
    }
    .filter-opt:hover { background: var(--surface-raised); }
    .filter-opt.active {
        background: var(--surface-raised);
        color: var(--text);
        border-color: var(--line);
    }
    .filter-opt .swatch {
        width: 8px; height: 8px;
        border-radius: 2px;
        flex-shrink: 0;
    }
    .filter-opt .left { display: flex; align-items: center; gap: 8px; }
    .filter-opt .count {
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        color: var(--text-dim);
    }
    .filter-opt.active .count { color: var(--amber); }

    .toggle-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 5px 0;
        font-size: 12.5px;
        color: var(--text-mid);
    }
    .switch {
        position: relative;
        width: 32px;
        height: 18px;
        flex-shrink: 0;
    }
    .switch input { opacity: 0; width: 0; height: 0; }
    .switch-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background: var(--line);
        border-radius: 2px;
        transition: .15s;
    }
    .switch-slider:before {
        content: "";
        position: absolute;
        height: 12px; width: 12px;
        left: 3px; top: 3px;
        background: var(--text-dim);
        border-radius: 1px;
        transition: .15s;
    }
    .switch input:checked + .switch-slider { background: var(--amber-dim); }
    .switch input:checked + .switch-slider:before { transform: translateX(14px); background: var(--amber); }

    .basemap-row { display: flex; gap: 4px; margin-top: 4px; }
    .basemap-btn {
        flex: 1;
        text-align: center;
        padding: 6px 4px;
        border-radius: 3px;
        border: 1px solid var(--line);
        cursor: pointer;
        color: var(--text-dim);
        font-size: 10.5px;
        font-family: 'JetBrains Mono', monospace;
    }
    .basemap-btn.active { background: var(--amber-dim); color: var(--amber); border-color: var(--amber); }

    /* ringkasan kondisi — bar mini, bukan badge bulat */
    .condition-bars { display: flex; flex-direction: column; gap: 8px; }
    .condition-bar-row { font-size: 11.5px; }
    .condition-bar-row .top-line {
        display: flex; justify-content: space-between;
        color: var(--text-mid); margin-bottom: 4px;
    }
    .condition-bar-row .top-line .val { font-family: 'JetBrains Mono', monospace; color: var(--text); }
    .bar-track { height: 4px; background: var(--line); border-radius: 2px; overflow: hidden; }
    .bar-fill { height: 100%; border-radius: 2px; transition: width .4s ease; }
    .bar-fill.baik { background: var(--green); }
    .bar-fill.ringan { background: var(--amber); }
    .bar-fill.berat { background: var(--red); }

    .dock-footer {
        margin-top: auto;
        padding: 14px 18px;
        border-top: 1px solid var(--line);
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        color: var(--text-mid);
        font-size: 12px;
    }
    .dock-footer:hover { color: var(--amber); }

    /* ===================================================
       AREA PETA — strip statistik atas + legend overlay
       =================================================== */
    .map-area { flex: 1; position: relative; min-width: 0; }

    .stat-strip {
        position: absolute;
        top: 0; left: 0; right: 0;
        z-index: 800;
        display: flex;
        background: rgba(10,14,20,0.88);
        backdrop-filter: blur(6px);
        border-bottom: 1px solid var(--line);
        pointer-events: none;
    }
    .stat-cell {
        padding: 14px 22px;
        border-right: 1px solid var(--line);
    }
    .stat-cell .n {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 800;
        font-size: 22px;
        color: var(--text);
        line-height: 1;
    }
    .stat-cell .n.accent { color: var(--amber); }
    .stat-cell .l {
        font-family: 'JetBrains Mono', monospace;
        font-size: 9.5px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-dim);
        margin-top: 4px;
    }

    .legend-overlay {
        position: absolute;
        bottom: 16px;
        right: 16px;
        z-index: 800;
        background: rgba(17,22,31,0.92);
        border: 1px solid var(--line);
        border-radius: 4px;
        padding: 10px 14px;
        font-size: 11px;
        color: var(--text-mid);
        backdrop-filter: blur(6px);
    }
    .legend-item { display: flex; align-items: center; gap: 7px; margin-bottom: 5px; }
    .legend-item:last-child { margin-bottom: 0; }
    .legend-dot { width: 8px; height: 8px; border-radius: 2px; display: inline-block; }

    .locate-btn {
        position: absolute;
        bottom: 16px;
        left: 16px;
        z-index: 800;
        width: 36px; height: 36px;
        background: rgba(17,22,31,0.92);
        border: 1px solid var(--line);
        border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        color: var(--text-mid);
        backdrop-filter: blur(6px);
    }
    .locate-btn:hover { color: var(--amber); border-color: var(--amber); }

    #map-loading {
        position: absolute;
        inset: 0;
        z-index: 1500;
        background: var(--void);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        color: var(--text-dim);
        font-size: 12px;
        font-family: 'JetBrains Mono', monospace;
        transition: opacity .4s ease;
    }
    .scan-line {
        width: 120px; height: 2px;
        background: var(--line);
        position: relative;
        overflow: hidden;
    }
    .scan-line::after {
        content: "";
        position: absolute;
        top: 0; left: -40%;
        width: 40%; height: 100%;
        background: var(--amber);
        animation: scan 1.1s ease-in-out infinite;
    }
    @keyframes scan { 0% { left: -40%; } 100% { left: 100%; } }

    /* Leaflet overrides */
    .leaflet-popup-content-wrapper {
        background: var(--surface-raised) !important;
        color: var(--text) !important;
        border: 1px solid var(--line);
        border-radius: 4px;
    }
    .leaflet-popup-tip { background: var(--surface-raised) !important; border: 1px solid var(--line); }
    .leaflet-container a.leaflet-popup-close-button { color: var(--text-dim) !important; }
    .leaflet-control-attribution { background: rgba(10,14,20,0.7) !important; color: var(--text-dim) !important; }
    .leaflet-control-attribution a { color: var(--text-mid) !important; }
    .leaflet-control-zoom { border: none !important; }
    .leaflet-control-zoom a {
        background: var(--surface-raised) !important;
        color: var(--text) !important;
        border: 1px solid var(--line) !important;
    }
    .leaflet-control-zoom a:hover { background: var(--amber-dim) !important; color: var(--amber) !important; }

    .marker-cluster-small, .marker-cluster-medium, .marker-cluster-large {
        background: rgba(244,163,64,0.18) !important;
    }
    .marker-cluster-small div, .marker-cluster-medium div, .marker-cluster-large div {
        background: var(--amber) !important;
        color: var(--void) !important;
        font-weight: 700;
        font-family: 'JetBrains Mono', monospace;
    }

    .popup-school-title {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 13.5px;
        margin-bottom: 8px;
        padding-bottom: 8px;
        border-bottom: 1px solid var(--line);
    }
    .popup-row {
        display: flex; justify-content: space-between;
        font-size: 11.5px; padding: 3px 0;
        gap: 14px;
    }
    .popup-row .k { color: var(--text-dim); }
    .popup-row .v { color: var(--text); font-weight: 600; text-align: right; }
    .gap-meter {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid var(--line);
    }
    .gap-meter .top-line { display: flex; justify-content: space-between; font-size: 10px; color: var(--text-dim); margin-bottom: 4px; font-family: 'JetBrains Mono', monospace; }
    .gap-meter .track { height: 5px; background: var(--line); border-radius: 3px; overflow: hidden; }
    .gap-meter .fill { height: 100%; border-radius: 3px; }

    @media (max-width: 900px) {
        #map-wrapper { flex-direction: column; height: auto; }
        .gis-dock { width: 100%; max-height: 320px; overflow-y: auto; }
        .map-area { height: 460px; }
    }

    /* pindah posisi zoom control */
    .leaflet-control-zoom {
        margin-top: 70px !important;
    }
</style>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold text-white mb-1">Peta Distribusi Spasial Sekolah di Kab. Kendal</h2>
        <p class="text-white-50">Alat pemetaan untuk mendeteksi kesenjangan infrastruktur pendidikan antar wilayah.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div id="map-wrapper">

            <div id="map-loading">
                <div class="scan-line"></div>
                <span>MEMUAT DATA SPASIAL...</span>
            </div>

            <!-- DOCK KIRI -->
            <div class="gis-dock">
                <div class="dock-header">
                    <span class="label">Kab. Kendal &middot; GIS</span>
                    <h5>Peta Sekolah</h5>
                </div>

                <div class="dock-search">
                    <div class="dock-search-input-wrap">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
                        <input type="text" id="school-search" placeholder="Cari sekolah / kecamatan" autocomplete="off">
                    </div>
                    <div id="search-results"></div>
                </div>

                <div class="dock-section">
                    <span class="label">Topografi</span>
                    <div class="filter-row" id="zone-filter">
                        <div class="filter-opt active" data-zone="all">
                            <div class="left"><span class="swatch" style="background:#9AA4B2;"></span>Semua wilayah</div>
                            <span class="count" id="count-all">0</span>
                        </div>
                        <div class="filter-opt" data-zone="kota">
                            <div class="left"><span class="swatch" style="background:#3B82F6;"></span>Kota</div>
                            <span class="count" id="count-kota">0</span>
                        </div>
                        <div class="filter-opt" data-zone="pesisir">
                            <div class="left"><span class="swatch" style="background:#4FC3D9;"></span>Pesisir</div>
                            <span class="count" id="count-pesisir">0</span>
                        </div>
                        <div class="filter-opt" data-zone="pegunungan">
                            <div class="left"><span class="swatch" style="background:#3DBE7A;"></span>Pegunungan</div>
                            <span class="count" id="count-pegunungan">0</span>
                        </div>
                    </div>
                </div>

                <div class="dock-section">
                    <span class="label">Kondisi bangunan</span>
                    <div class="condition-bars">
                        <div class="condition-bar-row">
                            <div class="top-line"><span>Baik</span><span class="val" id="stat-baik">0</span></div>
                            <div class="bar-track"><div class="bar-fill baik" id="bar-baik" style="width:0%"></div></div>
                        </div>
                        <div class="condition-bar-row">
                            <div class="top-line"><span>Rusak ringan</span><span class="val" id="stat-rusak-ringan">0</span></div>
                            <div class="bar-track"><div class="bar-fill ringan" id="bar-ringan" style="width:0%"></div></div>
                        </div>
                        <div class="condition-bar-row">
                            <div class="top-line"><span>Rusak berat</span><span class="val" id="stat-rusak-berat">0</span></div>
                            <div class="bar-track"><div class="bar-fill berat" id="bar-berat" style="width:0%"></div></div>
                        </div>
                    </div>
                </div>

                <div class="dock-section">
                    <span class="label">Tampilan layer</span>
                    <div class="toggle-row">
                        <span>Kelompokkan marker</span>
                        <label class="switch"><input type="checkbox" id="toggle-cluster" checked><span class="switch-slider"></span></label>
                    </div>
                    <div class="toggle-row">
                        <span>Heatmap kepadatan</span>
                        <label class="switch"><input type="checkbox" id="toggle-heatmap"><span class="switch-slider"></span></label>
                    </div>
                </div>

                <div class="dock-section" style="border-bottom:none;">
                    <span class="label">Peta dasar</span>
                    <div class="basemap-row">
                        <div class="basemap-btn active" data-basemap="dark">GELAP</div>
                        <div class="basemap-btn" data-basemap="satellite">SATELIT</div>
                        <div class="basemap-btn" data-basemap="light">TERANG</div>
                    </div>
                </div>

                <div class="dock-footer" id="locate-btn-dock">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg>
                    Temukan lokasi saya
                </div>
            </div>

            <!-- AREA PETA -->
            <div class="map-area">
                <div class="stat-strip">
                    <div class="stat-cell"><div class="n accent" id="stat-total">0</div><div class="l">Sekolah terdata</div></div>
                    <div class="stat-cell"><div class="n" id="stat-internet-ok">0</div><div class="l">Akses internet baik</div></div>
                    <div class="stat-cell"><div class="n" id="stat-gap">0%</div><div class="l">Tingkat kesenjangan</div></div>
                </div>

                <div id="map"></div>

                <div class="locate-btn" id="locate-btn" title="Temukan lokasi saya">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3"/></svg>
                </div>

                <div class="legend-overlay">
                    <div class="legend-item"><span class="legend-dot" style="background:#3B82F6;"></span>Kota</div>
                    <div class="legend-item"><span class="legend-dot" style="background:#4FC3D9;"></span>Pesisir</div>
                    <div class="legend-item"><span class="legend-dot" style="background:#3DBE7A;"></span>Pegunungan</div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script src="https://unpkg.com/leaflet.heat@0.2.0/dist/leaflet-heat.js"></script>
<script>
(function () {
    // 1. INISIALISASI PETA
    var map = L.map('map', {
        zoomControl: true,
        attributionControl: true
    }).setView([-6.9850, 110.1500], 11);

    // 2. BASEMAP LAYERS
    var basemaps = {
        dark: L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
            subdomains: 'abcd', maxZoom: 20
        }),
        light: L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; OpenStreetMap contributors &copy; CARTO',
            subdomains: 'abcd', maxZoom: 20
        }),
        satellite: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri', maxZoom: 19
        })
    };
    basemaps.dark.addTo(map);

    // ✅ PERBAIKAN: fetch dipindah ke dalam IIFE, path dibenahi
        fetch('/data/kendalgeojson.geojson')
            .then(function(response) { return response.json(); })
            .then(function(geojsonData) {
                L.geoJSON(geojsonData, {
                    style: {
                        color: '#38bdf8',
                        weight: 2,
                        opacity: 0.9,
                        fillColor: '#0ea5e9',
                        fillOpacity: 0.07,
                        interactive: false
                    }
                }).addTo(map);
                console.log("Batas Kendal berhasil dimuat.");
            })
            .catch(function(error) {
                console.error("Gagal memuat GeoJSON:", error);
            });

    document.querySelectorAll('.basemap-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.basemap-btn').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            Object.values(basemaps).forEach(function (layer) { map.removeLayer(layer); });
            basemaps[btn.dataset.basemap].addTo(map);
        });
    });

    // ============================================================
    // 3. LAYER GROUPS
    // ============================================================
    var clusterGroup = L.markerClusterGroup({ spiderfyOnMaxZoom: true, showCoverageOnHover: false, maxClusterRadius: 50 });
    var plainGroup = L.layerGroup();
    var heatLayer = null;

    var allMarkers = [];
    var currentZone = 'all';

    var zoneColors = { kota: '#3B82F6', pesisir: '#4FC3D9', pegunungan: '#3DBE7A' };

    function conditionClass(cond) {
        if (!cond) return 'baik';
        var c = cond.toLowerCase();
        if (c.indexOf('berat') !== -1) return 'berat';
        if (c.indexOf('ringan') !== -1) return 'ringan';
        return 'baik';
    }

    // skor kesenjangan sederhana 0-100: makin tinggi makin tertinggal
    function gapScore(props) {
        var score = 0;
        var cond = conditionClass(props.condition);
        if (cond === 'berat') score += 50;
        else if (cond === 'ringan') score += 25;

        var internet = (props.internet || '').toLowerCase();
        if (internet.indexOf('tidak') !== -1 || internet.indexOf('belum') !== -1) score += 40;
        else if (internet.indexOf('lambat') !== -1 || internet.indexOf('terbatas') !== -1) score += 20;

        return Math.min(score, 100);
    }

    function gapColor(score) {
        if (score >= 60) return '#E2483D';
        if (score >= 30) return '#F4A340';
        return '#3DBE7A';
    }

    function buildPopup(props) {
        var zone = props.zone || 'kota';
        var color = zoneColors[zone] || '#3B82F6';
        var score = gapScore(props);
        return `
            <div style="min-width:220px;">
                <div class="popup-school-title" style="color:${color};">${props.name}</div>
                <div class="popup-row"><span class="k">Jenjang</span><span class="v">${props.level}</span></div>
                <div class="popup-row"><span class="k">Kecamatan</span><span class="v">${props.district}</span></div>
                <div class="popup-row"><span class="k">Topografi</span><span class="v" style="text-transform:capitalize;">${zone}</span></div>
                <div class="popup-row"><span class="k">Internet</span><span class="v">${props.internet}</span></div>
                <div class="popup-row"><span class="k">Kondisi</span><span class="v">${props.condition}</span></div>
                <div class="popup-row"><span class="k">Siswa / Guru</span><span class="v">${props.students} / ${props.teachers}</span></div>
                <div class="gap-meter">
                    <div class="top-line"><span>INDEKS KESENJANGAN</span><span>${score}/100</span></div>
                    <div class="track"><div class="fill" style="width:${score}%; background:${gapColor(score)};"></div></div>
                </div>
            </div>
        `;
    }

    function makeCircleMarker(feature, latlng) {
        var zone = feature.properties.zone || 'kota';
        var color = zoneColors[zone] || '#3B82F6';
        var marker = L.circleMarker(latlng, {
            radius: 7,
            fillColor: color,
            color: '#0A0E14',
            weight: 1.5,
            opacity: 1,
            fillOpacity: 0.9
        });
        marker.bindPopup(buildPopup(feature.properties));
        marker.on('mouseover', function () { this.setStyle({ radius: 11 }); });
        marker.on('mouseout', function () { this.setStyle({ radius: 7 }); });
        return marker;
    }

    // ============================================================
    // 4. RENDER MARKER SESUAI FILTER
    // ============================================================
    function renderMarkers() {
        clusterGroup.clearLayers();
        plainGroup.clearLayers();

        var filtered = allMarkers.filter(function (item) {
            return currentZone === 'all' || item.feature.properties.zone === currentZone;
        });

        var useCluster = document.getElementById('toggle-cluster').checked;

        filtered.forEach(function (item) {
            var marker = makeCircleMarker(item.feature, item.latlng);
            if (useCluster) clusterGroup.addLayer(marker);
            else plainGroup.addLayer(marker);
        });

        if (useCluster) {
            if (!map.hasLayer(clusterGroup)) map.addLayer(clusterGroup);
            if (map.hasLayer(plainGroup)) map.removeLayer(plainGroup);
        } else {
            if (!map.hasLayer(plainGroup)) map.addLayer(plainGroup);
            if (map.hasLayer(clusterGroup)) map.removeLayer(clusterGroup);
        }

        updateStats(filtered);
        updateHeatmap(filtered);
    }

    function updateStats(filtered) {
        var zoneCounts = { kota: 0, pesisir: 0, pegunungan: 0 };
        var condCounts = { baik: 0, ringan: 0, berat: 0 };
        var internetOk = 0;
        var totalGap = 0;

        filtered.forEach(function (item) {
            var p = item.feature.properties;
            var z = p.zone;
            if (zoneCounts[z] !== undefined) zoneCounts[z]++;

            condCounts[conditionClass(p.condition)]++;

            var internet = (p.internet || '').toLowerCase();
            if (internet.indexOf('tidak') === -1 && internet.indexOf('belum') === -1) internetOk++;

            totalGap += gapScore(p);
        });

        var total = filtered.length || 1;

        document.getElementById('count-all').textContent = filtered.length;
        document.getElementById('count-kota').textContent = zoneCounts.kota;
        document.getElementById('count-pesisir').textContent = zoneCounts.pesisir;
        document.getElementById('count-pegunungan').textContent = zoneCounts.pegunungan;

        document.getElementById('stat-baik').textContent = condCounts.baik;
        document.getElementById('stat-rusak-ringan').textContent = condCounts.ringan;
        document.getElementById('stat-rusak-berat').textContent = condCounts.berat;

        document.getElementById('bar-baik').style.width = (condCounts.baik / total * 100) + '%';
        document.getElementById('bar-ringan').style.width = (condCounts.ringan / total * 100) + '%';
        document.getElementById('bar-berat').style.width = (condCounts.berat / total * 100) + '%';

        document.getElementById('stat-total').textContent = filtered.length;
        document.getElementById('stat-internet-ok').textContent = internetOk;
        document.getElementById('stat-gap').textContent = Math.round(totalGap / total) + '%';
    }

    function updateHeatmap(filtered) {
        var enabled = document.getElementById('toggle-heatmap').checked;
        if (heatLayer) { map.removeLayer(heatLayer); heatLayer = null; }
        if (enabled) {
            var points = filtered.map(function (item) {
                var score = gapScore(item.feature.properties);
                return [item.latlng.lat, item.latlng.lng, 0.3 + (score / 100) * 0.7];
            });
            heatLayer = L.heatLayer(points, {
                radius: 28, blur: 22, maxZoom: 14,
                gradient: { 0.2: '#3DBE7A', 0.5: '#F4A340', 1: '#E2483D' }
            }).addTo(map);
        }
    }

    // ============================================================
    // 5. EVENT: FILTER ZONA
    // ============================================================
    document.querySelectorAll('#zone-filter .filter-opt').forEach(function (opt) {
        opt.addEventListener('click', function () {
            document.querySelectorAll('#zone-filter .filter-opt').forEach(function (o) { o.classList.remove('active'); });
            opt.classList.add('active');
            currentZone = opt.dataset.zone;
            renderMarkers();
        });
    });

    document.getElementById('toggle-cluster').addEventListener('change', renderMarkers);
    document.getElementById('toggle-heatmap').addEventListener('change', renderMarkers);

    // ============================================================
    // 6. LOCATE ME
    // ============================================================
    function doLocate() { map.locate({ setView: true, maxZoom: 14 }); }
    document.getElementById('locate-btn').addEventListener('click', doLocate);
    document.getElementById('locate-btn-dock').addEventListener('click', doLocate);

    map.on('locationfound', function (e) {
        L.circleMarker(e.latlng, {
            radius: 8, fillColor: '#E2483D', color: '#0A0E14', weight: 2, fillOpacity: 0.95
        }).addTo(map).bindPopup('Lokasi Anda saat ini').openPopup();
    });
    map.on('locationerror', function () {
        alert('Tidak dapat menemukan lokasi Anda. Pastikan izin lokasi diaktifkan.');
    });

    // ============================================================
    // 7. SEARCH BOX
    // ============================================================
    var searchInput = document.getElementById('school-search');
    var searchResultsBox = document.getElementById('search-results');

    searchInput.addEventListener('input', function () {
        var q = searchInput.value.trim().toLowerCase();
        if (q.length < 2) {
            searchResultsBox.style.display = 'none';
            searchResultsBox.innerHTML = '';
            return;
        }

        var matches = allMarkers.filter(function (item) {
            var p = item.feature.properties;
            return (p.name && p.name.toLowerCase().indexOf(q) !== -1) ||
                   (p.district && p.district.toLowerCase().indexOf(q) !== -1);
        }).slice(0, 8);

        if (matches.length === 0) {
            searchResultsBox.innerHTML = '<div class="search-result-item">Tidak ditemukan</div>';
        } else {
            searchResultsBox.innerHTML = matches.map(function (item, idx) {
                var p = item.feature.properties;
                return `<div class="search-result-item" data-idx="${idx}">${p.name}<small>${p.district} &middot; ${p.level}</small></div>`;
            }).join('');

            searchResultsBox.querySelectorAll('.search-result-item').forEach(function (el, idx) {
                el.addEventListener('click', function () {
                    var item = matches[idx];
                    map.flyTo(item.latlng, 16, { duration: 1.1 });
                    setTimeout(function () { item.marker.openPopup(); }, 1200);
                    searchResultsBox.style.display = 'none';
                    searchInput.value = item.feature.properties.name;
                });
            });
        }

        searchResultsBox.style.display = 'block';
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.dock-search')) {
            searchResultsBox.style.display = 'none';
        }
    });

    // ============================================================
    // 8. MUAT DATA GEOJSON
    // ============================================================
    fetch("{{ route('api.schools') }}")
        .then(function (response) { return response.json(); })
        .then(function (data) {
            var features = data.features || [];

            features.forEach(function (feature) {
                var coords = feature.geometry.coordinates;
                var latlng = L.latLng(coords[1], coords[0]);
                var marker = makeCircleMarker(feature, latlng);
                allMarkers.push({ feature: feature, latlng: latlng, marker: marker });
            });

            renderMarkers();

            var loadingEl = document.getElementById('map-loading');
            loadingEl.style.opacity = '0';
            setTimeout(function () { loadingEl.style.display = 'none'; }, 400);
        })
        .catch(function (error) {
            console.error('Gagal memuat data spasial:', error);
            var loadingEl = document.getElementById('map-loading');
            loadingEl.innerHTML = '<span style="color:#E2483D;">Gagal memuat data sekolah. Muat ulang halaman.</span>';
        });

})();
</script>
@endsection
