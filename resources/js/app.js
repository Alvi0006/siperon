/**
 * app.js — Sistem Rekomendasi Kunjungan Perpustakaan
 * Laravel 13 + Blade
 */

// =============================================
//  KONSTANTA & STATE
// =============================================
const KAPASITAS = { Teater: 60, Anak: 80, Umum: 120 };
const STORAGE_KEY = 'pkl_rombongan';

let chartInstance = null;
let editId        = null;
let hasilTerakhir = null;
let rombongan     = loadStorage();

// =============================================
//  INIT
// =============================================
document.addEventListener('DOMContentLoaded', () => {
    toggleTeater();
    renderSemua();
});

// =============================================
//  STORAGE HELPERS
// =============================================
function loadStorage() {
    try {
        return JSON.parse(localStorage.getItem(STORAGE_KEY)) || [];
    } catch {
        return [];
    }
}

function saveStorage() {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(rombongan));
}

// =============================================
//  FORM HELPERS
// =============================================
function get(id)           { return document.getElementById(id)?.value ?? ''; }
function setValue(id, val) { const el = document.getElementById(id); if (el) el.value = val; }

function toggleTeater() {
    const el = document.getElementById('teaterOpsi');
    if (el) el.classList.toggle('hidden', get('layanan') !== 'Teater');
}

function resetForm(clearResult = true) {
    ['instansi','jumlah','tanggal','jam','catatan'].forEach(id => setValue(id, ''));
    setValue('kategori',  '');
    setValue('layanan',   'Teater');
    setValue('tontonan',  'Film');

    const suratEl = document.getElementById('surat');
    if (suratEl) suratEl.value = '';

    editId        = null;
    hasilTerakhir = null;

    toggleTeater();
    setStep('stepInput');

    if (clearResult) {
        tampilHasil(
            `<h2>Halaman Hasil Rekomendasi</h2>
             <p class="muted">Hasil akan muncul setelah tombol Proses Rekomendasi ditekan.</p>`,
            false
        );
    }
}

// =============================================
//  PROSES REKOMENDASI
// =============================================
function prosesRekomendasi() {
    const input = ambilInput();
    const error = validasi(input);

    if (error) {
        tampilHasil(`<h2>Halaman Hasil Rekomendasi</h2><p style="color:#c62828">${escapeHtml(error)}</p>`, false);
        return;
    }

    const analisis = analisisData(input);
    hasilTerakhir  = { ...input, ...analisis, id: editId || Date.now(), status: analisis.status };

    setStep('stepRekomendasi');

    tampilHasil(`
        <h2>Hasil Rekomendasi</h2>
        <div class="analysis-box" style="margin-bottom:14px">
            <div class="analysis-item"><span class="muted">Cluster</span><b>${escapeHtml(analisis.cluster)}</b></div>
            <div class="analysis-item"><span class="muted">Layanan</span><b>${escapeHtml(labelLayanan(analisis.rekomendasi))}</b></div>
            <div class="analysis-item"><span class="muted">Sesi</span><b>${escapeHtml(analisis.sesi)}</b></div>
            <div class="analysis-item"><span class="muted">Status</span><b style="font-size:14px">${escapeHtml(analisis.status)}</b></div>
        </div>
        <p><b>Alasan:</b> ${escapeHtml(analisis.alasan)}</p>
        <div class="actions">
            <button class="success" onclick="simpanRombongan()">Simpan</button>
            <button class="ghost" onclick="resetForm()">Batal</button>
        </div>
    `, true);

    scrollToSection('hasil');
}

function ambilInput() {
    return {
        instansi  : get('instansi').trim(),
        kategori  : get('kategori'),
        jumlah    : Number(get('jumlah')),
        tanggal   : get('tanggal'),
        jam       : get('jam'),
        layanan   : get('layanan'),
        tontonan  : get('tontonan'),
        surat     : document.getElementById('surat')?.files[0]?.name || '',
        catatan   : get('catatan').trim(),
    };
}

function validasi(input) {
    if (!input.instansi)                                return 'Nama instansi wajib diisi.';
    if (!input.kategori)                                return 'Kategori wajib dipilih.';
    if (!Number.isInteger(input.jumlah) || input.jumlah < 1) return 'Jumlah orang harus berupa angka minimal 1.';
    if (!input.tanggal)                                 return 'Tanggal kunjungan wajib diisi.';
    if (!input.jam)                                     return 'Jam kedatangan wajib diisi.';
    if (input.layanan === 'Teater' && !input.surat && !editId) return 'Upload surat wajib untuk pilihan Teater.';
    return '';
}

// =============================================
//  RULE-BASED ANALYSIS
// =============================================
function analisisData(input) {
    setStep('stepAnalisis');

    // Cluster
    const cluster = input.jumlah <= 30 ? 'Kecil' : input.jumlah <= 60 ? 'Sedang' : 'Besar';

    // Sesi berdasarkan jam
    const jamInt = Number(input.jam.slice(0, 2));
    const sesi   = jamInt < 12 ? 'Sesi 1 (09:00)' : 'Sesi 2 (12:00)';

    let rekomendasi = input.layanan;
    const alasan    = [];

    // Rule 1: teater melebihi kapasitas
    if (input.layanan === 'Teater' && input.jumlah > KAPASITAS.Teater) {
        rekomendasi = 'Umum';
        alasan.push('Jumlah melebihi kapasitas teater (60 orang).');
    }

    // Rule 2: kategori anak → layanan anak
    if (input.kategori === 'Anak') {
        rekomendasi = 'Anak';
        alasan.push('Kategori anak diarahkan ke layanan anak.');
    }

    // Rule 3: kapasitas sisa tidak mencukupi
    const sisa = hitungSisa(input.tanggal, rekomendasi, editId);
    if (input.jumlah > sisa) {
        rekomendasi = 'Umum';
        alasan.push('Kapasitas layanan pilihan tidak mencukupi, diarahkan ke layanan umum.');
    }

    if (!alasan.length) {
        alasan.push('Pilihan layanan sesuai dengan kategori, jumlah, jam, dan sisa kapasitas.');
    }

    const statusOk = rekomendasi === input.layanan ||
                     (input.kategori === 'Anak' && rekomendasi === 'Anak');

    return {
        cluster,
        sesi,
        rekomendasi,
        alasan : alasan.join(' '),
        status : statusOk ? 'Menunggu' : 'Direkomendasikan Alih Layanan',
    };
}

// =============================================
//  SIMPAN / EDIT / HAPUS
// =============================================
function simpanRombongan() {
    if (!hasilTerakhir) return;

    if (editId) {
        rombongan = rombongan.map(item => item.id === editId ? hasilTerakhir : item);
    } else {
        rombongan.push(hasilTerakhir);
    }

    saveStorage();
    setStep('stepSimpan');
    hasilTerakhir = null;
    editId        = null;
    resetForm(false);
    renderSemua();

    tampilHasil(
        `<h2>Data Berhasil Disimpan ✓</h2>
         <p>Data rombongan sudah masuk ke monitoring dan dashboard admin.</p>
         <div class="actions"><button class="ghost" onclick="resetForm()">Input Baru</button></div>`,
        true
    );

    scrollToSection('data');
}

function editData(id) {
    const data = rombongan.find(r => r.id === id);
    if (!data) return;

    editId = id;
    setValue('instansi',  data.instansi);
    setValue('kategori',  data.kategori);
    setValue('jumlah',    data.jumlah);
    setValue('tanggal',   data.tanggal);
    setValue('jam',       data.jam);
    setValue('layanan',   data.layanan);
    setValue('tontonan',  data.tontonan || 'Film');
    setValue('catatan',   data.catatan  || '');
    toggleTeater();
    setStep('stepInput');

    tampilHasil(
        `<h2>Mode Edit</h2>
         <p class="muted">Ubah form lalu tekan <b>Proses Rekomendasi</b> untuk menghitung ulang.</p>`,
        false
    );
    scrollToSection('form');
}

function hapusData(id) {
    if (!confirm('Hapus data rombongan ini?')) return;
    rombongan = rombongan.filter(r => r.id !== id);
    saveStorage();
    renderSemua();
}

function hapusSemua() {
    if (!confirm('Hapus semua data rombongan?')) return;
    rombongan = [];
    saveStorage();
    renderSemua();
}

function isiContoh() {
    const today = new Date().toISOString().slice(0, 10);
    rombongan = [
        {
            id: 1, instansi: 'TK Harapan Bangsa', kategori: 'Anak', jumlah: 18,
            tanggal: today, jam: '09:00', layanan: 'Teater', tontonan: 'Film',
            surat: 'surat-tk.pdf', catatan: 'Tema literasi anak',
            cluster: 'Kecil', sesi: 'Sesi 1 (09:00)', rekomendasi: 'Anak',
            alasan: 'Kategori anak diarahkan ke layanan anak.',
            status: 'Direkomendasikan Alih Layanan',
        },
        {
            id: 2, instansi: 'SMA Nusantara', kategori: 'Pelajar', jumlah: 42,
            tanggal: today, jam: '10:00', layanan: 'Teater', tontonan: 'Dokumenter',
            surat: 'surat-sma.pdf', catatan: '',
            cluster: 'Sedang', sesi: 'Sesi 1 (09:00)', rekomendasi: 'Teater',
            alasan: 'Pilihan layanan sesuai dengan kategori, jumlah, jam, dan sisa kapasitas.',
            status: 'Menunggu',
        },
        {
            id: 3, instansi: 'Komunitas Literasi Kota', kategori: 'Umum', jumlah: 75,
            tanggal: today, jam: '13:00', layanan: 'Teater', tontonan: 'Dokumenter',
            surat: 'surat-komunitas.pdf', catatan: 'Diskusi layanan kunjungan',
            cluster: 'Besar', sesi: 'Sesi 2 (12:00)', rekomendasi: 'Umum',
            alasan: 'Jumlah melebihi kapasitas teater (60 orang).',
            status: 'Direkomendasikan Alih Layanan',
        },
    ];
    saveStorage();
    renderSemua();
}

// =============================================
//  RENDER
// =============================================
function renderSemua() {
    renderDashboard();
    renderTabel();
    renderChart();
}

function renderDashboard() {
    const hariIni = new Date().toISOString().slice(0, 10);
    const hari    = rombongan.filter(r => r.tanggal === hariIni);

    document.getElementById('statHariIni').innerText = hari.length;

    ['Teater','Anak','Umum'].forEach(layanan => {
        const terpakai = hari
            .filter(r => r.rekomendasi === layanan)
            .reduce((sum, r) => sum + Number(r.jumlah || 0), 0);

        const sisa = Math.max(KAPASITAS[layanan] - terpakai, 0);
        document.getElementById(`sisa${layanan}`).innerText = sisa;

        const pct = Math.min((terpakai / KAPASITAS[layanan]) * 100, 100);
        document.getElementById(`bar${layanan}`).style.width = `${pct}%`;
    });
}

function renderTabel() {
    const tbody = document.getElementById('dataRombongan');
    if (!tbody) return;

    if (!rombongan.length) {
        tbody.innerHTML = `<tr><td colspan="8"><div class="empty">Belum ada data rombongan.</div></td></tr>`;
        return;
    }

    tbody.innerHTML = rombongan.map(r => `
        <tr>
            <td>
                <b>${escapeHtml(r.instansi)}</b><br>
                <span class="muted">${escapeHtml(r.catatan || '-')}</span>
            </td>
            <td>${escapeHtml(r.kategori)}</td>
            <td>${Number(r.jumlah)} orang</td>
            <td>
                ${formatTanggal(r.tanggal)}<br>
                <span class="muted">${escapeHtml(r.jam)} | ${escapeHtml(r.sesi)}</span>
            </td>
            <td>${clusterBadge(r.cluster)}</td>
            <td>
                ${escapeHtml(labelLayanan(r.rekomendasi))}<br>
                <span class="muted" style="font-size:12px">${escapeHtml(r.alasan)}</span>
            </td>
            <td>
                <span class="badge ${r.status === 'Menunggu' ? 'wait' : 'move'}">
                    ${escapeHtml(r.status)}
                </span>
            </td>
            <td>
                <div class="actions">
                    <button class="secondary" onclick="editData(${r.id})">Edit</button>
                    <button class="danger"    onclick="hapusData(${r.id})">Hapus</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function renderChart() {
    const grouped = {};
    rombongan.forEach(r => {
        grouped[r.tanggal] ||= { Kecil: 0, Sedang: 0, Besar: 0 };
        grouped[r.tanggal][r.cluster] += 1;
    });

    const labels = Object.keys(grouped).sort();
    const ctx    = document.getElementById('chart');
    if (!ctx) return;

    if (chartInstance) chartInstance.destroy();

    chartInstance = new Chart(ctx, {
        type : 'bar',
        data : {
            labels,
            datasets : [
                { label: 'Cluster Kecil',  data: labels.map(l => grouped[l].Kecil),  backgroundColor: '#17803d' },
                { label: 'Cluster Sedang', data: labels.map(l => grouped[l].Sedang), backgroundColor: '#b7791f' },
                { label: 'Cluster Besar',  data: labels.map(l => grouped[l].Besar),  backgroundColor: '#c62828' },
            ],
        },
        options : {
            responsive          : true,
            maintainAspectRatio : false,
            scales : {
                x : { stacked: true },
                y : { stacked: true, beginAtZero: true, ticks: { precision: 0 } },
            },
        },
    });
}

// =============================================
//  UI HELPERS
// =============================================
function tampilHasil(html, success) {
    const el = document.getElementById('hasil');
    if (!el) return;
    el.innerHTML = html;
    el.classList.toggle('result', success);
}

function setStep(activeId) {
    ['stepInput','stepAnalisis','stepRekomendasi','stepSimpan'].forEach(id => {
        document.getElementById(id)?.classList.toggle('active', id === activeId);
    });
}

function scrollToSection(id) {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function clusterBadge(cluster) {
    return `<span class="badge ${String(cluster).toLowerCase()}">${escapeHtml(cluster)}</span>`;
}

function labelLayanan(value) {
    if (value === 'Anak') return 'Layanan Anak';
    if (value === 'Umum') return 'Layanan Umum';
    return 'Teater';
}

function formatTanggal(value) {
    if (!value) return '-';
    return new Intl.DateTimeFormat('id-ID', {
        day: '2-digit', month: 'long', year: 'numeric',
    }).format(new Date(value + 'T00:00:00'));
}

function hitungSisa(tanggal, layanan, abaikanId) {
    const terpakai = rombongan
        .filter(r => r.tanggal === tanggal && r.rekomendasi === layanan && r.id !== abaikanId)
        .reduce((sum, r) => sum + Number(r.jumlah || 0), 0);
    return KAPASITAS[layanan] - terpakai;
}

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, ch => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;',
    }[ch]));
}
