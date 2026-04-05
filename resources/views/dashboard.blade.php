<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Arabic Amiyah</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #064e3b;
            --accent: #d97706;
            --text: #1f2937;
            --light: #f3f4f6;
            --white: #ffffff;
            --sidebar-width: 260px;
            --border: #e5e7eb;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }
        .main-container {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }
        .navbar {
            height: 70px;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            border-bottom: 1px solid #eee;
            position: sticky;
            top: 0;
            z-index: 90;
        }
        .mobile-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--primary);
            cursor: pointer;
            padding: 8px;
        }
        .profile-nav {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }
        .user-name {
            font-size: 14px;
            font-weight: 600;
            color: #4b5563;
        }
        .avatar {
            width: 38px;
            height: 38px;
            background: var(--accent);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }
        .content { padding: 20px; flex: 1; }
        .white-card-container {
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            min-height: 50vh;
        }
        h2.welcome-text {
            margin-bottom: 20px;
            color: var(--primary);
            font-weight: 700;
            font-size: 1.25rem;
        }
        .activity-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        .activity-card {
            background: var(--white);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .activity-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }
        .activity-date { font-size: 11px; color: #9ca3af; margin-bottom: 8px; }
        .activity-type {
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            margin-bottom: 8px;
        }
        .activity-title {
            font-size: 14px;
            color: var(--text);
            font-weight: 600;
            line-height: 1.5;
            margin-bottom: 15px;
            flex-grow: 1;
        }
        .badge {
            font-size: 10px;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 700;
            margin-bottom: 15px;
            display: inline-block;
        }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .activity-actions {
            display: flex;
            gap: 8px;
            padding-top: 15px;
            border-top: 1px solid #f3f4f6;
        }
        .btn-mini {
            flex: 1;
            text-align: center;
            font-size: 11px;
            padding: 10px 5px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-success { background: #16a34a; color: white; }
        .btn-lock { background: #64748b; color: white; }

        @media (max-width: 992px) {
            .main-container { margin-left: 0; }
            .mobile-toggle { display: block; }
            #sidebar { transform: translateX(-100%); z-index: 1000; }
            #sidebar.active { transform: translateX(0); }
        }
        @media (max-width: 576px) {
            .user-name { display: none; }
            .activity-actions { flex-direction: column; }
        }
    </style>
</head>
<body>
    @include('components.member-sidebar')
    <div class="main-container" id="mainContent">
        <header class="navbar">
            <button class="mobile-toggle" id="btnToggle">
                <i data-lucide="menu"></i>
            </button>
            <div class="profile-nav">
                <span class="user-name">{{ auth()->user()->name }}</span>
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            </div>
        </header>

        <main class="content">
            <h2 class="welcome-text">Selamat Datang di Portal Kelas Anda</h2>
            <div class="white-card-container">
                @if($activities->count() > 0)
                    <div class="activity-grid">
                        @foreach($activities->unique('materi_id') as $activity)
                            <div class="activity-card">
                                <div class="activity-date">
                                    <i data-lucide="clock" style="width: 10px; height: 10px; display: inline; margin-right: 3px;"></i>
                                    {{ $activity->created_at->translatedFormat('d M Y, H:i') }}
                                </div>
                                <div class="activity-type"><i data-lucide="book-open"></i> Membuka Materi</div>
                                <div class="activity-title">{{ optional($activity->materi)->judul ?? 'Materi tidak ditemukan' }}</div>
                                <div>
                                    @if($isExpired)
                                        <span class="badge badge-danger">Akses Berakhir</span>
                                    @else
                                        <span class="badge badge-warning">Belum Kuis</span>
                                    @endif
                                </div>
                                <div class="activity-actions">
                                    @if($isExpired)
                                        <a href="{{ route('kursus.index') }}" class="btn-mini btn-lock"><i data-lucide="lock"></i> Akses Terkunci</a>
                                    @else
                                        <a href="{{ route('kursus.show', $activity->course_id) }}?materi={{ $activity->materi_id }}" class="btn-mini btn-primary"><i data-lucide="play"></i> Lanjutkan</a>
                                        <a href="{{ route('kursus.show', $activity->course_id) }}?materi={{ $activity->materi_id }}&tab=kuis" class="btn-mini btn-success"><i data-lucide="edit-3"></i> Kuis</a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align: center; padding: 60px 0; color: #9ca3af;">
                        <i data-lucide="inbox" style="width: 48px; height: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                        <p style="font-weight: 500;">Belum ada aktivitas belajar terbaru.</p>
                        <a href="{{ route('kursus.index') }}" style="color: var(--primary); font-size: 14px; text-decoration: none; margin-top: 10px; display: block;">Mulai Belajar Sekarang &rarr;</a>
                    </div>
                @endif
            </div>
        </main>
    </div>
    <script>
        lucide.createIcons();
        const btnToggle = document.getElementById('btnToggle');
        const sidebar = document.getElementById('sidebar');
        if(btnToggle) { btnToggle.addEventListener('click', () => { sidebar.classList.toggle('active'); }); }
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 992) {
                if (!sidebar.contains(e.target) && !btnToggle.contains(e.target) && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
            }
        });
    </script>
</body>
</html>