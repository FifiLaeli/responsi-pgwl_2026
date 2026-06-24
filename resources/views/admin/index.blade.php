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

    .admin-wrap {
        font-family: 'Inter', sans-serif;
        color: var(--text);
        display: grid;
        grid-template-columns: 240px 1fr;
        gap: 22px;
        align-items: start;
    }

    /* ============ SIDEBAR DOCK ============ */
    .admin-dock {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        overflow: hidden;
        position: sticky;
        top: 20px;
    }
    .admin-dock-head {
        padding: 16px 18px;
        border-bottom: 1px solid var(--line);
    }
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
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 3px;
        color: var(--text-mid);
        text-decoration: none;
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 2px;
        transition: all .15s ease;
        border: 1px solid transparent;
    }
    .admin-dock-nav a svg { flex-shrink: 0; opacity: 0.75; }
    .admin-dock-nav a:hover { background: var(--surface-raised); color: var(--text); }
    .admin-dock-nav a.is-active {
        background: var(--amber-dim);
        color: var(--amber);
        border-color: rgba(244,163,64,0.25);
    }
    .admin-dock-nav a.is-active svg { opacity: 1; }

    .admin-dock-foot {
        padding: 14px 18px;
        border-top: 1px solid var(--line);
        font-family: 'JetBrains Mono', monospace;
        font-size: 10px;
        color: var(--text-dim);
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .admin-dock-foot .dot { width: 5px; height: 5px; border-radius: 50%; background: var(--green); box-shadow: 0 0 6px rgba(61,190,122,0.6); }

    /* ============ MAIN ============ */
    .admin-header { margin-bottom: 22px; }
    .admin-header .eyebrow {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--amber);
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }
    .admin-header .eyebrow::before { content: ""; width: 6px; height: 6px; background: var(--amber); border-radius: 1px; }
    .admin-header h1 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 800;
        font-size: 1.7rem;
        color: var(--text);
        margin: 0 0 6px;
    }
    .admin-header p { color: var(--text-mid); font-size: 0.94rem; margin: 0; }

    /* ============ METRIC CARDS ============ */
    .metric-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 22px;
    }
    .metric-card {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        padding: 20px;
        position: relative;
        transition: transform .15s ease, border-color .15s ease;
    }
    .metric-card:hover { transform: translateY(-2px); border-color: #2E3B4E; }

    .metric-card .top-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 14px;
    }
    .metric-card .l {
        font-family: 'JetBrains Mono', monospace;
        font-size: 9.5px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-dim);
        max-width: 140px;
        line-height: 1.4;
    }
    .metric-card .badge-ico {
        width: 32px; height: 32px;
        border-radius: 4px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .metric-card .n {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 800;
        font-size: 2rem;
        line-height: 1;
        color: var(--text);
        margin-bottom: 4px;
    }
    .metric-card .trend {
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        color: var(--text-dim);
        margin-bottom: 14px;
    }
    .metric-card .cta {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        padding-top: 12px;
        border-top: 1px solid var(--line);
        width: 100%;
    }

    .metric-card.tone-neutral .badge-ico { background: rgba(59,130,246,0.14); color: var(--blue); }
    .metric-card.tone-neutral .cta { color: var(--blue); }

    .metric-card.tone-critical .n { color: var(--red); }
    .metric-card.tone-critical .badge-ico { background: rgba(226,72,61,0.14); color: var(--red); }
    .metric-card.tone-critical .cta { color: var(--red); }

    .metric-card.tone-progress .badge-ico { background: var(--amber-dim); color: var(--amber); }
    .metric-card.tone-progress .cta { color: var(--amber); }

    /* ============ ACTIVITY FEED ============ */
    .panel {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        padding: 20px 22px;
    }
    .panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }
    .panel-head h5 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 0.98rem;
        color: var(--text);
        margin: 0;
    }
    .panel-head a {
        font-size: 11.5px;
        color: var(--amber);
        text-decoration: none;
        font-weight: 600;
    }

    .activity-row {
        display: flex;
        gap: 14px;
        padding: 13px 0;
        border-top: 1px solid var(--line);
        align-items: flex-start;
    }
    .activity-row:first-child { border-top: none; padding-top: 0; }

    .activity-dot {
        width: 8px; height: 8px;
        border-radius: 2px;
        flex-shrink: 0;
        margin-top: 5px;
    }
    .activity-row.status-pending .activity-dot { background: var(--red); }
    .activity-row.status-process .activity-dot { background: var(--amber); }
    .activity-row.status-done .activity-dot { background: var(--green); }

    .activity-row .body { flex: 1; min-width: 0; }
    .activity-row .title { font-size: 13px; color: var(--text); font-weight: 600; }
    .activity-row .meta {
        font-size: 11.5px;
        color: var(--text-dim);
        margin-top: 3px;
        font-family: 'JetBrains Mono', monospace;
    }
    .activity-row .status-pill {
        font-size: 10px;
        font-family: 'JetBrains Mono', monospace;
        text-transform: uppercase;
        padding: 3px 8px;
        border-radius: 999px;
        flex-shrink: 0;
        font-weight: 600;
    }
    .status-pill.pending { background: rgba(226,72,61,0.14); color: var(--red); }
    .status-pill.process { background: var(--amber-dim); color: var(--amber); }
    .status-pill.done { background: rgba(61,190,122,0.14); color: var(--green); }

    .empty-feed {
        text-align: center;
        padding: 30px 0;
        color: var(--text-dim);
        font-size: 12.5px;
    }

    @media (max-width: 900px) {
        .admin-wrap { grid-template-columns: 1fr; }
        .admin-dock { position: static; }
        .metric-grid { grid-template-columns: 1fr; }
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
            <a href="{{ route('admin.dashboard') }}" class="is-active">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>
                Ringkasan utama
            </a>
            <a href="{{ route('admin.schools.index') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 9 12 5 2 9l10 4 10-4v6"/><path d="M6 10.6V16c0 1 4 3 6 3s6-2 6-3v-5.4"/></svg>
                Data sekolah
            </a>
            <a href="{{ route('admin.reports.index') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                Verifikasi pengaduan
            </a>
        </div>
        <div class="admin-dock-foot">
            <span class="dot"></span> SESI AKTIF
        </div>
    </div>

    <!-- MAIN -->
    <div>
        <div class="admin-header">
            <span class="eyebrow">Panel Kendali</span>
            <h1>Ringkasan operasional</h1>
            <p>Monitoring ketimpangan fasilitas pendidikan Kabupaten Kendal, diperbarui hari ini.</p>
        </div>

        <!-- METRIC CARDS -->
        <div class="metric-grid">
            <div class="metric-card tone-neutral">
                <div class="top-row">
                    <span class="l">TOTAL SEKOLAH TERDATA</span>
                    <span class="badge-ico">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 9 12 5 2 9l10 4 10-4v6"/><path d="M6 10.6V16c0 1 4 3 6 3s6-2 6-3v-5.4"/></svg>
                    </span>
                </div>
                <div class="n">{{ $totalSchools }}</div>
                <div class="trend">Mencakup zona kota, pesisir &amp; pegunungan</div>
                <a href="{{ route('admin.schools.index') }}" class="cta">
                    Kelola data sekolah
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="metric-card tone-critical">
                <div class="top-row">
                    <span class="l">ADUAN BELUM DITINJAU</span>
                    <span class="badge-ico">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 9v4m0 4h.01M10.3 3.9 2.7 17a2 2 0 0 0 1.7 3h15.2a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
                    </span>
                </div>
                <div class="n">{{ $pendingReports }}</div>
                <div class="trend">Menunggu tindak lanjut tim</div>
                <a href="{{ route('admin.reports.index') }}" class="cta">
                    Verifikasi sekarang
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            </div>

            <div class="metric-card tone-progress">
                <div class="top-row">
                    <span class="l">ADUAN DALAM PROSES</span>
                    <span class="badge-ico">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
                    </span>
                </div>
                <div class="n">{{ $processedReports }}</div>
                <div class="trend">Sedang ditangani lapangan</div>
                <a href="{{ route('admin.reports.index') }}" class="cta">
                    Lihat progres
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- ACTIVITY FEED -->
        <div class="panel">
            <div class="panel-head">
                <h5>Aduan terbaru</h5>
                <a href="{{ route('admin.reports.index') }}">Lihat semua →</a>
            </div>

            @if(isset($recentReports) && count($recentReports) > 0)
                @foreach($recentReports as $report)
                    <div class="activity-row status-{{ $report->status ?? 'pending' }}">
                        <span class="activity-dot"></span>
                        <div class="body">
                            <div class="title">{{ $report->title }}</div>
                            <div class="meta">{{ $report->school_name ?? 'Lokasi tidak diketahui' }} &middot; {{ \Carbon\Carbon::parse($report->created_at)->diffForHumans() }}</div>
                        </div>
                        <span class="status-pill {{ $report->status ?? 'pending' }}">
                            {{ $report->status === 'done' ? 'Selesai' : ($report->status === 'process' ? 'Diproses' : 'Pending') }}
                        </span>
                    </div>
                @endforeach
            @else
                <div class="empty-feed">Belum ada aduan masuk untuk ditampilkan di sini.</div>
            @endif
        </div>
    </div>

</div>
@endsection
