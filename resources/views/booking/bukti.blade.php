<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran SIPERON</title>
    <style>
        body { margin: 0; background: #f4f7fb; color: #172033; font-family: Arial, Helvetica, sans-serif; }
        .page { width: min(820px, calc(100% - 32px)); margin: 24px auto; background: #fff; border: 1px solid #dce5f0; border-radius: 8px; padding: 24px; box-shadow: 0 18px 45px rgba(15,23,42,.08); }
        .header { display: flex; gap: 14px; align-items: center; border-bottom: 3px solid #0f2f5f; padding-bottom: 14px; margin-bottom: 18px; }
        .header img { width: 72px; height: 72px; object-fit: contain; }
        h1 { margin: 0; font-size: 24px; color: #0f2f5f; }
        p { margin: 4px 0 0; color: #64748b; line-height: 1.5; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .item { border: 1px solid #dce5f0; border-radius: 8px; padding: 10px; }
        .item span { display: block; color: #64748b; font-size: 12px; font-weight: 700; }
        .item b { display: block; margin-top: 4px; }
        .actions { display: flex; gap: 8px; margin: 18px 0; }
        .btn, button { display: inline-flex; min-height: 38px; align-items: center; border: 0; border-radius: 8px; padding: 9px 14px; background: #0f2f5f; color: #fff; text-decoration: none; font-weight: 800; cursor: pointer; }
        .green { background: #16a34a; }
        @media print { body { background: #fff; } .page { box-shadow: none; border: 0; margin: 0; width: auto; } .actions { display: none; } }
        @media (max-width: 700px) { .grid { grid-template-columns: 1fr; } .header { align-items: flex-start; } }
    </style>
</head>
<body>
    <main class="page">
        <div class="actions">
            <button onclick="window.print()">Download Bukti Pendaftaran</button>
            @php($nomorAdmin = $adminContacts[$booking->layanan] ?? reset($adminContacts))
            <a class="btn green" href="https://wa.me/{{ preg_replace('/^0/', '62', $nomorAdmin) }}" target="_blank">Hubungi Admin</a>
        </div>
        <header class="header">
            <img src="{{ asset('images/siperon.png') }}" alt="Logo DISPERSIP">
            <div>
                <h1>SIPERON</h1>
                <p>Sistem Informasi Pelayanan Rombongan</p>
                <p>Sistem Monitoring dan Rekomendasi Kunjungan Rombongan DISPERSIP Provinsi Kalimantan Selatan</p>
            </div>
        </header>

        <section class="grid">
            <div class="item"><span>Nomor Pendaftaran</span><b>{{ $booking->nomor_pendaftaran }}</b></div>
            <div class="item"><span>Status</span><b>{{ $booking->status }}</b></div>
            <div class="item"><span>Nama Instansi</span><b>{{ $booking->instansi }}</b></div>
            <div class="item"><span>Kategori</span><b>{{ $booking->kategori }}</b></div>
            <div class="item"><span>Jumlah</span><b>{{ $booking->jumlah }} orang</b></div>
            <div class="item"><span>Cluster</span><b>Cluster {{ $booking->cluster }}</b></div>
            <div class="item"><span>Tanggal</span><b>{{ \Carbon\Carbon::parse($booking->tanggal)->format('d-m-Y') }} ({{ $booking->hari }})</b></div>
            <div class="item"><span>Jam dan Sesi</span><b>{{ substr((string) $booking->jam, 0, 5) }} WIB - {{ $booking->sesi }}</b></div>
            <div class="item"><span>Layanan</span><b>{{ $booking->layanan }}</b></div>
            <div class="item"><span>WhatsApp</span><b>{{ $booking->whatsapp }}</b></div>
            <div class="item"><span>Catatan Admin</span><b>{{ $booking->catatan_admin ?: '-' }}</b></div>
            <div class="item"><span>Kontak Admin</span><b>{{ $booking->layanan }}: {{ $nomorAdmin }}</b></div>
        </section>
    </main>
</body>
</html>
