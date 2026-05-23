@extends('layouts.dashboard', ['active' => 'about'])

@section('content')
<section class="page-hero">
    <div>
        <h1>Tentang SIPERON</h1>
        <p class="muted">Sistem Informasi Pelayanan Rombongan untuk mendukung monitoring kapasitas, rekomendasi layanan, dan dokumentasi laporan PKL DISPERSIP Kalsel.</p>
    </div>
</section>

<section class="grid">
    <div class="card span-6">
        <h2>Tujuan Sistem</h2>
        <p>SIPERON membantu petugas mengelola pengajuan kunjungan rombongan secara tertib, mulai dari input data, validasi jadwal, pembagian sesi, sampai approval layanan.</p>
    </div>
    <div class="card span-6">
        <h2>Manfaat Sistem</h2>
        <p>Petugas dapat membaca kapasitas layanan secara realtime, menghindari jadwal ganda, dan memberikan rekomendasi formal berdasarkan aturan operasional layanan.</p>
    </div>
    <div class="card span-4"><h2>Monitoring Kapasitas</h2><p class="muted">Kapasitas teater dihitung maksimal 60 orang per sesi dari data database.</p></div>
    <div class="card span-4"><h2>Digitalisasi Pelayanan</h2><p class="muted">User dapat melihat status pengajuan, catatan admin, dan bukti pendaftaran.</p></div>
    <div class="card span-4"><h2>Sinkron PKL</h2><p class="muted">Clustering sederhana dan rule-based recommendation dibuat realistis untuk kebutuhan laporan akademik.</p></div>
    <div class="card span-12">
        <h2>Kontak Layanan</h2>
        <div class="grid" style="margin-top:0">
            @foreach($adminContacts as $nama => $nomor)
                <div class="mini-stat span-4"><span class="muted">{{ $nama }}</span><b>{{ $nomor }}</b><a class="btn green" href="https://wa.me/{{ preg_replace('/^0/', '62', $nomor) }}" target="_blank">Hubungi Admin</a></div>
            @endforeach
        </div>
    </div>
</section>
@endsection
