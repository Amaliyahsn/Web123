<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Materi - Arabic Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root { 
            --primary:#064e3b; 
            --primary-light:#ecfdf5;
            --accent:#d97706; 
            --dark:#0f172a; 
            --light:#f8fafc; 
            --white:#ffffff; 
            --border:#e2e8f0;
            --text-muted: #64748b;
        }
        
        * { box-sizing:border-box; margin:0; padding:0; }
        
        body {
            font-family:'Plus Jakarta Sans',sans-serif;
            background:var(--light);
            display:flex;
            height:100vh;
            overflow:hidden;
        }

        /* --- SIDEBAR --- */
        .sidebar {
            width: 260px;
            background: var(--dark);
            color: white;
            display: flex;
            flex-direction: column;
            transition: 0.3s;
            z-index: 1001;
        }

        .sidebar-logo {
            padding: 30px;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--accent);
            letter-spacing: 1px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .sidebar-menu { 
            flex: 1; 
            padding: 20px 15px; 
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 18px;
            color: #94a3b8;
            text-decoration: none;
            border-radius: 12px;
            margin-bottom: 5px;
            font-size: 14px;
            transition: 0.3s;
        }

        .menu-item.active, .menu-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .menu-item .icon {
            width: 18px;
            height: 18px;
            margin-right: 12px;
            flex-shrink: 0;
        }

        /* --- MAIN CONTENT --- */
        .main { 
            flex:1; 
            display:flex; 
            flex-direction:column; 
            overflow:hidden; 
            position: relative; 
        }
        
        .topbar {
            height: 70px;
            background: white;
            display: flex;
            align-items: center;
            padding: 0 40px;
            border-bottom: 1px solid var(--border);
            justify-content: flex-start;
            gap: 15px;
            flex-shrink: 0;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--primary);
            padding: 0;
            line-height: 0;
        }

        .menu-toggle svg {
            width: 24px;
            height: 24px;
        }

        .topbar-title {
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
        }

        .topbar-title svg {
            width: 18px;
            height: 18px;
        }

        .container { 
            flex:1; 
            overflow-y:auto; 
            padding:30px; 
        }

        /* --- FORM CARD --- */
        .card {
            background: white;
            padding: 30px;
            border-radius: 24px;
            border: 1px solid var(--border);
            margin-bottom: 30px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
        }

        h3 { 
            margin-bottom: 25px; 
            color: var(--primary); 
            display: flex; 
            align-items: center; 
            gap: 10px; 
        }

        h3 svg {
            width: 18px;
            height: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group { margin-bottom: 18px; }
        .form-group.full { grid-column: span 2; }

        label { 
            display:block; 
            font-size:12px; 
            font-weight:700; 
            margin-bottom:8px; 
            color: var(--text-muted); 
            text-transform: uppercase; 
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid var(--border);
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            background: #fcfcfc;
            transition: 0.2s;
        }

        input:focus, textarea:focus, select:focus { 
            outline: none; 
            border-color: var(--primary); 
            background: white; 
            box-shadow: 0 0 0 3px var(--primary-light); 
        }

        .btn-add {
            background: var(--primary);
            color: white;
            padding: 14px 25px;
            border-radius: 12px;
            border: none;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
            margin-top: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: inherit;
        }

        .btn-add:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(6, 78, 59, 0.2); 
        }

        .btn-add svg {
            width: 18px;
            height: 18px;
        }

        /* --- MATERI LIST --- */
        .materi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .materi-item {
            background: white;
            padding: 20px;
            border-radius: 18px;
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 15px;
            transition: 0.3s;
            justify-content: space-between; /* Untuk tombol aksi */
        }

        .materi-item:hover { 
            border-color: var(--primary); 
            transform: translateX(5px); 
        }

        .materi-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            flex-shrink: 0;
        }

        .materi-icon svg {
            width: 22px;
            height: 22px;
        }

        .materi-info { min-width: 0; flex: 1; }
        .materi-info strong { 
            display: block; 
            font-size: 15px; 
            color: var(--dark); 
            overflow: hidden; 
            text-overflow: ellipsis; 
            white-space: nowrap; 
        }
        .materi-info small { 
            color: var(--accent); 
            font-weight: 600; 
            font-size: 11px; 
            text-transform: uppercase; 
        }

        /* --- ACTION BUTTONS --- */
        .action-btns {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            padding: 8px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-edit { background: #fef3c7; color: #d97706; }
        .btn-delete { background: #fee2e2; color: #dc2626; }
        .btn-edit:hover { background: #fde68a; }
        .btn-delete:hover { background: #fecaca; }

        .success {
            background: #dcfce7;
            color: #15803d;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 5px solid #22c55e;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .success svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* --- MODAL STYLE --- */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(4px);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-content {
            width: 100%;
            max-width: 650px;
            max-height: 90vh;
            overflow-y: auto;
        }

        /* --- MOBILE RESPONSIVE --- */
        @media (max-width: 992px) {
            .sidebar {
                position: fixed;
                left: -260px;
                height: 100vh;
            }
            .sidebar.active { left: 0; }
            .menu-toggle { display: block; }
            .topbar { padding: 0 20px; }
            .overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1000;
            }
            .overlay.active { display: block; }
        }

        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full { grid-column: span 1; }
            .container { padding: 20px; }
            .card { padding: 20px; }
            .topbar strong, .topbar-title { font-size: 14px; }
        }
    </style>
</head>

<body>

<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="modal-overlay" id="editModal">
    <div class="modal-content">
        <div class="card" style="margin-bottom: 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="margin-bottom: 0;"><i data-lucide="edit-3"></i> Edit Modul</h3>
                <button onclick="closeEditModal()" style="background: none; border: none; cursor: pointer; color: var(--text-muted);"><i data-lucide="x"></i></button>
            </div>

            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label>Judul Modul</label>
                        <input type="text" name="judul" id="edit_judul" required>
                    </div>

                    <div class="form-group">
                        <label>ID Video YouTube</label>
                        <input type="text" name="video_url" id="edit_video_url">
                    </div>

                    <div class="form-group full">
                        <label>Deskripsi Materi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" rows="3"></textarea>
                    </div>

                    <div class="form-group full">
                        <label>Ganti Modul PDF (Biarkan kosong jika tidak diganti)</label>
                        <input type="file" name="pdf" accept=".pdf" style="padding: 8px;">
                    </div>
                </div>

                <button class="btn-add" type="submit" style="background: var(--accent);">
                    <i data-lucide="refresh-cw"></i>
                    Update Materi
                </button>
            </form>
        </div>
    </div>
</div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">ARABIC ADMIN</div>
    <nav class="sidebar-menu">
        <a href="{{ route('admin.dashboard') }}" class="menu-item">
            <i data-lucide="layout-dashboard" class="icon"></i>
            Dashboard
        </a>
        <a href="{{ route('admin.materi.index') }}" class="menu-item active">
            <i data-lucide="book-open" class="icon"></i>
            Kelola Materi
        </a>
        <a href="{{ route('admin.kuis.index') }}" class="menu-item">
            <i data-lucide="file-text" class="icon"></i>
            Kelola Kuis
        </a>
    </nav>
</aside>

<main class="main">
    <header class="topbar">
        <button class="menu-toggle" onclick="toggleSidebar()" type="button" aria-label="Toggle sidebar">
            <i data-lucide="menu"></i>
        </button>
        <div class="topbar-title">
            <i data-lucide="book-copy"></i>
            <strong>Manajemen Modul</strong>
        </div>
    </header>

    <div class="container">
        @if(session('success'))
            <div class="success">
                <i data-lucide="circle-check-big"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="card">
            <h3>
                <i data-lucide="folder-plus"></i>
                Tambah Modul Baru
            </h3>

            <form method="POST" action="{{ route('admin.materi.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label>Pilih Kelas / Paket</label>
                        <select name="course_id" required>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->nama_paket }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Judul Modul</label>
                        <input type="text" name="judul" placeholder="Contoh: Perkenalan Dasar" required>
                    </div>

                    <div class="form-group full">
                        <label>Deskripsi Singkat Materi</label>
                        <textarea name="deskripsi" rows="3" placeholder="Jelaskan apa yang akan dipelajari..."></textarea>
                    </div>

                    <div class="form-group">
                        <label>ID Video YouTube</label>
                        <input type="text" name="video_url" placeholder="Contoh: dQw4w9WgXcQ">
                        <small style="font-size: 10px; color: #94a3b8;">*Hanya masukkan ID video saja</small>
                    </div>

                    <div class="form-group">
                        <label>Modul PDF (Handout)</label>
                        <input type="file" name="pdf" accept=".pdf" style="padding: 8px;">
                    </div>
                </div>

                <button class="btn-add" type="submit">
                    <i data-lucide="save"></i>
                    Simpan & Publikasikan Materi
                </button>
            </form>
        </div>

        <h3 style="margin-bottom: 15px;">
            <i data-lucide="clipboard-list"></i>
            Modul Terbitan Terbaru
        </h3>

        <div class="materi-grid">
            @foreach($materi as $item)
            <div class="materi-item">
                <div style="display: flex; align-items: center; gap: 15px; min-width: 0;">
                    <div class="materi-icon">
                        <i data-lucide="book-marked"></i>
                    </div>
                    <div class="materi-info">
                        <small>{{ $item->course->nama_paket }}</small>
                        <strong>{{ $item->judul }}</strong>
                    </div>
                </div>
                
                <div class="action-btns">
                    <button type="button" class="btn-icon btn-edit" onclick="openEditModal({{ json_encode($item) }})" title="Edit">
                        <i data-lucide="edit-3" style="width: 16px; height: 16px;"></i>
                    </button>
                    <form action="{{ route('admin.materi.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus materi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-icon btn-delete" title="Hapus">
                            <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</main>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }

    // Fungsi Modal Edit
    function openEditModal(materi) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        
        // Set action URL (pastikan route name sesuai di web.php)
        form.action = `/admin/materi/${materi.id}`; 
        
        // Isi data ke input field
        document.getElementById('edit_judul').value = materi.judul;
        document.getElementById('edit_deskripsi').value = materi.deskripsi || '';
        document.getElementById('edit_video_url').value = materi.video_url || '';
        
        modal.style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    // Tutup modal jika klik di luar box
    window.onclick = function(event) {
        const modal = document.getElementById('editModal');
        if (event.target == modal) {
            closeEditModal();
        }
    }

    lucide.createIcons();
</script>

</body>
</html>