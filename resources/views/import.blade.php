<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Import Excel data kunjungan rombongan perpustakaan Dispersip Kalsel.">
    <title>Sistem Rekomendasi Kunjungan Rombongan | Dispersip Kalsel</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <style>
        body { margin: 0; background: #f4f7fb; color: #172033; font-family: Arial, Helvetica, sans-serif; }
        .wrap { width: min(760px, calc(100% - 32px)); margin: 0 auto; padding: 34px 0; }
        .card { background: #fff; border: 1px solid #dce5f0; border-radius: 14px; padding: 24px; box-shadow: 0 18px 45px rgba(15, 23, 42, .08); }
        a { color: #1d4ed8; font-weight: 800; text-decoration: none; }
        label { display: block; margin: 18px 0 8px; color: #334155; font-weight: 800; }
        input { width: 100%; box-sizing: border-box; min-height: 46px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 10px; }
        button { margin-top: 16px; min-height: 44px; border: 0; border-radius: 10px; padding: 10px 16px; background: #0f2f5f; color: #fff; font-weight: 800; cursor: pointer; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; }
        .actions button { width: auto; }
        .light { background: #eef4ff; color: #0f2f5f; }
        .notice { margin: 16px 0; padding: 12px 14px; border-radius: 10px; background: #ecfdf5; color: #166534; }
        .info { margin: 16px 0; padding: 12px 14px; border-radius: 10px; background: #eff6ff; color: #1e3a8a; }
        .loading { display: none; margin-top: 14px; padding: 12px 14px; border-radius: 10px; background: #f8fafc; color: #334155; font-weight: 800; }
        .loading.show { display: block; }
        .error { margin: 16px 0; padding: 12px 14px; border-radius: 10px; background: #fef2f2; color: #991b1b; }
        .muted { color: #64748b; line-height: 1.55; }
        .table-wrap { overflow-x: auto; margin-top: 18px; border: 1px solid #dce5f0; border-radius: 12px; }
        table { width: 100%; border-collapse: collapse; min-width: 620px; }
        th, td { padding: 10px; border-bottom: 1px solid #dce5f0; text-align: left; font-size: 13px; }
        th { background: #f8fafc; color: #334155; }
    </style>
</head>
<body>
    <main class="wrap">
        <p><a href="{{ route('booking.data') }}">Kembali ke Data Rombongan</a></p>
        <section class="card">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width:54px;height:54px;border-radius:16px;box-shadow:0 12px 26px rgba(15,47,95,.12)">
            <h1>Import Data Kunjungan</h1>
            <p class="muted">Unggah file Excel/CSV dengan heading seperti tanggal, jam, instansi, kategori, jumlah, layanan, sesi, status, dan rekomendasi. Sistem akan melengkapi cluster dan normalisasi data otomatis.</p>

            @if(session('success'))
                <div class="notice">{{ session('success') }}</div>
            @endif
            @if(session('info'))
                <div class="info">{{ session('info') }}</div>
            @endif

            @if($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form id="importForm" action="{{ route('import.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label>File Excel / CSV</label>
                <input type="file" name="file" accept=".xlsx,.csv" required>
                <div class="actions">
                    <button class="light" type="submit" name="preview" value="1">Preview Data</button>
                    <button type="submit">Import Sekarang</button>
                </div>
                <div class="loading" id="importLoading">Memproses file, mohon tunggu...</div>
            </form>

            @if(session('preview_rows'))
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                @foreach(array_keys(session('preview_rows')[0] ?? []) as $heading)
                                    <th>{{ $heading }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(session('preview_rows') as $row)
                                <tr>
                                    @foreach($row as $value)
                                        <td>{{ $value ?: '-' }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="muted">Preview menampilkan maksimal 8 baris pertama. Jika sudah sesuai, pilih file yang sama lalu klik Import Sekarang.</p>
            @endif
        </section>
    </main>
    <script>
        document.getElementById('importForm')?.addEventListener('submit', event => {
            const submitter = event.submitter;
            const loading = document.getElementById('importLoading');
            if (loading) {
                loading.textContent = submitter?.value === '1' ? 'Membuat preview data...' : 'Mengimport data kunjungan...';
                loading.classList.add('show');
            }
            document.querySelectorAll('button').forEach(button => button.disabled = true);
        });
    </script>
</body>
</html>
