<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Hasil Kuis</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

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
            --success-bg:#dcfce7;
            --danger-bg:#fee2e2;
            --warning-bg:#fffbeb;
            --warning:#b45309;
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

        .title{
            font-weight:800;
            font-size:20px;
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
            background:white;
            padding:24px;
            border-radius:20px;
            border:1px solid var(--border);
            margin-bottom:20px;
        }

        .user-head{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:20px;
            flex-wrap:wrap;
        }

        .user-name{
            font-size:22px;
            font-weight:800;
            color:var(--text);
            margin-bottom:4px;
        }

        .user-email{
            color:var(--muted);
            font-size:14px;
        }

        .meta-line{
            margin-top:10px;
            font-size:13px;
            color:var(--muted);
        }

        .badge{
            padding:6px 12px;
            border-radius:999px;
            font-size:12px;
            font-weight:800;
            display:inline-block;
        }

        .success{
            background:var(--success-bg);
            color:#15803d;
        }

        .danger{
            background:var(--danger-bg);
            color:#b91c1c;
        }

        .warning{
            background:var(--warning-bg);
            color:var(--warning);
        }

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(4, 1fr);
            gap:16px;
        }

        .stat-box{
            background:#f8fafc;
            border:1px solid var(--border);
            border-radius:16px;
            padding:18px;
        }

        .stat-box p{
            font-size:11px;
            font-weight:800;
            color:var(--muted);
            text-transform:uppercase;
            letter-spacing:.04em;
            margin-bottom:6px;
        }

        .stat-box h3{
            font-size:26px;
            color:var(--primary);
            line-height:1.2;
        }

        .section-title{
            font-size:18px;
            font-weight:800;
            margin-bottom:16px;
            color:var(--text);
        }

        .summary-list{
            display:grid;
            gap:10px;
        }

        .summary-item{
            background:#fff7ed;
            border:1px solid #fed7aa;
            color:#9a3412;
            padding:12px 14px;
            border-radius:12px;
            font-size:14px;
            font-weight:600;
        }

        .question{
            border:1px solid var(--border);
            padding:18px;
            border-radius:16px;
            margin-bottom:16px;
            background:white;
        }

        .question-top{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:15px;
            margin-bottom:12px;
            flex-wrap:wrap;
        }

        .question-number{
            font-size:14px;
            font-weight:800;
            color:var(--primary);
            margin-bottom:6px;
        }

        .question-text{
            font-size:16px;
            font-weight:700;
            color:var(--text);
        }

        .answer-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:14px;
            margin-top:14px;
        }

        .answer-box{
            border:1px solid var(--border);
            background:#f8fafc;
            border-radius:12px;
            padding:14px;
        }

        .label{
            font-size:11px;
            font-weight:800;
            color:var(--muted);
            text-transform:uppercase;
            margin-bottom:6px;
        }

        .answer-value{
            font-size:14px;
            font-weight:700;
            color:var(--text);
            word-break:break-word;
        }

        .question-note{
            margin-top:14px;
            padding:12px 14px;
            border-radius:12px;
            font-size:13px;
            font-weight:600;
        }

        .note-danger{
            background:#fef2f2;
            color:#b91c1c;
            border:1px solid #fecaca;
        }

        .note-success{
            background:#f0fdf4;
            color:#15803d;
            border:1px solid #bbf7d0;
        }

        .empty{
            color:var(--muted);
            font-size:14px;
        }

        @media (max-width: 900px){
            .stats-grid{
                grid-template-columns:repeat(2, 1fr);
            }

            .answer-grid{
                grid-template-columns:1fr;
            }
        }

        @media (max-width: 640px){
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

            .stats-grid{
                grid-template-columns:1fr;
            }

            .title{
                font-size:18px;
            }

            .user-name{
                font-size:20px;
            }
        }
    </style>
</head>

<body>
@php
    $totalSoal = $attempt->total_question ?? 0;
    $jumlahBenar = $attempt->score ?? 0;
    $jumlahSalah = max($totalSoal - $jumlahBenar, 0);
    $nilaiAkhir = $totalSoal > 0 ? round(($jumlahBenar / $totalSoal) * 100) : 0;
    $isLulus = $nilaiAkhir >= 70;
@endphp

<div class="topbar">
    <div class="title">Detail Hasil Kuis</div>
    <a href="{{ route('admin.kuis.result', $attempt->quiz_id) }}" class="btn-back">Kembali</a>
</div>

<div class="container">

    <div class="card">
        <div class="user-head">
            <div>
                <div class="user-name">{{ $attempt->user->name }}</div>
                <div class="user-email">{{ $attempt->user->email }}</div>
                <div class="meta-line">
                    Kuis: <strong>{{ $attempt->quiz->title ?? '-' }}</strong>
                </div>
                <div class="meta-line">
                    Dikerjakan: {{ $attempt->created_at->format('d M Y, H:i') }}
                </div>
            </div>

            <div>
                @if($isLulus)
                    <span class="badge success">LULUS</span>
                @else
                    <span class="badge danger">BELUM LULUS</span>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="stats-grid">
            <div class="stat-box">
                <p>Nilai Akhir</p>
                <h3>{{ $nilaiAkhir }}</h3>
            </div>

            <div class="stat-box">
                <p>Total Soal</p>
                <h3>{{ $totalSoal }}</h3>
            </div>

            <div class="stat-box">
                <p>Jawaban Benar</p>
                <h3>{{ $jumlahBenar }}</h3>
            </div>

            <div class="stat-box">
                <p>Jawaban Salah</p>
                <h3>{{ $jumlahSalah }}</h3>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">Ringkasan Evaluasi</h3>

        @if($jumlahSalah > 0)
            <div class="summary-list">
                <div class="summary-item">
                    Peserta masih perlu evaluasi pada <strong>{{ $jumlahSalah }} soal</strong>.
                </div>

                <div class="summary-item">
                    Fokus admin: lihat soal yang berstatus <strong>SALAH</strong> untuk mengetahui bagian mana yang belum dipahami peserta.
                </div>
            </div>
        @else
            <span class="badge success">Semua soal dijawab dengan benar.</span>
        @endif
    </div>

    <div class="card">
        <h3 class="section-title">Detail Jawaban per Soal</h3>

        @forelse($attempt->answers as $i => $answer)
            @php
                $jawabanPeserta = $answer->selected_option ?? '-';
                $jawabanBenar = $answer->question->correct_answer ?? '-';
                $isBenar = $jawabanPeserta == $jawabanBenar;
            @endphp

            <div class="question">
                <div class="question-top">
                    <div>
                        <div class="question-number">Soal {{ $i + 1 }}</div>
                        <div class="question-text">{{ $answer->question->question ?? '-' }}</div>
                    </div>

                    @if($isBenar)
                        <span class="badge success">BENAR</span>
                    @else
                        <span class="badge danger">SALAH</span>
                    @endif
                </div>

                <div class="answer-grid">
                    <div class="answer-box">
                        <div class="label">Jawaban Peserta</div>
                        <div class="answer-value">{{ $jawabanPeserta }}</div>
                    </div>

                    <div class="answer-box">
                        <div class="label">Jawaban Benar</div>
                        <div class="answer-value">{{ $jawabanBenar }}</div>
                    </div>
                </div>

                @if(!$isBenar)
                    <div class="question-note note-danger">
                        Peserta belum memahami soal ini dengan baik. Soal ini perlu diperhatikan admin untuk evaluasi pembelajaran.
                    </div>
                @else
                    <div class="question-note note-success">
                        Peserta dapat menjawab soal ini dengan benar.
                    </div>
                @endif
            </div>
        @empty
            <p class="empty">Belum ada detail jawaban untuk attempt ini.</p>
        @endforelse
    </div>

</div>

</body>
</html>