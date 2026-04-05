<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hasil Kuis - Arabic Amiyah</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>

<style>
:root {
    --primary: #064e3b;
    --accent: #d97706;
    --success: #16a34a;
    --danger: #dc2626;
    --bg: #f8fafc;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: var(--bg);
    padding: 20px;
    color: #1e293b;
}

.container {
    max-width: 700px;
    margin: 20px auto;
}

/* SCORE HEADER */
.score-box {
    background: var(--primary);
    color: white;
    padding: 40px 20px;
    border-radius: 24px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(6, 78, 59, 0.15);
    margin-bottom: 30px;
}

.score-box h2 { font-size: 14px; opacity: 0.9; font-weight: 700; margin-bottom: 10px; text-transform: uppercase; letter-spacing: 1px; }
.score-box h1 { font-size: 48px; font-weight: 800; margin-bottom: 5px; }
.score-box p { 
    margin-top: 10px; 
    font-size: 14px; 
    opacity: 0.9; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    gap: 8px; 
}

/* REVIEW CARD */
.card {
    background: white;
    padding: 20px;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    margin-bottom: 15px;
    transition: 0.2s;
}

.question-text {
    font-weight: 700;
    font-size: 15px;
    line-height: 1.5;
    margin-bottom: 15px;
    display: block;
    color: var(--primary);
}

.answer-box {
    padding: 12px 15px;
    border-radius: 10px;
    font-size: 14px;
    margin-top: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.ans-selected { font-weight: 600; }
.ans-correct { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
.ans-wrong { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

.label-small {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 700;
    margin-top: 15px;
    display: block;
    color: #94a3b8;
}

.correct-text {
    color: var(--success);
    font-weight: 600;
    font-size: 14px;
    margin-top: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

/* ACTIONS */
.action-area {
    text-align: center;
    margin-top: 30px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.btn {
    padding: 16px 25px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 700;
    font-size: 15px;
    transition: 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-primary { background: var(--accent); color: white; }
.btn-primary:hover { background: #b45309; transform: translateY(-2px); }

.btn-outline { background: white; color: var(--primary); border: 1px solid var(--primary); }
.btn-outline:hover { background: #f1f5f9; }

/* RESPONSIVE */
@media (max-width: 480px) {
    body { padding: 15px; }
    .score-box { padding: 30px 15px; border-radius: 20px; }
    .score-box h1 { font-size: 36px; }
    .card { padding: 15px; }
}
</style>
</head>
<body>

<div class="container">

    <div class="score-box">
        <h2>HASIL EVALUASI</h2>
        <h1>{{ $score }} / {{ $total }}</h1>
        @php $percent = ($score/$total)*100; @endphp
        <p>
            @if($percent >= 70)
                <i data-lucide="party-popper" style="width: 20px; height: 20px;"></i>
                Masya Allah! Pertahankan prestasimu.
            @else
                <i data-lucide="sparkles" style="width: 20px; height: 20px;"></i>
                Jangan menyerah, ayo coba lagi!
            @endif
        </p>
    </div>

    <h3 style="margin-bottom: 15px; font-size: 14px; color: #64748b; font-weight: 700; text-transform: uppercase;">Review Jawaban:</h3>

    @foreach($results as $index => $item)
    <div class="card">
        <span class="question-text">{{ $index + 1 }}. {{ $item['question'] }}</span>

        <span class="label-small">Jawaban Anda:</span>
        @if($item['selected'])
            <div class="answer-box {{ $item['selected']->is_correct ? 'ans-correct' : 'ans-wrong' }}">
                <i data-lucide="{{ $item['selected']->is_correct ? 'check-circle-2' : 'x-circle' }}" style="width: 18px; height: 18px;"></i>
                <span class="ans-selected">{{ $item['selected']->option_text }}</span>
            </div>
        @else
            <div class="answer-box ans-wrong">
                <i data-lucide="alert-circle" style="width: 18px; height: 18px;"></i>
                <span>Tidak dijawab</span>
            </div>
        @endif

        @if(!$item['selected'] || !$item['selected']->is_correct)
            <span class="label-small">Jawaban Benar:</span>
            <span class="correct-text">
                <i data-lucide="check-square" style="width: 16px; height: 16px;"></i>
                {{ $item['correct']->option_text }}
            </span>
        @endif
    </div>
    @endforeach

    <div class="action-area">
        <a href="{{ route('kuis.riwayat') }}" class="btn btn-primary">
            <i data-lucide="history" style="width: 20px; height: 20px;"></i>
            Lihat Riwayat Kuis
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-outline">
            <i data-lucide="layout-dashboard" style="width: 20px; height: 20px;"></i>
            Ke Dashboard
        </a>
    </div>

</div>

<script>
    // Inisialisasi Ikon Lucide
    lucide.createIcons();
</script>

</body>
</html>