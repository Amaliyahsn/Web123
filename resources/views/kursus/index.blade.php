<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelas Saya - Arabic Amiyah</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #064e3b;
            --accent: #d97706;
            --bg: #f8fafc;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --sidebar-width: 260px;
            --white: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            display: flex;
            color: var(--text-main);
            min-height: 100vh;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: var(--primary);
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1001;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        .sidebar-logo {
            padding: 35px 30px;
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--accent);
        }

        .sidebar-menu {
            flex: 1;
            padding: 10px 15px;
            list-style: none;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 18px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            border-radius: 12px;
            margin-bottom: 6px;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
            font-family: inherit;
        }

        .menu-item:hover {
            color: white;
            background: rgba(255,255,255,0.05);
        }

        .menu-item.active {
            background: rgba(255, 255, 255, 0.1);
            color: var(--accent);
        }

        .menu-spacer {
            margin-top: 60px;
        }

        .menu-button {
            font-family: inherit;
        }

        .menu-icon {
            width: 18px;
            height: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .menu-icon svg {
            width: 18px;
            height: 18px;
            stroke: currentColor;
        }

        .mobile-header {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            background: white;
            padding: 0 20px;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border);
            z-index: 1000;
        }

        .menu-toggle {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--primary);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 40px;
            width: 100%;
            transition: 0.3s;
        }

        .header-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .header-title h2 {
            color: var(--primary);
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .btn-daftar {
            background: var(--accent);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.2);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-daftar:hover {
            transform: translateY(-2px);
            background: #b45309;
        }

        .class-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .card-kelas {
            background: white;
            border-radius: 24px;
            border: 1px solid var(--border);
            overflow: hidden;
            position: relative;
            display: flex;
            flex-direction: column;
            transition: 0.3s;
        }

        .card-kelas:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.05);
        }

        .card-kelas.locked {
            filter: grayscale(0.8);
            opacity: 0.8;
        }

        .card-img {
            height: 180px;
            background-color: #eee;
            background-size: cover;
            background-position: center;
        }

        .card-body {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-body h3 {
            color: var(--primary);
            margin-bottom: 10px;
            font-size: 18px;
        }

        .card-body p {
            color: var(--text-muted);
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .btn-masuk {
            margin-top: auto;
            text-align: center;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-active {
            background: var(--primary);
            color: white;
        }

        .btn-active:hover {
            background: #043d2e;
        }

        .btn-locked {
            background: #f1f5f9;
            color: #94a3b8;
            cursor: not-allowed;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .lock-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: white;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            color: #ef4444;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-content {
            background: white;
            width: 100%;
            max-width: 450px;
            padding: 30px;
            border-radius: 24px;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-content input,
        .modal-content select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        @media (max-width: 992px) {
            .mobile-header {
                display: flex;
            }

            .sidebar {
                left: -100%;
            }

            .sidebar.active {
                left: 0;
            }

            .sidebar-overlay.active {
                display: block;
            }

            .main-content {
                margin-left: 0;
                padding: 80px 20px 40px 20px;
            }

            .header-title {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-title h2 {
                font-size: 24px;
            }

            .btn-daftar {
                width: 100%;
                text-align: center;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .class-grid {
                grid-template-columns: 1fr;
            }

            .card-img {
                height: 160px;
            }

            .modal-content {
                padding: 20px;
            }
        }

        .btn-perpanjang {
    display: block;
    width: 100%;
    margin-top: 12px;
    padding: 10px;
    background: #fff7ed; /* Warna oranye sangat muda */
    color: #d97706;      /* Warna oranye --accent */
    border: 2px solid #d97706;
    border-radius: 12px;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    text-decoration: none;
}

.btn-perpanjang:hover {
    background: #d97706;
    color: white;
    box-shadow: 0 4px 12px rgba(217, 119, 6, 0.2);
}
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <header class="mobile-header">
        <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
        <div style="font-weight: 800; color: var(--primary);">ArabicAmiyah.</div>
        <div style="width: 24px;"></div>
    </header>

    @include('components.member-sidebar')

    <main class="main-content">
        @if(session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        <div class="header-title">
            <div>
                <h2>Pilih Kelas Belajar</h2>
                <p style="color: var(--text-muted); font-size: 14px;">Akses materi pembelajaran Anda di sini</p>
            </div>
            <button class="btn-daftar" onclick="openModal()">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Daftar Kelas Lain
            </button>
        </div>

        <div class="class-grid">
@foreach($courses as $course)
    @php
        $status = $courseStatus[$course->id] ?? [
            'isUnlocked' => false,
            'isExpired' => true,
            'expired_at' => null
        ];

        $isUnlocked = $status['isUnlocked'];
        $isExpired = $status['isExpired'];
        $expiredAt = $status['expired_at'];
        $activeClass = ($isUnlocked && !$isExpired);
    @endphp
                <div class="card-kelas {{ !$activeClass ? 'locked' : '' }}">
                    @if(!$activeClass)
                        <div class="lock-badge">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </div>
                    @endif

                    <div class="card-img" style="background-image:url('{{ $course->image_url ?? 'https://via.placeholder.com/400x250' }}')"></div>

                    <div class="card-body">
                        <h3>{{ $course->nama_paket }}</h3>
                        @if($isUnlocked)
    <div style="font-size:11px; margin-bottom:10px; padding:6px 10px; border-radius:8px;
        {{ $isExpired ? 'background:#fef2f2;color:#991b1b;' : 'background:#ecfdf5;color:#065f46;' }}">
        
        ⏳ 
        @if($isExpired)
            Masa Aktif Habis
        @else
            Aktif s/d: {{ \Carbon\Carbon::parse($expiredAt)->translatedFormat('d M Y') }}
        @endif
    </div>
@endif
                        <p>{{ Str::limit($course->sub_judul, 70) }}</p>

@if($activeClass)

    {{-- ✅ MASIH AKTIF --}}
    <a href="{{ route('kursus.show', $course->id) }}" class="btn-masuk btn-active">
        Masuk Kelas →
    </a>

@elseif($isUnlocked && $isExpired)

    {{-- ❌ SUDAH EXPIRED --}}
@if($isExpired)
    <div class="btn-masuk btn-locked" style="background:#f1f5f9; color:#94a3b8; margin-bottom: 0;">
        Akses Berakhir
    </div>
    <button class="btn-perpanjang" onclick="openModal('{{ $course->id }}')">
        Perpanjang Sekarang
    </button>
@endif

@else

    {{-- 🔒 BELUM BELI --}}
    <div class="btn-masuk btn-locked">
        🔒 Akses Terkunci
    </div>

@endif
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <div class="modal" id="modalDaftar">
        <div class="modal-content">
            <span style="position:absolute; top:15px; right:20px; font-size:30px; cursor:pointer; color:#94a3b8;" onclick="closeModal()">×</span>
            <h3 style="color:var(--primary); margin-bottom:20px;">Daftar Kelas Baru</h3>

            <form action="{{ route('daftar.kelas') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <label style="color: var(--primary);">Paket yang dipilih:</label>
                <select name="course_id"
                        id="course_select"
                        class="input-custom"
                        onchange="updatePrice()"
                        required>
                    <option value="">-- Pilih kelas --</option>

                    @foreach($batches as $batch)
                        <option
                            value="{{ $batch->course_id }}"
                            data-price="{{ ($batch->harga_diskon ?? 0) > 0 ? $batch->harga_diskon : ($batch->harga_asli ?? 0) }}"
                            data-batch="{{ $batch->batch_name }}"
                        >
                            {{ $batch->nama_paket }} - {{ $batch->batch_name }}
                        </option>
                    @endforeach
                </select>

                <label style="font-size:12px; font-weight:700; color:var(--text-muted);">Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode_modal" onchange="tampilInstruksiModal()" required>
                    <option value="">-- Pilih Pembayaran --</option>
                    <option value="DANA">DANA</option>
                    <option value="BCA">BCA</option>
                </select>

                <div id="box-instruksi-modal" style="display:none; background:#fffbeb; padding:15px; border-radius:12px; margin-bottom:15px; text-align:center;">
                    <span id="ins-norek-modal" style="font-weight:800; color:#b45309; font-size:18px;"></span>
                </div>

                <label style="font-size:12px; font-weight:700; color:var(--text-muted);">Bukti Transfer</label>
                <input type="file" name="bukti_transfer" required>

                <button type="submit" style="width:100%; padding:15px; background:var(--primary); color:white; border:none; border-radius:12px; font-weight:700; cursor:pointer;">
                    Konfirmasi Pendaftaran
                </button>
            </form>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            // Memperbaiki referensi ID sidebar
            const sidebar = document.querySelector('.sidebar') || document.getElementById('sidebar');
            if(sidebar) sidebar.classList.toggle('active');
            document.getElementById('sidebarOverlay').classList.toggle('active');
        }

function openModal(courseId = null) {
    document.getElementById('modalDaftar').style.display = 'flex';

    if(courseId){
        document.getElementById('course_select').value = courseId;
    }
}

        function closeModal() {
            document.getElementById('modalDaftar').style.display = 'none';
        }

        function tampilInstruksiModal() {
            const m = document.getElementById('metode_modal').value;
            const box = document.getElementById('box-instruksi-modal');
            const norek = document.getElementById('ins-norek-modal');
            const infoBank = {
                'DANA': '0857-4664-5059',
                'BCA': '123-456-7890'
            };

            if (m && infoBank[m]) {
                box.style.display = 'block';
                norek.innerText = infoBank[m];
            } else {
                box.style.display = 'none';
            }
        }

        function updatePrice() {
            // sengaja dikosongkan bila sebelumnya memang sudah ada implementasi terpisah / belum dipakai
        }
    </script>
</body>
</html>