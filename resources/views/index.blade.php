<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arabic Amiyah - Kuasai Percakapan Arab</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #064e3b; /* Emerald Dark */
            --accent: #d97706;  /* Golden Amber */
            --text: #1f2937;
            --light: #f9fafb;
            --white: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            line-height: 1.6;
            color: var(--text); 
            background-color: var(--light); 
            scroll-behavior: smooth; 
        }

        /* --- NAVIGATION --- */
        nav { 
            position: fixed; 
            top: 0; 
            width: 100%; 
            background: rgba(255,255,255,0.9); 
            backdrop-filter: blur(10px); 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 1rem 8%; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.05); 
            z-index: 1000; 
        }
        .logo { font-weight: 800; font-size: 1.5rem; color: var(--primary); letter-spacing: -1px; }
        .nav-links { display: flex; gap: 2rem; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--text); font-weight: 600; font-size: 0.9rem; transition: 0.3s; }
        .nav-links a:hover { color: var(--accent); }
        .btn-login-nav { 
            background: var(--primary); 
            color: white !important; 
            padding: 8px 20px; 
            border-radius: 10px; 
        }

        /* --- HERO SECTION --- */
        .hero { 
            height: 90vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            text-align: center; 
            /* Menggunakan asset Laravel untuk background jika nanti ingin diupload */
            background: linear-gradient(rgba(6, 78, 59, 0.85), rgba(6, 78, 59, 0.75)), 
                        url('https://images.unsplash.com/photo-1542332213-31f87348057f?q=80&w=2070') center/cover; 
            color: var(--white); 
            padding: 0 20px; 
        }
        .hero h1 { font-size: 3.5rem; margin-bottom: 1.5rem; line-height: 1.2; font-weight: 800; }
        .hero p { font-size: 1.2rem; opacity: 0.9; max-width: 700px; margin: 0 auto 2rem; }

        /* --- SECTION GENERAL --- */
        section { padding: 100px 8%; }
        .section-title { text-align: center; margin-bottom: 4rem; }
        .section-title h2 { font-size: 2.5rem; color: var(--primary); margin-bottom: 1rem; font-weight: 700; }
        
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; }
        
        /* --- CARDS --- */
        .card { 
            background: var(--white); 
            padding: 2.5rem; 
            border-radius: 24px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.03); 
            transition: 0.3s; 
            border: 1px solid #eef2f6; 
        }
        .card:hover { transform: translateY(-10px); border-color: var(--accent); }
        .card h3 { margin-bottom: 15px; color: var(--primary); }

        /* --- PRICING SECTION --- */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }
        .card-price {
            background: var(--white);
            border-radius: 24px;
            padding: 40px 30px;
            text-align: center;
            border: 1px solid #e2e8f0;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
            position: relative;
        }
        .card-price:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.08);
            border-color: var(--accent);
        }
        .card-price h3 { color: var(--primary); font-size: 1.4rem; margin-bottom: 5px; }
        .amount { font-size: 2rem; font-weight: 800; color: var(--accent); margin: 20px 0; }
        .card-price ul { 
            list-style: none; 
            text-align: left; 
            margin-bottom: 30px; 
            flex-grow: 1; 
        }
        .card-price ul li { 
            font-size: 14px; 
            margin-bottom: 12px; 
            color: #64748b; 
            display: flex; 
            align-items: center; 
            gap: 10px;
        }
        
        .featured { border: 2px solid var(--accent); scale: 1.05; z-index: 10; background: #fffcf5; }
        .badge-popular {
            position: absolute; top: -15px; left: 50%; transform: translateX(-50%);
            background: var(--accent); color: white; padding: 5px 15px;
            border-radius: 20px; font-size: 12px; font-weight: 800;
        }

        /* --- BUTTONS --- */
        .btn { 
            padding: 14px 30px; 
            border-radius: 12px; 
            text-decoration: none; 
            font-weight: 700; 
            transition: 0.3s; 
            display: inline-block; 
            text-align: center;
        }
        .btn-primary { background: var(--accent); color: var(--white); }
        .btn-primary:hover { background: #b45309; transform: scale(1.02); }
        .btn-outline { border: 2px solid var(--white); color: var(--white); }
        .btn-block { width: 100%; }

        /* --- FOOTER --- */
        footer { background: var(--primary); color: white; padding: 80px 8% 40px; text-align: center; }
        .footer-content h2 { font-size: 2rem; margin-bottom: 1rem; }
        .footer-bottom { margin-top: 60px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); font-size: 13px; opacity: 0.6; }

        @media (max-width: 768px) {
            .hero h1 { font-size: 2.5rem; }
            .nav-links { display: none; }
            .featured { scale: 1; }
        }

        /* --- RESPONSIVE ENHANCEMENTS --- */
        @media (max-width: 1024px) {
            nav { padding: 1rem 4%; }
            section { padding: 80px 4%; }
            .hero h1 { font-size: 3rem; }
        }

        @media (max-width: 768px) {
            nav { padding: 1rem 5%; }
            .logo { font-size: 1.2rem; }
            
            /* Sembunyikan link navigasi kecuali tombol login */
            .nav-links a:not(.btn-login-nav) { display: none; }
            .nav-links { gap: 1rem; }

            .hero { height: auto; padding: 120px 20px 80px; }
            .hero h1 { font-size: 2.2rem; }
            .hero p { font-size: 1rem; }
            .hero div[style*="flex"] { flex-direction: column; width: 100%; }
            .hero .btn { width: 100%; }

            .section-title h2 { font-size: 2rem; }
            
            /* Memastikan kartu harga tidak terlalu lebar/sempit */
            .pricing-grid { 
                grid-template-columns: 1fr; 
                max-width: 400px; 
                margin: 0 auto; 
            }
            
            .featured { scale: 1; margin: 20px 0; }
            
            section { padding: 60px 5%; }
        }

        @media (max-width: 480px) {
            .hero h1 { font-size: 1.8rem; }
            .card { padding: 1.5rem; }
            .card-price { padding: 30px 20px; }
            .amount { font-size: 1.8rem; }
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo">ArabicAmiyah.</div>
        <div class="nav-links">
            <a href="#home">Dashboard</a>
            <a href="#about">Keunggulan</a>
            <a href="#pricing">Paket Kelas</a>
            
            @if (Route::has('login'))
@auth
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="btn-login-nav">Dashboard</a>
    @else
        <a href="{{ route('dashboard') }}" class="btn-login-nav">Dashboard</a>
    @endif
@else
    <a href="{{ route('login') }}" class="btn-login-nav">Login Member</a>
@endauth
            @endif
        </div>
    </nav>

  <section id="home" class="hero">
    <div>
        <h1>
            BANTU KAMU LOLOS TKH & PPIH<br>
            <span style="color: var(--accent); font-size: 0.6em; display: block; margin-top: 10px;">
                Panggil Aku ke Tanah Suci!
            </span>
        </h1>
        <p>Solusi praktis kuasai bahasa Arab Amiyah untuk Tenaga Kesehatan (TKH), Petugas Haji (PPIH), maupun Jamaah Umum. Belajar cepat tanpa pusing!</p>
        <div style="display: flex; gap: 15px; justify-content: center; margin-top: 20px;">
            <a href="#pricing" class="btn btn-primary">Lihat Pilihan Kelas</a>
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline">Masuk Member Area</a>
            @endguest
        </div>
    </div>
</section>

    <section id="about">
        <div class="section-title">
            <h2>Kenapa Belajar Bersama Kami?</h2>
            <p>Sistem pembelajaran dirancang khusus untuk orang Indonesia.</p>
        </div>
        <div class="grid">
            <div class="card">
                <h3>Akses 2 Device</h3>
                <p>Login aman di HP dan Laptop secara bersamaan tanpa khawatir akun terblokir.</p>
            </div>
            <div class="card">
                <h3>Materi Read-Only</h3>
                <p>Modul PDF eksklusif yang bisa dibaca kapan saja untuk memperkuat hafalan kosa kata.</p>
            </div>
            <div class="card">
                <h3>Video HD</h3>
                <p>Kualitas audio dan video jernih sehingga pengucapan (makhroj) terdengar jelas.</p>
            </div>
        </div>
    </section>
<section id="pricing" style="background: #f1f5f9; padding: 80px 8%;">
    <div class="section-title">
        <h2>Pilih Paket Belajar Anda</h2>
        <p>Sekali bayar untuk akses materi berkualitas selama 1 tahun.</p>
    </div>

    @if(isset($packages) && $packages->count())
        <div class="pricing-grid">
            @foreach($packages as $item)

                @php
                    $hasDiscount = $item->harga_diskon 
                                   && $item->harga_diskon > 0 
                                   && $item->harga_diskon < $item->harga_asli;

                    $fiturList = $item->fitur ?? [];
                @endphp

                <div class="card-price {{ $item->is_featured ? 'featured' : '' }}">

                    @if($item->is_featured)
                        <div class="badge-popular">BEST SELLER</div>
                    @endif

                    <h3>{{ $item->nama_paket }}</h3>

                    <p style="font-size:13px; color:#64748b; margin-top:5px;">
                        {{ $item->sub_judul }}
                    </p>

                    {{-- 🔥 INFO BATCH --}}
@php
    $batch = $item->activeBatch ?? null;
@endphp

@if($batch)
    <div style="
        margin-top:10px;
        display:inline-block;
        background:#ecfdf5;
        color:#065f46;
        padding:6px 14px;
        border-radius:20px;
        font-size:11px;
        font-weight:700;
        border:1px solid #d1fae5;">
        {{ $batch->batch_name }}
    </div>
@elseif($item->hasFutureBatch ?? false)
    <div style="
        margin-top:10px;
        display:inline-block;
        background:#fef3c7;
        color:#92400e;
        padding:6px 14px;
        border-radius:20px;
        font-size:11px;
        font-weight:700;">
        Batch Akan Dibuka
    </div>
@else
    <div style="
        margin-top:10px;
        display:inline-block;
        background:#f1f5f9;
        color:#64748b;
        padding:6px 14px;
        border-radius:20px;
        font-size:11px;
        font-weight:600;">
        Batch Belum Dibuka
    </div>
@endif


                    {{-- HARGA --}}
                    <div class="amount">
                        @if($hasDiscount)
                            <span style="text-decoration:line-through; font-size:15px; color:#94a3b8; display:block; margin-bottom:-5px;">
                                Rp {{ number_format($item->harga_asli, 0, ',', '.') }}
                            </span>
                            <span style="color:var(--accent);">
                                Rp {{ number_format($item->harga_diskon, 0, ',', '.') }}
                            </span>
                        @else
                            <span style="color:var(--primary);">
                                Rp {{ number_format($item->harga_asli, 0, ',', '.') }}
                            </span>
                        @endif
                    </div>


                    {{-- FITUR --}}
                    <ul style="margin-top:10px;">
                        @forelse($fiturList as $fitur)
                            <li>
                                <span style="color:#10b981;">✅</span>
                                {{ $fitur }}
                            </li>
                        @empty
                            <li style="color:#cbd5e1; font-style:italic;">
                                Fitur belum diatur
                            </li>
                        @endforelse
                    </ul>


                    {{-- TOMBOL --}}
                    @if($batch)
                        <a href="{{ route('checkout', $item->id) }}"
                        class="btn btn-primary btn-block"
                        style="margin-top:20px; box-shadow:0 4px 12px rgba(217,119,6,0.2);">
                            Daftar Sekarang
                        </a>
                    @elseif($item->hasFutureBatch ?? false)
                        <button class="btn btn-primary btn-block"
                                style="margin-top:20px; background:#f59e0b; cursor:not-allowed;"
                                disabled>
                            Menunggu Dibuka
                        </button>
                    @else
                        <button class="btn btn-primary btn-block"
                                style="margin-top:20px; opacity:.6; cursor:not-allowed;"
                                disabled>
                            Batch Belum Dibuka
                        </button>
                    @endif

                </div>
            @endforeach
        </div>
    @else
        <div style="text-align:center; padding:60px; background:white; border-radius:24px; border:2px dashed #e2e8f0;">
            <p style="color:#64748b; font-weight:600;">
                ☕ Belum ada paket tersedia saat ini.
            </p>
        </div>
    @endif
</section>


    <footer>
        <div class="footer-content">
            <h2>Siap Menjemput Panggilan-Nya?</h2>
            <p>Bergabunglah dengan ribuan petugas haji sukses lainnya.</p>
            <br><br>
@auth
    @if(auth()->user()->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="btn-login-nav">Dashboard</a>
    @else
        <a href="{{ route('dashboard') }}" class="btn-login-nav">Dashboard</a>
    @endif
@else
    <a href="{{ route('login') }}" class="btn-login-nav">Login Member</a>
@endauth
        </div>
        <div class="footer-bottom">
            &copy; 2026 Arabic Amiyah - Jalur Langit Learning - Dibuat dengan ❤️ oleh Amaliyah Syahidatun Ni'mah
        </div>
    </footer>

</body>
</html>