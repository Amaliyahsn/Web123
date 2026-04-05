<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Akun - Arabic Amiyah</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #064e3b;
            --accent: #d97706;
            --text: #1f2937;
            --light: #f9fafb;
            --white: #ffffff;
            --sidebar-width: 260px;
            --border: #e2e8f0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--light);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: var(--primary);
            color: white;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .sidebar-logo {
            padding: 30px 25px;
            font-size: 1.4rem;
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
            padding: 12px 18px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
            border: none;
            background: none;
            width: 100%;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
        }

        .menu-item:hover,
        .menu-item.active {
            background: rgba(255,255,255,0.1);
            color: var(--accent);
        }

        .menu-spacer {
            margin-top: 60px;
        }

        .menu-icon {
            width: 18px;
            height: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .main-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .navbar {
            height: 70px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            border-bottom: 1px solid var(--border);
        }

        .content {
            flex: 1;
            overflow-y: auto;
            padding: 40px;
        }

        .profile-wrapper {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            max-width: 1000px;
        }

        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid var(--border);
            text-align: center;
            height: fit-content;
        }

        .avatar-large {
            width: 90px;
            height: 90px;
            background: var(--accent);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: 700;
            margin: 0 auto 20px;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.2);
        }

        .form-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            border: 1px solid var(--border);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 10px;
            border: 1px solid var(--border);
            font-size: 14px;
            font-family: inherit;
            transition: 0.3s;
        }

        input:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1);
        }

        input:disabled {
            background: #f8fafc;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .btn-save {
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            transition: 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-save:hover {
            background: #043a2c;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(6, 78, 59, 0.2);
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #a7f3d0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mobile-header {
            display: none;
            background: white;
            padding: 15px 20px;
            border-bottom: 1px solid var(--border);
            justify-content: space-between;
            align-items: center;
        }

        .btn-toggle {
            background: none;
            border: none;
            color: var(--primary);
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        @media (max-width: 992px) {
            .profile-wrapper {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                position: fixed;
                left: -260px;
                top: 0;
                bottom: 0;
            }

            .sidebar.active {
                left: 0;
            }

            .mobile-header {
                display: flex;
            }

            .sidebar-overlay.active {
                display: block;
            }

            .content {
                padding: 25px 20px;
            }

            .navbar {
                display: none;
            }

            .form-card,
            .profile-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    @include('components.member-sidebar')

    <div class="main-container">
        <header class="mobile-header">
            <div style="font-weight: 800; color: var(--primary);">ArabicAmiyah.</div>
            <button class="btn-toggle" id="menuBtn">
                <i data-lucide="menu"></i>
            </button>
        </header>

        <header class="navbar">
            <span style="font-weight:700;color:var(--primary); display: flex; align-items: center; gap: 8px;">
                <i data-lucide="settings" style="width: 18px; height: 18px;"></i>
                Pengaturan Akun
            </span>
            <div style="font-size:12px;color:#64748b; font-weight: 600;">
                MEMBER ID: #AA-{{ auth()->id() }}
            </div>
        </header>

        <main class="content">
            @if(session('success'))
                <div class="alert-success">
                    <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
                    {{ session('success') }}
                </div>
            @endif

            <h2 style="margin-bottom:25px; color: var(--primary); font-weight: 800;">Profil Saya</h2>

            <div class="profile-wrapper">
                <div class="profile-card">
                    <div class="avatar-large">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <h3 style="color: var(--primary);">{{ auth()->user()->name }}</h3>
                    <p style="color:#64748b;font-size:14px;margin-top:5px; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 5px;">
                        <i data-lucide="badge-check" style="width: 16px; height: 16px; color: var(--accent);"></i>
                        Member Active
                    </p>
                </div>

                <div class="form-card">
                    <form method="POST" action="{{ route('profil.update') }}">
                        @csrf

                        <div class="form-group">
                            <label>Email (Permanen)</label>
                            <input type="email" value="{{ auth()->user()->email }}" disabled>
                        </div>

                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" value="{{ auth()->user()->name }}" required>
                        </div>


                        <div class="form-group">
                            <label>Ganti Password</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak ingin ganti">
                        </div>

                        <div class="form-group" style="margin-top:30px;">
                            <button type="submit" class="btn-save">
                                <i data-lucide="save" style="width: 20px; height: 20px;"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Inisialisasi Ikon Lucide
        lucide.createIcons();

        const menuBtn = document.getElementById('menuBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (menuBtn && sidebar && overlay) {
            menuBtn.onclick = () => {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            };

            overlay.onclick = () => {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            };
        }
    </script>

</body>
</html>