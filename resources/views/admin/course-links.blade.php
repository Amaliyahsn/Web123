<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Link WhatsApp - Arabic Amiyah</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #064e3b;
            --primary-light: #ecfdf5;
            --accent: #d97706;
            --bg: #f1f5f9;
            --white: #ffffff;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            line-height: 1.6;
        }

        .topbar {
            height: 70px;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .topbar-title {
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 700;
        }

        .topbar-title svg,
        .btn-back svg,
        .course-title svg,
        .link-arrow {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            margin-bottom: 24px;
        }

        .header-info { margin-bottom: 25px; }
        .header-info h3 { 
            font-size: 20px; 
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .course-wrapper {
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 20px;
            margin-bottom: 35px;
            background: var(--white);
            position: relative;
        }

        .course-title {
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--primary-light);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: #fcfcfc;
            -webkit-overflow-scrolling: touch;
        }

        table { width: 100%; border-collapse: collapse; min-width: 550px; }
        th { 
            background: #f8fafc;
            padding: 15px;
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            color: var(--text-muted);
            letter-spacing: 0.5px;
            border-bottom: 2px solid var(--border);
        }
        td { padding: 15px; border-bottom: 1px solid var(--border); font-size: 14px; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            margin-top: 20px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 15px;
            border: 1px dashed var(--border);
        }

        @media (min-width: 768px) {
            .form-grid { grid-template-columns: 1fr 2fr auto; align-items: end; }
        }

        .input-group label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 6px;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid var(--border);
            font-family: inherit;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .btn-back {
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-back:hover { color: var(--primary); }

        .btn-add {
            background: var(--primary);
            color: white;
            padding: 12px 28px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-add:hover { opacity: 0.9; transform: translateY(-1px); }

        .btn-activate {
            background: var(--accent);
            color: white;
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            border: none;
            cursor: pointer;
        }

        .badge-active {
            color: var(--primary);
            background: var(--primary-light);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .link-display {
            color: #2563eb;
            text-decoration: none;
            font-family: monospace;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .used-badge {
            font-size: 11px;
            color: var(--primary);
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .used-badge svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        @media (max-width: 600px) {
            .topbar { padding: 0 15px; }
            .container { margin: 15px auto; }
            .btn-add { width: 100%; }
        }
        .status-badge{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            white-space:nowrap;
            min-width:110px;
            text-align:center;
            padding:6px 12px;
            border-radius:20px;
            font-size:11px;
            font-weight:700;
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
        </svg>
        <strong>Kelola Link WA</strong>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="btn-back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Kembali
    </a>
</div>

<div class="container">
    <div class="card">
        <div class="header-info">
            <h3>Manajemen Link WhatsApp Per Kelas</h3>
            <p style="color: var(--text-muted); font-size: 13px; margin-top: 5px;">
                Tentukan link batch yang aktif untuk tiap kursus. Peserta hanya akan melihat link yang berstatus <strong>Aktif</strong>.
            </p>
        </div>

        @foreach($courses as $course)
            <div class="course-wrapper">
                <div class="course-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                        <polyline points="3.29 7 12 12 20.71 7"/>
                        <line x1="12" y1="22" x2="12" y2="12"/>
                    </svg>
                    <span>{{ $course->nama_paket }}</span>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Batch Name</th>
                                <th>WhatsApp Link</th>
                                <th>Masa Batch</th>
                                <th style="width: 130px;">Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($course->links as $link)
                            @php
                                $now = now();

                                if (!$link->is_active) {
                                    $statusText = 'Nonaktif';
                                    $statusColor = '#64748b';
                                    $statusBg = '#f1f5f9';
                                } elseif ($link->open_at && $now->lt($link->open_at)) {
                                    $statusText = 'Belum Dibuka';
                                    $statusColor = '#92400e';
                                    $statusBg = '#fef3c7';
                                } elseif ($link->close_at && $now->gt($link->close_at)) {
                                    $statusText = 'Sudah Ditutup';
                                    $statusColor = '#b91c1c';
                                    $statusBg = '#fee2e2';
                                } else {
                                    $statusText = 'Aktif Berjalan';
                                    $statusColor = '#15803d';
                                    $statusBg = '#dcfce7';
                                }
                            @endphp
<tr>
    <td><strong>{{ $link->batch_name }}</strong></td>

    <td>
        <a href="{{ $link->whatsapp_link }}" target="_blank" class="link-display">
            {{ Str::limit($link->whatsapp_link, 40) }}
            <svg class="link-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M7 17L17 7"/>
                <path d="M7 7h10v10"/>
            </svg>
        </a>
    </td>

    <!-- 🔥 MASA BATCH -->
    <td>
        <div style="font-size: 12px;">
            <div><strong>Buka:</strong> {{ $link->open_at ? $link->open_at->format('d M Y H:i') : '-' }}</div>
            <div><strong>Tutup:</strong> {{ $link->close_at ? $link->close_at->format('d M Y H:i') : '-' }}</div>
        </div>
    </td>

    <!-- 🔥 STATUS -->
    <td>
<span class="status-badge" style="background: {{ $statusBg }}; color: {{ $statusColor }};">
    {{ $statusText }}
</span>
    </td>

    <!-- 🔥 ACTION -->
<td style="text-align: right;">
    <div style="display:flex; gap:8px; justify-content:flex-end; flex-wrap:wrap;">

        <!-- 🔥 EDIT / PERPANJANG -->
        <button type="button"
            onclick="openEditBatch(
                '{{ $link->id }}',
                '{{ $link->batch_name }}',
                '{{ $link->whatsapp_link }}',
                '{{ $link->open_at ? $link->open_at->format('Y-m-d\TH:i') : '' }}',
                '{{ $link->close_at ? $link->close_at->format('Y-m-d\TH:i') : '' }}',
                '{{ $statusText }}'
            )"
            class="btn-activate"
            style="background:#0ea5e9;">
            {{ $statusText === 'Sudah Ditutup' ? 'Perpanjang' : 'Edit' }}
        </button>

        <!-- 🔥 AKTIF / NONAKTIF -->
        @if(!$link->is_active)
            <form method="POST" action="{{ route('admin.course-links.activate', $link->id) }}">
                @csrf
                <button type="submit" class="btn-activate">Aktifkan</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.course-links.deactivate', $link->id) }}">
                @csrf
                <button type="submit" class="btn-activate" style="background:#ef4444;">
                    Nonaktifkan
                </button>
            </form>
        @endif

    </div>
</td>
</tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; padding: 25px; color: var(--text-muted); font-style: italic;">
                                        Belum ada link batch untuk kelas ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <form method="POST" action="{{ route('admin.course-links.store') }}" class="form-grid">
                    @csrf
                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                    
                    <div class="input-group">
                        <label>Nama Batch</label>
                        <input type="text" name="batch_name" placeholder="Contoh: Batch 5" required>
                    </div>

                    <div class="input-group">
                        <label>URL WhatsApp Group</label>
                        <input type="url" name="whatsapp_link" placeholder="https://chat.whatsapp.com/..." required>
                    </div>
                    <div class="input-group">
                            <label>Tanggal Buka</label>
                            <input type="datetime-local" name="open_at">
                        </div>

                        <div class="input-group">
                            <label>Tanggal Tutup</label>
                            <input type="datetime-local" name="close_at">
                        </div>

                    <button type="submit" class="btn-add">Tambah</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
<div id="editBatchModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:2000; align-items:center; justify-content:center;">
    <div style="background:white; padding:25px; border-radius:20px; width:100%; max-width:500px;">
        <h3 style="margin-bottom:15px;">Edit / Perpanjang Batch</h3>

        <form method="POST" id="editBatchForm">
            @csrf
            @method('PUT')

            <div style="margin-bottom:10px;">
                <label>Nama Batch</label>
                <input type="text" name="batch_name" id="edit_batch_name">
            </div>

            <div style="margin-bottom:10px;">
                <label>Link WhatsApp</label>
                <input type="url" name="whatsapp_link" id="edit_whatsapp_link">
            </div>

            <div style="margin-bottom:10px;">
                <label>Buka</label>
                <input type="datetime-local" name="open_at" id="edit_open_at">
            </div>

            <div style="margin-bottom:15px;">
                <label>Tutup</label>
                <input type="datetime-local" name="close_at" id="edit_close_at">
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="closeEditBatch()" class="btn-activate" style="background:#94a3b8;">Batal</button>
                <button type="submit" class="btn-activate">Simpan</button>
            </div>
        </form>
    </div>
</div>
<script>
function openEditBatch(id, name, link, openAt, closeAt, status) {
    document.getElementById('edit_batch_name').value = name;
    document.getElementById('edit_whatsapp_link').value = link;
    document.getElementById('edit_open_at').value = openAt;
    document.getElementById('edit_close_at').value = closeAt;

    document.getElementById('editBatchForm').action = '/admin/course-links/' + id;
    document.getElementById('editBatchModal').style.display = 'flex';
}

function closeEditBatch() {
    document.getElementById('editBatchModal').style.display = 'none';
}
</script>
</body>
</html>