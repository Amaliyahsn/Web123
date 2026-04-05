<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kuis Admin - Arabic Amiyah</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root{
            --primary:#064e3b;
            --accent:#d97706;
            --bg:#f8fafc;
            --white:#ffffff;
            --border:#e2e8f0;
            --text:#0f172a;
            --muted:#64748b;
            --success:#16a34a;
            --danger:#dc2626;
            --soft:#f1f5f9;
        }

        *{
            box-sizing:border-box;
            margin:0;
            padding:0;
        }

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            background:var(--bg);
            color:var(--text);
            line-height:1.6;
        }

        .topbar{
            height:70px;
            background:var(--white);
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:0 24px;
            border-bottom:1px solid var(--border);
            position:sticky;
            top:0;
            z-index:100;
        }

        .topbar-title{
            font-size:18px;
            font-weight:700;
            color:var(--primary);
        }

        .btn-back{
            text-decoration:none;
            font-size:13px;
            font-weight:700;
            color:var(--muted);
            background:var(--soft);
            padding:10px 16px;
            border-radius:10px;
            transition:.2s;
            display:inline-flex;
            align-items:center;
        }

        .btn-back:hover{
            background:#e2e8f0;
        }

        .container{
            max-width:1100px;
            margin:30px auto;
            padding:0 20px 30px;
        }

        .card{
            background:var(--white);
            padding:24px;
            border-radius:20px;
            border:1px solid var(--border);
            margin-bottom:24px;
            box-shadow:0 4px 6px -1px rgba(0,0,0,0.04);
        }

        .quiz-title{
            font-size:24px;
            font-weight:700;
            color:var(--primary);
            margin-bottom:6px;
        }

        .quiz-subtitle{
            color:var(--muted);
            font-size:14px;
        }

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(3, 1fr);
            gap:20px;
        }

        .stat-box{
            background:#f8fafc;
            padding:24px;
            border-radius:16px;
            text-align:center;
            border:1px solid var(--border);
        }

        .stat-box p{
            font-size:12px;
            color:var(--muted);
            font-weight:700;
            text-transform:uppercase;
            letter-spacing:.04em;
        }

        .stat-box h2{
            font-size:30px;
            color:var(--primary);
            margin-top:6px;
            line-height:1.2;
        }

        .section-title{
            margin-bottom:20px;
            font-size:18px;
            font-weight:700;
            color:var(--text);
        }

        .table-responsive{
            width:100%;
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:800px;
        }

        th{
            text-align:left;
            padding:16px 18px;
            background:#f8fafc;
            font-size:11px;
            text-transform:uppercase;
            letter-spacing:.05em;
            color:var(--muted);
            border-bottom:2px solid var(--border);
        }

        td{
            padding:16px 18px;
            border-bottom:1px solid #f1f5f9;
            font-size:14px;
            vertical-align:middle;
        }

        .participant-name{
            font-weight:700;
            color:var(--primary);
        }

        .badge{
            padding:5px 12px;
            border-radius:20px;
            font-size:11px;
            font-weight:700;
            display:inline-block;
        }

        .badge-success{
            background:#dcfce7;
            color:#15803d;
        }

        .badge-fail{
            background:#fee2e2;
            color:#b91c1c;
        }

        .btn-detail{
            display:inline-block;
            padding:8px 14px;
            background:var(--primary);
            color:white;
            text-decoration:none;
            border-radius:8px;
            font-size:12px;
            font-weight:600;
            transition:.2s;
            white-space:nowrap;
        }

        .btn-detail:hover{
            opacity:.92;
            transform:translateY(-1px);
        }

        .empty{
            text-align:center;
            padding:44px 20px;
            color:#94a3b8;
            font-size:14px;
        }

        @media (max-width: 900px){
            .stats-grid{
                grid-template-columns:1fr;
            }
        }

        @media (max-width: 768px){
            .topbar{
                padding:0 16px;
                height:auto;
                min-height:70px;
                gap:12px;
                flex-wrap:wrap;
            }

            .container{
                margin:20px auto;
                padding:0 16px 24px;
            }

            .card{
                padding:18px;
                border-radius:16px;
            }

            .quiz-title{
                font-size:20px;
            }

            .section-title{
                font-size:16px;
            }

            table{
                min-width:680px;
            }
        }
    </style>
</head>
<body>

    <div class="topbar">
        <div class="topbar-title">Hasil Kuis Peserta</div>
        <a href="{{ route('admin.kuis.index') }}" class="btn-back">Kembali</a>
    </div>

    <div class="container">

        <div class="card">
            <div class="quiz-title">{{ $quiz->title }}</div>
            <p class="quiz-subtitle">
                Materi: <strong>{{ $quiz->module->judul ?? '-' }}</strong>
            </p>
        </div>

        <div class="card">
            <div class="stats-grid">
                <div class="stat-box">
                    <p>Total Peserta</p>
                    <h2>{{ $quiz->attempts->count() }}</h2>
                </div>

                <div class="stat-box">
                    <p>Rata-rata Skor</p>
                    <h2>
                        {{ $quiz->attempts->count() > 0
                            ? round($quiz->attempts->avg('score'), 1)
                            : 0 }}
                    </h2>
                </div>

                <div class="stat-box">
                    <p>Tingkat Kelulusan</p>
                    @php
                        $passCount = $quiz->attempts->filter(fn($a) => $a->score >= ($a->total_question * 0.7))->count();
                        $passRate = $quiz->attempts->count() > 0 ? round(($passCount / $quiz->attempts->count()) * 100) : 0;
                    @endphp
                    <h2 style="color: var(--success);">{{ $passRate }}%</h2>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 class="section-title">Daftar Pengerjaan</h3>

            @if($quiz->attempts->count() > 0)
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Peserta</th>
                                <th>Email</th>
                                <th>Nilai</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($quiz->attempts as $attempt)
                                <tr>
                                    <td>
                                        <span class="participant-name">{{ $attempt->user->name }}</span>
                                    </td>
                                    <td>{{ $attempt->user->email }}</td>
                                    <td>
                                        <strong>
                                        {{ $attempt->total_question > 0 
                                            ? round(($attempt->score / $attempt->total_question) * 100) 
                                            : 0 }}
                                        </strong> / 100
                                        <br>
                                        <small style="color: var(--muted);">
                                            {{ $attempt->score }} benar dari {{ $attempt->total_question }} soal
                                        </small>
                                    </td>
                                    <td>{{ $attempt->created_at->format('d M Y, H:i') }}</td>
                                    <td>
                                        @if($attempt->score >= ($attempt->total_question * 0.7))
                                            <span class="badge badge-success">LULUS</span>
                                        @else
                                            <span class="badge badge-fail">GAGAL</span>
                                        @endif
                                    </td>
                                    <td style="text-align:right;">
                                        <a href="{{ route('admin.kuis.detail', $attempt->id) }}" class="btn-detail">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">
                    Belum ada peserta yang mengerjakan kuis ini.
                </div>
            @endif
        </div>

    </div>

</body>
</html>