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

    .charts-wrap {
        font-family: 'Inter', sans-serif;
        color: var(--text);
    }

    /* ============ HEADER ============ */
    .charts-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 18px;
        margin-bottom: 28px;
    }

    .charts-header .eyebrow {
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
    .charts-header .eyebrow::before {
        content: "";
        width: 6px; height: 6px;
        background: var(--amber);
        border-radius: 1px;
    }

    .charts-header h1 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 800;
        font-size: 1.85rem;
        color: var(--text);
        margin: 0 0 6px;
    }

    .charts-header p {
        color: var(--text-mid);
        font-size: 0.94rem;
        margin: 0;
        max-width: 520px;
    }

    /* toggle absolut/per-kapita */
    .mode-toggle {
        display: flex;
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        padding: 3px;
        gap: 2px;
    }
    .mode-toggle button {
        background: transparent;
        border: none;
        color: var(--text-dim);
        font-family: 'JetBrains Mono', monospace;
        font-size: 11px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 8px 14px;
        border-radius: 3px;
        cursor: pointer;
        transition: all .15s ease;
    }
    .mode-toggle button.active {
        background: var(--amber-dim);
        color: var(--amber);
    }

    /* ============ STAT STRIP ============ */
    .stat-strip-cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1px;
        background: var(--line);
        border: 1px solid var(--line);
        border-radius: 4px;
        overflow: hidden;
        margin-bottom: 24px;
    }
    .stat-card-mini {
        background: var(--surface);
        padding: 16px 18px;
    }
    .stat-card-mini .l {
        font-family: 'JetBrains Mono', monospace;
        font-size: 9.5px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-dim);
        margin-bottom: 6px;
    }
    .stat-card-mini .n {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 800;
        font-size: 1.55rem;
        color: var(--text);
    }
    .stat-card-mini .n.accent { color: var(--amber); }
    .stat-card-mini .delta {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        margin-top: 4px;
    }
    .delta.up { color: var(--red); }
    .delta.down { color: var(--green); }

    /* ============ ZONE LEGEND / FILTER ============ */
    .zone-legend {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    .zone-pill {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 4px;
        border: 1px solid var(--line);
        background: var(--surface);
        cursor: pointer;
        font-size: 12.5px;
        color: var(--text-mid);
        transition: all .15s ease;
        user-select: none;
    }
    .zone-pill .sw { width: 8px; height: 8px; border-radius: 2px; flex-shrink: 0; }
    .zone-pill.active {
        color: var(--text);
        border-color: var(--swatch-color, var(--line));
        background: var(--surface-raised);
    }
    .zone-pill .ct {
        font-family: 'JetBrains Mono', monospace;
        font-size: 10.5px;
        color: var(--text-dim);
        margin-left: 4px;
    }
    .zone-pill.active .ct { color: var(--text); }

    /* ============ PANELS ============ */
    .panel {
        background: var(--surface);
        border: 1px solid var(--line);
        border-radius: 4px;
        padding: 22px;
        margin-bottom: 22px;
    }
    .panel-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 18px;
        gap: 10px;
    }
    .panel-head .titles .tag {
        font-family: 'JetBrains Mono', monospace;
        font-size: 9.5px;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--text-dim);
        display: block;
        margin-bottom: 4px;
    }
    .panel-head h5 {
        font-family: 'Archivo Expanded', sans-serif;
        font-weight: 700;
        font-size: 1.02rem;
        color: var(--text);
        margin: 0;
    }
    .panel-head .desc {
        font-size: 11.5px;
        color: var(--text-dim);
        margin-top: 4px;
        max-width: 380px;
    }

    .download-btn {
        background: transparent;
        border: 1px solid var(--line);
        color: var(--text-dim);
        border-radius: 3px;
        width: 30px; height: 30px;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
        transition: all .15s ease;
    }
    .download-btn:hover { color: var(--amber); border-color: var(--amber); }

    .grid-2-1 {
        display: grid;
        grid-template-columns: 1.1fr 1fr;
        gap: 22px;
        align-items: start;
    }
    .stack-col { display: flex; flex-direction: column; }

    /* ============ TABLE ============ */
    .detail-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }
    .detail-table thead th {
        text-align: left;
        font-family: 'JetBrains Mono', monospace;
        font-size: 10px;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: var(--text-dim);
        padding: 0 12px 10px;
        border-bottom: 1px solid var(--line);
    }
    .detail-table thead th.num { text-align: right; }
    .detail-table tbody td {
        padding: 11px 12px;
        border-bottom: 1px solid var(--line);
        color: var(--text-mid);
    }
    .detail-table tbody td.num {
        text-align: right;
        font-family: 'JetBrains Mono', monospace;
        color: var(--text);
    }
    .detail-table tbody tr:last-child td { border-bottom: none; }
    .detail-table tbody tr.row-zone-active { background: var(--surface-raised); }
    .detail-table .zone-name { display: flex; align-items: center; gap: 8px; color: var(--text); font-weight: 600; }
    .detail-table .zone-name .sw { width: 8px; height: 8px; border-radius: 2px; }

    .gap-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 8px;
        border-radius: 999px;
        font-size: 10.5px;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 600;
    }

    @media (max-width: 900px) {
        .stat-strip-cards { grid-template-columns: repeat(2, 1fr); }
        .grid-2-1 { grid-template-columns: 1fr; }
        .charts-header { flex-direction: column; align-items: flex-start; }
    }
</style>
@endsection

@section('content')
<div class="charts-wrap">

    <div class="charts-header">
        <div>
            <span class="eyebrow">SIG Pendidikan &middot; Analisis Komparatif</span>
            <h1>Membandingkan tiga topografi</h1>
            <p>Klik salah satu zona untuk menyoroti datanya di seluruh grafik dan tabel di bawah.</p>
        </div>
        <div class="mode-toggle" id="mode-toggle">
            <button class="active" data-mode="absolute">Absolut</button>
            <button data-mode="percapita">Per 100 sekolah</button>
        </div>
    </div>

    <!-- STAT STRIP -->
    <div class="stat-strip-cards">
        <div class="stat-card-mini">
            <div class="l">Total sekolah</div>
            <div class="n accent" id="kpi-total">0</div>
        </div>
        <div class="stat-card-mini">
            <div class="l">Rusak berat (semua zona)</div>
            <div class="n" id="kpi-damaged">0</div>
        </div>
        <div class="stat-card-mini">
            <div class="l">Zona paling tertinggal</div>
            <div class="n" id="kpi-worst" style="font-size:1.1rem;">—</div>
        </div>
        <div class="stat-card-mini">
            <div class="l">Selisih kondisi terbesar</div>
            <div class="n" id="kpi-gapdiff">0%</div>
        </div>
    </div>

    <!-- ZONE FILTER PILLS -->
    <div class="zone-legend" id="zone-legend">
        <div class="zone-pill active" data-zone="all" style="--swatch-color:#9AA4B2;">
            <span class="sw" style="background:#9AA4B2;"></span> Semua zona
        </div>
        <div class="zone-pill" data-zone="kota" style="--swatch-color:#3B82F6;">
            <span class="sw" style="background:#3B82F6;"></span> Kota <span class="ct" id="legend-ct-kota">0</span>
        </div>
        <div class="zone-pill" data-zone="pesisir" style="--swatch-color:#4FC3D9;">
            <span class="sw" style="background:#4FC3D9;"></span> Pesisir <span class="ct" id="legend-ct-pesisir">0</span>
        </div>
        <div class="zone-pill" data-zone="pegunungan" style="--swatch-color:#3DBE7A;">
            <span class="sw" style="background:#3DBE7A;"></span> Pegunungan <span class="ct" id="legend-ct-pegunungan">0</span>
        </div>
    </div>

    <!-- MAIN GRID: radar profil + 2 bar chart bertumpuk -->
    <div class="grid-2-1">
        <div class="panel">
            <div class="panel-head">
                <div class="titles">
                    <span class="tag">Profil multidimensi</span>
                    <h5>Bentuk kesenjangan tiap zona</h5>
                    <div class="desc">Empat dimensi dinormalisasi 0–100. Makin lebar bentuknya, makin baik kondisi zona tersebut.</div>
                </div>
                <button class="download-btn" data-chart="profileRadarChart" title="Unduh sebagai gambar">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                </button>
            </div>
            <canvas id="profileRadarChart" height="300"></canvas>
        </div>

        <div class="stack-col">
            <div class="panel">
                <div class="panel-head">
                    <div class="titles">
                        <span class="tag">Distribusi</span>
                        <h5>Jumlah sekolah per zona</h5>
                    </div>
                    <button class="download-btn" data-chart="totalSchoolsChart" title="Unduh sebagai gambar">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                    </button>
                </div>
                <canvas id="totalSchoolsChart" height="140"></canvas>
            </div>

            <div class="panel" style="margin-bottom:0;">
                <div class="panel-head">
                    <div class="titles">
                        <span class="tag">Kondisi fisik</span>
                        <h5>Sekolah rusak berat</h5>
                    </div>
                    <button class="download-btn" data-chart="damagedBuildingsChart" title="Unduh sebagai gambar">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                    </button>
                </div>
                <canvas id="damagedBuildingsChart" height="140"></canvas>
            </div>
        </div>
    </div>

    <!-- DETAIL TABLE -->
    <div class="panel" style="margin-bottom:0;">
        <div class="panel-head">
            <div class="titles">
                <span class="tag">Rincian angka</span>
                <h5>Tabel pembanding lengkap</h5>
            </div>
        </div>
        <table class="detail-table">
            <thead>
                <tr>
                    <th>Zona</th>
                    <th class="num">Sekolah</th>
                    <th class="num">Rusak berat</th>
                    <th class="num">Internet baik</th>
                    <th class="num">Indeks kesenjangan</th>
                </tr>
            </thead>
            <tbody id="detail-table-body"></tbody>
        </table>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    var chartData = @json($chartData);

    var zoneColors = { kota: '#3B82F6', pesisir: '#4FC3D9', pegunungan: '#3DBE7A' };
    var zoneLabels = { kota: 'Kota', pesisir: 'Pesisir', pegunungan: 'Pegunungan' };
    var zones = ['kota', 'pesisir', 'pegunungan'];

    var currentMode = 'absolute'; // absolute | percapita
    var activeZone = 'all';

    function val(key, zone) {
        var raw = (chartData[key] && chartData[key][zone]) || 0;
        if (currentMode === 'percapita') {
            var total = (chartData.count && chartData.count[zone]) || 1;
            return Math.round((raw / total) * 100 * 10) / 10; // per 100 sekolah
        }
        return raw;
    }

    function internetGoodCount(zone) {
        // chartData.internetGood diharapkan tersedia; fallback estimasi dari count - damaged jika tidak ada
        if (chartData.internetGood && chartData.internetGood[zone] !== undefined) {
            return chartData.internetGood[zone];
        }
        return Math.max((chartData.count[zone] || 0) - (chartData.damaged[zone] || 0), 0);
    }

    function gapIndex(zone) {
        var total = chartData.count[zone] || 1;
        var damagedRatio = (chartData.damaged[zone] || 0) / total;
        var internetRatio = 1 - (internetGoodCount(zone) / total);
        return Math.round(((damagedRatio * 0.55) + (internetRatio * 0.45)) * 100);
    }

    var darkChartOptions = {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                backgroundColor: '#161D29',
                borderColor: '#232B38',
                borderWidth: 1,
                titleColor: '#E8EBF0',
                titleFont: { family: 'JetBrains Mono', size: 11 },
                bodyColor: '#9AA4B2',
                bodyFont: { family: 'Inter', size: 12 },
                padding: 10,
                cornerRadius: 3
            }
        },
        scales: {
            x: {
                grid: { color: '#232B38' },
                ticks: { color: '#9AA4B2', font: { family: 'Inter', size: 11.5 } }
            },
            y: {
                grid: { color: '#232B38' },
                ticks: { color: '#9AA4B2', font: { family: 'JetBrains Mono', size: 10.5 } },
                beginAtZero: true
            }
        }
    };

    function barColors(highlightZone) {
        return zones.map(function (z) {
            if (highlightZone === 'all' || highlightZone === z) return zoneColors[z];
            return '#232B38';
        });
    }

    // ============ CHART 1: distribusi sekolah ============
    var totalSchoolsChart = new Chart(document.getElementById('totalSchoolsChart'), {
        type: 'bar',
        data: {
            labels: zones.map(function (z) { return zoneLabels[z]; }),
            datasets: [{
                label: 'Sekolah',
                data: zones.map(function (z) { return val('count', z); }),
                backgroundColor: barColors('all'),
                borderRadius: 4,
                maxBarThickness: 56
            }]
        },
        options: darkChartOptions
    });

    // ============ CHART 2: rusak berat ============
    var damagedBuildingsChart = new Chart(document.getElementById('damagedBuildingsChart'), {
        type: 'bar',
        data: {
            labels: zones.map(function (z) { return zoneLabels[z]; }),
            datasets: [{
                label: 'Rusak berat',
                data: zones.map(function (z) { return val('damaged', z); }),
                backgroundColor: barColors('all'),
                borderRadius: 4,
                maxBarThickness: 56
            }]
        },
        options: darkChartOptions
    });

    // ============ CHART 3: radar profil multidimensi ============
    function radarDatasetFor(zone) {
        var total = chartData.count[zone] || 1;
        var damagedPct = 100 - Math.round(((chartData.damaged[zone] || 0) / total) * 100);
        var internetPct = Math.round((internetGoodCount(zone) / total) * 100);
        var capacityPct = Math.min(100, Math.round((total / Math.max.apply(null, zones.map(function(z){return chartData.count[z]||0;}))) * 100));
        var resiliencePct = 100 - gapIndex(zone);

        return {
            label: zoneLabels[zone],
            data: [damagedPct, internetPct, capacityPct, resiliencePct],
            borderColor: zoneColors[zone],
            backgroundColor: zoneColors[zone] + '26',
            pointBackgroundColor: zoneColors[zone],
            borderWidth: 2,
            pointRadius: 3
        };
    }

    var profileRadarChart = new Chart(document.getElementById('profileRadarChart'), {
        type: 'radar',
        data: {
            labels: ['Kondisi bangunan', 'Akses internet', 'Kapasitas relatif', 'Ketahanan keseluruhan'],
            datasets: zones.map(radarDatasetFor)
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#9AA4B2', font: { family: 'Inter', size: 11.5 }, boxWidth: 10, boxHeight: 10 }
                },
                tooltip: darkChartOptions.plugins.tooltip
            },
            scales: {
                r: {
                    angleLines: { color: '#232B38' },
                    grid: { color: '#232B38' },
                    pointLabels: { color: '#9AA4B2', font: { family: 'Inter', size: 11 } },
                    ticks: { color: '#6B7686', backdropColor: 'transparent', font: { family: 'JetBrains Mono', size: 9 } },
                    suggestedMin: 0,
                    suggestedMax: 100
                }
            }
        }
    });

    // ============ KPI STRIP, LEGEND COUNT, TABLE ============
    function renderAll() {
        // legend counts
        document.getElementById('legend-ct-kota').textContent = chartData.count.kota || 0;
        document.getElementById('legend-ct-pesisir').textContent = chartData.count.pesisir || 0;
        document.getElementById('legend-ct-pegunungan').textContent = chartData.count.pegunungan || 0;

        // KPI
        var totalAll = zones.reduce(function (s, z) { return s + (chartData.count[z] || 0); }, 0);
        var damagedAll = zones.reduce(function (s, z) { return s + (chartData.damaged[z] || 0); }, 0);

        var gaps = zones.map(function (z) { return { zone: z, gap: gapIndex(z) }; });
        gaps.sort(function (a, b) { return b.gap - a.gap; });
        var worst = gaps[0];
        var best = gaps[gaps.length - 1];

        document.getElementById('kpi-total').textContent = totalAll;
        document.getElementById('kpi-damaged').textContent = damagedAll;
        document.getElementById('kpi-worst').textContent = zoneLabels[worst.zone] + ' (' + worst.gap + '%)';
        document.getElementById('kpi-gapdiff').textContent = Math.abs(worst.gap - best.gap) + '%';

        // table
        var tbody = document.getElementById('detail-table-body');
        tbody.innerHTML = zones.map(function (z) {
            var g = gapIndex(z);
            var gColor = g >= 50 ? '#E2483D' : (g >= 25 ? '#F4A340' : '#3DBE7A');
            var rowClass = (activeZone === z) ? 'row-zone-active' : '';
            return `
                <tr class="${rowClass}">
                    <td><span class="zone-name"><span class="sw" style="background:${zoneColors[z]};"></span>${zoneLabels[z]}</span></td>
                    <td class="num">${chartData.count[z] || 0}</td>
                    <td class="num">${chartData.damaged[z] || 0}</td>
                    <td class="num">${internetGoodCount(z)}</td>
                    <td class="num"><span class="gap-pill" style="background:${gColor}22; color:${gColor};">${g}%</span></td>
                </tr>
            `;
        }).join('');
    }

    function refreshBarCharts() {
        totalSchoolsChart.data.datasets[0].data = zones.map(function (z) { return val('count', z); });
        totalSchoolsChart.data.datasets[0].backgroundColor = barColors(activeZone);
        totalSchoolsChart.update();

        damagedBuildingsChart.data.datasets[0].data = zones.map(function (z) { return val('damaged', z); });
        damagedBuildingsChart.data.datasets[0].backgroundColor = barColors(activeZone);
        damagedBuildingsChart.update();
    }

    function refreshRadar() {
        profileRadarChart.data.datasets.forEach(function (ds, i) {
            var z = zones[i];
            var isActive = activeZone === 'all' || activeZone === z;
            ds.borderWidth = isActive ? 2.5 : 1;
            ds.backgroundColor = isActive ? zoneColors[z] + '26' : zoneColors[z] + '08';
            ds.borderColor = isActive ? zoneColors[z] : zoneColors[z] + '40';
        });
        profileRadarChart.update();
    }

    renderAll();

    // ============ EVENTS: mode toggle ============
    document.querySelectorAll('#mode-toggle button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#mode-toggle button').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            currentMode = btn.dataset.mode;
            refreshBarCharts();
        });
    });

    // ============ EVENTS: zone filter pills (cross-filter) ============
    document.querySelectorAll('#zone-legend .zone-pill').forEach(function (pill) {
        pill.addEventListener('click', function () {
            document.querySelectorAll('#zone-legend .zone-pill').forEach(function (p) { p.classList.remove('active'); });
            pill.classList.add('active');
            activeZone = pill.dataset.zone;
            refreshBarCharts();
            refreshRadar();
            renderAll();
        });
    });

    // ============ EVENTS: download chart as image ============
    document.querySelectorAll('.download-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var canvas = document.getElementById(btn.dataset.chart);
            var link = document.createElement('a');
            link.download = btn.dataset.chart + '.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        });
    });

})();
</script>
@endsection
