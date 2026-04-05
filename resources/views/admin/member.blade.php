<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Arabic Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #064e3b;
            --primary-light: #ecfdf5;
            --accent: #d97706;
            --dark: #0f172a;
            --light: #f8fafc;
            --white: #ffffff;
            --danger: #ef4444;
            --border: #e2e8f0;
            --text-muted: #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }

        header {
            background: white;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-left { display: flex; align-items: center; gap: 15px; }
        
        .btn-back {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 700;
            padding: 8px 15px;
            background: #f1f5f9;
            border-radius: 10px;
            transition: 0.2s;
        }
        .btn-back:hover { background: #e2e8f0; }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .search-box {
            padding: 12px 18px;
            border-radius: 12px;
            border: 1.5px solid var(--border);
            width: 100%;
            max-width: 300px;
            font-family: inherit;
            outline: none;
        }
        .search-box:focus { border-color: var(--primary); }

        .data-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .table-wrapper { width: 100%; overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; text-align: left; }

        th {
            padding: 14px;
            background: #f8fafc;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: 700;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border);
        }

        td {
            padding: 16px 14px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }
        .active-pill { background: #dcfce7; color: #15803d; }
        .expired-pill { background: #fee2e2; color: #b91c1c; }

        .btn {
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { opacity: 0.9; }
        .btn-warning { background: #fff7ed; color: var(--accent); border: 1px solid #fed7aa; }
        .btn-danger { background: #fef2f2; color: var(--danger); border: 1px solid #fecaca; }
        .btn-secondary { background: #f1f5f9; color: var(--text-muted); }

        .action-group { display: flex; gap: 8px; }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
            backdrop-filter: blur(4px);
        }
        .modal-box {
            background: white;
            padding: 25px;
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; }
        .form-group input, .form-group select {
            width: 100%; padding: 12px; border: 1.5px solid var(--border); border-radius: 10px; font-family: inherit;
        }

        @media (max-width: 768px) {
            .hide-mobile { display: none; }
            .page-header { flex-direction: column; align-items: stretch; }
            .search-box { max-width: 100%; }
            table, thead, tbody, th, td, tr { display: block; }
            thead tr { position: absolute; top: -9999px; left: -9999px; }
            tr { border: 1px solid var(--border); border-radius: 15px; margin-bottom: 15px; padding: 10px; }
            td { border: none; position: relative; padding-left: 50%; text-align: right; }
            td:before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%;
                text-align: left;
                font-weight: 700;
                color: var(--text-muted);
                font-size: 11px;
                text-transform: uppercase;
            }
            .action-group { justify-content: flex-end; }
            .btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

<header>
    <div class="nav-left">
        <a href="{{ route('admin.dashboard') }}" class="btn-back">← Kembali</a>
        <strong style="font-size: 16px;">Manajemen User</strong>
    </div>
    <div id="clock" style="font-size: 12px; color: var(--text-muted); font-weight: 600;" class="hide-mobile"></div>
</header>

<div class="container">
    <div class="page-header">
        <div>
            <h2 style="color:var(--primary)">Manajemen User</h2>
            <p style="font-size: 13px; color: var(--text-muted);">Total: {{ $members->count() }} member terdaftar</p>
        </div>
        <div style="display: flex; gap: 10px; flex-grow: 1; justify-content: flex-end; flex-wrap: wrap;">
            <input type="text" class="search-box" id="searchInput" placeholder="Cari nama atau email...">
            <button class="btn btn-primary" onclick="toggleModal('modalAdd', true)">+ Tambah User</button>
        </div>
    </div>

    @if(session('success'))
        <div style="background:#dcfce7; color:#15803d; padding:15px; border-radius:12px; margin-bottom:20px; border-left: 5px solid #10b981;">
            {{ session('success') }}
        </div>
    @endif

    <div class="data-card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Nama & Email</th>
                        <th>Status Akses</th>
                        <th>Kelas Diikuti</th>
                        <th>Device</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
               <tbody id="memberTable">
    @forelse($members as $member)
        @php
            // 1. Ambil Query Dasar untuk Transaksi Aktif
            $activeQuery = \App\Models\Transaksi::where('user_id', $member->id)
                ->where('status', 'success')
                ->where(function($q) {
                    $q->whereNull('expired_at')->orWhere('expired_at', '>', now());
                });

            // 2. Cek apakah punya akses aktif
            $hasActiveClass = $activeQuery->exists();

            // 3. Ambil daftar kursus (Eager Loading Course untuk performa)
            $userCourses = $activeQuery->with('course')->get();
        @endphp
        <tr>
            <td data-label="Nama & Email">
                <strong>{{ $member->name }}</strong><br>
                <small style="color:var(--text-muted)">{{ $member->email }}</small>
            </td>
            <td data-label="Status Akses">
                <span class="status-badge {{ $hasActiveClass ? 'active-pill' : 'expired-pill' }}">
                    {{ $hasActiveClass ? 'AKTIF' : 'TIDAK AKTIF' }}
                </span>
            </td>
            <td data-label="Kelas Diikuti">
                @if($userCourses->count() > 0)
                    <div style="display: flex; flex-direction: column; gap: 4px;">
                        @foreach($userCourses as $tr)
                            <span style="background: var(--primary-light); color: var(--primary); padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 600; width: fit-content; border: 1px solid #d1fae5;">
                                {{ $tr->course->title ?? ($tr->package_name ?? 'Kelas tidak teridentifikasi') }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <small style="color: var(--text-muted); font-style: italic;">Belum daftar kelas</small>
                @endif
            </td>
            <td data-label="Device">
                <div style="display: flex; align-items: center; gap: 4px;">
                    <span style="color: {{ $member->device_used >= $member->device_limit ? 'var(--danger)' : 'var(--primary)' }}; font-weight: 800; font-size: 15px;">
                        {{ $member->device_used }}
                    </span> 
                    <span style="color: var(--text-muted); font-weight: 600;">/ {{ $member->device_limit }}</span>
                </div>
                <small style="font-size: 10px; color: var(--text-muted); display: block;">Perangkat Tertaut</small>
            </td>
            <td data-label="Aksi">
                <div class="action-group">
                    <form action="{{ route('admin.member.resetDevice', $member->id) }}" method="POST" onsubmit="return confirm('Reset perangkat user ini?')">
                        @csrf
                        <button type="submit" class="btn btn-warning">Reset</button>
                    </form>

                    <button class="btn btn-primary" onclick="openEdit('{{ $member->id }}','{{ $member->name }}','{{ $member->email }}','{{ $member->device_limit }}')">
                        Edit
                    </button>

                    <form action="{{ route('admin.member.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" style="text-align: center; padding: 40px; color: var(--text-muted);">
                Tidak ada data member ditemukan.
            </td>
        </tr>
    @endforelse
</tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal-overlay" id="modalAdd">
    <div class="modal-box">
        <h3>Tambah User & Kelas</h3>
        <form method="POST" action="{{ route('admin.member.store') }}">
            @csrf
            <div class="form-group"><label>Nama</label><input type="text" name="name" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            
            <div class="form-group">
                <label>Daftarkan ke Kelas:</label>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; background: #f8fafc; padding: 12px; border-radius: 10px; border: 1px solid var(--border); max-height: 180px; overflow-y: auto;">
                    @foreach(\App\Models\Course::all() as $course)
                    <label style="display: flex; align-items: flex-start; gap: 10px; font-weight: 600; cursor: pointer; padding: 10px 12px; background: white; border: 1px solid var(--border); border-radius: 10px; line-height: 1.4;">
                        <input type="checkbox" name="courses[]" value="{{ $course->id }}" style="width: 16px; height: 16px; margin-top: 2px; flex-shrink: 0;">
                        <span>
                            {{ $course->nama_paket ?? $course->title ?? 'Paket tanpa nama' }}
                        </span>
                    </label>
                    @endforeach
                </div>
                <div class="form-group">
                    <label>Limit Device</label>
                    <select name="device_limit" required>
                        <option value="1">1 Device</option>
                        <option value="2">2 Device</option>
                        <option value="3">3 Device</option>
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-top:20px;">
                <button type="submit" class="btn btn-primary" style="flex:1">Simpan User</button>
                <button type="button" class="btn btn-secondary" onclick="toggleModal('modalAdd', false)">Batal</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalEdit">
    <div class="modal-box">
        <h3>Edit Data User</h3>
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')
            <div class="form-group"><label>Nama</label><input type="text" name="name" id="editName" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" id="editEmail" required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" placeholder="Kosongkan jika tidak diganti"></div>
            <div class="form-group">
                <label>Limit Device</label>
                <select name="device_limit" id="editLimit">
                    <option value="1">1 Device</option>
                    <option value="2">2 Device</option>
                    <option value="3">3 Device</option>
                </select>
            </div>
            <div style="display:flex; gap:10px; margin-top:20px;">
                <button type="submit" class="btn btn-primary" style="flex:1">Update Data</button>
                <button type="button" class="btn btn-secondary" onclick="toggleModal('modalEdit', false)">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    function toggleModal(id, show) {
        document.getElementById(id).style.display = show ? 'flex' : 'none';
    }

    function openEdit(id, name, email, limit) {
        toggleModal('modalEdit', true);
        document.getElementById('editName').value = name;
        document.getElementById('editEmail').value = email;
        document.getElementById('editLimit').value = limit;
        document.getElementById('editForm').action = "/admin/member/" + id;
    }

    document.getElementById('searchInput').addEventListener('keyup', function() {
        let val = this.value.toLowerCase();
        let rows = document.querySelectorAll('#memberTable tr');
        rows.forEach(row => {
            if(row.innerText.toLowerCase().includes(val)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });

    setInterval(() => {
        const now = new Date();
        const options = { 
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', 
            hour: '2-digit', minute: '2-digit' 
        };
        const clockEl = document.getElementById('clock');
        if(clockEl) clockEl.innerText = now.toLocaleDateString('id-ID', options);
    }, 1000);
</script>

</body>
</html>