<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Riwayat Kuis Saya - Arabic Amiyah</title>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>

<style>
:root{
    --primary:#064e3b;
    --accent:#d97706;
    --success:#16a34a;
    --danger:#dc2626;
    --bg:#f1f5f9;
    --white:#ffffff;
    --border:#e2e8f0;
    --text:#1e293b;
}

*{box-sizing:border-box;margin:0;padding:0}

body{
    font-family:'Plus Jakarta Sans',sans-serif;
    background:var(--bg);
    color:var(--text);
    line-height: 1.6;
}

/* HEADER */
.topbar{
    height:70px;
    background:white;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 5%;
    border-bottom:1px solid var(--border);
    position: sticky;
    top: 0;
    z-index: 10;
}

.topbar-title { 
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.1rem; 
    color: var(--primary); 
    font-weight: 700;
}

.btn-back{
    text-decoration:none;
    font-size:13px;
    font-weight:700;
    color:#64748b;
    background:#f8fafc;
    padding:10px 18px;
    border-radius:10px;
    border: 1px solid var(--border);
    transition: 0.2s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-back:hover {
    background: #f1f5f9;
    color: var(--primary);
}

.container{
    max-width:1100px;
    margin:30px auto;
    padding:0 20px;
}

/* CARD CONTAINER */
.card{
    background:var(--white);
    border-radius:20px;
    border: 1px solid var(--border);
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
    overflow: hidden;
}

.table-responsive { width: 100%; }

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    padding:18px 25px;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing: 0.05em;
    color:#64748b;
    background:#f8fafc;
    border-bottom: 2px solid var(--border);
}

td{
    padding:20px 25px;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
}

/* SCORE BOX */
.score-wrapper{ width: 100%; min-width: 150px; }

.progress-bar{
    height:6px;
    background:#f1f5f9;
    border-radius:20px;
    overflow:hidden;
    margin-top:8px;
}

.progress-fill{
    height:100%;
    border-radius:20px;
}

/* BADGES */
.badge{
    padding:5px 12px;
    border-radius:20px;
    font-size:11px;
    font-weight:700;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.badge-pass{ background:#dcfce7; color:#15803d; }
.badge-fail{ background:#fee2e2; color:#b91c1c; }

/* BUTTON */
.btn-retry{
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding:10px 16px;
    background:var(--primary);
    color:white;
    border-radius:10px;
    font-size:12px;
    font-weight: 600;
    text-decoration:none;
    transition: 0.2s;
    white-space: nowrap;
}

.btn-retry:hover {
    background: #043a2c;
    transform: translateY(-1px);
}

.empty{
    text-align:center;
    padding:80px 40px;
    color:#94a3b8;
}

.empty-icon {
    display: flex;
    justify-content: center;
    margin-bottom: 15px;
    color: #cbd5e1;
}

@media (max-width: 768px) {
    .container { margin: 20px auto; }
    
    thead { display: none; } 
    
    tr {
        display: block;
        padding: 15px;
        border-bottom: 8px solid #f1f5f9;
        background: white;
    }

    td {
        display: flex;
        justify-content: space-between; 
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f8fafc;
        text-align: right; 
    }

    td:before {
        content: attr(data-label);
        font-weight: 700;
        text-align: left;
        color: #94a3b8;
        font-size: 11px;
        text-transform: uppercase;
        flex-shrink: 0; 
        margin-right: 10px;
    }

    td:first-child {
        display: block;
        text-align: left;
        border-bottom: 2px solid #f1f5f9;
        margin-bottom: 10px;
        padding-bottom: 15px;
    }
    
    td:first-child:before {
        display: block;
        margin-bottom: 5px;
    }

    .score-wrapper { 
        width: 100%; 
        max-width: 200px; 
        margin-left: auto; 
    }

    td:last-child {
        display: block;
        padding-top: 15px;
        border-bottom: none;
    }

    .btn-retry {
        display: flex;
        width: 100%;
        justify-content: center;
        padding: 12px;
    }
}
</style>
</head>
<body>

<div class="topbar">
    <div class="topbar-title">
        <i data-lucide="bar-chart-3" style="width: 22px; height: 22px;"></i>
        Riwayat Kuis
    </div>
    <a href="{{ route('dashboard') }}" class="btn-back">
        <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
        Kembali
    </a>
</div>

<div class="container">
    <div class="card">
        @php
            $uniqueAttempts = $attempts->unique('quiz_id')->sortByDesc('created_at');
        @endphp

        @if($uniqueAttempts->count() > 0)
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Detail Kuis</th>
                        <th>Materi</th>
                        <th>Skor Terbaik</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($uniqueAttempts as $attempt)
                    @php
                        $percent = ($attempt->total_question > 0) 
                            ? round(($attempt->score / $attempt->total_question) * 100)
                            : 0;
                        $isPass = $percent >= 70;
                    @endphp

                    <tr>
                        <td data-label="Kuis">
                            <div style="font-weight: 700; color: var(--primary);">
                                {{ $attempt->quiz->title }}
                            </div>
                            <div style="display: flex; align-items: center; gap: 4px; font-size: 11px; color: #94a3b8; margin-top: 4px;">
                                <i data-lucide="calendar" style="width: 12px; height: 12px;"></i>
                                {{ $attempt->created_at->format('d M Y, H:i') }}
                            </div>
                        </td>

                        <td data-label="Materi" style="color: #64748b; font-weight: 500;">
                            {{ $attempt->quiz->module->judul }}
                        </td>

                        <td data-label="Skor">
                            <div class="score-wrapper">
                                <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                                    <strong style="font-size: 14px;">{{ $percent }}%</strong>
                                    <small style="color: #64748b;">{{ $attempt->score }}/{{ $attempt->total_question }}</small>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill"
                                         style="width:{{ $percent }}%; background:{{ $isPass ? 'var(--success)' : 'var(--danger)' }};">
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td data-label="Status">
                            <span class="badge {{ $isPass ? 'badge-pass' : 'badge-fail' }}">
                                <i data-lucide="{{ $isPass ? 'check-circle-2' : 'x-circle' }}" style="width: 12px; height: 12px;"></i>
                                {{ $isPass ? 'LULUS' : 'GAGAL' }}
                            </span>
                        </td>

                        <td style="text-align: right;">
                            <a href="{{ route('kursus.show', $attempt->quiz->module->course_id) }}?materi={{ $attempt->quiz->module_id }}&tab=kuis"
                               class="btn-retry">
                                <i data-lucide="rotate-ccw" style="width: 14px; height: 14px;"></i>
                                Ulangi Kuis
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="empty">
            <div class="empty-icon">
                <i data-lucide="clipboard-list" style="width: 64px; height: 64px;"></i>
            </div>
            <p>Belum ada kuis yang Anda kerjakan.</p>
        </div>
        @endif
    </div>
</div>

<script>
    // Initialize Lucide Icons
    lucide.createIcons();
</script>

</body>
</html>