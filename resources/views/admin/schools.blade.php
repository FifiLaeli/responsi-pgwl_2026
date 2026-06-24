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

    /* ============ SIDEBAR DOCK (sama seperti dashboard) ============ */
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
    .schools-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 20px;
    }
    .schools-header .eyebrow {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--amber);
        font-weight: 600;
        display: flex; align-items: center; gap: 8px;
        margin-bottom: 10px;
    }
    .schools-header .eyebrow::before { content: ""; width: 6px; height: 6px; background: var(--amber); border-radius: 1px; }
    .schools-header h1 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 800;
        font-size: 1.5rem;
        color: var(--text);
        margin: 0 0 4px;
    }
    .schools-header p { color: var(--text-mid); font-size: 0.88rem; margin: 0; }

    .btn-add-school {
        background: var(--amber);
        color: var(--void) !important;
        border: none;
        border-radius: 3px;
        padding: 10px 18px;
        font-weight: 700;
        font-size: 13px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        transition: all .15s ease;
    }
    .btn-add-school:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(244,163,64,0.25); }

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

    /* ============ TOOLBAR: search + filter ============ */
    .table-toolbar {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        padding: 14px 16px;
        margin-bottom: 16px;
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        align-items: center;
    }

    .search-box-table {
        display: flex;
        align-items: center;
        gap: 8px;
        background: var(--void);
        border: 1px solid var(--line);
        border-radius: 3px;
        padding: 8px 12px;
        flex: 1;
        min-width: 200px;
        max-width: 320px;
    }
    .search-box-table:focus-within { border-color: var(--amber); }
    .search-box-table svg { opacity: 0.5; flex-shrink: 0; }
    .search-box-table input {
        background: transparent;
        border: none;
        outline: none;
        color: var(--text);
        font-size: 13px;
        width: 100%;
        font-family: 'Inter', sans-serif;
    }
    .search-box-table input::placeholder { color: var(--text-dim); }

    .filter-pills { display: flex; gap: 6px; flex-wrap: wrap; }
    .filter-pill {
        font-size: 11.5px;
        font-family: 'JetBrains Mono', monospace;
        padding: 7px 12px;
        border-radius: 999px;
        border: 1px solid var(--line);
        background: var(--void);
        color: var(--text-dim);
        cursor: pointer;
        transition: all .15s ease;
        user-select: none;
        white-space: nowrap;
    }
    .filter-pill:hover { color: var(--text-mid); }
    .filter-pill.active { color: var(--text); border-color: var(--pill-color, var(--amber)); background: var(--surface-raised); }

    .toolbar-divider { width: 1px; height: 22px; background: var(--line); }

    .result-count {
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        color: var(--text-dim);
        margin-left: auto;
        white-space: nowrap;
    }
    .result-count .v { color: var(--amber); font-weight: 600; }

    /* ============ TABLE ============ */
    .table-panel {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        overflow: hidden;
    }

    .schools-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .schools-table thead th {
        text-align: left;
        font-family: 'JetBrains Mono', monospace;
        font-size: 10px;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--text-dim);
        padding: 13px 16px;
        background: var(--surface-raised);
        border-bottom: 1px solid var(--line);
    }
    .schools-table thead th.center { text-align: center; }

    .schools-table tbody td {
        padding: 13px 16px;
        border-bottom: 1px solid var(--line);
        color: var(--text-mid);
        vertical-align: middle;
    }
    .schools-table tbody tr:last-child td { border-bottom: none; }
    .schools-table tbody tr:hover { background: var(--surface-raised); }
    .schools-table tbody tr.is-hidden { display: none; }

    .school-name-cell { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
    .school-name-cell .name { color: var(--text); font-weight: 600; }
    .level-tag {
        font-size: 9.5px;
        font-family: 'JetBrains Mono', monospace;
        padding: 2px 7px;
        border-radius: 3px;
        background: var(--void);
        border: 1px solid var(--line);
        color: var(--text-dim);
    }

    .zone-tag { display: flex; align-items: center; gap: 7px; font-size: 12.5px; }
    .zone-tag .sw { width: 7px; height: 7px; border-radius: 2px; flex-shrink: 0; }

    .condition-tag {
        font-size: 11.5px;
        font-weight: 600;
        text-transform: capitalize;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .condition-tag .sw { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
    .condition-baik { color: var(--green); }
    .condition-rusak_ringan { color: var(--amber); }
    .condition-rusak_berat { color: var(--red); }
    .condition-empty { color: var(--text-dim); font-style: italic; font-weight: 400; }

    .internet-tag {
        font-size: 11.5px;
        font-weight: 600;
    }
    .internet-tag.yes { color: var(--green); }
    .internet-tag.no { color: var(--red); }

    .action-buttons { display: flex; gap: 6px; justify-content: center; }
    .btn-edit-row, .btn-del-row {
        font-size: 11.5px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 3px;
        text-decoration: none;
        border: 1px solid var(--line);
        background: transparent;
        cursor: pointer;
        transition: all .15s ease;
    }
    .btn-edit-row { color: var(--cyan-soft); }
    .btn-edit-row:hover { border-color: var(--cyan-soft); }
    .btn-del-row { color: var(--red); }
    .btn-del-row:hover { border-color: var(--red); background: rgba(226,72,61,0.08); }

    .empty-state {
        text-align: center;
        padding: 48px 0;
        color: var(--text-dim);
        font-size: 13px;
    }

    @media (max-width: 900px) {
        .admin-wrap { grid-template-columns: 1fr; }
        .admin-dock { position: static; }
        .table-panel { overflow-x: auto; }
        .schools-table { min-width: 720px; }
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
            <a href="{{ route('admin.schools.index') }}" class="is-active">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 9 12 5 2 9l10 4 10-4v6"/><path d="M6 10.6V16c0 1 4 3 6 3s6-2 6-3v-5.4"/></svg>
                Data sekolah
            </a>
            <a href="{{ route('admin.reports.index') }}">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="9"/></svg>
                Verifikasi pengaduan
            </a>
        </div>
        <div class="admin-dock-foot"><span class="dot"></span> SESI AKTIF</div>
    </div>

    <!-- MAIN -->
    <div>
        <div class="schools-header">
            <div>
                <span class="eyebrow">Manajemen Data Sekolah</span>
                <h1>Pangkalan data spasial</h1>
                <p>Kelola titik koordinat dan atribut fasilitas seluruh sekolah terdata di Kendal.</p>
            </div>
            <a href="{{ route('admin.schools.create') }}" class="btn-add-school">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M12 5v14M5 12h14"/></svg>
                Tambah sekolah
            </a>
        </div>

        @if(session('success'))
            <div class="alert-success-custom">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- TOOLBAR -->
        <div class="table-toolbar">
            <div class="search-box-table">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.35-4.35"/></svg>
                <input type="text" id="table-search" placeholder="Cari nama sekolah / kecamatan...">
            </div>

            <div class="toolbar-divider"></div>

            <div class="filter-pills" id="zone-pills">
                <span class="filter-pill active" data-filter-zone="all">Semua zona</span>
                <span class="filter-pill" data-filter-zone="kota" style="--pill-color:#3B82F6;">Kota</span>
                <span class="filter-pill" data-filter-zone="pesisir" style="--pill-color:#4FC3D9;">Pesisir</span>
                <span class="filter-pill" data-filter-zone="pegunungan" style="--pill-color:#3DBE7A;">Pegunungan</span>
            </div>

            <div class="toolbar-divider"></div>

            <div class="filter-pills" id="condition-pills">
                <span class="filter-pill active" data-filter-condition="all">Semua kondisi</span>
                <span class="filter-pill" data-filter-condition="rusak_berat" style="--pill-color:#E2483D;">Rusak berat</span>
            </div>

            <span class="result-count"><span class="v" id="result-count-v">{{ $schools->count() }}</span> dari {{ $schools->count() }} sekolah</span>
        </div>

        <!-- TABLE -->
        <div class="table-panel">
            <div class="table-responsive">
                <table class="schools-table" id="schools-table">
                    <thead>
                        <tr>
                            <th>Nama sekolah</th>
                            <th>Kecamatan</th>
                            <th>Zonasi</th>
                            <th>Kondisi gedung</th>
                            <th>Internet</th>
                            <th class="center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schools as $school)
                        @php
                            $zone = $school->district->zone ?? 'kota';
                            $condition = $school->facility->building_condition ?? null;
                            $hasInternet = isset($school->facility) && $school->facility->is_internet_available;
                            $zoneColors = ['kota' => '#3B82F6', 'pesisir' => '#4FC3D9', 'pegunungan' => '#3DBE7A'];
                            $zoneColor = $zoneColors[$zone] ?? '#3B82F6';
                        @endphp
                        <tr data-zone="{{ $zone }}" data-condition="{{ $condition ?? 'none' }}" data-search="{{ strtolower($school->name . ' ' . ($school->district->name ?? '')) }}">
                            <td>
                                <div class="school-name-cell">
                                    <span class="name">{{ $school->name }}</span>
                                    <span class="level-tag">{{ $school->level }}</span>
                                </div>
                            </td>
                            <td>{{ $school->district->name ?? '—' }}</td>
                            <td>
                                <span class="zone-tag">
                                    <span class="sw" style="background:{{ $zoneColor }};"></span>
                                    {{ ucfirst($zone) }}
                                </span>
                            </td>
                            <td>
                                @if($condition)
                                    <span class="condition-tag condition-{{ $condition }}">
                                        <span class="sw" style="background:currentColor;"></span>
                                        {{ str_replace('_', ' ', $condition) }}
                                    </span>
                                @else
                                    <span class="condition-tag condition-empty">Belum diisi</span>
                                @endif
                            </td>
                            <td>
                                <span class="internet-tag {{ $hasInternet ? 'yes' : 'no' }}">
                                    {{ $hasInternet ? 'Tersedia' : 'Tidak ada' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('admin.schools.edit', $school->id) }}" class="btn-edit-row">Edit</a>
                                    <form action="{{ route('admin.schools.destroy', $school->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-del-row" onclick="return confirm('Apakah Anda yakin ingin menghapus data spasial sekolah ini?')">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="empty-state">Belum ada data sekolah yang tersimpan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
(function () {
    var searchInput = document.getElementById('table-search');
    var zonePills = document.querySelectorAll('#zone-pills .filter-pill');
    var conditionPills = document.querySelectorAll('#condition-pills .filter-pill');
    var rows = document.querySelectorAll('#schools-table tbody tr[data-zone]');
    var resultCountEl = document.getElementById('result-count-v');

    var activeZone = 'all';
    var activeCondition = 'all';

    function applyFilters() {
        var query = searchInput.value.trim().toLowerCase();
        var visibleCount = 0;

        rows.forEach(function (row) {
            var matchesZone = activeZone === 'all' || row.dataset.zone === activeZone;
            var matchesCondition = activeCondition === 'all' || row.dataset.condition === activeCondition;
            var matchesSearch = query === '' || row.dataset.search.indexOf(query) !== -1;

            var visible = matchesZone && matchesCondition && matchesSearch;
            row.classList.toggle('is-hidden', !visible);
            if (visible) visibleCount++;
        });

        resultCountEl.textContent = visibleCount;
    }

    searchInput.addEventListener('input', applyFilters);

    zonePills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            zonePills.forEach(function (p) { p.classList.remove('active'); });
            pill.classList.add('active');
            activeZone = pill.dataset.filterZone;
            applyFilters();
        });
    });

    conditionPills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            conditionPills.forEach(function (p) { p.classList.remove('active'); });
            pill.classList.add('active');
            activeCondition = pill.dataset.filterCondition;
            applyFilters();
        });
    });
})();
</script>
@endsection
