@extends('layouts.dashboard', ['active' => 'analysis'])

@section('content')
<section class="page-hero">
    <div>
        <h1>Grafik & Analisis</h1>
        <p class="muted">Visualisasi historis kunjungan, statistik layanan, clustering, dan kepadatan sesi.</p>
    </div>
</section>

<section class="grid">
    <div class="card chart-card span-6"><h2>Tren Kunjungan</h2><div class="chart-shell"><canvas id="trendChart"></canvas></div></div>
    <div class="card chart-card span-6"><h2>Tren Bulanan</h2><div class="chart-shell"><canvas id="monthlyTrendChart"></canvas></div><p class="chart-note">Tren bulanan membantu petugas melihat pola kepadatan kunjungan.</p></div>
    <div class="card chart-card span-6"><h2>Cluster Kunjungan</h2><div class="chart-shell"><canvas id="clusterChart"></canvas></div><p class="chart-note">Hijau = Cluster Kecil, Orange = Cluster Sedang, Merah = Cluster Besar.</p></div>
    <div class="card chart-card span-6"><h2>Statistik Layanan</h2><div class="chart-shell"><canvas id="layananChart"></canvas></div><p class="chart-note">Grafik menunjukkan distribusi kunjungan rombongan berdasarkan layanan utama.</p></div>
    <div class="card chart-card span-6"><h2>Kepadatan Sesi</h2><div class="chart-shell"><canvas id="sesiChart"></canvas></div><p class="chart-note">Grafik menunjukkan distribusi kunjungan rombongan berdasarkan sesi kunjungan.</p></div>
    <div class="card span-12">
        <h2>Metode Clustering</h2>
        <p class="muted">Implementasi clustering menggunakan pendekatan sederhana berbasis interval jumlah anggota, sesuai kebutuhan laporan PKL BAB 2 dan BAB 3 tanpa machine learning kompleks.</p>
        <div class="actions"><span class="badge kecil">Hijau = Cluster Kecil <= 30</span><span class="badge sedang">Orange = Cluster Sedang 31-60</span><span class="badge besar">Merah = Cluster Besar > 60</span></div>
    </div>
</section>
@endsection

@push('scripts')
<script>
if (window.Chart) {
    const darkTooltip = {
        backgroundColor: 'rgba(15, 23, 42, .92)',
        titleColor: '#fff',
        bodyColor: '#e2e8f0',
        padding: 12,
        cornerRadius: 10,
        displayColors: true
    };
    const cleanAxis = {
        grid: { color: 'rgba(148, 163, 184, .22)', drawBorder: false },
        ticks: { color: '#64748b', font: { size: 11, weight: '600' }, maxRotation: 0, minRotation: 0, autoSkip: true, padding: 8 }
    };
    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 14, padding: 16, color: '#475569', font: { size: 12, weight: '700' } } }, tooltip: darkTooltip },
        animation: { duration: 900, easing: 'easeOutQuart' }
    };
    const layananData = @json($layananData ?? []);
    const sesiData = @json($sesiData ?? []);
    const layananTotal = layananData.reduce((sum, value) => sum + Number(value || 0), 0);
    const sesiTotal = sesiData.reduce((sum, value) => sum + Number(value || 0), 0);
    const barOptions = (total, tooltipLabel) => ({
        ...commonOptions,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            ...commonOptions.plugins,
            tooltip: { ...darkTooltip, callbacks: { label: ctx => `${tooltipLabel}: ${ctx.raw} kunjungan (${total ? Math.round((ctx.raw / total) * 100) : 0}%)` } }
        },
        scales: { x: cleanAxis, y: { ...cleanAxis, beginAtZero: true, ticks: { ...cleanAxis.ticks, precision: 0 } } }
    });
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: { labels: @json($trendLabels ?? []), datasets: [{ label: 'Jumlah Orang', data: @json($trendData ?? []), borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.14)', tension: .35, fill: true }] },
        options: { ...commonOptions, scales: { x: cleanAxis, y: { ...cleanAxis, beginAtZero: true } } }
    });
    new Chart(document.getElementById('monthlyTrendChart'), {
        type: 'line',
        data: { labels: @json($monthlyTrendLabels ?? []), datasets: [{ label: 'Tren Bulanan', data: @json($monthlyTrendData ?? []), borderColor: '#0f2f5f', backgroundColor: 'rgba(15,47,95,.12)', tension: .35, fill: true, pointRadius: 4 }] },
        options: { ...commonOptions, scales: { x: cleanAxis, y: { ...cleanAxis, beginAtZero: true } } }
    });
    new Chart(document.getElementById('clusterChart'), {
        type: 'doughnut',
        data: { labels: @json($clusterPieLabels ?? []), datasets: [{ data: [{{ $clusterKecil }}, {{ $clusterSedang }}, {{ $clusterBesar }}], backgroundColor: ['#16a34a', '#f59e0b', '#dc2626'], borderWidth: 0 }] },
        options: commonOptions
    });
    new Chart(document.getElementById('layananChart'), {
        type: 'bar',
        data: { labels: @json($layananLabels ?? []), datasets: [{ label: 'Total Kunjungan', data: layananData, backgroundColor: @json($layananColors ?? []), borderRadius: 10, borderSkipped: false, maxBarThickness: 62 }] },
        options: barOptions(layananTotal, 'Layanan')
    });
    new Chart(document.getElementById('sesiChart'), {
        type: 'bar',
        data: { labels: @json($sesiLabels ?? []), datasets: [{ label: 'Kepadatan Sesi', data: sesiData, backgroundColor: @json($sesiColors ?? []), borderRadius: 10, borderSkipped: false, maxBarThickness: 62 }] },
        options: barOptions(sesiTotal, 'Sesi')
    });
}
</script>
@endpush
