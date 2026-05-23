<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ActivityLog;
use App\Models\User;
use App\Imports\BookingImport;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class BookingController extends Controller
{
    private const KAPASITAS_TEATER = 60;
    private const KAPASITAS_ANAK = 80;
    private const KAPASITAS_UMUM = 100;
    private const KAPASITAS_SESI = 60;
    private const BATAS_PADAT_HARIAN = 220;
    private const DEVELOPER_EMAIL = 'admin@perpustakaan.test';
    private const ADMIN_CONTACTS = [
        'Layanan Umum' => '085166656656',
        'Layanan Anak' => '081990300567',
        'Layanan Teater' => '085651170584',
    ];

    public function landing()
    {
        $bookings = Booking::all();

        return view('landing', [
            'totalKunjungan' => $bookings->count(),
            'totalLayananUmum' => $bookings->filter(fn ($booking) => $this->normalisasiLayanan($booking->layanan) === 'Layanan Umum')->count(),
            'totalLayananAnak' => $bookings->filter(fn ($booking) => $this->normalisasiLayanan($booking->layanan) === 'Layanan Anak')->count(),
            'totalLayananTeater' => $bookings->filter(fn ($booking) => $this->normalisasiLayanan($booking->layanan) === 'Layanan Teater')->count(),
        ]);
    }

    public function loginPage()
    {
        return view('auth.login');
    }

    public function index()
    {
        return $this->dashboard();
    }

    public function dashboard()
    {
        return view('pages.dashboard', $this->dashboardPayload());
    }

    public function inputPage()
    {
        return view('pages.input', $this->dashboardPayload());
    }

    public function dataPage()
    {
        return view('pages.data', $this->dashboardPayload());
    }

    public function analysisPage()
    {
        return view('pages.analysis', $this->dashboardPayload());
    }

    public function monitoringPage()
    {
        return view('pages.monitoring', $this->dashboardPayload());
    }

    public function aboutPage()
    {
        return view('pages.about', $this->dashboardPayload());
    }

    public function developerPanel()
    {
        abort_unless(Auth::user()?->email === self::DEVELOPER_EMAIL, 403);

        return view('pages.developer', $this->dashboardPayload());
    }

    public function bukti(Booking $booking)
    {
        abort_unless($this->canViewBooking($booking), 403);

        return view('booking.bukti', [
            'booking' => $booking,
            'adminContacts' => self::ADMIN_CONTACTS,
        ]);
    }

    private function dashboardPayload(): array
    {
        $authUser = Auth::user();
        $role = $authUser?->role ?? session('role');
        $loginName = $authUser?->name ?? session('login_name');
        $bookingsQuery = Booking::with(['user', 'inputAdmin', 'lockedBy'])
            ->orderByDesc('tanggal')
            ->orderByDesc('jam')
            ->orderByDesc('id');
        $chartQuery = Booking::orderBy('tanggal');

        if ($role === 'user') {
            $bookingsQuery->where('user_id', $authUser?->id);
            $chartQuery->where('user_id', $authUser?->id);
        }

        $layananRole = $this->layananUntukRole($role);
        if ($layananRole) {
            $chartQuery->where(function ($query) use ($layananRole) {
                $query->where('layanan', $layananRole)->orWhere('layanan_awal', $layananRole);
            });
        }

        $bookings = $bookingsQuery->get();
        $chartBookings = $chartQuery->get();
        $monitoringBookings = $layananRole
            ? $bookings->filter(fn ($booking) => $this->normalisasiLayanan($booking->layanan) === $layananRole || $this->normalisasiLayanan($booking->layanan_awal) === $layananRole)->values()
            : $bookings;
        $today = now()->toDateString();
        $startOfWeek = now()->startOfWeek()->toDateString();
        $endOfWeek = now()->endOfWeek()->toDateString();
        $startOfMonth = now()->startOfMonth()->toDateString();
        $endOfMonth = now()->endOfMonth()->toDateString();

        $hariIni = $monitoringBookings->where('tanggal', $today)->where('status', '!=', 'Ditolak');
        $terpakaiTeater = $hariIni->filter(fn ($booking) => $this->jenisLayanan($booking->layanan) === 'Teater')->sum('jumlah');
        $terpakaiAnak = $hariIni->filter(fn ($booking) => $this->jenisLayanan($booking->layanan) === 'Anak')->sum('jumlah');
        $terpakaiUmum = $hariIni->filter(fn ($booking) => $this->jenisLayanan($booking->layanan) === 'Umum')->sum('jumlah');
        $jadwalHariIni = $hariIni->sortBy('jam')->values();
        $kapasitas = [
            'Layanan Teater' => ['maksimal' => self::KAPASITAS_TEATER, 'terpakai' => $terpakaiTeater],
            'Layanan Anak' => ['maksimal' => self::KAPASITAS_ANAK, 'terpakai' => $terpakaiAnak],
            'Layanan Umum' => ['maksimal' => self::KAPASITAS_UMUM, 'terpakai' => $terpakaiUmum],
        ];
        $kapasitasSesi = [
            'Sesi 1 / Pagi' => ['maksimal' => self::KAPASITAS_SESI, 'terpakai' => $hariIni->filter(fn ($booking) => $this->normalisasiSesi($booking->sesi) === 'Sesi 1 / Pagi')->sum(fn ($booking) => $booking->jumlah_dijadwalkan ?: $booking->jumlah)],
            'Sesi 2 / Siang' => ['maksimal' => self::KAPASITAS_SESI, 'terpakai' => $hariIni->filter(fn ($booking) => $this->normalisasiSesi($booking->sesi) === 'Sesi 2 / Siang')->sum(fn ($booking) => $booking->jumlah_dijadwalkan ?: $booking->jumlah)],
        ];
        $sesiTerpadat = collect($kapasitasSesi)->sortByDesc('terpakai')->keys()->first() ?? '-';
        $layananTerpadat = collect($kapasitas)->sortByDesc('terpakai')->keys()->first() ?? '-';
        $layananChart = $this->chartLayanan($bookings);
        $sesiChart = $this->chartSesi($bookings);
        $monthlyTrend = $this->chartBulanan($chartBookings);
        $adminNotifications = $role === 'admin'
            ? Booking::where('status', 'Menunggu')->latest()->take(6)->get()
            : collect();
        $adminNotifications = $this->isAdminRole($role)
            ? Booking::where('status', 'Menunggu')
                ->when($layananRole ?? null, fn ($query, $layanan) => $query->where(function ($sub) use ($layanan) {
                    $sub->where('layanan', $layanan)->orWhere('layanan_awal', $layanan);
                }))
                ->latest()
                ->take(6)
                ->get()
            : collect();
        $activityLogs = ActivityLog::latest()->take(10)->get();

        return [
            'bookings' => $bookings,
            'totalHariIni' => $hariIni->count(),
            'totalMingguIni' => $monitoringBookings->whereBetween('tanggal', [$startOfWeek, $endOfWeek])->count(),
            'totalBulanIni' => $monitoringBookings->whereBetween('tanggal', [$startOfMonth, $endOfMonth])->count(),
            'totalLayananTeater' => $monitoringBookings->filter(fn ($booking) => $this->jenisLayanan($booking->layanan) === 'Teater')->count(),
            'totalLayananAnak' => $monitoringBookings->filter(fn ($booking) => $this->jenisLayanan($booking->layanan) === 'Anak')->count(),
            'totalLayananUmum' => $monitoringBookings->filter(fn ($booking) => $this->jenisLayanan($booking->layanan) === 'Umum')->count(),
            'totalKunjungan' => $monitoringBookings->count(),
            'totalDisetujui' => $monitoringBookings->where('status', 'Disetujui')->count(),
            'totalDitolak' => $monitoringBookings->where('status', 'Ditolak')->count(),
            'clusterKecil' => $monitoringBookings->where('cluster', 'Kecil')->count(),
            'clusterSedang' => $monitoringBookings->where('cluster', 'Sedang')->count(),
            'clusterBesar' => $monitoringBookings->where('cluster', 'Besar')->count(),
            'totalKapasitasTerpakai' => $terpakaiTeater + $terpakaiAnak + $terpakaiUmum,
            'sisaTeater' => max(self::KAPASITAS_TEATER - $terpakaiTeater, 0),
            'sisaAnak' => max(self::KAPASITAS_ANAK - $terpakaiAnak, 0),
            'sisaUmum' => max(self::KAPASITAS_UMUM - $terpakaiUmum, 0),
            'kapasitas' => $kapasitas,
            'kapasitasSesi' => $kapasitasSesi,
            'sesiTerpadat' => $sesiTerpadat,
            'layananTerpadat' => $layananTerpadat,
            'jadwalHariIni' => $jadwalHariIni,
            'chartLabels' => $chartBookings->groupBy('tanggal')->keys()->values(),
            'chartKecil' => $this->chartCluster($chartBookings, 'Kecil'),
            'chartSedang' => $this->chartCluster($chartBookings, 'Sedang'),
            'chartBesar' => $this->chartCluster($chartBookings, 'Besar'),
            'trendLabels' => $chartBookings->groupBy('tanggal')->keys()->values()->take(-14)->values(),
            'trendData' => $chartBookings->groupBy('tanggal')->map(fn ($items) => $items->sum('jumlah'))->values()->take(-14)->values(),
            'monthlyTrendLabels' => $monthlyTrend['labels'],
            'monthlyTrendData' => $monthlyTrend['data'],
            'layananLabels' => $layananChart['labels'],
            'layananData' => $layananChart['data'],
            'layananColors' => $layananChart['colors'],
            'sesiLabels' => $sesiChart['labels'],
            'sesiData' => $sesiChart['data'],
            'sesiColors' => $sesiChart['colors'],
            'clusterPieLabels' => ['Cluster Kecil (<= 30)', 'Cluster Sedang (31-60)', 'Cluster Besar (> 60)'],
            'adminNotifications' => $adminNotifications,
            'adminNotificationCount' => $adminNotifications->count(),
            'adminContacts' => self::ADMIN_CONTACTS,
            'activityLogs' => $activityLogs,
            'developerStats' => [
                'booking' => Booking::count(),
                'user' => User::count(),
                'menunggu' => Booking::where('status', 'Menunggu')->count(),
                'status' => 'Aktif',
            ],
            'role' => $role,
            'isAdmin' => $this->isAdminRole($role),
            'isUser' => $role === 'user',
            'isDeveloper' => $authUser?->email === self::DEVELOPER_EMAIL,
            'layananRole' => $layananRole,
            'loginName' => $loginName,
        ];
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($validated)) {
            return back()
                ->withErrors(['email' => 'Email atau password salah.'])
                ->withInput();
        }

        $request->session()->regenerate();
        $user = Auth::user();

        session([
            'role' => $user->role,
            'login_name' => $user->name,
        ]);

        $this->logActivity('login admin', 'Admin masuk ke sistem.');

        $redirectRoute = $this->isAdminRole($user->role) ? 'dashboard' : 'booking.input';

        return redirect()->route($redirectRoute)
            ->with('success', 'Berhasil masuk sebagai '.strtoupper($user->role).'.');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        session([
            'role' => 'user',
            'login_name' => $user->name,
        ]);

        return redirect()->route('booking.input')->with('success', 'Registrasi berhasil. Anda masuk sebagai USER.');
    }

    public function logout(Request $request)
    {
        $this->logActivity('logout', 'Admin keluar dari sistem.');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Berhasil keluar dari akun.');
    }

    public function redirectToGoogle()
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            return back()->withErrors(['google' => 'Google OAuth belum dikonfigurasi di file .env.']);
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return redirect('/booking')->withErrors(['google' => 'Login Google gagal diproses.']);
        }

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName() ?: $googleUser->getNickname() ?: 'User Google',
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'password' => Hash::make(Str::random(32)),
                'role' => User::where('email', $googleUser->getEmail())->value('role') ?: 'user',
            ]
        );

        Auth::login($user, true);
        session([
            'role' => $user->role,
            'login_name' => $user->name,
        ]);

        $redirectRoute = $this->isAdminRole($user->role) ? 'dashboard' : 'booking.input';

        return redirect()->route($redirectRoute)
            ->with('success', 'Berhasil masuk dengan Google.');
    }

    public function create()
    {
        return redirect()->route('booking.input');
    }

    public function edit(Booking $booking)
    {
        if (! $this->canEditBooking($booking)) {
            return redirect()->route('booking.data')->withErrors(['edit' => 'Data tidak dapat diedit oleh akun Anda.']);
        }

        if ($this->sedangDikunciAdminLain($booking)) {
            return redirect()->route('booking.data')->withErrors(['lock' => 'Data sedang diproses oleh admin lain.']);
        }

        if ($this->isAdminRole(Auth::user()?->role)) {
            $booking->update([
                'locked_by' => Auth::id(),
                'locked_at' => now(),
            ]);
        }

        return view('pages.input', $this->dashboardPayload() + ['booking' => $booking]);
    }

    public function proses(Request $request)
    {
        $validated = $request->validate([
            'instansi' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Anak,Pelajar,Mahasiswa,Umum'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'jam' => ['required', 'date_format:H:i'],
            'layanan' => ['required', 'in:Teater,Gedung Teater,Audio Visual,Layanan Teater,Anak,Umum,Layanan Anak,Layanan Umum'],
            'whatsapp' => 'nullable|numeric|digits_between:10,15',
            'tontonan' => ['nullable', 'string', 'max:100'],
            'surat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'catatan' => ['required', 'string', 'max:1000'],
        ]);

        $analisis = $this->analisisKunjungan($validated);
        $this->pastikanTidakDuplikat($validated['instansi'], $validated['tanggal'], $analisis['rekomendasi'], $analisis['sesi']);

        $suratPath = null;
        if ($request->hasFile('surat')) {
            $suratPath = $request->file('surat')->store('surat', 'public');
        }

        $booking = Booking::create([
            'user_id' => Auth::id(),
            'created_by' => $this->isAdminRole(Auth::user()?->role) ? Auth::id() : null,
            'role_input' => Auth::user()?->role,
            'nama_admin_input' => $this->isAdminRole(Auth::user()?->role) ? Auth::user()?->name : null,
            'nomor_pendaftaran' => $this->buatNomorPendaftaran(),
            'instansi' => $validated['instansi'],
            'kategori' => $validated['kategori'],
            'jumlah' => (int) $validated['jumlah'],
            'jumlah_dijadwalkan' => $analisis['jumlahDijadwalkan'],
            'jumlah_dialihkan' => $analisis['jumlahDialihkan'],
            'tanggal' => $validated['tanggal'],
            'hari' => $analisis['hari'],
            'jam' => $validated['jam'],
            'cluster' => $analisis['cluster'],
            'layanan' => $analisis['rekomendasi'],
            'layanan_awal' => $analisis['layananAwal'],
            'whatsapp' => $validated['whatsapp'],
            'sesi' => $analisis['sesi'],
            'tontonan' => $validated['tontonan'] ?? null,
            'surat' => $suratPath,
            'catatan' => $validated['catatan'] ?? null,
            'catatan_admin' => $analisis['catatanAdmin'],
            'alasan' => implode(', ', $analisis['alasan']),
            'status' => 'Menunggu',
        ]);
        $this->logActivity('input booking', 'Input booking '.$booking->nomor_pendaftaran.' untuk '.$booking->instansi.' pada '.$booking->layanan.'.');

        return redirect()->route('booking.input')
            ->with('success', 'Data berhasil disimpan. Hasil rekomendasi otomatis sudah dibuat dan menunggu persetujuan.')
            ->with('hasil_rekomendasi', $this->formatHasilRekomendasi($booking, $analisis))
            ->withInput($request->except('surat'));
    }

    public function store(Request $request)
    {
        return $this->proses($request);
    }

    public function update(Request $request, Booking $booking)
    {
        if (! $this->canEditBooking($booking)) {
            return redirect()->route('booking.data')->withErrors(['edit' => 'Data tidak dapat diedit oleh akun Anda.']);
        }

        if ($this->sedangDikunciAdminLain($booking)) {
            return redirect()->route('booking.data')->withErrors(['lock' => 'Data sedang diproses oleh admin lain.']);
        }

        $validated = $request->validate([
            'instansi' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:Anak,Pelajar,Mahasiswa,Umum'],
            'jumlah' => ['required', 'integer', 'min:1'],
            'tanggal' => ['required', 'date'],
            'jam' => ['required', 'date_format:H:i'],
            'layanan' => ['required', 'in:Teater,Gedung Teater,Audio Visual,Layanan Teater,Anak,Umum,Layanan Anak,Layanan Umum'],
            'whatsapp' => ['required', 'digits_between:10,15'],
            'tontonan' => ['nullable', 'string', 'max:100'],
            'surat' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:4096'],
            'catatan' => ['required', 'string', 'max:1000'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $analisis = $this->analisisKunjungan($validated, $booking->id);
        $this->pastikanTidakDuplikat($validated['instansi'], $validated['tanggal'], $analisis['rekomendasi'], $analisis['sesi'], $booking->id);

        $suratPath = $booking->surat;
        if ($request->hasFile('surat')) {
            if ($suratPath) {
                Storage::disk('public')->delete($suratPath);
            }
            $suratPath = $request->file('surat')->store('surat', 'public');
        }

        $booking->update([
            'instansi' => $validated['instansi'],
            'kategori' => $validated['kategori'],
            'jumlah' => (int) $validated['jumlah'],
            'jumlah_dijadwalkan' => $analisis['jumlahDijadwalkan'],
            'jumlah_dialihkan' => $analisis['jumlahDialihkan'],
            'tanggal' => $validated['tanggal'],
            'hari' => $analisis['hari'],
            'jam' => $validated['jam'],
            'cluster' => $analisis['cluster'],
            'layanan' => $analisis['rekomendasi'],
            'layanan_awal' => $analisis['layananAwal'],
            'whatsapp' => $validated['whatsapp'],
            'sesi' => $analisis['sesi'],
            'tontonan' => $validated['tontonan'] ?? null,
            'surat' => $suratPath,
            'catatan' => $validated['catatan'] ?? null,
            'catatan_admin' => $validated['catatan_admin'] ?? $analisis['catatanAdmin'],
            'alasan' => implode(', ', $analisis['alasan']),
            'status' => Auth::user()?->role === 'user' ? 'Menunggu' : ($booking->status ?: 'Menunggu'),
            'locked_by' => null,
            'locked_at' => null,
        ]);
        $this->logActivity('edit data', 'Mengubah data kunjungan '.$booking->nomor_pendaftaran);

        return redirect()->route('booking.data')->with('success', 'Data booking berhasil diperbarui');
    }

    public function destroy(Booking $booking)
    {
        if (! $this->isAdminRole(Auth::user()?->role)) {
            return redirect()->route('booking.data')->withErrors(['hapus' => 'Hanya admin yang dapat menghapus data.']);
        }

        if ($booking->surat) {
            Storage::disk('public')->delete($booking->surat);
        }

        $booking->delete();
        $this->logActivity('delete', 'Menghapus data kunjungan '.$booking->nomor_pendaftaran);

        return redirect()->route('booking.data')->with('success', 'Data booking berhasil dihapus');
    }

    public function approve(Request $request, Booking $booking)
    {
        if (! $this->canManageBooking($booking)) {
            return redirect()->route('booking.data')->withErrors(['approval' => 'Hanya admin yang dapat menyetujui data.']);
        }

        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking->update([
            'status' => 'Disetujui',
            'catatan_admin' => $validated['catatan_admin'] ?? $booking->catatan_admin ?? 'Harap hadir 15 menit sebelum sesi dimulai.',
            'locked_by' => null,
            'locked_at' => null,
        ]);
        $this->logActivity('approve', 'Menyetujui data kunjungan '.$booking->nomor_pendaftaran);

        return redirect()->route('booking.data')->with('success', 'Kunjungan berhasil disetujui.');
    }

    public function reject(Request $request, Booking $booking)
    {
        if (! $this->canManageBooking($booking)) {
            return redirect()->route('booking.data')->withErrors(['approval' => 'Hanya admin yang dapat menolak data.']);
        }

        $validated = $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $booking->update([
            'status' => 'Ditolak',
            'catatan_admin' => $validated['catatan_admin'] ?? $booking->catatan_admin ?? 'Silakan konfirmasi ulang ke admin layanan.',
            'locked_by' => null,
            'locked_at' => null,
        ]);
        $this->logActivity('reject', 'Menolak data kunjungan '.$booking->nomor_pendaftaran);

        return redirect()->route('booking.data')->with('success', 'Kunjungan berhasil ditolak.');
    }

    public function exportPdf()
    {
        $bookings = Booking::orderByDesc('tanggal')->orderByDesc('jam')->get();
        $this->logActivity('export', 'Export PDF data kunjungan.');

        return view('booking.export-pdf', [
            'bookings' => $bookings,
            'adminContacts' => self::ADMIN_CONTACTS,
            'totalPengunjung' => $bookings->sum('jumlah'),
        ]);
    }

    private function analisisKunjungan(array $data, ?int $abaikanId = null): array
    {
        $tanggal = $data['tanggal'];
        $jumlah = (int) $data['jumlah'];
        $layananAwal = $this->normalisasiLayanan($data['layanan'] ?? $this->layananAwalKategori($data['kategori']));
        $hari = $this->hariIndonesia($tanggal);
        $jam = date('H:i', strtotime($data['jam']));

        $cluster = $this->clusterJumlah($jumlah);
        $sesi = $this->tentukanSesi($jam);
        $tanggalAlternatif = $this->hariOperasionalBerikutnya($tanggal);

        if (! in_array($hari, ['Senin', 'Selasa', 'Rabu', 'Kamis'], true)) {
            throw ValidationException::withMessages([
                'tanggal' => 'Layanan kunjungan rombongan hanya tersedia pada hari Senin sampai Kamis.',
            ]);
        }

        $kapasitasLayanan = $this->kapasitasLayanan($layananAwal);
        $terpakai = $this->terpakaiLayanan($tanggal, $layananAwal, $abaikanId);
        $sisa = $kapasitasLayanan - $terpakai;
        $terpakaiSesiPagi = Booking::where('tanggal', $tanggal)
            ->whereIn('sesi', ['Sesi Pagi', 'Sesi 1 / Pagi'])
            ->where('status', '!=', 'Ditolak')
            ->when($abaikanId, fn ($query) => $query->where('id', '!=', $abaikanId))
            ->sum('jumlah_dijadwalkan');
        $terpakaiSesiSiang = Booking::where('tanggal', $tanggal)
            ->whereIn('sesi', ['Sesi Siang', 'Sesi 2 / Siang'])
            ->where('status', '!=', 'Ditolak')
            ->when($abaikanId, fn ($query) => $query->where('id', '!=', $abaikanId))
            ->sum('jumlah_dijadwalkan');
        $terpakaiSesi = $sesi === 'Sesi 1 / Pagi' ? $terpakaiSesiPagi : $terpakaiSesiSiang;
        $sisaSesi = self::KAPASITAS_SESI - $terpakaiSesi;
        $terpakaiHarian = Booking::where('tanggal', $tanggal)
            ->where('status', '!=', 'Ditolak')
            ->when($abaikanId, fn ($query) => $query->where('id', '!=', $abaikanId))
            ->sum('jumlah');

        $rekomendasi = $layananAwal;
        $jumlahDijadwalkan = min($jumlah, self::KAPASITAS_TEATER);
        $jumlahDialihkan = max($jumlah - self::KAPASITAS_TEATER, 0);
        $alasan = [
            $this->rekomendasiDasar($cluster, $layananAwal, $sesi),
        ];

        if ($sesi === 'Sesi 1 / Pagi' && ($terpakaiSesiPagi + min($jumlah, self::KAPASITAS_TEATER)) > self::KAPASITAS_SESI) {
            if (($terpakaiSesiSiang + min($jumlah, self::KAPASITAS_TEATER)) <= self::KAPASITAS_SESI) {
                $sesi = 'Sesi Siang';
                $sisaSesi = self::KAPASITAS_SESI - $terpakaiSesiSiang;
                $alasan[] = 'Sesi pagi telah mencapai kapasitas maksimal. Sistem merekomendasikan pemindahan ke sesi siang.';
            } else {
                $alasan[] = 'Sesi siang telah mencapai kapasitas maksimal. Sistem merekomendasikan penjadwalan ulang pada hari berikutnya.';
                $alasan[] = 'Alternatif jadwal: '.$tanggalAlternatif->translatedFormat('d F Y').' ('.$this->hariIndonesia($tanggalAlternatif->toDateString()).').';
            }
        }

        if ($sesi === 'Sesi 2 / Siang' && ($terpakaiSesiSiang + min($jumlah, self::KAPASITAS_TEATER)) > self::KAPASITAS_SESI) {
            $alasan[] = 'Kapasitas layanan teater sesi siang telah penuh. Sistem merekomendasikan penjadwalan ulang pada hari operasional berikutnya.';
            $alasan[] = 'Alternatif jadwal: '.$tanggalAlternatif->translatedFormat('d F Y').' ('.$this->hariIndonesia($tanggalAlternatif->toDateString()).').';
        }

        if (($terpakaiHarian + $jumlah) > self::BATAS_PADAT_HARIAN) {
            $alasan[] = $hari === 'Kamis'
                ? 'Jadwal kunjungan pada hari Kamis telah penuh. Sistem merekomendasikan penjadwalan ulang pada hari Senin sebagai jadwal operasional berikutnya.'
                : 'Jadwal pada hari yang dipilih tidak tersedia. Sistem merekomendasikan alternatif hari yang masih memiliki kapasitas layanan.';
        }

        if ($layananAwal !== 'Layanan Teater' && $jumlah > $kapasitasLayanan) {
            $sesi = 'Sesi 1 / Pagi dan Sesi 2 / Siang';
            $alasan[] = 'Jumlah rombongan melebihi kapasitas layanan, sistem membagi menjadi 2 sesi';
        }

        if ($layananAwal === 'Layanan Teater' && $jumlah > self::KAPASITAS_TEATER) {
            $sisaDialihkan = $jumlah - self::KAPASITAS_TEATER;
            $jumlahDialihkan = $sisaDialihkan;
            if ($sesi === 'Sesi 2 / Siang') {
                $rekomendasi = 'Layanan Teater + Hari Berikutnya Sesi Pagi';
                $alasan[] = "Jumlah pengunjung melebihi kapasitas layanan teater pada sesi siang. Sebanyak 60 pengunjung dijadwalkan pada sesi siang dan {$sisaDialihkan} pengunjung dipindahkan ke hari berikutnya pada sesi pagi.";
            } else {
                $rekomendasi = 'Layanan Teater + Layanan Umum';
                $alasan[] = "Sebanyak 60 pengunjung dijadwalkan pada layanan teater, sedangkan sisa pengunjung direkomendasikan ke layanan lain atau sesi berikutnya.";
            }
        }

        if ($sisa < $jumlah && ! ($layananAwal === 'Layanan Teater' && $jumlah > self::KAPASITAS_TEATER)) {
            $alternatif = $this->layananAlternatif($tanggal, $jumlah, $layananAwal, $abaikanId);
            $rekomendasi = $alternatif ?: $rekomendasi;
            $alasan[] = $layananAwal === 'Layanan Teater'
                ? 'Kapasitas layanan teater telah mencapai kapasitas maksimal. Sistem merekomendasikan sesi atau jadwal alternatif.'
                : 'Kapasitas layanan penuh, sistem mencari alternatif layanan';
            $alasan[] = 'Kapasitas layanan teater mendekati batas maksimal. Sistem menyarankan penyesuaian jumlah peserta atau pembagian sesi kunjungan.';
        }

        if ($data['kategori'] === 'Anak') {
            $rekomendasi = 'Layanan Anak';
            $alasan[] = 'Kategori anak diprioritaskan pada layanan anak.';
        }

        if ($data['kategori'] === 'Mahasiswa') {
            $rekomendasi = 'Layanan Umum';
            $alasan[] = 'Kategori mahasiswa diprioritaskan pada layanan umum.';
        }

        if (count($alasan) === 1) {
            $alasan[] = 'Kapasitas layanan teater masih tersedia dan kunjungan dapat dilaksanakan sesuai jadwal yang dipilih.';
        }

        $catatanAdmin = $jumlahDialihkan > 0
            ? 'Sesi pagi penuh, dialihkan ke sesi siang atau jadwal layanan berikutnya.'
            : 'Harap hadir 15 menit sebelum sesi dimulai.';

        return compact('hari', 'cluster', 'sesi', 'rekomendasi', 'layananAwal', 'alasan', 'sisa', 'terpakai', 'kapasitasLayanan', 'terpakaiSesiPagi', 'terpakaiSesiSiang', 'terpakaiHarian', 'sisaSesi', 'jumlahDijadwalkan', 'jumlahDialihkan', 'catatanAdmin');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file'
        ]);

        Excel::import(new BookingImport, $request->file('file'));

        return back()->with('success', 'Data berhasil diimport.');
    }

    private function formatHasilRekomendasi(Booking $booking, array $analisis): array
    {
        return [
            'id' => $booking->id,
            'nomor_pendaftaran' => $booking->nomor_pendaftaran,
            'instansi' => $booking->instansi,
            'kategori' => $booking->kategori,
            'jumlah' => $booking->jumlah,
            'jumlah_dijadwalkan' => $analisis['jumlahDijadwalkan'],
            'jumlah_dialihkan' => $analisis['jumlahDialihkan'],
            'tanggal' => Carbon::parse($booking->tanggal)->translatedFormat('l, d F Y'),
            'jam' => substr((string) $booking->jam, 0, 5),
            'cluster' => $analisis['cluster'],
            'sisa_layanan' => $analisis['sisa'],
            'kapasitas_layanan' => $analisis['kapasitasLayanan'],
            'terpakai_layanan' => $analisis['terpakai'],
            'sisa_teater' => $analisis['sisa'],
            'sisa_sesi' => $analisis['sisaSesi'],
            'terpakai_teater' => $analisis['terpakai'],
            'sesi' => $analisis['sesi'],
            'layanan' => $analisis['rekomendasi'],
            'alasan' => $analisis['alasan'],
            'status' => $booking->status,
            'bukti_url' => route('booking.bukti', $booking),
        ];
    }

    private function sisaKapasitas(string $tanggal, string $layanan, ?int $abaikanId = null): int
    {
        $layanan = $this->normalisasiLayanan($layanan);
        $maksimal = $this->kapasitasLayanan($layanan);
        $terpakai = $this->terpakaiLayanan($tanggal, $layanan, $abaikanId);

        return max($maksimal - $terpakai, 0);
    }

    private function terpakaiLayanan(string $tanggal, string $layanan, ?int $abaikanId = null): int
    {
        $layanan = $this->normalisasiLayanan($layanan);
        $aliases = match ($layanan) {
            'Layanan Teater' => ['Teater', 'Gedung Teater', 'Audio Visual', 'Audio Virtual', 'Layanan Teater'],
            'Layanan Anak' => ['Anak', 'Layanan Anak'],
            default => ['Umum', 'Layanan Umum'],
        };

        return Booking::where('tanggal', $tanggal)
            ->whereIn('layanan', $aliases)
            ->where('status', '!=', 'Ditolak')
            ->when($abaikanId, fn ($query) => $query->where('id', '!=', $abaikanId))
            ->get()
            ->sum(fn ($booking) => $booking->jumlah_dijadwalkan ?: $booking->jumlah);
    }

    private function chartCluster($bookings, string $cluster)
    {
        return $bookings
            ->groupBy('tanggal')
            ->map(fn ($items) => $items->where('cluster', $cluster)->count())
            ->values();
    }

    private function chartLayanan($bookings): array
    {
        $order = ['Layanan Teater', 'Layanan Anak', 'Layanan Umum'];
        $colors = [
            'Layanan Teater' => '#0f2f5f',
            'Layanan Anak' => '#16a34a',
            'Layanan Umum' => '#475569',
        ];
        $grouped = $bookings
            ->filter(fn ($booking) => filled($booking->layanan))
            ->groupBy(fn ($booking) => $this->labelLayananChart($booking->layanan))
            ->map(fn ($items) => $items->count());

        $labels = collect($order)->filter(fn ($label) => ($grouped[$label] ?? 0) > 0)->values();

        return [
            'labels' => $labels,
            'data' => $labels->map(fn ($label) => $grouped[$label])->values(),
            'colors' => $labels->map(fn ($label) => $colors[$label])->values(),
        ];
    }

    private function chartSesi($bookings): array
    {
        $order = ['Sesi 1 / Pagi', 'Sesi 2 / Siang'];
        $colors = [
            'Sesi 1 / Pagi' => '#2563eb',
            'Sesi 2 / Siang' => '#16a34a',
        ];
        $grouped = $bookings
            ->filter(fn ($booking) => filled($booking->sesi))
            ->groupBy(fn ($booking) => $this->normalisasiSesi($booking->sesi))
            ->map(fn ($items) => $items->count());

        $labels = collect($order)->filter(fn ($label) => ($grouped[$label] ?? 0) > 0)->values();

        return [
            'labels' => $labels,
            'data' => $labels->map(fn ($label) => $grouped[$label])->values(),
            'colors' => $labels->map(fn ($label) => $colors[$label])->values(),
        ];
    }

    private function jenisLayanan(?string $layanan): string
    {
        return match ($this->normalisasiLayanan($layanan)) {
            'Layanan Teater' => 'Teater',
            'Layanan Anak' => 'Anak',
            default => 'Umum',
        };
    }

    private function normalisasiLayanan(?string $layanan): string
    {
        $normalized = Str::lower((string) $layanan);

        if (str_contains($normalized, 'teater') || str_contains($normalized, 'audio')) {
            return 'Layanan Teater';
        }

        if (str_contains($normalized, 'anak')) {
            return 'Layanan Anak';
        }

        return 'Layanan Umum';
    }

    private function labelLayananChart(?string $layanan): string
    {
        return match ($this->normalisasiLayanan($layanan)) {
            'Layanan Teater' => 'Layanan Teater',
            'Layanan Anak' => 'Layanan Anak',
            default => 'Layanan Umum',
        };
    }

    private function normalisasiSesi(?string $sesi): string
    {
        $sesi = Str::lower((string) $sesi);

        if (str_contains($sesi, 'pagi') || str_contains($sesi, 'sesi 1') || str_contains($sesi, '09:') || str_contains($sesi, '09.')) {
            return 'Sesi 1 / Pagi';
        }

        return 'Sesi 2 / Siang';
    }

    private function kapasitasLayanan(string $layanan): int
    {
        return match ($this->normalisasiLayanan($layanan)) {
            'Layanan Teater' => self::KAPASITAS_TEATER,
            'Layanan Anak' => self::KAPASITAS_ANAK,
            default => self::KAPASITAS_UMUM,
        };
    }

    private function layananAlternatif(string $tanggal, int $jumlah, string $layananAwal, ?int $abaikanId = null): ?string
    {
        foreach (['Layanan Umum', 'Layanan Anak', 'Layanan Teater'] as $layanan) {
            if ($layanan === $layananAwal) {
                continue;
            }

            if ($this->sisaKapasitas($tanggal, $layanan, $abaikanId) >= $jumlah) {
                return $layanan;
            }
        }

        return null;
    }

    private function clusterJumlah(int $jumlah): string
    {
        if ($jumlah <= 30) {
            return 'Kecil';
        }

        if ($jumlah <= 60) {
            return 'Sedang';
        }

        return 'Besar';
    }

    private function layananAwalKategori(string $kategori): string
    {
        return match ($kategori) {
            'Anak' => 'Layanan Anak',
            'Mahasiswa' => 'Layanan Umum',
            default => 'Layanan Teater',
        };
    }

    private function chartBulanan($bookings): array
    {
        $grouped = $bookings
        ->groupBy(function ($booking) {

            $tanggal = trim($booking->tanggal);

            try {

                return Carbon::createFromFormat(
                    'd/m/Y',
                    $tanggal
                )->format('Y-m');

            } catch (\Exception $e) {

                return Carbon::parse($tanggal)
                    ->format('Y-m');
            }
        })
        ->map(fn ($items) => $items->sum('jumlah'))
        ->take(-12);

    return [
        'labels' => $grouped->keys()
            ->map(fn ($bulan) =>
                Carbon::createFromFormat('Y-m', $bulan)
                    ->translatedFormat('M Y')
            )
            ->values(),

        'data' => $grouped->values(),
    ];
    }

    private function tentukanSesi(string $jam): string
    {
        if ($jam >= '09:00' && $jam <= '11:49') {
            return 'Sesi 1 / Pagi';
        }

        return 'Sesi 2 / Siang';
    }

    private function canEditBooking(Booking $booking): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        if ($this->isAdminRole($user->role)) {
            return true;
        }

        return (int) $booking->user_id === (int) $user->id && $booking->status !== 'Disetujui';
    }

    private function canViewBooking(Booking $booking): bool
    {
        $user = Auth::user();

        if (! $user) {
            return false;
        }

        return $this->isAdminRole($user->role) || (int) $booking->user_id === (int) $user->id;
    }

    private function canManageBooking(Booking $booking): bool
    {
        $user = Auth::user();

        if (! $this->isAdminRole($user?->role)) {
            return false;
        }

        $layananRole = $this->layananUntukRole($user->role);

        return $layananRole === null
            || $this->normalisasiLayanan($booking->layanan_awal ?: $booking->layanan) === $layananRole;
    }

    private function canApproveBooking(Booking $booking): bool
    {
        return $this->canManageBooking($booking);
    }

    private function isAdminRole(?string $role): bool
    {
        return in_array($role, ['admin', 'super_admin', 'admin_umum', 'admin_anak', 'admin_teater'], true);
    }

    private function layananUntukRole(?string $role): ?string
    {
        return match ($role) {
            'admin_umum' => 'Layanan Umum',
            'admin_anak' => 'Layanan Anak',
            'admin_teater' => 'Layanan Teater',
            default => null,
        };
    }

    private function hariIndonesia(string $tanggal): string
    {
        return [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ][Carbon::parse($tanggal)->format('l')] ?? Carbon::parse($tanggal)->format('l');
    }

    private function hariOperasionalBerikutnya(string $tanggal): Carbon
    {
        $date = Carbon::parse($tanggal)->addDay();

        while (! in_array($this->hariIndonesia($date->toDateString()), ['Senin', 'Selasa', 'Rabu', 'Kamis'], true)) {
            $date->addDay();
        }

        return $date;
    }

    private function buatNomorPendaftaran()
   {
        $tahun = date('Y');

        $lastBooking = Booking::where('nomor_pendaftaran', 'like', 'KR-' . $tahun . '-%')
            ->orderByRaw("
                CAST(
                    REPLACE(nomor_pendaftaran, 'KR-" . $tahun . "-', '')
                AS INTEGER) DESC
            ")
            ->first();

        if (!$lastBooking) {
            $nextNumber = 1000;
        } else {

            preg_match('/(\d+)$/', $lastBooking->nomor_pendaftaran, $matches);

            $lastNumber = isset($matches[1]) ? (int) $matches[1] : 999;

            $nextNumber = $lastNumber + 1;
        }

        return 'KR-' . $tahun . '-' . $nextNumber;
    }

    private function pastikanTidakDuplikat(string $instansi, string $tanggal, string $layanan, string $sesi, ?int $abaikanId = null): void {

        $totalBooking = Booking::whereRaw(
                'LOWER(instansi) = ?',
                [Str::lower(trim($instansi))]
            )
            ->whereDate('tanggal', $tanggal)
            ->where('layanan', $layanan)
            ->when($abaikanId, fn ($query) =>
                $query->where('id', '!=', $abaikanId)
            )
            ->count();

        if ($totalBooking >= 8) {
            throw ValidationException::withMessages([
                'instansi' => 'Instansi ini sudah mencapai batas maksimal 8 booking dalam sehari.',
            ]);
        }
    }

    private function rekomendasiDasar(string $cluster, string $layanan, string $sesi): string
    {
        if ($cluster === 'Kecil' && $layanan === 'Layanan Anak') {
            return 'Rombongan termasuk kategori Cluster Kecil. Sistem merekomendasikan penempatan pada Layanan Anak sesuai kategori pengunjung.';
        }

        if ($cluster === 'Kecil' && $layanan === 'Layanan Teater' && $this->normalisasiSesi($sesi) === 'Sesi 2 / Siang') {
            return 'Kapasitas layanan teater sesi siang masih tersedia. Kunjungan dapat dilaksanakan pada sesi siang.';
        }

        if ($cluster === 'Kecil' && $layanan === 'Layanan Teater') {
            return 'Jumlah pengunjung masih berada dalam kapasitas layanan teater sesi pagi. Kunjungan dapat dijadwalkan sesuai permohonan.';
        }

        if ($cluster === 'Kecil') {
            return 'Rombongan termasuk kategori Cluster Kecil. Kapasitas layanan masih tersedia dan kunjungan dapat dijadwalkan pada sesi yang dipilih.';
        }

        if ($cluster === 'Sedang' && $layanan === 'Layanan Anak') {
            return 'Jumlah pengunjung berada pada kategori sedang. Sistem merekomendasikan penggunaan Layanan Anak agar kegiatan kunjungan lebih nyaman dan terarah.';
        }

        if ($cluster === 'Sedang' && $layanan === 'Layanan Teater') {
            return 'Kapasitas layanan teater sesi pagi masih mencukupi. Rombongan direkomendasikan mengikuti sesi pagi.';
        }

        if ($cluster === 'Sedang') {
            return 'Rombongan termasuk kategori Cluster Sedang. Sistem merekomendasikan penjadwalan sesuai kapasitas layanan yang tersedia.';
        }

        if ($layanan === 'Layanan Teater') {
            return 'Rombongan termasuk kategori Cluster Besar. Jumlah pengunjung melebihi kapasitas layanan teater dalam satu sesi sehingga diperlukan pembagian sesi kunjungan.';
        }

        return 'Rombongan termasuk kategori Cluster Besar. Sistem merekomendasikan pembagian layanan agar proses kunjungan tetap tertib dan nyaman.';
    }

    private function logActivity(string $jenis, ?string $keterangan = null): void
    {
        $user = Auth::user();

        if (! $user || ! $this->isAdminRole($user->role)) {
            return;
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'nama_admin' => $user->name,
            'role' => $user->role,
            'jenis_aktivitas' => $jenis,
            'keterangan' => $keterangan,
        ]);
    }

    private function sedangDikunciAdminLain(Booking $booking): bool
    {
        if (! $booking->locked_by || ! $booking->locked_at) {
            return false;
        }

        if ((int) $booking->locked_by === (int) Auth::id()) {
            return false;
        }

        return Carbon::parse($booking->locked_at)->greaterThan(now()->subMinutes(20));
    }
}
