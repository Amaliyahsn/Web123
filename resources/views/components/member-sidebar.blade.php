<style>
    :root {
        --sidebar-primary: #064e3b;
        --sidebar-accent: #d97706;
        --sidebar-width: 260px;
    }

    .sidebar {
        width: var(--sidebar-width);
        background-color: var(--sidebar-primary);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        height: 100vh;
        position: fixed; /* Membuat sidebar tetap di kiri saat scroll */
        left: 0;
        top: 0;
        z-index: 1001;
        transition: all 0.3s ease;
    }

    .sidebar-logo {
        padding: 30px 25px;
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--sidebar-accent);
        letter-spacing: -0.5px;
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
        padding: 14px 18px; /* Padding yang seimbang */
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        border-radius: 12px;
        margin-bottom: 5px;
        transition: 0.3s;
        font-size: 14px;
        font-weight: 600;
        border: none;
        background: none;
        width: 100%;
        cursor: pointer;
        text-align: left;
    }

    .menu-item:hover {
        background-color: rgba(255, 255, 255, 0.05);
        color: #ffffff;
    }

    .menu-item.active {
        background-color: rgba(255, 255, 255, 0.1);
        color: var(--sidebar-accent);
    }

    .menu-icon {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .menu-icon svg {
        width: 20px;
        height: 20px;
    }

    .menu-spacer {
        margin-top: 40px; /* Jarak untuk menu profil/logout */
    }

    /* Responsif Mobile */
    @media (max-width: 992px) {
        .sidebar {
            left: -260px;
        }
        .sidebar.active {
            left: 0;
        }
    }
</style>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">ArabicAmiyah.</div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('dashboard') }}"
               class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 9.75V20.25A.75.75 0 0 0 6 21h4.5v-5.25A.75.75 0 0 1 11.25 15h1.5a.75.75 0 0 1 .75.75V21H18a.75.75 0 0 0 .75-.75V9.75" />
                    </svg>
                </span>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('kursus.index') }}"
               class="menu-item {{ request()->routeIs('kursus.*') ? 'active' : '' }}">
                <span class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5 5.754 5 4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18c1.746 0 3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </span>
                <span>Kelas Saya</span>
            </a>
        </li>

        <li>
            <a href="{{ route('kuis.riwayat') }}"
               class="menu-item {{ request()->routeIs('kuis.riwayat') ? 'active' : '' }}">
                <span class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </span>
                <span>Riwayat Kuis</span>
            </a>
        </li>

        <li class="menu-spacer">
            <a href="{{ route('profil.index') }}"
               class="menu-item {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                <span class="menu-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.501 20.118a8.25 8.25 0 0 1 14.998 0" />
                    </svg>
                </span>
                <span>Profil Akun</span>
            </a>
        </li>

        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="menu-item">
                    <span class="menu-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6A2.25 2.25 0 0 0 5.25 5.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 12H9m9 0-3-3m3 3-3 3" />
                        </svg>
                    </span>
                    <span>Keluar</span>
                </button>
            </form>
        </li>
    </ul>
</aside>