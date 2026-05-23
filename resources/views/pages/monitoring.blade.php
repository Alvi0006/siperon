@extends('layouts.dashboard', ['active' => 'monitoring'])

@section('content')
<section class="page-hero">
    <div>
        <h1>Monitoring</h1>
        <p class="muted">Pantau kapasitas layanan realtime, jadwal kunjungan harian, statistik sesi, dan warning kepadatan.</p>
    </div>
</section>

<section class="grid">
    <div class="card stat-card stat-blue span-3"><span>Pengunjung Hari Ini</span><b>{{ $totalKapasitasTerpakai }}</b></div>
    <div class="card stat-card stat-green span-3"><span>Kapasitas Layanan Teater</span><b>{{ $sisaTeater }}</b><small>Sisa kursi</small></div>
    <div class="card stat-card stat-orange span-3"><span>Kapasitas Layanan Anak</span><b>{{ $sisaAnak }}</b><small>Sisa kuota</small></div>
    <div class="card stat-card stat-red span-3"><span>Kapasitas Layanan Umum</span><b>{{ $sisaUmum }}</b><small>Sisa kuota</small></div>
    <div class="card span-5">
        <h2>Kapasitas Layanan Realtime</h2>
        <div class="capacity-list">
            @foreach($kapasitas as $nama => $row)
                @php($persen = min(($row['terpakai'] / max($row['maksimal'], 1)) * 100, 100))
                <div class="capacity-row">
                    <b>{{ $nama }}</b>
                    <div class="progress"><span style="width: {{ $persen }}%; background: {{ $persen >= 90 ? '#dc2626' : ($persen >= 70 ? '#f59e0b' : '#16a34a') }}"></span></div>
                    <span class="muted">{{ $row['terpakai'] }}/{{ $row['maksimal'] }}</span>
                </div>
                @if($persen >= 90)
                    <div class="notice error">Warning: {{ $nama }} hampir penuh. Sarankan sesi atau hari alternatif.</div>
                @endif
            @endforeach
        </div>
    </div>
    <div class="card span-7">
        <div class="form-row">
            <div class="mini-stat"><span class="muted">Sesi Terpadat</span><b>{{ $sesiTerpadat }}</b></div>
            <div class="mini-stat"><span class="muted">Layanan Terpadat</span><b>{{ $layananTerpadat }}</b></div>
        </div>
        <div class="form-row">
            <div class="mini-stat"><span class="muted">Cluster Kecil</span><b>{{ $clusterKecil }}</b></div>
            <div class="mini-stat"><span class="muted">Cluster Sedang / Besar</span><b>{{ $clusterSedang }} / {{ $clusterBesar }}</b></div>
        </div>
        <h2>Kapasitas Sesi Hari Ini</h2>
        <div class="capacity-list" style="margin-bottom:16px">
            @foreach($kapasitasSesi as $nama => $row)
                @php($persen = min(($row['terpakai'] / max($row['maksimal'], 1)) * 100, 100))
                <div class="capacity-row">
                    <b>{{ $nama }}</b>
                    <div class="progress"><span style="width: {{ $persen }}%; background: {{ $persen >= 90 ? '#dc2626' : ($persen >= 70 ? '#f59e0b' : '#16a34a') }}"></span></div>
                    <span class="muted">{{ $row['terpakai'] }}/{{ $row['maksimal'] }}</span>
                </div>
            @endforeach
        </div>
        <h2>Jadwal Kunjungan Hari Ini</h2>
        <div class="timeline">
            @forelse($jadwalHariIni as $item)
                <div class="timeline-item">
                    <b>{{ substr((string) $item->jam, 0, 5) }} - {{ $item->instansi }}</b>
                    <p class="muted">{{ $item->layanan }} | {{ $item->sesi }} | {{ $item->jumlah }} orang | {{ $item->alasan }}</p>
                    <span class="badge {{ strtolower($item->cluster ?? '') }}">{{ $item->cluster }}</span>
                    <span class="badge {{ strtolower($item->status ?? '') }}">{{ $item->status }}</span>
                </div>
            @empty
                <div class="timeline-item"><p class="muted">Belum ada kunjungan hari ini.</p></div>
            @endforelse
        </div>
    </div>
    <div class="card chart-card span-12">
        <h2>Statistik Sesi</h2>
        <div class="chart-shell"><canvas id="sesiChart"></canvas></div>
        <p class="chart-note">Grafik menunjukkan distribusi kunjungan rombongan berdasarkan sesi kunjungan.</p>
    </div>
</section>
@endsection

@push('scripts')
<script>
if (window.Chart) {
    const sesiData = @json($sesiData ?? []);
    const sesiTotal = sesiData.reduce((sum, value) => sum + Number(value || 0), 0);
    new Chart(document.getElementById('sesiChart'), {
        type: 'bar',
        data: { labels: @json($sesiLabels ?? []), datasets: [{ label: 'Kepadatan Sesi', data: sesiData, backgroundColor: @json($sesiColors ?? []), borderRadius: 10, borderSkipped: false, maxBarThickness: 72 }] },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 850, easing: 'easeOutQuart' },
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 14, padding: 16, color: '#475569', font: { size: 12, weight: '700' } } },
                tooltip: {
                    backgroundColor: 'rgba(15, 23, 42, .92)',
                    titleColor: '#fff',
                    bodyColor: '#e2e8f0',
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: { label: ctx => `Sesi: ${ctx.raw} kunjungan (${sesiTotal ? Math.round((ctx.raw / sesiTotal) * 100) : 0}%)` }
                }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#64748b', font: { size: 12, weight: '700' }, maxRotation: 0, minRotation: 0, autoSkip: true, padding: 8 } },
                y: { beginAtZero: true, grid: { color: 'rgba(148, 163, 184, .22)', drawBorder: false }, ticks: { color: '#64748b', precision: 0, padding: 8 } }
            }
        }
    });
}
</script>
@endpush
