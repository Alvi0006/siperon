@extends('layouts.dashboard', ['active' => 'input'])

@section('content')
<section class="page-hero">
    <div>
        <h1>Input Kunjungan</h1>
        <p class="muted">Form input rombongan dengan clustering, cek kapasitas, sesi otomatis, dan rule-based recommendation.</p>
    </div>
</section>

<section class="grid">
    <div class="card span-5">
        @if($isAdmin ?? false)
        <div class="card span-12">
            <h2>Import Data Excel / CSV</h2>

            <form action="{{ route('booking.import') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="form-row">
                    <div>
                        <label>Upload File</label>

                        <input type="file"
                            name="file"
                            accept=".xlsx,.xls,.csv"
                            required>

                        <p class="muted">
                            Format didukung: XLSX, XLS, CSV
                        </p>
                    </div>

                    <div style="display:flex;align-items:end;">
                        <button class="green" type="submit">
                            Import Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
        @endif
        <h2>{{ isset($booking) ? 'Edit Kunjungan' : 'Form Input Kunjungan' }}</h2>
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
                    <input type="date" name="tanggal" id="tanggalKunjungan" value="{{ old('tanggal', $booking->tanggal ?? '') }}" required>
                    <p class="muted" id="hariOtomatis">Hari akan terisi otomatis dalam bahasa Indonesia.</p>
                </div>
                <div>
                    <label>Jam</label>
                    <input type="time" name="jam" value="{{ old('jam', isset($booking) ? substr((string) $booking->jam, 0, 5) : '') }}" required>
                    <p class="muted">Sesi Teater: 09.00 - 11.49 (Pagi / AM), 11.50 - selesai (Siang / PM).</p>
                </div>
            </div>
            <div class="form-row">
                <div>
                    <label>Layanan</label>
                    <select name="layanan" id="layananOtomatis" required>
                        @foreach(['Layanan Umum','Layanan Anak','Layanan Teater'] as $layanan)
                            <option value="{{ $layanan }}" @selected(old('layanan', $booking->layanan_awal ?? 'Layanan Teater') === $layanan)>{{ $layanan }}</option>
                        @endforeach
                    </select>
                    <p class="muted">Semua admin dapat membantu input lintas layanan. Sistem tetap mengecek rekomendasi, kapasitas, dan duplicate.</p>
                </div>
                <div>
                    <label>Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" inputmode="numeric" maxlength="15" placeholder="Contoh: 081234567890" value="{{ old('whatsapp', $booking->whatsapp ?? '') }}" required>
                </div>
            </div>
            <label>Upload Surat {{ isset($booking) ? '(kosongkan jika tidak diganti)' : '(opsional)' }}</label>
            <input type="file" name="surat" accept=".pdf,.jpg,.jpeg,.png">
            <p class="muted">Format surat: PDF/JPG/PNG, maksimal 4 MB.</p>
            <label>Catatan Tambahan</label>
            <textarea name="catatan" placeholder="Catatan kebutuhan layanan atau kondisi khusus" required>{{ old('catatan', $booking->catatan ?? '') }}</textarea>
            @if($isAdmin ?? false)
                <label>Catatan Admin</label>
                <textarea name="catatan_admin" placeholder="Contoh: Harap hadir 15 menit sebelum sesi dimulai.">{{ old('catatan_admin', $booking->catatan_admin ?? '') }}</textarea>
            @endif
            <button class="green" type="submit">{{ isset($booking) ? 'Update' : 'Simpan' }}</button>
            @isset($booking)<a class="btn gray" href="{{ route('booking.data') }}">Batal</a>@endisset
        </form>
    </div>

    <div class="card span-7" id="hasil-rekomendasi">
        <h2>Hasil Rekomendasi Otomatis</h2>
        @if(session('hasil_rekomendasi'))
            @php($hasil = session('hasil_rekomendasi'))
            <div class="grid" style="margin-top:0">
                <div class="card span-6"><span class="muted">Cluster</span><h3><span class="badge {{ strtolower($hasil['cluster']) }}">Cluster {{ $hasil['cluster'] }}</span></h3><p class="muted">Clustering sederhana berbasis interval jumlah rombongan.</p></div>
                <div class="card span-6"><span class="muted">Layanan</span><h3>{{ $hasil['layanan'] }}</h3></div>
                <div class="card span-6"><span class="muted">Sesi</span><h3>{{ $hasil['sesi'] }}</h3></div>
                <div class="card span-6"><span class="muted">Kapasitas Layanan</span><h3>{{ $hasil['terpakai_layanan'] }}/{{ $hasil['kapasitas_layanan'] }} orang</h3></div>
                <div class="card span-6"><span class="muted">Sisa Layanan</span><h3>{{ max($hasil['sisa_layanan'], 0) }} orang</h3></div>
                <div class="card span-6"><span class="muted">Sisa Kapasitas Sesi</span><h3>{{ max($hasil['sisa_sesi'], 0) }} orang</h3></div>
                <div class="card span-6"><span class="muted">Jumlah Dijadwalkan</span><h3>{{ $hasil['jumlah_dijadwalkan'] }} orang</h3></div>
                <div class="card span-6"><span class="muted">Dialihkan</span><h3>{{ $hasil['jumlah_dialihkan'] }} orang</h3></div>
            </div>
            @if($hasil['sisa_layanan'] < $hasil['jumlah'] || $hasil['sisa_sesi'] < $hasil['jumlah'])
                <div class="notice error">Kapasitas tidak cukup. Sistem memberi alternatif layanan atau sesi.</div>
            @endif
            <h3>Rule-Based Recommendation</h3>
            <ul>@foreach($hasil['alasan'] as $alasan)<li>{{ $alasan }}</li>@endforeach</ul>
            <div class="actions"><a class="btn navy" href="{{ $hasil['bukti_url'] }}">Download Bukti Pendaftaran</a></div>
        @else
            <div class="timeline">
                <div class="timeline-item"><b>1. Clustering</b><p class="muted">Cluster Kecil <= 30, Cluster Sedang 31-60, Cluster Besar > 60.</p><div class="actions"><span class="badge kecil">Hijau</span><span class="badge sedang">Orange</span><span class="badge besar">Merah</span></div></div>
                <div class="timeline-item"><b>2. Sesi Cerdas</b><p class="muted">Jam 09.00-11.59 masuk Sesi Pagi, jam 12.00 ke atas masuk Sesi Siang.</p></div>
                <div class="timeline-item"><b>3. Rekomendasi</b><p class="muted">Sistem mengecek kategori, kapasitas, teater penuh, dan kepadatan hari.</p></div>
            </div>
        @endif
    </div>
    <div class="card span-12">
        <h2>Kontak Admin Layanan</h2>
        <div class="grid" style="margin-top:0">
            @foreach($adminContacts as $nama => $nomor)
                <div class="mini-stat span-4">
                    <span class="muted">{{ $nama }}</span>
                    <b>{{ $nomor }}</b>
                    <a class="btn green" href="https://wa.me/{{ preg_replace('/^0/', '62', $nomor) }}" target="_blank">Hubungi Admin</a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
const tanggalInput = document.getElementById('tanggalKunjungan');
const hariOtomatis = document.getElementById('hariOtomatis');
function syncHari() {
    if (!tanggalInput?.value || !hariOtomatis) return;
    const date = new Date(tanggalInput.value + 'T00:00:00');
    const hari = date.toLocaleDateString('id-ID', { weekday: 'long' });
    hariOtomatis.textContent = `Hari: ${hari.charAt(0).toUpperCase() + hari.slice(1)}`;
    if (['Jumat', 'Sabtu', 'Minggu'].includes(hariOtomatis.textContent.replace('Hari: ', ''))) {
        hariOtomatis.textContent += ' - layanan rombongan tersedia Senin sampai Kamis.';
    }
}
tanggalInput?.addEventListener('change', syncHari);
syncHari();
</script>
@endpush
