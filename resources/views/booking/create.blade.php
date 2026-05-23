<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($booking) ? 'Edit' : 'Form Input' }} Kunjungan Rombongan</title>
    <style>
        body { margin: 0; background: #f5f7fb; color: #172033; font-family: Arial, Helvetica, sans-serif; }
        .container { width: min(760px, calc(100% - 32px)); margin: 0 auto; padding: 32px 0; }
        .card { background: #fff; border: 1px solid #d9e1ec; border-radius: 8px; padding: 22px; box-shadow: 0 12px 32px rgba(15, 23, 42, .08); }
        label { display: block; margin: 14px 0 6px; font-weight: 700; color: #334155; }
        input, select, textarea { width: 100%; min-height: 42px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font: inherit; box-sizing: border-box; }
        textarea { min-height: 90px; resize: vertical; }
        button { margin-top: 16px; min-height: 40px; border: 0; border-radius: 6px; padding: 10px 14px; background: #1f6feb; color: #fff; font-weight: 700; cursor: pointer; }
        .error { margin-bottom: 14px; border: 1px solid #fecaca; border-radius: 8px; padding: 12px; background: #fef2f2; color: #991b1b; }
        .nav { margin-bottom: 14px; }
        .nav a { color: #1f6feb; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
    <main class="container">
        <div class="nav"><a href="/booking">Dashboard Admin</a></div>

        <div class="card">
            <h3>{{ isset($booking) ? 'Edit Data Kunjungan Rombongan' : 'Form Input Kunjungan Rombongan' }}</h3>

            @if ($errors->any())
                <div class="error">
                    <b>Data belum lengkap:</b>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ isset($booking) ? '/booking/'.$booking->id : '/booking/proses' }}" method="POST" enctype="multipart/form-data">
                @csrf
                @isset($booking)
                    @method('PUT')
                @endisset

                <label>Nama Instansi</label>
                <input type="text" name="instansi" value="{{ old('instansi', $booking->instansi ?? '') }}" required>

                <label>Kategori</label>
                <select name="kategori" id="kategori" required>
                    <option value="">-- Pilih --</option>
                    <option value="Anak" @selected(old('kategori', $booking->kategori ?? '') === 'Anak')>Anak (TK/SD)</option>
                    <option value="Pelajar" @selected(old('kategori', $booking->kategori ?? '') === 'Pelajar')>Pelajar (SMP/SMA)</option>
                    <option value="Mahasiswa" @selected(old('kategori', $booking->kategori ?? '') === 'Mahasiswa')>Mahasiswa</option>
                    <option value="Umum" @selected(old('kategori', $booking->kategori ?? '') === 'Umum')>Umum</option>
                </select>

                <label>Jumlah Orang</label>
                <input type="number" name="jumlah" id="jumlah" value="{{ old('jumlah', $booking->jumlah ?? '') }}" min="1" required>

                <label>Tanggal Kunjungan</label>
                <input type="date" name="tanggal" value="{{ old('tanggal', $booking->tanggal ?? '') }}" required>

                <label>Jam Kedatangan</label>
                <input type="time" name="jam" id="jam" value="{{ old('jam', isset($booking) ? substr($booking->jam, 0, 5) : '') }}" required>

                <label>Pilihan Layanan</label>
                <select name="layanan" id="layanan">
                    <option value="Teater" @selected(old('layanan', $booking->layanan_awal ?? 'Teater') === 'Teater')>Teater</option>
                    <option value="Anak" @selected(old('layanan', $booking->layanan_awal ?? '') === 'Anak')>Layanan Anak</option>
                    <option value="Umum" @selected(old('layanan', $booking->layanan_awal ?? '') === 'Umum')>Layanan Umum</option>
                </select>

                <div id="teaterOpsi">
                    <label>Pilih Konten</label>
                    <select name="tontonan">
                        <option value="Film" @selected(old('tontonan', $booking->tontonan ?? '') === 'Film')>Film</option>
                        <option value="Dokumenter" @selected(old('tontonan', $booking->tontonan ?? '') === 'Dokumenter')>Dokumenter</option>
                    </select>

                    <label>Upload Surat {{ isset($booking) ? '(Kosongkan jika tidak diganti)' : '(Wajib)' }}</label>
                    <input type="file" name="surat">
                </div>

                <label>Catatan (Opsional)</label>
                <textarea name="catatan">{{ old('catatan', $booking->catatan ?? '') }}</textarea>

                <button type="submit">{{ isset($booking) ? 'Update Rekomendasi' : 'Proses Rekomendasi' }}</button>
            </form>
        </div>
    </main>

    <script>
        const layanan = document.getElementById('layanan');
        const teaterOpsi = document.getElementById('teaterOpsi');

        function toggleTeater() {
            teaterOpsi.style.display = layanan.value === 'Teater' ? 'block' : 'none';
        }

        layanan.addEventListener('change', toggleTeater);
        toggleTeater();
    </script>
</body>
</html>
