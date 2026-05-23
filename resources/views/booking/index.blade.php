<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Booking</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { margin: 0; background: #f5f7fb; color: #172033; font-family: Arial, Helvetica, sans-serif; }
        .container { width: min(1180px, calc(100% - 32px)); margin: 0 auto; padding: 32px 0; }
        .grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 16px; }
        .card, .stat { background: #fff; border: 1px solid #d9e1ec; border-radius: 8px; padding: 18px; box-shadow: 0 12px 32px rgba(15, 23, 42, .08); }
        .span-3 { grid-column: span 3; }
        .span-12 { grid-column: span 12; }
        .stat b { display: block; margin-top: 6px; font-size: 28px; }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th, td { padding: 11px 12px; border-bottom: 1px solid #d9e1ec; text-align: left; vertical-align: top; }
        th { background: #f8fafc; font-size: 12px; text-transform: uppercase; }
        .table-wrap { overflow-x: auto; border: 1px solid #d9e1ec; border-radius: 8px; }
        a, button { display: inline-block; border: 0; border-radius: 6px; padding: 9px 12px; background: #1f6feb; color: #fff; font-weight: 700; text-decoration: none; cursor: pointer; }
        button { background: #c62828; }
        .actions { display: flex; flex-wrap: wrap; gap: 8px; }
        .muted { color: #64748b; font-size: 13px; }
        canvas { max-height: 310px; }
        @media (max-width: 900px) { .span-3, .span-12 { grid-column: span 12; } }
    </style>
</head>
<body>
    <main class="container">
        <div class="grid">
            <div class="card span-12">
                <h2>Dashboard Admin</h2>
                <p class="muted">Statistik hari ini, sisa kapasitas, grafik kunjungan, dan monitoring data rombongan.</p>
                <a href="/booking/create">Input Kunjungan</a>
            </div>

            <div class="stat span-3"><span class="muted">Statistik Hari Ini</span><b>{{ $totalHariIni }}</b></div>
            <div class="stat span-3"><span class="muted">Sisa Kapasitas Teater</span><b>{{ $sisaTeater }}</b></div>
            <div class="stat span-3"><span class="muted">Sisa Kapasitas Anak</span><b>{{ $sisaAnak }}</b></div>
            <div class="stat span-3"><span class="muted">Sisa Kapasitas Umum</span><b>{{ $sisaUmum }}</b></div>

            <div class="card span-12">
                <h2>Grafik Kunjungan</h2>
                <canvas id="chart"></canvas>
            </div>

            <div class="card span-12">
                <h2>Data Rombongan</h2>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Instansi</th>
                                <th>Kategori</th>
                                <th>Jumlah</th>
                                <th>Jadwal</th>
                                <th>Cluster</th>
                                <th>Rekomendasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($bookings as $booking)
                                <tr>
                                    <td>{{ $booking->instansi }}</td>
                                    <td>{{ $booking->kategori }}</td>
                                    <td>{{ $booking->jumlah }} orang</td>
                                    <td>{{ $booking->tanggal }}<br><span class="muted">{{ $booking->jam }} | {{ $booking->sesi }}</span></td>
                                    <td>{{ $booking->cluster }}</td>
                                    <td>{{ $booking->layanan }}<br><span class="muted">{{ $booking->alasan }}</span></td>
                                    <td>{{ $booking->status }}</td>
                                    <td>
                                        <div class="actions">
                                            <a href="/booking/{{ $booking->id }}/edit">Edit</a>
                                            <form action="/booking/{{ $booking->id }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8">Belum ada data rombongan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        new Chart(document.getElementById('chart'), {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    { label: 'Cluster Kecil', data: @json($chartKecil), backgroundColor: '#17803d' },
                    { label: 'Cluster Sedang', data: @json($chartSedang), backgroundColor: '#b7791f' },
                    { label: 'Cluster Besar', data: @json($chartBesar), backgroundColor: '#c62828' }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { stacked: true },
                    y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    </script>
</body>
</html>
