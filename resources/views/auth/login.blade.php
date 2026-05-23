<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login sistem rekomendasi kunjungan rombongan Dispersip Kalsel.">
    <meta property="og:title" content="Sistem Rekomendasi Kunjungan Rombongan | Dispersip Kalsel">
    <meta property="og:description" content="Masuk ke dashboard rekomendasi layanan kunjungan rombongan perpustakaan.">
    <meta property="og:image" content="{{ asset('images/Perpustakaan.png') }}">
    <meta name="theme-color" content="#0f2f5f">
    <title>Sistem Rekomendasi Kunjungan Rombongan | Dispersip Kalsel</title>
    <link rel="icon" type="image/png" href="{{ asset('images/Perpustakaan.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/Perpustakaan.png') }}">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&family=Merriweather:wght@300;400;700&display=swap');
        
        :root { --navy:#0f2f5f; --text:#172033; --muted:#64748b; --line:#dce5f0; --primary-blue:#2563eb; --accent-light:#e0f2fe; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; font-family: 'Poppins', sans-serif; color: var(--text); background: radial-gradient(circle at 20% 10%, rgba(37,99,235,.24), transparent 28%), linear-gradient(135deg, #071b34, #0f2f5f 48%, #eef5ff 48%); position: relative; overflow: hidden; }
        
        /* Floating book particles background */
        .book-particles { position: fixed; width: 100%; height: 100%; top: 0; left: 0; pointer-events: none; z-index: 0; }
        .particle { position: absolute; opacity: 0.08; }
        .particle-book { width: 20px; height: 28px; background: #fff; border-radius: 2px; }
        .particle-book::before { content: ''; position: absolute; top: 3px; left: 2px; width: 14px; height: 2px; background: rgba(15,47,95,.4); border-radius: 1px; }
        
        .scene { width: min(1080px, calc(100% - 32px)); display: grid; grid-template-columns: 1fr 420px; gap: 30px; align-items: center; position: relative; z-index: 1; }
        .copy { color: #fff; }
        .copy img { width: 80px; height: 80px; border-radius: 16px; background: #fff; box-shadow: 0 18px 48px rgba(0,0,0,.2); animation: logoPulse 3s ease-in-out infinite; object-fit: contain; padding: 4px; }
        
        h1 { margin: 18px 0 12px; font-size: clamp(30px, 4vw, 52px); line-height: 1.1; letter-spacing: -0.5px; animation: slideInDown 0.8s ease-out; font-weight: 800; background: linear-gradient(135deg, #ffffff 0%, #e0f2fe 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; text-shadow: none; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1)); }
        p { color: #cbd5e1; line-height: 1.7; font-size: 16px; animation: slideInUp 0.8s ease-out 0.1s both; font-weight: 300; letter-spacing: 0.3px; }
        .books { display: flex; gap: 8px; margin-top: 32px; align-items: end; justify-content: flex-start; }
        .book { width: 34px; border-radius: 6px 6px 2px 2px; background: #fff; opacity: .9; position: relative; cursor: pointer; transition: transform 0.3s ease; animation: bookBounce 2.8s ease-in-out infinite; box-shadow: 0 8px 16px rgba(0,0,0,0.15); }
        .book::after { content: ''; position: absolute; top: 4px; left: 0; right: 0; height: 2px; background: rgba(0,0,0,.08); border-radius: 1px; }
        .book:hover { transform: scale(1.1) rotateZ(3deg) translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.2); }
        .book:nth-child(1){height:78px;background:linear-gradient(180deg, #60a5fa 0%, #3b82f6 100%);animation-delay:0s}.book:nth-child(2){height:104px;background:linear-gradient(180deg, #22c55e 0%, #16a34a 100%);animation-delay:.15s}.book:nth-child(3){height:88px;background:linear-gradient(180deg, #f59e0b 0%, #d97706 100%);animation-delay:.25s}.book:nth-child(4){height:116px;background:linear-gradient(180deg, #f87171 0%, #ef4444 100%);animation-delay:.35s}.book:nth-child(5){height:96px;background:linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 100%);animation-delay:.45s}
        
        .address-panel { margin-top: 28px; padding: 18px 20px; border: 1px solid rgba(255,255,255,.18); border-radius: 16px; background: linear-gradient(135deg, rgba(255,255,255,.08) 0%, rgba(255,255,255,.04) 100%); backdrop-filter: blur(12px); animation: slideInUp 0.8s ease-out 0.2s both; transition: all 0.3s ease; }
        .address-panel:hover { background: linear-gradient(135deg, rgba(255,255,255,.12) 0%, rgba(255,255,255,.06) 100%); border-color: rgba(255,255,255,.28); transform: translateY(-2px); }
        .address-panel b { display: block; margin-bottom: 8px; color: #fff; font-size: 14px; font-weight: 700; letter-spacing: 0.3px; }
        .address-panel span { display: block; color: #cbd5e1; font-size: 13px; line-height: 1.6; margin-bottom: 4px; font-weight: 300; }
        
        .card { padding: 28px; border: 1.5px solid rgba(255,255,255,.8); border-radius: 24px; background: linear-gradient(135deg, rgba(255,255,255,.95) 0%, rgba(255,255,255,.88) 100%); box-shadow: 0 25px 60px rgba(15,23,42,.25), inset 0 1px 0 rgba(255,255,255,1); backdrop-filter: blur(20px); animation: slideInRight 0.8s ease-out; position: relative; overflow: hidden; }
        .card::before { content: ''; position: absolute; top: -50%; right: -50%; width: 200%; height: 200%; background: radial-gradient(circle, rgba(37,99,235,.08) 0%, transparent 70%); border-radius: 50%; pointer-events: none; }
        
        .card-head { text-align: center; margin-bottom: 24px; padding: 20px 0; }
        .card-head img { width: 90px; height: 90px; border-radius: 18px; box-shadow: 0 12px 28px rgba(15,47,95,.15); animation: cardImageFloat 3s ease-in-out infinite; border: 3px solid rgba(37,99,235,.1); object-fit: contain; background: linear-gradient(135deg, rgba(37,99,235,.05) 0%, rgba(37,99,235,.02) 100%); padding: 6px; }
        .card-head b { display: block; margin-top: 14px; font-size: 18px; font-weight: 700; color: #0f2f5f; letter-spacing: -0.3px; }
        
        label { display: block; margin-bottom: 8px; font-size: 12px; font-weight: 700; color: #1e293b; text-transform: uppercase; letter-spacing: 0.5px; }
        input { width: 100%; min-height: 46px; margin-bottom: 14px; padding: 12px 14px; border: 1.5px solid #e2e8f0; border-radius: 12px; font: inherit; outline: none; background: #fff; transition: all 0.3s ease; font-size: 14px; }
        input::placeholder { color: #cbd5e1; }
        input:focus { border-color: #2563eb; box-shadow: 0 0 0 4px rgba(37,99,235,.1), inset 0 1px 2px rgba(15,47,95,.05); transform: translateY(-2px); }
        
        button, .btn { width: 100%; min-height: 46px; border: 0; border-radius: 12px; background: linear-gradient(135deg, #0f2f5f 0%, #1e3a5f 100%); color: #fff; font: inherit; font-weight: 700; cursor: pointer; transition: all .25s ease; display: inline-flex; align-items: center; justify-content: center; text-decoration: none; position: relative; overflow: hidden; letter-spacing: 0.3px; font-size: 14px; box-shadow: 0 4px 12px rgba(15,47,95,.2); }
        button::before, .btn::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,.35), transparent); transition: left 0.5s ease; }
        button:hover::before, .btn:hover::before { left: 100%; }
        button:hover, .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(15,47,95,.3); }
        button:active, .btn:active { transform: translateY(0); }
        
        .link { display: block; margin-top: 16px; color: #0f2f5f; text-align: center; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.3s ease; letter-spacing: 0.2px; }
        .link:hover { color: #2563eb; transform: translateY(-2px); }
        
        .tabs { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 20px; }
        .tab-btn { min-height: 40px; border-radius: 10px; background: #f1f5f9; color: #0f2f5f; transition: all 0.3s ease; border: 2px solid transparent; cursor: pointer; font-weight: 700; border: 0; font-size: 13px; letter-spacing: 0.3px; }
        .tab-btn:hover { background: #e2e8f0; transform: translateY(-2px); }
        .tab-btn.active { background: linear-gradient(135deg, #0f2f5f 0%, #1e3a5f 100%); color: #fff; box-shadow: 0 6px 16px rgba(15,47,95,.25); }
        
        .role-note { display: grid; gap: 10px; margin: 14px 0 20px; }
        .role-note span { padding: 10px 12px; border-radius: 10px; background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%); color: #334155; font-size: 12px; font-weight: 700; border-left: 4px solid #2563eb; animation: slideInLeft 0.6s ease-out; letter-spacing: 0.2px; }
        .role-note span:nth-child(2) { animation-delay: 0.1s; border-left-color: #f59e0b; }
        
        .hidden { display: none; }
        .error { margin-bottom: 14px; padding: 12px 14px; border-radius: 12px; background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; animation: shake 0.5s ease-in-out; font-size: 13px; font-weight: 600; letter-spacing: 0.2px; }
        
        /* Keyframe animations */
        @keyframes bookBounce { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-12px)} }
        @keyframes slideInDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInRight { from { opacity: 0; transform: translateX(30px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes slideInLeft { from { opacity: 0; transform: translateX(-30px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes logoPulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        @keyframes cardImageFloat { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-8px); } }
        @keyframes floatParticle { 0% { opacity: 0; transform: translateY(100vh) rotateZ(0deg); } 20% { opacity: 0.12; } 80% { opacity: 0.08; } 100% { opacity: 0; transform: translateY(-100vh) rotateZ(360deg); } }
        @keyframes shake { 0%, 100% { transform: translateX(0); } 25% { transform: translateX(-5px); } 75% { transform: translateX(5px); } }
        
        /* Mascot Animations */
        @keyframes mascotFloat { 0%, 100% { transform: translateY(0px) rotate(0deg); } 25% { transform: translateY(-8px) rotate(-1deg); } 75% { transform: translateY(-8px) rotate(1deg); } }
        @keyframes mascotWave { 0%, 100% { transform: rotateZ(0deg); } 25% { transform: rotateZ(20deg); } 75% { transform: rotateZ(-20deg); } }
        @keyframes bookStackBounce { 0%, 100% { transform: translateY(0) rotateZ(0deg); } 50% { transform: translateY(-12px) rotateZ(-3deg); } }
        @keyframes sparkle { 0%, 100% { opacity: 0; transform: scale(0); } 50% { opacity: 1; transform: scale(1); } }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.6; } }
        @keyframes slideUpDown { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        
        .mascot-container { position: relative; margin-top: 20px; height: 220px; perspective: 1000px; }
        .mascot { position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 140px; height: 140px; background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 50%, #d97706 100%); border-radius: 50% 50% 45% 45%; animation: mascotFloat 3s ease-in-out infinite; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(15,47,95,.25), inset -5px -5px 15px rgba(0,0,0,.1); }
        .mascot::before { content: ''; position: absolute; width: 100%; height: 100%; background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,.15) 50%, transparent 70%); border-radius: 50% 50% 45% 45%; }
        .mascot::after { content: '📚'; position: absolute; bottom: -20px; font-size: 32px; animation: bookStackBounce 2s ease-in-out infinite; }
        
        .mascot-face { position: relative; width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; }
        .mascot-eyes { display: flex; gap: 20px; margin-bottom: 12px; }
        .mascot-eye { width: 16px; height: 16px; background: #1f2937; border-radius: 50%; position: relative; animation: pulse 1.5s ease-in-out infinite; }
        .mascot-eye::after { content: ''; position: absolute; width: 6px; height: 6px; background: #fff; border-radius: 50%; top: 3px; left: 4px; }
        .mascot-mouth { width: 28px; height: 14px; background: #1f2937; border-radius: 0 0 28px 28px; margin-top: 8px; }
        
        .mascot-hand { position: absolute; width: 30px; height: 24px; background: #fbbf24; border-radius: 12px; top: 35px; z-index: 10; }
        .mascot-hand.left { left: -15px; animation: mascotWave 2s ease-in-out infinite; transform-origin: 100% 0%; }
        .mascot-hand.right { right: -15px; }
        
        .promotion-text { position: absolute; top: 0; left: 50%; transform: translateX(-50%); background: linear-gradient(135deg, rgba(255,255,255,.95) 0%, rgba(255,255,255,.85) 100%); padding: 12px 20px; border-radius: 16px; white-space: nowrap; font-size: 13px; font-weight: 700; color: #0f2f5f; box-shadow: 0 8px 20px rgba(15,47,95,.2); animation: slideUpDown 2.5s ease-in-out infinite; letter-spacing: 0.3px; }
        .promotion-text::before { content: '✨ '; }
        .promotion-text::after { content: ' ✨'; }
        
        .sparkles { position: absolute; width: 100%; height: 100%; pointer-events: none; }
        .sparkle { position: absolute; font-size: 18px; animation: sparkle 2s ease-in-out infinite; }
        .sparkle:nth-child(1) { top: 10%; left: 20%; animation-delay: 0s; }
        .sparkle:nth-child(2) { top: 15%; right: 15%; animation-delay: 0.4s; }
        .sparkle:nth-child(3) { top: 50%; right: 10%; animation-delay: 0.8s; }
        .sparkle:nth-child(4) { bottom: 20%; left: 10%; animation-delay: 1.2s; }
        
        
        @media (max-width: 860px) { 
            .scene { grid-template-columns: 1fr; padding: 26px 0; } 
            .copy { text-align: center; } 
            .books { justify-content: center; }
            .copy img { width: 72px; height: 72px; }
            .card-head img { width: 80px; height: 80px; }
            .mascot-container { height: 180px; }
            .mascot { width: 120px; height: 120px; }
            .mascot::after { font-size: 28px; bottom: -18px; }
            .promotion-text { font-size: 12px; padding: 10px 16px; }
        }
    </style>
</head>
<body>
    <!-- Floating book particles background -->
    <div class="book-particles" id="particlesContainer"></div>
    
    <main class="scene">
        <section class="copy">
            <img src="{{ asset('images/Perpustakaan.png') }}" alt="Logo Dispersip">
            <h1>Masuk ke Sistem Rekomendasi Kunjungan Rombongan</h1>
            <p>Kelola jadwal, kapasitas layanan, clustering rombongan, dan rekomendasi otomatis dalam satu dashboard profesional.</p>
            
            <!-- Animated Mascot -->
            <div class="mascot-container">
                <div class="promotion-text">Jelajahi Perpustakaan!</div>
                <div class="sparkles">
                    <span class="sparkle">⭐</span>
                    <span class="sparkle">✨</span>
                    <span class="sparkle">🌟</span>
                    <span class="sparkle">💫</span>
                </div>
                <div class="mascot">
                    <div class="mascot-hand left"></div>
                    <div class="mascot-hand right"></div>
                    <div class="mascot-face">
                        <div class="mascot-eyes">
                            <div class="mascot-eye"></div>
                            <div class="mascot-eye"></div>
                        </div>
                        <div class="mascot-mouth"></div>
                    </div>
                </div>
            </div>
            
            <div class="address-panel">
                <b>Dinas Perpustakaan dan Kearsipan Provinsi Kalimantan Selatan</b>
                <span>Jl. A. Yani Km. 6,400 No. 6, Pemurus Luar, Kec. Banjarmasin Tim., Kota Banjarmasin, Kalimantan Selatan 70249</span>
                <span>Email: dispersip@kalselprov.go.id</span>
                <span>Telepon: 0800 0000 0000</span>
            </div>
            <div class="books"><span class="book"></span><span class="book"></span><span class="book"></span><span class="book"></span><span class="book"></span></div>
        </section>
        <section class="card">
            <div class="card-head">
                <img src="{{ asset('images/Perpustakaan.png') }}" alt="Logo">
                <b>Dispersip Kalsel</b>
            </div>
            @if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
            @if(session('success'))<div class="error" style="background:#ecfdf5;color:#166534;border-color:#bbf7d0">{{ session('success') }}</div>@endif
            <div class="tabs">
                <button class="tab-btn active" type="button" data-auth-tab="login">Login</button>
                <button class="tab-btn" type="button" data-auth-tab="register">Register User</button>
            </div>
            <div class="role-note">
                <span>Admin: dashboard, monitoring, import, export, approval.</span>
                <span>User: input kunjungan dan pantau status miliknya.</span>
            </div>
            <form id="loginForm" action="{{ route('login.role') }}" method="POST">
                @csrf
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                <label>Password</label>
                <input type="password" name="password" required>
                <button type="submit">Login</button>
            </form>
            <form id="registerForm" class="hidden" action="{{ route('register.user') }}" method="POST">
                @csrf
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
                <label>Password</label>
                <input type="password" name="password" minlength="6" required>
                <label>Konfirmasi Password</label>
                <input type="password" name="password_confirmation" minlength="6" required>
                <button type="submit">Daftar sebagai User</button>
            </form>
            <a class="link" href="{{ route('landing') }}">Kembali ke halaman awal</a>
        </section>
    </main>
    <script>
        // Generate floating book particles
        function createFloatingParticles() {
            const container = document.getElementById('particlesContainer');
            const particleCount = 12;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle particle-book';
                
                const randomLeft = Math.random() * 100;
                const randomDelay = Math.random() * 8;
                const randomDuration = 8 + Math.random() * 6;
                const randomSize = 15 + Math.random() * 20;
                
                particle.style.cssText = `
                    left: ${randomLeft}%;
                    top: 100%;
                    width: ${randomSize}px;
                    height: ${randomSize * 1.4}px;
                    animation: floatParticle ${randomDuration}s linear ${randomDelay}s infinite;
                `;
                
                container.appendChild(particle);
            }
        }
        
        // Initialize particles on page load
        document.addEventListener('DOMContentLoaded', createFloatingParticles);
        
        // Tab switching functionality
        document.querySelectorAll('[data-auth-tab]').forEach(button => {
            button.addEventListener('click', () => {
                const tab = button.dataset.authTab;
                document.querySelectorAll('[data-auth-tab]').forEach(item => item.classList.toggle('active', item === button));
                document.getElementById('loginForm').classList.toggle('hidden', tab !== 'login');
                document.getElementById('registerForm').classList.toggle('hidden', tab !== 'register');
            });
        });
    </script>
</body>
</html>
