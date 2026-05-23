<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Rekomendasi</title>
    <style>
        body { margin: 0; background: #f5f7fb; color: #172033; font-family: Arial, Helvetica, sans-serif; }
        .container { width: min(760px, calc(100% - 32px)); margin: 0 auto; padding: 32px 0; }
        .card { background: #fff; border: 1px solid #d9e1ec; border-radius: 8px; padding: 22px; box-shadow: 0 12px 32px rgba(15, 23, 42, .08); }
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin: 16px 0; }
        .item { border: 1px solid #c9ddff; border-radius: 8px; padding: 12px; background: #edf4ff; }
        .item b { display: block; margin-top: 6px; font-size: 20px; }
        a { display: inline-block; margin-right: 8px; padding: 10px 12px; border-radius: 6px; background: #1f6feb; color: #fff; font-weight: 700; text-decoration: none; }
        a.secondary { background: #64748b; }
        @media (max-width: 700px) { .grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <main class="container">
        <div class="card">
            <h2>Hasil Rekomendasi</h2>

            <div class="grid">
                <div class="item"><span>Cluster</span><b>{{ $cluster }}</b></div>
                <div class="item"><span>Layanan</span><b>{{ $rekomendasi }}</b></div>
                <div class="item"><span>Sesi</span><b>{{ $sesi }}</b></div>
                <div class="item"><span>Status</span><b>{{ $booking->status }}</b></div>
            </div>

            <p><b>Alasan:</b> {{ $alasan }}</p>

            <a href="/booking/create">Input Lagi</a>
            <a class="secondary" href="/booking">Lihat Data Rombongan</a>
        </div>
    </main>
</body>
</html>
