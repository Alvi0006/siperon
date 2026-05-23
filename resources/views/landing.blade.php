<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SIPERON - Sistem Informasi Pelayanan Rombongan DISPERSIP Provinsi Kalimantan Selatan.">
    <meta property="og:title" content="SIPERON | DISPERSIP Kalsel">
    <meta property="og:description" content="Sistem monitoring dan rekomendasi kunjungan rombongan perpustakaan.">
    <meta property="og:image" content="{{ asset('images/.png') }}">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#0f2f5f">
    <title>SIPERON | Sistem Informasi Pelayanan Rombongan</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Perpustakaan.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/background.png') }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap');
        
        :root { --navy:#0f2f5f; --green:#16a34a; --bg:#f4f7fb; --text:#172033; --muted:#64748b; --line:#dce5f0; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; font-family: 'Poppins', sans-serif; color: var(--text); background-image: url('{{ asset('images/background.png') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed; overflow-x: hidden; }
        .wrap { width: min(1180px, calc(100% - 36px)); margin: 0 auto; }
        
        header { min-height: 80px; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 8px 0; }
        .brand { display: flex; gap: 14px; align-items: center; font-weight: 800; }
        .brand img { width: 64px; height: 64px; border-radius: 16px; box-shadow: 0 12px 30px rgba(15,47,95,.2); object-fit: contain; background: #fff; padding: 4px; transition: all 0.3s ease; }
        .brand img:hover { transform: scale(1.05); box-shadow: 0 16px 40px rgba(15,47,95,.3); }
        .brand span { color: #fff; font-size: 15px; line-height: 1.4; letter-spacing: 0.2px; text-shadow: 0 2px 8px rgba(0,0,0,.3); }
        
        .btn { display: inline-flex; min-height: 44px; align-items: center; justify-content: center; padding: 11px 24px; border-radius: 12px; background: linear-gradient(135deg, #0f2f5f 0%, #1e3a5f 100%); color: #fff; font-weight: 700; text-decoration: none; transition: all .25s ease; box-shadow: 0 4px 12px rgba(15,47,95,.25); letter-spacing: 0.3px; font-size: 14px; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(15,47,95,.4); }
        .btn:active { transform: translateY(0); }
        
        .hero { min-height: calc(100vh - 130px); display: grid; grid-template-columns: 1.02fr .98fr; align-items: center; gap: 42px; padding: 36px 0 58px; }
        .pill { display: inline-flex; gap: 8px; align-items: center; padding: 10px 16px; border-radius: 999px; background: rgba(255,255,255,.85); color: var(--navy); font-size: 13px; font-weight: 800; backdrop-filter: blur(10px); letter-spacing: 0.3px; box-shadow: 0 4px 12px rgba(0,0,0,.1); }
        
        h1 { color: #ffffff; text-shadow: 0 3px 8px rgba(15,47,95,.4); margin: 18px 0 14px; font-size: clamp(34px, 5vw, 62px); line-height: 1.1; letter-spacing: -0.5px; font-weight: 800; }
        p { color: #ffffff; font-size: 18px; line-height: 1.7; text-shadow: 0 2px 6px rgba(0,0,0,.2); letter-spacing: 0.2px; }
        
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-top: 28px; }
        .stat { min-height: 112px; padding: 18px; border: 1.5px solid rgba(255, 255, 255, 0.3); border-radius: 16px; background: linear-gradient(135deg, rgba(255,255,255,.88) 0%, rgba(255,255,255,.8) 100%); box-shadow: 0 12px 28px rgba(15,47,95,.12); backdrop-filter: blur(15px); display: flex; flex-direction: column; justify-content: center; }
        .stat b { display: block; color: var(--navy); font-size: 31px; font-weight: 800; letter-spacing: 0; line-height: 1.15; }
        .stat span { display: block; color: #475569; font-size: 13px; font-weight: 700; margin-top: 7px; letter-spacing: 0.2px; line-height: 1.35; }
        
        .address-card { margin-top: 18px; padding: 17px 20px; border: 1.5px solid rgba(255,255,255,.3); border-radius: 16px; background: linear-gradient(135deg, rgba(255,255,255,.88) 0%, rgba(255,255,255,.8) 100%); box-shadow: 0 12px 28px rgba(15,47,95,.12); backdrop-filter: blur(15px); }
        .address-card b { display: block; margin-bottom: 8px; color: var(--navy); font-weight: 700; font-size: 13px; letter-spacing: 0.2px; }
        .address-card span { display: block; color: #475569; font-size: 12px; line-height: 1.55; margin-bottom: 4px; font-weight: 400; }
        
        .library-art { position: relative; min-height: 520px; border-radius: 32px; background: linear-gradient(135deg, rgba(255,255,255,.92) 0%, rgba(255,255,255,.85) 100%); box-shadow: 0 30px 80px rgba(15,47,95,.15); border: 1.5px solid rgba(255,255,255,.6); overflow: hidden; animation: float 5s ease-in-out infinite; }
        .shelf { position: absolute; left: 9%; right: 9%; height: 20px; border-radius: 999px; background: #8b5e34; box-shadow: 0 12px 0 rgba(15,47,95,.08); }
        .shelf.one { top: 32%; } .shelf.two { top: 58%; }
        .books { position: absolute; left: 13%; right: 13%; display: flex; align-items: end; gap: 9px; }
        .books.one { top: 16%; } .books.two { top: 42%; }
        .book { width: 38px; border-radius: 6px 6px 3px 3px; box-shadow: inset -8px 0 rgba(0,0,0,.08); transition: all 0.3s ease; }
        .book:hover { transform: translateY(-6px); }
        .book:nth-child(1){height:94px;background:linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%)}.book:nth-child(2){height:118px;background:linear-gradient(180deg, #16a34a 0%, #15803d 100%)}.book:nth-child(3){height:84px;background:linear-gradient(180deg, #f59e0b 0%, #d97706 100%)}.book:nth-child(4){height:128px;background:linear-gradient(180deg, #dc2626 0%, #b91c1c 100%)}.book:nth-child(5){height:104px;background:linear-gradient(180deg, #0f2f5f 0%, #082f49 100%)}.book:nth-child(6){height:90px;background:linear-gradient(180deg, #38bdf8 0%, #0284c7 100%)}.book:nth-child(7){height:120px;background:linear-gradient(180deg, #64748b 0%, #475569 100%)}.book:nth-child(8){height:98px;background:linear-gradient(180deg, #22c55e 0%, #16a34a 100%)}
        
        .reader-avatar { position: absolute; width: 160px; height: 160px; object-fit: contain; right: 10%; bottom: 8%; border-radius: 24px; box-shadow: 0 18px 44px rgba(15,47,95,.2); background: rgba(255,255,255,.4); padding: 8px; }
        .pattern { position: absolute; inset: 0; background-image: radial-gradient(circle at 1px 1px, rgba(15,47,95,.08) 1px, transparent 0); background-size: 22px 22px; opacity: .45; }
        
        footer { padding: 18px 0 26px; color: rgba(255,255,255,.8); font-size: 13px; text-shadow: 0 1px 3px rgba(0,0,0,.2); text-align: center; font-weight: 500; }
        
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        
        @media (max-width: 900px) { 
            .hero { grid-template-columns: 1fr; gap: 32px; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .library-art { min-height: 380px; }
            header { flex-wrap: wrap; }
            .brand img { width: 56px; height: 56px; }
            .brand span { font-size: 14px; }
            .reader-avatar { width: 140px; height: 140px; }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="brand"><img src="{{ asset('images/Perpustakaan.png') }}" alt="Logo DISPERSIP"><span>SIPERON<br>DISPERSIP Kalsel</span></div>
        </header>
        <main class="hero">
            <section>
                <span class="pill">Portal Kunjungan Rombongan</span>
                <h1>SIPERON</h1>
                <p>Sistem Informasi Pelayanan Rombongan untuk membantu petugas DISPERSIP Kalimantan Selatan mengelola jadwal, layanan, kapasitas, dan rekomendasi kunjungan rombongan secara terpusat.</p>
                <a class="btn" href="{{ route('login.page') }}">Masuk ke Sistem</a>
                <div class="stats">
                    <div class="stat"><b>{{ number_format($totalLayananUmum) }}</b><span>Layanan Umum</span></div>
                    <div class="stat"><b>{{ number_format($totalLayananAnak) }}</b><span>Layanan Anak</span></div>
                    <div class="stat"><b>{{ number_format($totalLayananTeater) }}</b><span>Layanan Teater</span></div>
                    <div class="stat"><b>{{ number_format($totalKunjungan) }}</b><span>Total Kunjungan</span></div>
                </div>
                <div class="address-card">
                    <b>Dinas Perpustakaan dan Kearsipan Provinsi Kalimantan Selatan</b>
                    <span>Jl. A. Yani Km. 6,400 No. 6, Pemurus Luar, Kec. Banjarmasin Tim., Kota Banjarmasin, Kalimantan Selatan 70249</span>
                    <span>Email: dispersip@kalselprov.go.id</span>
                </div>
            </section>
            <section class="library-art" aria-label="Ilustrasi perpustakaan">
                <div class="pattern"></div>
                <div class="books one">@for($i=0;$i<8;$i++)<span class="book"></span>@endfor</div>
                <div class="shelf one"></div>
                <div class="books two">@for($i=0;$i<8;$i++)<span class="book"></span>@endfor</div>
                <div class="shelf two"></div>
                <img class="reader-avatar" src="{{ asset('images/siperon.png') }}" alt="Logo DISPERSIP">
            </section>
        </main>
        <footer>&copy; <span id="yearNow"></span> SIPERON - DISPERSIP Provinsi Kalimantan Selatan</footer>
    </div>
    <script>document.getElementById('yearNow').textContent = new Date().getFullYear();</script>
</body>
</html>
