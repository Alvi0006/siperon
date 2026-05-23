@extends('layouts.dashboard', ['active' => 'developer'])

@section('content')
<section class="page-hero">
    <div>
        <h1>Developer Panel</h1>
        <p class="muted">Panel khusus akun developer SIPERON.</p>
    </div>
</section>

<section class="grid">
    <div class="card span-6">
        <h2>Identitas Developer</h2>
        <p><b>Mahasiswa PKL Informatika</b></p>
        <p class="muted">Pengembangan sistem monitoring dan rekomendasi kunjungan rombongan DISPERSIP Provinsi Kalimantan Selatan.</p>
    </div>
    <div class="card span-6">
        <h2>Status Sistem</h2>
        <div class="actions"><span class="badge kecil">{{ $developerStats['status'] }}</span><span class="badge info">Laravel + MySQL</span></div>
    </div>
    <div class="card stat-card stat-blue span-3"><span>Jumlah Booking</span><b>{{ $developerStats['booking'] }}</b></div>
    <div class="card stat-card stat-green span-3"><span>Jumlah User</span><b>{{ $developerStats['user'] }}</b></div>
    <div class="card stat-card stat-orange span-3"><span>Menunggu</span><b>{{ $developerStats['menunggu'] }}</b></div>
    <div class="card stat-card stat-red span-3"><span>Log Aktivitas</span><b>{{ $activityLogs->count() }}</b></div>
    <div class="card span-12">
        <h2>Log Aktivitas Admin</h2>
        <div class="timeline">
            @forelse($activityLogs as $log)
                <div class="timeline-item"><b>{{ $log->jenis_aktivitas }}</b><p class="muted">{{ $log->nama_admin }} - {{ $log->created_at->format('d-m-Y H:i') }} WIB<br>{{ $log->keterangan }}</p></div>
            @empty
                <div class="timeline-item"><p class="muted">Belum ada log aktivitas.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
