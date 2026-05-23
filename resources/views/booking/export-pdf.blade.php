<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan SIPERON</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #172033; margin: 18px; }
        .toolbar { margin-bottom: 18px; }
        button { min-height: 38px; border: 0; border-radius: 8px; padding: 9px 14px; background: #0f2f5f; color: #fff; font-weight: 800; cursor: pointer; }
        .header { display: flex; align-items: center; gap: 14px; border-bottom: 3px solid #0f2f5f; padding-bottom: 14px; }
        .header img { width: 68px; height: 68px; object-fit: contain; }
        h1 { margin: 0 0 4px; font-size: 22px; }
        p { margin: 0; color: #64748b; line-height: 1.5; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin: 16px 0; }
        .stat { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; }
        .stat b { display: block; font-size: 18px; color: #0f2f5f; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 10px; page-break-inside: auto; }
        tr { page-break-inside: avoid; page-break-after: auto; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #0f2f5f; color: #fff; }
        .badge { display: inline-block; padding: 3px 7px; border-radius: 999px; background: #e2e8f0; font-weight: 700; }
        @media print {
            .toolbar { display: none; }
            body { margin: 8mm; }
            @page { size: landscape; margin: 9mm; }
        }
    </style>
</head>
<body>
    <div class="toolbar"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
    <header class="header">
        <img src="{{ asset('images/siperon.png') }}" alt="Logo DISPERSIP">
        <div>
            <h1>SIPERON</h1>
            <p>Sistem Monitoring dan Rekomendasi Kunjungan Rombongan DISPERSIP Provinsi Kalimantan Selatan</p>
            <p>Tanggal cetak: {{ now()->translatedFormat('d F Y H:i') }} WITA</p>
        </div>
    </header>

    <section class="stats">
        <div class="stat"><span>Total Booking</span><b>{{ $bookings->count() }}</b></div>
        <div class="stat"><span>Total Pengunjung</span><b>{{ $totalPengunjung }}</b></div>
        <div class="stat"><span>Disetujui</span><b>{{ $bookings->where('status', 'Disetujui')->count() }}</b></div>
        <div class="stat"><span>Menunggu</span><b>{{ $bookings->where('status', 'Menunggu')->count() }}</b></div>
    </section>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Pendaftaran</th><th>Tanggal</th><th>Hari</th><th>Instansi</th><th>WA</th><th>Kategori</th><th>Jumlah</th><th>Cluster</th><th>Layanan</th><th>Sesi</th><th>Status</th><th>Catatan Admin</th><th>Rekomendasi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $booking)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $booking->nomor_pendaftaran }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->tanggal)->format('Y-m-d') }}</td>
                    <td>{{ $booking->hari ?: \Carbon\Carbon::parse($booking->tanggal)->translatedFormat('l') }}</td>
                    <td>{{ $booking->instansi }}</td>
                    <td>{{ $booking->whatsapp ?: '-' }}</td>
                    <td>{{ $booking->kategori }}</td>
                    <td>{{ $booking->jumlah }}</td>
                    <td><span class="badge">{{ $booking->cluster }}</span></td>
                    <td>{{ $booking->layanan }}</td>
                    <td>{{ $booking->sesi }}</td>
                    <td>{{ $booking->status }}</td>
                    <td>{{ $booking->catatan_admin ?: '-' }}</td>
                    <td>{{ $booking->alasan }}</td>
                </tr>
            @empty
                <tr><td colspan="14">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
