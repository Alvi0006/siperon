<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Sistem Rekomendasi Kunjungan Rombongan Dispersip Kalsel</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    :root {
      --navy: #0f2f5f;
      --navy-2: #123b75;
      --bg: #f4f7fb;
      --panel: #ffffff;
      --text: #172033;
      --muted: #64748b;
      --line: #dce5f0;
      --blue: #2563eb;
      --green: #16a34a;
      --orange: #f59e0b;
      --red: #dc2626;
      --shadow: 0 18px 45px rgba(15, 23, 42, .08);
      --radius: 14px;
    }

    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body { margin: 0; background: var(--bg); color: var(--text); font-family: Arial, Helvetica, sans-serif; }
    a { color: inherit; text-decoration: none; }
    h1, h2, h3, p { margin-top: 0; }
    h1 { margin-bottom: 8px; font-size: clamp(24px, 3vw, 34px); line-height: 1.12; }
    h2 { margin-bottom: 12px; font-size: 20px; }
    h3 { margin-bottom: 8px; font-size: 15px; }
    p { line-height: 1.55; }
    .muted { color: var(--muted); font-size: 13px; }

    .app { min-height: 100vh; display: grid; grid-template-columns: 280px minmax(0, 1fr); }
    .sidebar {
      position: sticky; top: 0; height: 100vh; padding: 22px 18px; color: #dbeafe;
      background: linear-gradient(180deg, var(--navy), #081b34); overflow-y: auto;
    }
    .brand { display: flex; gap: 12px; align-items: center; padding: 8px; margin-bottom: 22px; }
    .brand-mark { width: 46px; height: 46px; display: grid; place-items: center; border-radius: 13px; background: #ffffff; color: var(--navy); font-weight: 900; box-shadow: 0 10px 24px rgba(0,0,0,.16); }
    .brand b { display: block; color: #fff; font-size: 15px; line-height: 1.25; }
    .brand small { color: #a7c3ee; }
    .side-link {
      display: flex; align-items: center; gap: 10px; min-height: 44px; padding: 11px 12px; margin: 4px 0;
      border-radius: 10px; color: #c7d8f6; font-weight: 800; font-size: 14px; transition: .18s ease;
    }
    .side-link:hover, .side-link.active { background: rgba(255,255,255,.12); color: #fff; transform: translateX(2px); }
    .side-icon { width: 24px; height: 24px; display: grid; place-items: center; border-radius: 7px; background: rgba(255,255,255,.1); font-size: 12px; }

    .main { min-width: 0; }
    .topbar {
      position: sticky; top: 0; z-index: 20; min-height: 74px; padding: 14px 24px;
      display: flex; align-items: center; justify-content: space-between; gap: 16px;
      background: rgba(255,255,255,.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--line);
    }
    .topbar nav { display: flex; flex-wrap: wrap; gap: 8px; }
    .topbar nav a { padding: 9px 12px; border-radius: 9px; color: #334155; font-weight: 800; font-size: 13px; }
    .topbar nav a:hover { background: #e8f1ff; color: var(--navy); }
    .profile { display: flex; align-items: center; gap: 10px; color: #334155; font-size: 13px; font-weight: 800; }
    .avatar { width: 36px; height: 36px; border-radius: 999px; display: grid; place-items: center; background: var(--navy); color: #fff; }
    .content { width: min(1320px, calc(100% - 40px)); margin: 0 auto; padding: 24px 0 34px; }

    .hero {
      display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 18px; align-items: center;
      padding: 24px; border-radius: var(--radius); background: #fff; border: 1px solid var(--line); box-shadow: var(--shadow);
    }
    .hero-actions, .actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .btn, button {
      display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 40px;
      padding: 10px 14px; border: 0; border-radius: 10px; background: var(--blue); color: #fff;
      font: inherit; font-size: 13px; font-weight: 900; cursor: pointer; transition: .18s ease;
    }
    .btn:hover, button:hover { transform: translateY(-1px); filter: brightness(.96); }
    .btn.navy, button.navy { background: var(--navy); }
    .btn.green, button.green { background: var(--green); }
    .btn.orange, button.orange { background: var(--orange); }
    .btn.red, button.red { background: var(--red); }
    .btn.gray, button.gray { background: #64748b; }
    .btn.light { background: #eef4ff; color: var(--navy); }

    .notice { margin: 16px 0; padding: 14px 16px; border-radius: 12px; border: 1px solid #bfdbfe; background: #eff6ff; color: #1e3a8a; }
    .notice.success { border-color: #bbf7d0; background: #ecfdf5; color: #166534; }
    .notice.error { border-color: #fecaca; background: #fef2f2; color: #991b1b; }

    .grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 16px; margin-top: 16px; }
    .span-3 { grid-column: span 3; } .span-4 { grid-column: span 4; } .span-5 { grid-column: span 5; }
    .span-6 { grid-column: span 6; } .span-7 { grid-column: span 7; } .span-8 { grid-column: span 8; } .span-12 { grid-column: span 12; }
    .card { background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius); padding: 18px; box-shadow: var(--shadow); }
    .stat-card { min-height: 126px; color: #fff; border: 0; overflow: hidden; position: relative; }
    .stat-card:after { content: ""; position: absolute; width: 120px; height: 120px; right: -42px; top: -42px; border-radius: 999px; background: rgba(255,255,255,.17); }
    .stat-card b { display: block; margin-top: 10px; font-size: 34px; }
    .stat-blue { background: linear-gradient(135deg, #2563eb, #123b75); }
    .stat-green { background: linear-gradient(135deg, #16a34a, #0f766e); }
    .stat-orange { background: linear-gradient(135deg, #f59e0b, #b45309); }
    .stat-red { background: linear-gradient(135deg, #dc2626, #991b1b); }

    .progress { height: 9px; overflow: hidden; border-radius: 999px; background: #e2e8f0; }
    .progress span { display: block; height: 100%; border-radius: inherit; transition: width .35s ease; }
    .capacity-list { display: grid; gap: 12px; }
    .capacity-row { display: grid; grid-template-columns: 145px 1fr 68px; gap: 10px; align-items: center; }

    label { display: block; margin-bottom: 7px; color: #334155; font-size: 13px; font-weight: 900; }
    input, select, textarea {
      width: 100%; min-height: 44px; margin-bottom: 12px; padding: 10px 12px;
      border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; color: var(--text); font: inherit; outline: none;
    }
    textarea { min-height: 92px; resize: vertical; }
    input:focus, select:focus, textarea:focus { border-color: var(--blue); box-shadow: 0 0 0 4px rgba(37, 99, 235, .12); }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    .badge { display: inline-flex; min-height: 25px; align-items: center; padding: 4px 9px; border-radius: 999px; background: #e2e8f0; color: #334155; font-size: 12px; font-weight: 900; white-space: nowrap; }
    .badge.kecil { background: #dcfce7; color: #166534; }
    .badge.sedang { background: #fef3c7; color: #92400e; }
    .badge.besar { background: #fee2e2; color: #991b1b; }
    .badge.disetujui { background: #dcfce7; color: #166534; }
    .badge.ditolak { background: #fee2e2; color: #991b1b; }
    .badge.info { background: #dbeafe; color: #1d4ed8; }

    .table-tools { display: grid; grid-template-columns: minmax(220px, 1fr) 180px 180px auto auto; gap: 10px; align-items: center; margin-bottom: 14px; }
    .table-wrap { overflow-x: auto; border: 1px solid var(--line); border-radius: 12px; background: #fff; }
    table { width: 100%; min-width: 1220px; border-collapse: collapse; }
    th, td { padding: 12px; border-bottom: 1px solid var(--line); text-align: left; vertical-align: top; font-size: 13px; }
    th { background: #f8fafc; color: #334155; font-size: 11px; text-transform: uppercase; letter-spacing: 0; cursor: pointer; }
    tr:hover td { background: #fbfdff; }
    .pagination { display: flex; justify-content: flex-end; align-items: center; gap: 8px; margin-top: 14px; }

    .chart-card canvas { max-height: 330px; }
    .decision-list { margin: 0; padding-left: 18px; }
    .decision-list li { margin-bottom: 7px; line-height: 1.45; }
    .timeline { display: grid; gap: 10px; }
    .timeline-item { padding: 12px; border: 1px solid var(--line); border-radius: 12px; background: #fbfdff; }
    .footer { padding: 18px 24px; color: #dbeafe; background: #0b1c33; display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; font-size: 13px; }
    .login-card { max-width: 470px; margin: 20px auto 0; }

    @media (max-width: 1120px) {
      .app { grid-template-columns: 1fr; }
      .sidebar { position: relative; height: auto; }
      .topbar { position: relative; align-items: flex-start; flex-direction: column; }
      .span-3, .span-4, .span-5, .span-6, .span-7, .span-8, .span-12 { grid-column: span 12; }
      .hero, .form-row, .table-tools { grid-template-columns: 1fr; }
      .capacity-row { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
@php
  $bookings = $bookings ?? collect();
  $role = $role ?? session('role');
  $loginName = $loginName ?? session('login_name') ?? 'Petugas';
  $isAdmin = $role === 'admin';
  $isGuest = ! $role;
  $totalKunjungan = $totalKunjungan ?? $bookings->count();
  $totalHariIni = $totalHariIni ?? 0;
  $clusterKecil = $clusterKecil ?? 0;
  $clusterSedang = $clusterSedang ?? 0;
  $clusterBesar = $clusterBesar ?? 0;
  $totalKapasitasTerpakai = $totalKapasitasTerpakai ?? 0;
  $kapasitas = $kapasitas ?? [
    'Layanan Teater' => ['maksimal' => 60, 'terpakai' => 0],
    'Layanan Anak' => ['maksimal' => 100, 'terpakai' => 0],
    'Layanan Umum' => ['maksimal' => 150, 'terpakai' => 0],
  ];
  $jadwalHariIni = $jadwalHariIni ?? collect();
  $adminLabel = $role ? strtoupper($role).' - '.$loginName : 'Guest';
@endphp

<div class="app">
  <aside class="sidebar">
    <a class="brand" href="https://share.google/zsuOdvS0uSJB4dpXi" target="_blank" rel="noopener">
      <span class="brand-mark">DP</span>
      <span><b>Rekomendasi Kunjungan Rombongan</b><small>Dispersip Kalsel</small></span>
    </a>
    <a class="side-link active" href="#dashboard"><span class="side-icon">D</span>Dashboard</a>
    <a class="side-link" href="#input"><span class="side-icon">I</span>Input Kunjungan</a>
    <a class="side-link" href="#data"><span class="side-icon">R</span>Data Rombongan</a>
    <a class="side-link" href="#analisis"><span class="side-icon">G</span>Grafik & Analisis</a>
    <a class="side-link" href="#monitoring"><span class="side-icon">M</span>Monitoring</a>
  </aside>

  <section class="main">
    <header class="topbar">
      <nav>
        <a href="#dashboard">Dashboard</a>
        <a href="#input">Input Kunjungan</a>
        <a href="#data">Data Rombongan</a>
        <a href="#analisis">Grafik & Analisis</a>
        <a href="#monitoring">Monitoring</a>
      </nav>
      <div class="profile">
        <span id="realtimeDate"></span>
        <span class="avatar">{{ strtoupper(substr($loginName, 0, 1)) }}</span>
        <span>{{ $adminLabel }}</span>
        @if($role)
          <form action="{{ route('logout.role') }}" method="POST">@csrf<button class="gray" type="submit">Logout</button></form>
        @endif
      </div>
    </header>

    <main class="content">
      <section class="hero" id="dashboard">
        <div>
          <h1>Sistem Rekomendasi Penjadwalan dan Pembagian Layanan Kunjungan Rombongan</h1>
          <p class="muted">Dashboard untuk clustering, rule-based recommendation, monitoring kapasitas realtime, dan visualisasi historis kunjungan perpustakaan.</p>
        </div>
        <div class="hero-actions">
          <a class="btn navy" href="#input">Tambah Data</a>
          <a class="btn light" href="{{ route('import.index') }}">Import Excel</a>
          <a class="btn green" href="{{ route('booking.export-pdf') }}" target="_blank">Export PDF</a>
        </div>
      </section>

      @if (session('success'))
        <div class="notice success">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
        <div class="notice error"><b>Periksa kembali:</b><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
      @endif

      @if($isGuest)
        <section class="card login-card" id="login">
          <h2>Login Petugas</h2>
          <p class="muted">Masuk untuk mengelola dashboard, data rombongan, import, status, dan monitoring.</p>
          <form action="{{ route('login.role') }}" method="POST">
            @csrf
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@perpustakaan.test" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
            <button class="navy" type="submit" style="width:100%">Masuk</button>
          </form>
          <p class="muted" style="margin-top:14px">Admin: admin@perpustakaan.test / admin123</p>
        </section>
      @else
        <section class="grid">
          <div class="card stat-card stat-blue span-3"><span>Total Kunjungan</span><b>{{ $totalKunjungan }}</b></div>
          <div class="card stat-card stat-green span-3"><span>Cluster Kecil</span><b>{{ $clusterKecil }}</b></div>
          <div class="card stat-card stat-orange span-3"><span>Cluster Sedang</span><b>{{ $clusterSedang }}</b></div>
          <div class="card stat-card stat-red span-3"><span>Cluster Besar</span><b>{{ $clusterBesar }}</b></div>
          <div class="card span-6">
            <h2>Total Kapasitas Terpakai Hari Ini</h2>
            <b style="font-size:34px">{{ $totalKapasitasTerpakai }} orang</b>
            <p class="muted">Akumulasi terpakai dari Layanan Teater, Layanan Anak, dan Layanan Umum.</p>
          </div>
          <div class="card span-6">
            <h2>Jumlah Kunjungan Hari Ini</h2>
            <b style="font-size:34px">{{ $totalHariIni }} kunjungan</b>
            <p class="muted">Data otomatis mengikuti tanggal server.</p>
          </div>
        </section>

        <section class="grid" id="input">
          <div class="card span-5">
            <h2>{{ isset($booking) ? 'Edit Kunjungan' : 'Input Kunjungan Rombongan' }}</h2>
            <form action="{{ isset($booking) ? route('booking.update', $booking) : route('booking.proses') }}" method="POST" enctype="multipart/form-data">
              @csrf
              @isset($booking) @method('PUT') @endisset
              <label>Nama Instansi</label>
              <input type="text" name="instansi" value="{{ old('instansi', $booking->instansi ?? '') }}" required>
              <div class="form-row">
                <div>
                  <label>Kategori</label>
                  <select name="kategori" required>
                    <option value="">Pilih kategori</option>
                    @foreach(['Anak','Pelajar','Mahasiswa','Umum'] as $kategori)
                      <option value="{{ $kategori }}" @selected(old('kategori', $booking->kategori ?? '') === $kategori)>{{ $kategori }}</option>
                    @endforeach
                  </select>
                </div>
                <div>
                  <label>Jumlah Orang</label>
                  <input type="number" name="jumlah" min="1" value="{{ old('jumlah', $booking->jumlah ?? '') }}" required>
                </div>
              </div>
              <div class="form-row">
                <div>
                  <label>Tanggal</label>
                  <input type="date" name="tanggal" value="{{ old('tanggal', $booking->tanggal ?? '') }}" required>
                </div>
                <div>
                  <label>Jam</label>
                  <input type="time" name="jam" value="{{ old('jam', isset($booking) ? substr((string) $booking->jam, 0, 5) : '') }}" required>
                </div>
              </div>
              <label>Pilihan Layanan</label>
              <select name="layanan" required>
                @foreach(['Layanan Teater','Layanan Anak','Layanan Umum'] as $layanan)
                  <option value="{{ $layanan }}" @selected(old('layanan', $booking->layanan_awal ?? 'Layanan Teater') === $layanan)>{{ $layanan }}</option>
                @endforeach
              </select>
              <label>Upload Surat {{ isset($booking) ? '(kosongkan jika tidak diganti)' : '' }}</label>
              <input type="file" name="surat" accept=".pdf,.jpg,.jpeg,.png" @if(!isset($booking)) required @endif>
              <label>Catatan</label>
              <textarea name="catatan" placeholder="Catatan kebutuhan layanan, pendamping, atau kondisi khusus">{{ old('catatan', $booking->catatan ?? '') }}</textarea>
              <button class="green" type="submit">{{ isset($booking) ? 'Update' : 'Simpan' }}</button>
              @isset($booking)<a class="btn gray" href="{{ route('booking.index') }}">Batal</a>@endisset
            </form>
          </div>

          <div class="card span-7" id="hasil-rekomendasi">
            <h2>Hasil Rekomendasi Otomatis</h2>
            @if(session('hasil_rekomendasi'))
              @php($hasil = session('hasil_rekomendasi'))
              <div class="grid" style="margin-top:0">
                <div class="card span-6"><span class="muted">Cluster</span><h3><span class="badge {{ strtolower($hasil['cluster']) }}">{{ $hasil['cluster'] }}</span></h3><p class="muted">Clustering sederhana berbasis interval.</p></div>
                <div class="card span-6"><span class="muted">Layanan</span><h3>{{ $hasil['layanan'] }}</h3></div>
                <div class="card span-6"><span class="muted">Sesi</span><h3>{{ $hasil['sesi'] }}</h3></div>
                <div class="card span-6"><span class="muted">Sisa Teater</span><h3>{{ max($hasil['sisa_teater'], 0) }} orang</h3></div>
              </div>
              @if($hasil['sisa_teater'] < $hasil['jumlah'])
                <div class="notice error">Kapasitas tidak cukup. Sistem menampilkan warning dan memberi alternatif layanan atau sesi.</div>
              @endif
              <h3>Rule-Based Recommendation</h3>
              <ul class="decision-list">@foreach($hasil['alasan'] as $alasan)<li>{{ $alasan }}</li>@endforeach</ul>
            @else
              <p class="muted">Setelah data disimpan, sistem otomatis menentukan cluster, cek kapasitas, memilih sesi, lalu menyimpan rekomendasi.</p>
              <div class="timeline">
                <div class="timeline-item"><b>Cluster</b><p class="muted">Kecil <= 30, Sedang 31-60, Besar lebih dari 60.</p></div>
                <div class="timeline-item"><b>Sesi Cerdas</b><p class="muted">Sesi 1 08.00-10.00, Sesi 2 10.00-12.00, Sesi 3 13.00-15.00.</p></div>
                <div class="timeline-item"><b>Rekomendasi</b><p class="muted">Aturan kategori, kepadatan hari, teater penuh, dan pembagian dua sesi berjalan otomatis.</p></div>
              </div>
            @endif
          </div>
        </section>

        <section class="grid" id="data">
          <div class="card span-12">
            <div class="hero-actions" style="justify-content:space-between;margin-bottom:12px">
              <div><h2>Data Rombongan</h2><p class="muted">Search, filter, sort, pagination, file surat, status, dan aksi CRUD.</p></div>
              <div class="actions">
                <a class="btn navy" href="#input">Tambah Data</a>
                <a class="btn light" href="{{ route('import.index') }}">Import Excel</a>
                <a class="btn green" href="{{ route('booking.export-pdf') }}" target="_blank">Export PDF</a>
              </div>
            </div>
            <div class="table-tools">
              <input type="search" id="tableSearch" placeholder="Search instansi, layanan, status...">
              <select id="statusFilter"><option value="">Semua Status</option><option value="Disetujui">Disetujui</option><option value="Ditolak">Ditolak</option></select>
              <select id="clusterFilter"><option value="">Semua Cluster</option><option value="Kecil">Kecil</option><option value="Sedang">Sedang</option><option value="Besar">Besar</option></select>
              <button class="gray" type="button" id="applyFilter">Filter Data</button>
              <button class="light" type="button" onclick="window.print()">Export PDF</button>
            </div>
            <div class="table-wrap">
              <table id="bookingTable">
                <thead>
                  <tr>
                    <th data-sort="text">Tanggal</th><th data-sort="text">Hari</th><th data-sort="text">Instansi</th><th data-sort="text">Kategori</th>
                    <th data-sort="number">Jumlah</th><th data-sort="text">Cluster</th><th data-sort="text">Layanan</th><th data-sort="text">Sesi</th>
                    <th data-sort="text">Status</th><th data-sort="text">Rekomendasi</th><th>File Surat</th><th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                @forelse($bookings as $item)
                  <tr>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') }}</td>
                    <td>{{ $item->hari ?: \Carbon\Carbon::parse($item->tanggal)->translatedFormat('l') }}</td>
                    <td><b>{{ $item->instansi }}</b><br><span class="muted">{{ $item->catatan ?: '-' }}</span></td>
                    <td><span class="badge info">{{ $item->kategori }}</span></td>
                    <td data-value="{{ $item->jumlah }}">{{ $item->jumlah }}</td>
                    <td><span class="badge {{ strtolower($item->cluster ?? '') }}">{{ $item->cluster ?: '-' }}</span></td>
                    <td>{{ $item->layanan }}</td>
                    <td>{{ $item->sesi }}<br><span class="muted">{{ $item->jam ? substr((string) $item->jam, 0, 5) : '-' }}</span></td>
                    <td><span class="badge {{ strtolower($item->status ?? '') }}">{{ $item->status }}</span></td>
                    <td>{{ $item->alasan ?: '-' }}</td>
                    <td>@if($item->surat)<a class="btn light" href="{{ asset('storage/'.$item->surat) }}" target="_blank">Lihat File</a>@else<span class="muted">Tidak ada</span>@endif</td>
                    <td>
                      <div class="actions">
                        <form action="{{ route('booking.approve', $item) }}" method="POST">@csrf @method('PATCH')<button class="green" type="submit">Setujui</button></form>
                        <form action="{{ route('booking.reject', $item) }}" method="POST">@csrf @method('PATCH')<button class="red" type="submit">Tolak</button></form>
                        <a class="btn orange" href="{{ route('booking.edit', $item) }}">Edit</a>
                        <form action="{{ route('booking.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data kunjungan ini?')">@csrf @method('DELETE')<button class="red" type="submit">Hapus</button></form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="12">Belum ada data rombongan.</td></tr>
                @endforelse
                </tbody>
              </table>
            </div>
            <div class="pagination"><button class="gray" type="button" id="prevPage">Sebelumnya</button><span class="muted" id="pageInfo">Halaman 1</span><button class="gray" type="button" id="nextPage">Berikutnya</button></div>
          </div>
        </section>

        <section class="grid" id="analisis">
          <div class="card chart-card span-6"><h2>Tren Kunjungan</h2><canvas id="trendChart"></canvas></div>
          <div class="card chart-card span-6"><h2>Cluster Kunjungan</h2><canvas id="clusterChart"></canvas></div>
          <div class="card chart-card span-6"><h2>Statistik Layanan</h2><canvas id="layananChart"></canvas></div>
          <div class="card chart-card span-6"><h2>Kepadatan Sesi</h2><canvas id="sesiChart"></canvas></div>
          <div class="card span-12">
            <h2>Catatan Metode</h2>
            <p class="muted">Implementasi clustering sederhana menggunakan interval jumlah rombongan agar sesuai dengan kebutuhan sistem real-time dan laporan PKL.</p>
            <div class="actions"><span class="badge kecil">Hijau = kecil</span><span class="badge sedang">Kuning = sedang</span><span class="badge besar">Merah = besar</span></div>
          </div>
        </section>

        <section class="grid" id="monitoring">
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
              @endforeach
            </div>
          </div>
          <div class="card span-7">
            <h2>Jadwal Harian & Warning Kepadatan</h2>
            <div class="timeline">
              @forelse($jadwalHariIni as $item)
                <div class="timeline-item">
                  <b>{{ substr((string) $item->jam, 0, 5) }} - {{ $item->instansi }}</b>
                  <p class="muted">{{ $item->layanan }} | {{ $item->sesi }} | {{ $item->jumlah }} orang | {{ $item->alasan }}</p>
                </div>
              @empty
                <div class="timeline-item"><p class="muted">Belum ada kunjungan hari ini.</p></div>
              @endforelse
            </div>
          </div>
        </section>
      @endif
    </main>

    <footer class="footer">
      <span>Sistem Rekomendasi Kunjungan Rombongan Dispersip Kalsel</span>
      <span>&copy; <span id="yearNow"></span> Dinas Perpustakaan dan Kearsipan Provinsi Kalimantan Selatan</span>
    </footer>
  </section>
</div>

<script>
  const dateTarget = document.getElementById('realtimeDate');
  const yearTarget = document.getElementById('yearNow');
  function renderTime() {
    const now = new Date();
    if (dateTarget) dateTarget.textContent = now.toLocaleString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
    if (yearTarget) yearTarget.textContent = now.getFullYear();
  }
  renderTime();
  setInterval(renderTime, 30000);

  document.querySelectorAll('.side-link').forEach(link => {
    link.addEventListener('click', () => {
      document.querySelectorAll('.side-link').forEach(item => item.classList.remove('active'));
      link.classList.add('active');
    });
  });

  const table = document.getElementById('bookingTable');
  const tableSearch = document.getElementById('tableSearch');
  const statusFilter = document.getElementById('statusFilter');
  const clusterFilter = document.getElementById('clusterFilter');
  const pageInfo = document.getElementById('pageInfo');
  const rowsPerPage = 10;
  let currentPage = 1;

  function filteredRows() {
    if (!table) return [];
    const search = (tableSearch?.value || '').toLowerCase();
    const status = (statusFilter?.value || '').toLowerCase();
    const cluster = (clusterFilter?.value || '').toLowerCase();
    return Array.from(table.querySelectorAll('tbody tr')).filter(row => {
      const text = row.innerText.toLowerCase();
      return (!search || text.includes(search)) && (!status || text.includes(status)) && (!cluster || text.includes(cluster));
    });
  }

  function renderTablePage() {
    if (!table) return;
    const allRows = Array.from(table.querySelectorAll('tbody tr'));
    const visible = filteredRows();
    const totalPages = Math.max(Math.ceil(visible.length / rowsPerPage), 1);
    currentPage = Math.min(currentPage, totalPages);
    allRows.forEach(row => row.style.display = 'none');
    visible.slice((currentPage - 1) * rowsPerPage, currentPage * rowsPerPage).forEach(row => row.style.display = '');
    if (pageInfo) pageInfo.textContent = `Halaman ${currentPage} dari ${totalPages}`;
  }

  [tableSearch, statusFilter, clusterFilter].forEach(input => {
    input?.addEventListener('input', () => { currentPage = 1; renderTablePage(); });
    input?.addEventListener('change', () => { currentPage = 1; renderTablePage(); });
  });
  document.getElementById('applyFilter')?.addEventListener('click', () => {
    currentPage = 1;
    renderTablePage();
  });
  document.getElementById('prevPage')?.addEventListener('click', () => { currentPage = Math.max(currentPage - 1, 1); renderTablePage(); });
  document.getElementById('nextPage')?.addEventListener('click', () => { currentPage += 1; renderTablePage(); });

  table?.querySelectorAll('th[data-sort]').forEach((th, index) => {
    th.addEventListener('click', () => {
      const tbody = table.querySelector('tbody');
      const rows = Array.from(tbody.querySelectorAll('tr'));
      const dir = th.dataset.dir === 'asc' ? -1 : 1;
      th.dataset.dir = dir === 1 ? 'asc' : 'desc';
      rows.sort((a, b) => {
        const av = a.children[index]?.dataset.value || a.children[index]?.innerText || '';
        const bv = b.children[index]?.dataset.value || b.children[index]?.innerText || '';
        return th.dataset.sort === 'number' ? (Number(av) - Number(bv)) * dir : av.localeCompare(bv) * dir;
      });
      rows.forEach(row => tbody.appendChild(row));
      renderTablePage();
    });
  });
  renderTablePage();

  if (window.Chart) {
    const commonOptions = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' }, tooltip: { padding: 10 } }, animation: { duration: 900 } };
    new Chart(document.getElementById('trendChart'), {
      type: 'line',
      data: { labels: @json($trendLabels ?? []), datasets: [{ label: 'Jumlah Orang', data: @json($trendData ?? []), borderColor: '#2563eb', backgroundColor: 'rgba(37, 99, 235, .14)', tension: .35, fill: true }] },
      options: commonOptions
    });
    new Chart(document.getElementById('clusterChart'), {
      type: 'doughnut',
      data: { labels: ['Kecil', 'Sedang', 'Besar'], datasets: [{ data: [{{ $clusterKecil }}, {{ $clusterSedang }}, {{ $clusterBesar }}], backgroundColor: ['#16a34a', '#f59e0b', '#dc2626'], borderWidth: 0 }] },
      options: commonOptions
    });
    new Chart(document.getElementById('layananChart'), {
      type: 'bar',
      data: { labels: @json($layananLabels ?? []), datasets: [{ label: 'Total Kunjungan', data: @json($layananData ?? []), backgroundColor: '#0f2f5f', borderRadius: 8 }] },
      options: commonOptions
    });
    new Chart(document.getElementById('sesiChart'), {
      type: 'bar',
      data: { labels: @json($sesiLabels ?? []), datasets: [{ label: 'Kepadatan Sesi', data: @json($sesiData ?? []), backgroundColor: ['#2563eb', '#16a34a', '#f59e0b', '#dc2626'], borderRadius: 8 }] },
      options: commonOptions
    });
  }
</script>
</body>
</html>
