@extends('layouts.dashboard', ['active' => 'data'])

@section('content')
<section class="page-hero">
    <div>
        <h1>{{ ($isUser ?? false) ? 'Status Kunjungan' : 'Data Rombongan' }}</h1>
        <p class="muted">{{ ($isUser ?? false) ? 'Pantau status input kunjungan dan edit data selama masih menunggu persetujuan.' : 'Kelola tabel kunjungan, filter, file surat, dan status persetujuan.' }}</p>
    </div>
</section>

<section class="grid">
    <div class="card span-12">
        <div class="table-tools">
            <input type="search" id="tableSearch" placeholder="Search instansi, layanan, status...">
            <input type="date" id="tanggalFilter">
            <select id="layananFilter"><option value="">Semua Layanan</option><option value="Layanan Umum">Layanan Umum</option><option value="Layanan Anak">Layanan Anak</option><option value="Layanan Teater">Layanan Teater</option></select>
            <select id="sesiFilter"><option value="">Semua Sesi</option><option value="Sesi 1 / Pagi">Sesi 1 / Pagi</option><option value="Sesi 2 / Siang">Sesi 2 / Siang</option></select>
            <select id="statusFilter"><option value="">Semua Status</option><option value="Menunggu">Menunggu</option><option value="Disetujui">Disetujui</option><option value="Ditolak">Ditolak</option></select>
            <select id="kategoriFilter"><option value="">Semua Kategori</option><option value="Anak">Anak</option><option value="Pelajar">Pelajar</option><option value="Mahasiswa">Mahasiswa</option><option value="Umum">Umum</option></select>
        </div>
        <div class="table-wrap">
            <table id="bookingTable">
                <thead>
                    <tr>
                        <th data-sort="text">No. Pendaftaran</th><th data-sort="text">Tanggal</th><th data-sort="text">Hari</th><th data-sort="text">Instansi</th><th data-sort="text">Kategori</th>
                        <th data-sort="number">Jumlah</th><th data-sort="text">Cluster</th><th data-sort="text">Layanan</th><th data-sort="text">Sesi</th>
                        <th>WhatsApp</th><th data-sort="text">Status</th><th>Diinput Oleh</th><th>Lock</th><th>Catatan Admin</th><th data-sort="text">Rekomendasi</th><th>File Surat</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($bookings as $item)
                    @php
                        try {
                            $tanggalParsed = str_contains($item->tanggal, '/')
                                ? \Carbon\Carbon::createFromFormat('d/m/Y', trim($item->tanggal))
                                : \Carbon\Carbon::parse($item->tanggal);
                        } catch (\Exception $e) {
                            $tanggalParsed = now();
                        }
                    @endphp

                    <tr data-tanggal="{{ $tanggalParsed->format('Y-m-d') }}" data-layanan="{{ $item->layanan }}" data-sesi="{{ $item->sesi }}" data-status="{{ $item->status }}" data-kategori="{{ $item->kategori }}">
                        <td><b>{{ $item->nomor_pendaftaran ?: 'KR-'.date('Y').'-'.str_pad($item->id, 3, '0', STR_PAD_LEFT) }}</b></td>
                        <td>{{ $tanggalParsed->format('Y-m-d') }}</td>
                        <td>{{ $item->hari ?: $tanggalParsed->translatedFormat('l') }}</td>
                        <td><b>{{ $item->instansi }}</b>
                            @if($item->status === 'Menunggu' && optional($item->created_at)->isToday())
                                <span class="badge info">Baru</span>
                            @endif
                            <br><span class="muted">{{ $item->catatan ?: '-' }}</span></td>
                        <td><span class="badge info">{{ $item->kategori }}</span></td>
                        <td data-value="{{ $item->jumlah }}">{{ $item->jumlah }}</td>
                        <td><span class="badge {{ strtolower($item->cluster ?? '') }}">{{ $item->cluster ?: '-' }}</span></td>
                        <td>{{ in_array($item->layanan, ['Teater','Gedung Teater','Audio Visual','Audio Virtual']) ? 'Layanan Teater' : $item->layanan }}</td>
                        <td>{{ $item->sesi }}<br><span class="muted">{{ $item->jam ? substr((string) $item->jam, 0, 5) : '-' }}</span></td>
                        <td>{{ $item->whatsapp ?: '-' }}<br>@if($item->whatsapp)<a class="btn green" href="https://wa.me/{{ preg_replace('/^0/', '62', $item->whatsapp) }}" target="_blank">Hubungi WhatsApp</a>@endif</td>
                        <td><span class="badge {{ strtolower($item->status ?? '') }}">{{ $item->status }}</span></td>
                        <td>
                            {{ $item->nama_admin_input ?: optional($item->user)->name ?: '-' }}<br>
                            <span class="muted">{{ $item->role_input ?: optional($item->user)->role ?: '-' }}</span><br>
                            <span class="muted">{{ optional($item->created_at)->format('d-m-Y H:i') }}</span>
                        </td>
                        <td>
                            @if($item->locked_by && $item->locked_at && \Carbon\Carbon::parse($item->locked_at)->greaterThan(now()->subMinutes(20)))
                                <span class="badge sedang">Sedang diproses</span><br>
                                <span class="muted">{{ optional($item->lockedBy)->name ?: 'Admin lain' }}</span>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                        <td>{{ $item->catatan_admin ?: '-' }}</td>
                        <td>{{ $item->alasan ?: '-' }}</td>
                        <td>
                            @if($item->surat)
                                <div class="actions">
                                    <a class="btn light" href="{{ asset('storage/'.$item->surat) }}" target="_blank">Lihat</a>
                                    <a class="btn navy" href="{{ asset('storage/'.$item->surat) }}" download>Unduh</a>
                                </div>
                            @else
                                <span class="muted">Tidak ada</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                @php($layananPersetujuan = $item->layanan_awal ?: $item->layanan)
                                @php($bolehApprove = in_array(($role ?? ''), ['super_admin', 'admin'], true) || (($layananRole ?? null) && $layananPersetujuan === $layananRole))
                                @if(($isAdmin ?? false) && $bolehApprove)
                                    <form action="{{ route('booking.approve', $item) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="catatan_admin" value="Harap hadir 15 menit sebelum sesi dimulai."><button class="green" type="submit">Setujui</button></form>
                                    <form action="{{ route('booking.reject', $item) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="catatan_admin" value="Silakan konfirmasi ulang ke admin layanan."><button class="red" type="submit">Tolak</button></form>
                                @elseif($isAdmin ?? false)
                                    <span class="badge info">Approval bidang {{ $layananRole ?: 'super admin' }}</span>
                                @endif
                                @if(($isAdmin ?? false) || (($isUser ?? false) && $item->status !== 'Disetujui'))
                                    <a class="btn orange" href="{{ route('booking.edit', $item) }}">Edit</a>
                                @endif
                                @if($isAdmin ?? false)
                                    <form action="{{ route('booking.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus data kunjungan ini?')">@csrf @method('DELETE')<button class="red" type="submit">Hapus</button></form>
                                @endif
                                @if(($isUser ?? false) && $item->status === 'Disetujui')
                                    <span class="muted">Terkunci</span>
                                @endif
                                <a class="btn navy" href="{{ route('booking.bukti', $item) }}">Bukti PDF</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="17">Belum ada data rombongan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination"><button class="gray" type="button" id="prevPage">Sebelumnya</button><span class="muted" id="pageInfo">Halaman 1</span><button class="gray" type="button" id="nextPage">Berikutnya</button></div>
        @if($isAdmin ?? false)
            <div class="actions" style="justify-content:flex-end;margin-top:14px"><a class="btn green" href="{{ route('booking.export-pdf') }}" target="_blank">Export PDF</a></div>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
const table = document.getElementById('bookingTable');
const tableSearch = document.getElementById('tableSearch');
const tanggalFilter = document.getElementById('tanggalFilter');
const layananFilter = document.getElementById('layananFilter');
const sesiFilter = document.getElementById('sesiFilter');
const statusFilter = document.getElementById('statusFilter');
const kategoriFilter = document.getElementById('kategoriFilter');
const pageInfo = document.getElementById('pageInfo');
const rowsPerPage = 10;
let currentPage = 1;
function filteredRows() {
    if (!table) return [];
    const search = (tableSearch?.value || '').toLowerCase();
    const tanggal = tanggalFilter?.value || '';
    const layanan = (layananFilter?.value || '').toLowerCase();
    const sesi = (sesiFilter?.value || '').toLowerCase();
    const status = (statusFilter?.value || '').toLowerCase();
    const kategori = (kategoriFilter?.value || '').toLowerCase();
    return Array.from(table.querySelectorAll('tbody tr')).filter(row => {
        const text = row.innerText.toLowerCase();
        return (!search || text.includes(search))
            && (!tanggal || row.dataset.tanggal === tanggal)
            && (!layanan || (row.dataset.layanan || '').toLowerCase().includes(layanan))
            && (!sesi || (row.dataset.sesi || '').toLowerCase().includes(sesi))
            && (!status || (row.dataset.status || '').toLowerCase() === status)
            && (!kategori || (row.dataset.kategori || '').toLowerCase() === kategori);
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
[tableSearch, tanggalFilter, layananFilter, sesiFilter, statusFilter, kategoriFilter].forEach(input => {
    input?.addEventListener('input', () => { currentPage = 1; renderTablePage(); });
    input?.addEventListener('change', () => { currentPage = 1; renderTablePage(); });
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
</script>
@endpush
