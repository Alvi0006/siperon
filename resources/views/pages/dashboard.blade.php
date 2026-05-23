@extends('layouts.dashboard', ['active' => 'dashboard'])

@section('content')
<section class="page-hero">
    <div>
        <h1>Dashboard</h1>
        <p class="muted">Ringkasan statistik, grafik, dan monitoring singkat kunjungan rombongan perpustakaan.</p>
    </div>
    <div class="actions">
        <a class="btn navy" href="{{ route('booking.input') }}">Tambah Data</a>
    </div>
</section>

<section class="grid">
    <div class="card stat-card stat-blue span-3"><span>Total Kunjungan Hari Ini</span><b>{{ $totalHariIni }}</b></div>
    <div class="card stat-card stat-green span-3"><span>Total Minggu Ini</span><b>{{ $totalMingguIni }}</b></div>
    <div class="card stat-card stat-orange span-3"><span>Total Bulan Ini</span><b>{{ $totalBulanIni }}</b></div>
    <div class="card stat-card stat-red span-3"><span>Total Kunjungan</span><b>{{ $totalKunjungan }}</b></div>
    <div class="card span-4"><h2>Total Layanan Teater</h2><b style="font-size:30px">{{ $totalLayananTeater }}</b></div>
    <div class="card span-4"><h2>Total Layanan Anak</h2><b style="font-size:30px">{{ $totalLayananAnak }}</b></div>
    <div class="card span-4"><h2>Total Layanan Umum</h2><b style="font-size:30px">{{ $totalLayananUmum }}</b></div>
    <div class="card span-6">
        <h2>Total Kapasitas Terpakai Hari Ini</h2>
        <b style="font-size:34px">{{ $totalKapasitasTerpakai }} orang</b>
        <p class="muted">Akumulasi Layanan Teater, Layanan Anak, dan Layanan Umum.</p>
    </div>
    <div class="card span-6">
        <h2>Kunjungan Hari Ini</h2>
        <b style="font-size:34px">{{ $totalHariIni }} kunjungan</b>
        <p class="muted">Data mengikuti tanggal server dan otomatis berubah ketika data baru tersimpan.</p>
    </div>
    <div class="card chart-card span-7"><h2>Tren Kunjungan</h2><div class="chart-shell"><canvas id="trendChart"></canvas></div></div>
    <div class="card span-5">
        <h2>Monitoring Singkat</h2>
        <div class="capacity-list">
            @foreach($kapasitas as $nama => $row)
                @php($persen = min(($row['terpakai'] / max($row['maksimal'], 1)) * 100, 100))
                <div class="capacity-row">
                    <b>{{ $nama }}</b>
                    <div class="progress"><span style="width: {{ $persen }}%; background: {{ $persen >= 90 ? '#dc2626' : ($persen >= 70 ? '#f59e0b' : '#16a34a') }}"></span></div>
                    <span class="muted">{{ $row['terpakai'] }}/{{ $row['maksimal'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card chart-card span-4">
        <h2>Grafik Cluster</h2>
        <div class="chart-shell"><canvas id="clusterChart"></canvas></div>
        <div class="legend"><span class="badge kecil">Hijau = Cluster Kecil</span><span class="badge sedang">Orange = Cluster Sedang</span><span class="badge besar">Merah = Cluster Besar</span></div>
    </div>
    <div class="card chart-card span-4"><h2>Kepadatan Sesi</h2><div class="chart-shell"><canvas id="sesiChart"></canvas></div><p class="chart-note">Grafik menunjukkan distribusi kunjungan rombongan berdasarkan sesi kunjungan.</p></div>
    <div class="card chart-card span-4"><h2>Layanan Terpadat</h2><div class="chart-shell"><canvas id="layananChart"></canvas></div><p class="chart-note">Grafik menunjukkan distribusi kunjungan rombongan berdasarkan layanan utama.</p></div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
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
    const barOptions = (total, tooltipLabel) => ({
        responsive: true,
        maintainAspectRatio: false,
        animation: { duration: 850, easing: 'easeOutQuart' },
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'bottom', labels: { boxWidth: 14, boxHeight: 10, padding: 16, color: '#475569', font: { size: 12, weight: '700' } } },
            tooltip: { ...darkTooltip, callbacks: { label: ctx => `${tooltipLabel}: ${ctx.raw} kunjungan (${total ? Math.round((ctx.raw / total) * 100) : 0}%)` } }
        },
        scales: { x: cleanAxis, y: { ...cleanAxis, beginAtZero: true, ticks: { ...cleanAxis.ticks, precision: 0 } } }
    });
    const layananData = @json($layananData ?? []);
    const sesiData = @json($sesiData ?? []);
    const layananTotal = layananData.reduce((sum, value) => sum + Number(value || 0), 0);
    const sesiTotal = sesiData.reduce((sum, value) => sum + Number(value || 0), 0);
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: { labels: @json($trendLabels ?? []), datasets: [{ label: 'Jumlah Orang', data: @json($trendData ?? []), borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.14)', tension: .35, fill: true }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' }, tooltip: darkTooltip }, scales: { x: cleanAxis, y: { ...cleanAxis, beginAtZero: true } } }
    });
    new Chart(document.getElementById('clusterChart'), {
        type: 'pie',
        data: { labels: @json($clusterPieLabels ?? []), datasets: [{ data: [{{ $clusterKecil }}, {{ $clusterSedang }}, {{ $clusterBesar }}], backgroundColor: ['#16a34a', '#f59e0b', '#dc2626'] }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 14, padding: 14, font: { size: 12, weight: '700' } } }, tooltip: { ...darkTooltip, callbacks: { label: ctx => `${ctx.label}: ${ctx.raw} kunjungan` } } } }
    });
    new Chart(document.getElementById('sesiChart'), {
        type: 'bar',
        data: { labels: @json($sesiLabels ?? []), datasets: [{ label: 'Kepadatan Sesi', data: sesiData, backgroundColor: @json($sesiColors ?? []), borderRadius: 10, borderSkipped: false, maxBarThickness: 58 }] },
        options: barOptions(sesiTotal, 'Sesi')
    });
    new Chart(document.getElementById('layananChart'), {
        type: 'bar',
        data: { labels: @json($layananLabels ?? []), datasets: [{ label: 'Total Kunjungan', data: layananData, backgroundColor: @json($layananColors ?? []), borderRadius: 10, borderSkipped: false, maxBarThickness: 58 }] },
        options: barOptions(layananTotal, 'Layanan')
    });
}
document.getElementById('exportDashboardPdf')?.addEventListener('click', async () => {
    const button = document.getElementById('exportDashboardPdf');
    const target = document.querySelector('.content');
    const originalText = button.textContent;
    button.textContent = 'Menyiapkan PDF...';
    button.disabled = true;

    try {
        if (!window.html2canvas || !window.jspdf) {
            window.print();
            return;
        }

        const canvas = await html2canvas(target, { scale: 2, useCORS: true, backgroundColor: '#f4f7fb' });
        const image = canvas.toDataURL('image/png');
        const pdf = new window.jspdf.jsPDF('p', 'mm', 'a4');
        const width = pdf.internal.pageSize.getWidth();
        const height = (canvas.height * width) / canvas.width;
        let position = 0;

        pdf.addImage(image, 'PNG', 0, position, width, height);
        let remaining = height - pdf.internal.pageSize.getHeight();

        while (remaining > 0) {
            position -= pdf.internal.pageSize.getHeight();
            pdf.addPage();
            pdf.addImage(image, 'PNG', 0, position, width, height);
            remaining -= pdf.internal.pageSize.getHeight();
        }

        pdf.save('dashboard-kunjungan-dispersip.pdf');
    } finally {
        button.textContent = originalText;
        button.disabled = false;
    }
});
</script>
@endpush
