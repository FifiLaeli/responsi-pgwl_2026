@extends('layouts.app')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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

    .admin-wrap {
        font-family: 'Inter', sans-serif;
        color: var(--text);
        display: grid;
        grid-template-columns: 240px 1fr;
        gap: 22px;
        align-items: start;
    }

    /* ============ SIDEBAR DOCK (sama seperti halaman admin lain) ============ */
    .admin-dock {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        overflow: hidden;
        position: sticky;
        top: 20px;
    }
    .admin-dock-head { padding: 16px 18px; border-bottom: 1px solid var(--line); }
    .admin-dock-head .label {
        font-family: 'JetBrains Mono', monospace;
        font-size: 9.5px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--text-dim);
    }
    .admin-dock-head h6 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 0.92rem;
        color: var(--text);
        margin: 5px 0 0;
    }
    .admin-dock-nav { padding: 10px; }
    .admin-dock-nav a {
        display: flex; align-items: center; gap: 10px;
        padding: 10px 12px; border-radius: 3px;
        color: var(--text-mid); text-decoration: none;
        font-size: 13px; font-weight: 500; margin-bottom: 2px;
        transition: all .15s ease; border: 1px solid transparent;
    }
    .admin-dock-nav a svg { flex-shrink: 0; opacity: 0.75; }
    .admin-dock-nav a:hover { background: var(--surface-raised); color: var(--text); }
    .admin-dock-nav a.is-active {
        background: var(--amber-dim); color: var(--amber);
        border-color: rgba(244,163,64,0.25);
    }
    .admin-dock-nav a.is-active svg { opacity: 1; }
    .admin-dock-foot {
        padding: 14px 18px; border-top: 1px solid var(--line);
        font-family: 'JetBrains Mono', monospace; font-size: 10px; color: var(--text-dim);
        display: flex; align-items: center; gap: 6px;
    }
    .admin-dock-foot .dot { width: 5px; height: 5px; border-radius: 50%; background: var(--green); box-shadow: 0 0 6px rgba(61,190,122,0.6); }

    /* ============ HEADER ============ */
    .reports-header .eyebrow {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--amber);
        font-weight: 600;
        display: flex; align-items: center; gap: 8px;
        margin-bottom: 10px;
    }
    .reports-header .eyebrow::before { content: ""; width: 6px; height: 6px; background: var(--amber); border-radius: 1px; }
    .reports-header h1 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 800;
        font-size: 1.5rem;
        color: var(--text);
        margin: 0 0 6px;
    }
    .reports-header p { color: var(--text-mid); font-size: 0.88rem; margin: 0 0 20px; }

    .alert-success-custom {
        background: rgba(61,190,122,0.1);
        border: 1px solid rgba(61,190,122,0.3);
        color: var(--green);
        border-radius: 4px;
        padding: 12px 16px;
        font-size: 13px;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* ============ STATUS FILTER TABS ============ */
    .status-tabs {
        display: flex;
        gap: 6px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }
    .status-tab {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 9px 14px;
        border-radius: 4px;
        border: 1px solid var(--line);
        background: var(--surface);
        color: var(--text-mid);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        transition: all .15s ease;
        user-select: none;
    }
    .status-tab .ct {
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        background: var(--void);
        padding: 1px 7px;
        border-radius: 999px;
        color: var(--text-dim);
    }
    .status-tab:hover { color: var(--text); }
    .status-tab.active { background: var(--surface-raised); color: var(--text); border-color: var(--tab-color); }
    .status-tab.active .ct { color: var(--tab-color); background: color-mix(in srgb, var(--tab-color) 16%, transparent); }

    /* ============ REPORT CARD ============ */
    .report-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        margin-bottom: 14px;
        overflow: hidden;
        transition: border-color .15s ease;
    }
    .report-card:hover { border-color: #2E3B4E; }
    .report-card.is-hidden { display: none; }

    .report-card-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        padding: 18px 20px 14px;
        border-bottom: 1px solid var(--line);
    }
    .report-card-top h5 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 1rem;
        color: var(--text);
        margin: 0 0 4px;
    }
    .report-card-top .meta {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        color: var(--text-dim);
    }

    .status-pill {
        font-size: 10px;
        font-family: 'JetBrains Mono', monospace;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 999px;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .status-pill.pending { background: rgba(226,72,61,0.14); color: var(--red); }
    .status-pill.process { background: var(--amber-dim); color: var(--amber); }
    .status-pill.resolved { background: rgba(61,190,122,0.14); color: var(--green); }

    .report-card-body { padding: 16px 20px; }
    .report-desc { font-size: 13px; color: var(--text-mid); line-height: 1.6; margin: 0 0 14px; }

    .report-location-row {
        display: grid;
        grid-template-columns: 1fr 160px;
        gap: 14px;
        margin-bottom: 16px;
    }
    .coord-display {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: var(--text-mid);
    }
    .coord-display code {
        background: var(--void);
        border: 1px solid var(--line);
        color: var(--cyan-soft);
        padding: 4px 9px;
        border-radius: 3px;
        font-family: 'JetBrains Mono', monospace;
        font-size: 11.5px;
    }
    .mini-map-thumb {
        height: 90px;
        border-radius: 3px;
        border: 1px solid var(--line);
        overflow: hidden;
    }
    .no-coord-note {
        font-size: 11.5px;
        color: var(--text-dim);
        font-style: italic;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    /* ============ UPDATE STATUS FORM ============ */
    .status-update-form {
        display: flex;
        gap: 10px;
        align-items: center;
        padding-top: 14px;
        border-top: 1px dashed var(--line);
        flex-wrap: wrap;
    }
    .status-select {
        background: var(--void);
        border: 1px solid var(--line);
        color: var(--text);
        border-radius: 3px;
        padding: 8px 12px;
        font-size: 12.5px;
        font-family: 'Inter', sans-serif;
        flex-shrink: 0;
    }
    .status-select:focus { outline: none; border-color: var(--amber); }

    .btn-update-status {
        background: var(--amber);
        color: var(--void);
        border: none;
        border-radius: 3px;
        padding: 8px 16px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all .15s ease;
    }
    .btn-update-status:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(244,163,64,0.22); }

    .empty-state-panel {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        text-align: center;
        padding: 48px 20px;
        color: var(--text-dim);
        font-size: 13px;
    }

    .leaflet-control-attribution { display: none !important; }

    @media (max-width: 900px) {
        .admin-wrap { grid-template-columns: 1fr; }
        .admin-dock { position: static; }
        .report-location-row { grid-template-columns: 1fr; }
    }
</style>
@endsection

@section('content')
<div class="admin-wrap">

    <!-- SIDEBAR DOCK -->
    <div class="admin-dock">
        <div class="admin-dock-head">
            <span class="label">Backoffice</span>
            <h6>Dinas Pendidikan</h6>
        </div>
        <div class="admin-dock-nav">
            <a href="{{ route('admin.dashboard') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                Ringkasan utama
            </a>
            <a href="{{ route('admin.schools.index') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 9 12 5 2 9l10 4 10-4v6"/><path d="M6 10.6V16c0 1 4 3 6 3s6-2 6-3v-5.4"/></svg>
                Data sekolah
            </a>
            <a href="{{ route('admin.reports.index') }}" class="is-active">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                Verifikasi pengaduan
            </a>
        </div>
        <div class="admin-dock-foot"><span class="dot"></span> SESI AKTIF</div>
    </div>

    <!-- MAIN -->
    <div>
        <div class="reports-header">
            <span class="eyebrow">Verifikasi Pengaduan Warga</span>
            <h1>Antrian validasi laporan</h1>
            <p>Tinjau laporan kerusakan sarpras dari masyarakat dan perbarui status penindakannya.</p>
        </div>

        @if(session('success'))
            <div class="alert-success-custom">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- STATUS FILTER TABS -->
        <div class="status-tabs" id="status-tabs">
            <div class="status-tab active" data-filter-status="all" style="--tab-color:#F4A340;">
                Semua <span class="ct" id="ct-all">{{ $reports->count() }}</span>
            </div>
            <div class="status-tab" data-filter-status="pending" style="--tab-color:#E2483D;">
                Pending <span class="ct" id="ct-pending">{{ $reports->where('status', 'pending')->count() }}</span>
            </div>
            <div class="status-tab" data-filter-status="process" style="--tab-color:#F4A340;">
                Diproses <span class="ct" id="ct-process">{{ $reports->where('status', 'process')->count() }}</span>
            </div>
            <div class="status-tab" data-filter-status="resolved" style="--tab-color:#3DBE7A;">
                Selesai <span class="ct" id="ct-resolved">{{ $reports->where('status', 'resolved')->count() }}</span>
            </div>
        </div>

        <!-- REPORT LIST -->
        <div id="report-list">
            @forelse($reports as $report)
            <div class="report-card" data-status="{{ $report->status }}">
                <div class="report-card-top">
                    <div>
                        <h5>{{ $report->title }}</h5>
                        <span class="meta">DILAPORKAN {{ $report->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>
                    <span class="status-pill {{ $report->status }}">{{ strtoupper($report->status) }}</span>
                </div>

                <div class="report-card-body">
                    <p class="report-desc">{{ $report->description }}</p>

                    <div class="report-location-row">
                        @if($report->coordinates)
                            <div class="coord-display">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 1 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                Koordinat lokasi: <code>{{ $report->coordinates }}</code>
                            </div>
                            <div class="mini-map-thumb" id="mini-map-{{ $report->id }}" data-coords="{{ $report->coordinates }}"></div>
                        @else
                            <div class="no-coord-note">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
                                Tidak ada koordinat lokasi yang disertakan dalam laporan ini.
                            </div>
                        @endif
                    </div>

                    <form action="{{ route('admin.reports.updateStatus', $report->id) }}" method="POST" class="status-update-form">
                        @csrf
                        @method('PATCH')
                        <select name="status" class="status-select">
                            <option value="pending" {{ $report->status == 'pending' ? 'selected' : '' }}>Tetapkan pending</option>
                            <option value="process" {{ $report->status == 'process' ? 'selected' : '' }}>Proses perbaikan</option>
                            <option value="resolved" {{ $report->status == 'resolved' ? 'selected' : '' }}>Selesai diperbaiki</option>
                        </select>
                        <button type="submit" class="btn-update-status">Update status</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="empty-state-panel">
                Tidak ada laporan kerusakan sarpras yang masuk dari warga.
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function () {
    // ============ FILTER TABS ============
    var tabs = document.querySelectorAll('#status-tabs .status-tab');
    var cards = document.querySelectorAll('#report-list .report-card');

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.classList.remove('active'); });
            tab.classList.add('active');
            var filter = tab.dataset.filterStatus;

            cards.forEach(function (card) {
                var visible = filter === 'all' || card.dataset.status === filter;
                card.classList.toggle('is-hidden', !visible);
            });
        });
    });

    // ============ MINI MAP THUMBNAILS ============
    document.querySelectorAll('[id^="mini-map-"]').forEach(function (el) {
        var raw = el.dataset.coords;
        if (!raw) return;

        var parts = raw.split(',').map(function (s) { return parseFloat(s.trim()); });
        if (parts.length !== 2 || isNaN(parts[0]) || isNaN(parts[1])) return;

        var map = L.map(el.id, {
            zoomControl: false,
            attributionControl: false,
            dragging: false,
            scrollWheelZoom: false,
            doubleClickZoom: false
        }).setView([parts[0], parts[1]], 14);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            subdomains: 'abcd', maxZoom: 18
        }).addTo(map);

        L.circleMarker([parts[0], parts[1]], {
            radius: 7,
            fillColor: '#F4A340',
            color: '#0A0E14',
            weight: 1.5,
            fillOpacity: 0.95
        }).addTo(map);
    });
})();
</script>
@endsection
