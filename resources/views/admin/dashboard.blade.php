<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Admin - Arabic Amiyah</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #064e3b;
            --accent: #d97706;
            --dark: #0f172a;
            --light: #f8fafc;
            --white: #ffffff;
            --sidebar-width: 260px;
            --danger: #ef4444;
            --success: #10b981;
            --border: #e2e8f0;
            --muted: #64748b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--dark);
            color: var(--white);
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
        }

        .sidebar-logo {
            padding: 30px 25px;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--accent);
            border-bottom: 1px solid rgba(255,255,255,0.05);
            letter-spacing: 1px;
        }

        .sidebar-menu {
            flex: 1;
            padding: 20px 15px;
            list-style: none;
            overflow-y: auto;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s ease;
        }

        .menu-item:hover,
        .menu-item.active {
            background-color: rgba(255,255,255,0.1);
            color: var(--white);
        }

        .menu-item .icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .logout-btn {
            color: #f87171;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
            font-family: inherit;
        }

        /* --- MAIN CONTENT --- */
        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            position: relative;
        }

        .topbar {
            height: 70px;
            min-height: 70px;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            border-bottom: 1px solid var(--border);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-title {
            font-weight: 700;
            color: var(--primary);
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .topbar-user {
            font-size: 11px;
            color: var(--muted);
        }

        .topbar-user strong {
            color: var(--dark);
        }

        .container {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        /* --- STATS GRID --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: 16px;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }

        .stat-card p {
            font-size: 11px;
            color: var(--muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card h2 {
            font-size: 24px;
            margin-top: 8px;
            color: var(--dark);
            font-weight: 800;
        }

        .stat-icon {
            position: absolute;
            right: 15px;
            bottom: 12px;
            width: 28px;
            height: 28px;
            opacity: 0.10;
        }

        /* --- TABLE CARD --- */
        .data-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--border);
            padding: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        }

        .data-card h3 {
            font-size: 15px;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th {
            text-align: left;
            padding: 15px;
            background: #f8fafc;
            font-size: 11px;
            text-transform: uppercase;
            color: var(--muted);
            font-weight: 700;
            border-bottom: 2px solid #f1f5f9;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: #334155;
            vertical-align: middle;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 8px;
            font-size: 10px;
            font-weight: 800;
            display: inline-block;
            text-transform: uppercase;
        }

        .badge-success {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-edit {
            background: #f1f5f9;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            color: var(--primary);
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: inherit;
        }

        .btn-edit svg {
            width: 14px;
            height: 14px;
        }

        /* --- MODAL --- */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            padding: 20px;
        }

        .modal-box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            width: 100%;
            max-width: 400px;
        }

        .modal-box h3 {
            margin-bottom: 10px;
            color: var(--primary);
        }

        .modal-user {
            font-size: 13px;
            margin-bottom: 20px;
            color: var(--muted);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--muted);
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
        }

        .btn-primary {
            flex: 2;
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        .btn-secondary {
            flex: 1;
            background: #f1f5f9;
            color: var(--muted);
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
        }

        /* --- MOBILE NAV --- */
        .btn-menu {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--primary);
            padding: 4px;
            line-height: 0;
        }

        .btn-menu svg {
            width: 22px;
            height: 22px;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 998;
        }

        @media (max-width: 1024px) {
            .sidebar {
                position: fixed;
                transform: translateX(-100%);
                height: 100%;
                top: 0;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .sidebar-overlay.active {
                display: block;
            }

            .btn-menu {
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
        }
        
    </style>
</head>

<body>

<div class="sidebar-overlay" id="overlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">ARABIC ADMIN</div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard" class="icon"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.materi.index') }}" class="menu-item {{ request()->routeIs('admin.materi.*') ? 'active' : '' }}">
                <i data-lucide="book-open" class="icon"></i>
                <span>Materi</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.kuis.index') }}" class="menu-item {{ request()->routeIs('admin.kuis.*') ? 'active' : '' }}">
                <i data-lucide="file-text" class="icon"></i>
                <span>Kuis</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.courses.index') }}" class="menu-item {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                <i data-lucide="graduation-cap" class="icon"></i>
                <span>Course</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.member') }}" class="menu-item {{ request()->routeIs('admin.member') ? 'active' : '' }}">
                <i data-lucide="users" class="icon"></i>
                <span>Manajemen User</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.transaksi') }}" class="menu-item {{ request()->routeIs('admin.transaksi') ? 'active' : '' }}">
                <i data-lucide="wallet" class="icon"></i>
                <span>Transaksi</span>
            </a>
        </li>

        <li>
            <a href="{{ route('admin.course-links.index') }}" class="menu-item {{ request()->routeIs('admin.course-links.*') ? 'active' : '' }}">
                <i data-lucide="link" class="icon"></i>
                <span>Link WA</span>
            </a>
        </li>

        <li style="margin-top: 30px; border-top: 1px solid rgba(255,255,255,0.05); padding-top: 20px;">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-item logout-btn">
                    <i data-lucide="log-out" class="icon"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </li>
    </ul>
</aside>

<main class="main">
    <header class="topbar">
        <div class="topbar-left">
            <button class="btn-menu" id="menuBtn" type="button" aria-label="Buka menu">
                <i data-lucide="menu"></i>
            </button>

            <div class="topbar-title">
                <i data-lucide="panel-top"></i>
                <span>Dashboard Utama</span>
            </div>
        </div>

        <div class="topbar-user">
            Admin: <strong>{{ auth()->user()->name }}</strong>
        </div>
    </header>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-card">
                <p>Pending</p>
                <h2 style="color: var(--accent);">
                    {{ \App\Models\Transaksi::where('status', 'pending')->count() }}
                </h2>
                <i data-lucide="clock-3" class="stat-icon"></i>
            </div>

            <div class="stat-card">
                <p>Omzet</p>
                <h2>
                    <small style="font-size: 12px; font-weight: 400; color: #94a3b8;">Rp</small>
                    {{ number_format(\App\Models\Transaksi::where('status', 'success')->sum('harga'), 0, ',', '.') }}
                </h2>
                <i data-lucide="badge-dollar-sign" class="stat-icon"></i>
            </div>

            <div class="stat-card">
                <p>Siswa Aktif</p>
                <h2 style="color: var(--success);">
                    {{ \App\Models\Transaksi::where('status', 'success')->distinct('user_id')->count('user_id') }}
                </h2>
                <i data-lucide="users" class="stat-icon"></i>
            </div>
        </div>

        <div class="data-card">
            <h3>Daftar Siswa Terbaru</h3>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Kelas</th>
                            <th>Status</th>
                            <th>Daftar</th>
                            <th>Masa Aktif & Waktu</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $recentTransactions = \App\Models\Transaksi::with(['user', 'course'])->latest()->take(5)->get();
                        @endphp

                        @foreach($recentTransactions as $trx)
                            @php
                                $isSuccess = $trx->status == 'success';
                                $isExpired = $trx->expired_at && \Carbon\Carbon::parse($trx->expired_at)->isPast();

                                $statusLabel = 'PENDING';
                                $statusClass = 'badge-pending';

                                if ($isSuccess) {
                                    if ($isExpired) {
                                        $statusLabel = 'EXPIRED';
                                        $statusClass = 'badge-danger';
                                    } else {
                                        $statusLabel = 'AKTIF';
                                        $statusClass = 'badge-success';
                                    }
                                }
                            @endphp

                            <tr>
                                <td>
                                    <div style="font-weight: 700;">{{ $trx->user->name ?? 'User Terhapus' }}</div>
                                    <div style="font-size: 11px; color: #94a3b8;">{{ $trx->user->email ?? '-' }}</div>
                                </td>

                                <td>
                                    <div style="font-weight: 600;">{{ $trx->course->title ?? $trx->package_name }}</div>
                                    <small style="color: var(--accent); font-size: 10px;">{{ $trx->package_name }}</small>
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>{{ $trx->created_at->format('d/m/y') }}</td>

                                <td>
                                    @if($isSuccess && $trx->expired_at)
                                        <div style="color: {{ $isExpired ? 'var(--danger)' : 'var(--primary)' }}; font-weight: 700;">
                                            {{ \Carbon\Carbon::parse($trx->expired_at)->format('d/m/y') }}
                                        </div>
                                        <div style="font-size: 10px; color: #64748b;">
                                            Pukul: {{ \Carbon\Carbon::parse($trx->expired_at)->format('H:i') }}
                                        </div>
                                    @else
                                        <span style="color: #cbd5e1; font-style: italic;">-</span>
                                    @endif
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn-edit"
                                        onclick="openModal('{{ $trx->id }}', '{{ $trx->user->name ?? '' }}', '{{ $trx->expired_at ? \Carbon\Carbon::parse($trx->expired_at)->format('Y-m-d\TH:i') : '' }}')"
                                    >
                                        <i data-lucide="square-pen"></i>
                                        <span>Edit Akses</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<div class="modal-overlay" id="modalEdit">
    <div class="modal-box">
        <h3>Edit Masa Aktif</h3>
        <p id="editUserName" class="modal-user"></p>

        <form action="{{ route('admin.transaksi.updateExpired') }}" method="POST">
            @csrf
            <input type="hidden" name="id" id="editTrxId">

            <div class="form-group">
                <label for="editExpiredDate">Tanggal & Waktu Kadaluarsa</label>
                <input type="datetime-local" name="expired_at" id="editExpiredDate" required>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-primary">Simpan</button>
                <button type="button" onclick="closeModal()" class="btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const modalEdit = document.getElementById('modalEdit');
    const menuBtn = document.getElementById('menuBtn');

    menuBtn.onclick = () => {
        sidebar.classList.add('active');
        overlay.classList.add('active');
    };

    overlay.onclick = () => {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    };

    function openModal(id, name, date) {
        document.getElementById('editTrxId').value = id;
        document.getElementById('editExpiredDate').value = date;
        document.getElementById('editUserName').innerText = 'Member: ' + name;
        modalEdit.style.display = 'flex';
    }

    function closeModal() {
        modalEdit.style.display = 'none';
    }

    window.onclick = (event) => {
        if (event.target === modalEdit) {
            closeModal();
        }
    };

    lucide.createIcons();
</script>

</body>
</html>