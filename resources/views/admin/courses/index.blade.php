<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Course - Arabic Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root{
            --primary:#064e3b;
            --primary-soft: #ecfdf5;
            --accent:#d97706;
            --bg:#f8fafc;
            --white:#ffffff;
            --text-dark:#0f172a;
            --text-gray:#64748b;
            --border:#e2e8f0;
            --danger: #dc2626;
        }

        *{box-sizing:border-box;margin:0;padding:0}

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            background:var(--bg);
            color:var(--text-dark);
            display:flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* SIDEBAR RESPONSIVE */
        .sidebar{
            width:260px;
            background:#0f172a;
            padding:30px 20px;
            color:white;
            position: fixed;
            height: 100%;
            transition: 0.3s;
            z-index: 100;
        }

        .sidebar-brand{
            font-size:20px;
            font-weight:800;
            color:var(--accent);
            margin-bottom:40px;
            letter-spacing: 1px;
        }

        .nav-menu{list-style:none}
        .nav-item{margin-bottom:8px}

        .nav-link{
            text-decoration:none;
            color:#94a3b8;
            padding:12px 15px;
            display:flex;
            align-items:center;
            gap:12px;
            border-radius:12px;
            font-size:14px;
            font-weight:600;
            transition:.3s;
        }

        .nav-link:hover, .nav-link.active{
            background:rgba(255,255,255,.1);
            color:white;
        }

        .nav-link svg{
            width:18px;
            height:18px;
            flex-shrink:0;
        }

        /* MAIN AREA */
        .main{
            flex:1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-width: 0;
            transition: 0.3s;
        }

        header{
            background:white;
            height:75px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 40px;
            border-bottom:1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .container{
            padding:40px;
            max-width:1100px;
            margin: 0 auto;
            width: 100%;
        }

        /* TABLE CARD & RESPONSIVE TABLE */
        .card{
            background:white;
            border-radius:24px;
            border: 1px solid var(--border);
            padding:35px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .card-header{
            margin-bottom:30px;
            border-bottom: 1px solid #f1f5f9;
            padding-bottom: 20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width: 600px;
        }

        th{
            text-align:left;
            padding:15px;
            background:#f8fafc;
            font-size:11px;
            text-transform:uppercase;
            letter-spacing: 1px;
            color:var(--text-gray);
            border-radius: 8px;
        }

        td{
            padding:20px 15px;
            border-bottom: 1px solid #f8fafc;
            font-size:14px;
        }

        tr:hover td {
            background-color: #fcfdfd;
        }

        /* PRICING STYLE */
        .price-main{
            font-weight:700;
            color:var(--text-dark);
            font-size: 15px;
        }

        .price-diskon{
            font-weight:800;
            color:var(--danger);
            font-size: 16px;
        }

        .badge-diskon{
            background:#fee2e2;
            color:var(--danger);
            padding:4px 10px;
            border-radius:20px;
            font-size:10px;
            font-weight:800;
            margin-left:8px;
            border: 1px solid #fecaca;
            white-space: nowrap;
        }

        .no-diskon {
            color: #cbd5e1;
            font-style: italic;
            font-size: 13px;
        }

        .btn-edit{
            background: var(--primary-soft);
            color: var(--primary);
            padding: 10px 18px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-edit svg{
            width:14px;
            height:14px;
            flex-shrink:0;
        }

        .btn-edit:hover{
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .alert-success{
            background:#dcfce7;
            color:#166534;
            padding:18px;
            border-radius:15px;
            margin-bottom:25px;
            font-weight: 600;
            border-left: 5px solid #22c55e;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .alert-success svg{
            width:18px;
            height:18px;
            flex-shrink:0;
        }

        /* TOGGLE MENU */
        .menu-toggle {
            display: none;
            cursor: pointer;
            background: none;
            border: none;
            color: var(--primary);
            padding: 0;
            line-height: 0;
        }

        .menu-toggle svg{
            width:24px;
            height:24px;
        }

        .header-title{
            font-weight:800;
            font-size: 18px;
            color: var(--primary);
            display:flex;
            align-items:center;
            gap:10px;
        }

        .header-title svg{
            width:20px;
            height:20px;
            flex-shrink:0;
        }

        /* MEDIA QUERIES */
        @media (max-width: 992px) {
            .sidebar {
                left: -260px;
            }
            .main {
                margin-left: 0;
            }
            body.show-sidebar .sidebar {
                left: 0;
            }
            body.show-sidebar .main {
                transform: translateX(260px);
            }
            .menu-toggle {
                display: block;
            }
        }

        @media (max-width: 768px) {
            header {
                padding: 0 20px;
            }
            .container {
                padding: 20px;
            }
            .card {
                padding: 20px;
            }
            .header-user-info {
                display: none;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="sidebar-brand">ARABIC ADMIN</div>

    <ul class="nav-menu">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="9" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="5" rx="1"></rect>
                    <rect x="14" y="12" width="7" height="9" rx="1"></rect>
                    <rect x="3" y="16" width="7" height="5" rx="1"></rect>
                </svg>
                Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.courses.index') }}" class="nav-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5-10-5z"></path>
                    <path d="M6 12v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"></path>
                </svg>
                Kelola Course
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.transaksi') }}" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                    <line x1="2" y1="10" x2="22" y2="10"></line>
                </svg>
                Transaksi
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('admin.materi.index') }}" class="nav-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
                Kelola Materi
            </a>
        </li>
    </ul>
</aside>

<main class="main">

<header>
    <div style="display: flex; align-items: center; gap: 15px;">
        <button class="menu-toggle" onclick="document.body.classList.toggle('show-sidebar')" type="button" aria-label="Toggle menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
        <div class="header-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 7H4"></path>
                <path d="M20 12H4"></path>
                <path d="M20 17H4"></path>
                <path d="M16 3H8l-1 4h10l-1-4z"></path>
            </svg>
            Katalog
        </div>
    </div>
    <div class="header-user-info" style="font-size:13px;color:var(--text-gray); font-weight: 600;">
        Admin: <span style="color: var(--text-dark);">{{ auth()->user()->name }}</span>
    </div>
</header>

<div class="container">

    @if(session('success'))
    <div class="alert-success">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"></polyline>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 style="font-size:20px; color:var(--text-dark);">Daftar Paket Pembelajaran</h2>
            <p style="color:var(--text-gray); font-size:14px; margin-top:5px;">
                Kelola harga jual dan label diskon yang tampil di halaman depan user.
            </p>
        </div>

        <div class="table-responsive">
            <table>
            <thead>
                <tr>
                    <th>Informasi Paket</th>
                    <th>Fitur Kelas</th>
                    <th>Batch Aktif</th>
                    <th>Harga Normal</th>
                    <th>Harga Promo</th>
                    <th style="text-align: center;">Tindakan</th>
                </tr>
            </thead>

<tbody>
@foreach($courses as $course)
<tr>

    {{-- INFORMASI --}}
    <td>
        <div style="font-weight:700; font-size:15px; margin-bottom:4px;">
            {{ $course->nama_paket }}
        </div>
        <div style="font-size:11px; color:var(--text-gray);">
            {{ $course->sub_judul }}
        </div>
        <div style="font-size:10px; color:#94a3b8; margin-top:4px;">
            Update: {{ $course->updated_at->format('d M Y') }}
        </div>
    </td>

    {{-- FITUR --}}
    <td style="max-width:250px;">
        @if($course->fitur && count($course->fitur))
            <ul style="padding-left:18px; font-size:12px; line-height:1.6;">
                @foreach($course->fitur as $fitur)
                    <li>{{ $fitur }}</li>
                @endforeach
            </ul>
        @else
            <span style="color:#cbd5e1; font-size:12px;">
                Belum ada fitur
            </span>
        @endif
    </td>

    {{-- BATCH --}}
    <td>
        @if($course->activeBatch)
            <span style="
                background:#dcfce7;
                color:#166534;
                padding:6px 12px;
                border-radius:20px;
                font-size:11px;
                font-weight:800;">
                {{ $course->activeBatch->batch_name }}
            </span>
        @else
            <span style="
                background:#f1f5f9;
                color:#64748b;
                padding:6px 12px;
                border-radius:20px;
                font-size:11px;
                font-weight:700;">
                Belum Ditentukan
            </span>
        @endif
    </td>

    {{-- HARGA ASLI --}}
    <td>
        <span class="price-main">
            Rp {{ number_format($course->harga_asli,0,',','.') }}
        </span>
    </td>

    {{-- HARGA DISKON --}}
    <td>
        @if($course->harga_diskon)
            <div style="display:flex; align-items:center; gap:5px;">
                <span class="price-diskon">
                    Rp {{ number_format($course->harga_diskon,0,',','.') }}
                </span>
                <span class="badge-diskon">DISCOUNT</span>
            </div>
        @else
            <span class="no-diskon">Tidak ada promo</span>
        @endif
    </td>

    {{-- ACTION --}}
    <td style="text-align:center;">
        <a href="{{ route('admin.courses.edit',$course->id) }}" class="btn-edit">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9"></path>
                <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z"></path>
            </svg>
            Edit
        </a>
    </td>

</tr>
@endforeach
</tbody>
            </table>
        </div>
    </div>
</div>
</main>

<script>
    // Menutup sidebar saat klik di luar (untuk mobile)
    document.addEventListener('click', function(event) {
        const sidebar = document.querySelector('.sidebar');
        const toggle = document.querySelector('.menu-toggle');
        if (window.innerWidth <= 992 && 
            !sidebar.contains(event.target) && 
            !toggle.contains(event.target) && 
            document.body.classList.contains('show-sidebar')) {
            document.body.classList.remove('show-sidebar');
        }
    });
</script>

</body>
</html>