<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $quiz->title }}</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>

<style>
    :root {
        --primary: #064e3b;
        --accent: #d97706;
        --bg: #f8fafc;
        --border: #e2e8f0;
        --success-bg: #dcfce7;
        --success-border: #22c55e;
        --danger-bg: #fee2e2;
        --danger-border: #ef4444;
        --text-main: #1e293b;
        --text-muted: #64748b;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background: var(--bg);
        padding: 40px 20px;
        color: var(--text-main);
        line-height: 1.5;
    }

    .container {
        max-width: 800px;
        margin: auto;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 16px;
        border: 1px solid var(--border);
        margin-bottom: 20px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
    }

    .header-card {
        border-left: 5px solid var(--accent);
    }

    h2 {
        margin-bottom: 8px;
        color: var(--primary);
        font-size: 24px;
        font-weight: 700;
    }

    .quiz-info {
        font-size: 14px;
        color: var(--text-muted);
    }

    .question-text {
        display: block;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #334155;
    }

    .option {
        margin-top: 12px;
        padding: 14px 18px;
        border: 1px solid var(--border);
        border-radius: 12px;
        transition: all 0.2s ease;
        cursor: pointer;
        display: flex;
        align-items: center;
    }

    .option:hover:not(.disabled) {
        background: #f1f5f9;
        border-color: var(--primary);
        transform: translateX(4px);
    }

    .option label {
        display: flex;
        align-items: center;
        cursor: pointer;
        width: 100%;
        font-size: 15px;
        font-weight: 500;
    }

    .option input {
        margin-right: 15px;
        width: 20px;
        height: 20px;
        accent-color: var(--primary);
        flex-shrink: 0;
    }

    .option.correct {
        background-color: var(--success-bg) !important;
        border-color: var(--success-border) !important;
        color: #166534;
    }

    .option.wrong {
        background-color: var(--danger-bg) !important;
        border-color: var(--danger-border) !important;
        color: #991b1b;
    }

    .option.disabled { cursor: default; }

    .score-banner {
        margin-top: 20px;
        padding: 18px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
    }

    .score-badge {
        background: var(--primary);
        color: white;
        padding: 6px 16px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 18px;
    }

    .btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 16px;
        border: none;
        border-radius: 12px;
        font-family: inherit;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        text-align: center;
        text-decoration: none;
        margin-top: 10px;
    }

    .btn-primary {
        background: var(--primary);
        color: white;
    }

    .btn-primary:hover {
        background: #043a2c;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(6, 78, 59, 0.2);
    }

    .btn-secondary {
        background: #64748b;
        color: white;
    }

    .btn-secondary:hover {
        background: #475569;
        transform: translateY(-2px);
    }

    .back-link {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        margin-top: 25px;
        color: var(--text-muted);
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .back-link:hover { color: var(--primary); }

    .status-icon {
        margin-left: auto;
        display: flex;
        align-items: center;
    }
</style>
</head>

<body>

<div class="container">

@php
    $lastAttempt = $quiz->attempts()->where('user_id', auth()->id())->latest()->first();
    $total = $quiz->questions->count();
    $review = session('review');
@endphp

<div class="card header-card">
    <h2>{{ $quiz->title }}</h2>
    <p class="quiz-info">Materi: <strong>{{ $quiz->module->judul }}</strong> | {{ $total }} Soal</p>

    @if(session('score') !== null)
        <div class="score-banner" style="background: var(--primary); border: none;">
            <div style="color: white; font-weight: 600;">Hasil pengerjaan barusan:</div>
            <div class="score-badge" style="background: white; color: var(--primary);">
                {{ round((session('score') / session('total')) * 100) }}%
            </div>
        </div>
    @elseif($lastAttempt)
        <div class="score-banner">
            <div>
                <p style="font-size: 14px; color: #166534; font-weight: 600;">Nilai Terbaik Sebelumnya</p>
                <p style="font-size: 12px; color: #64748b;">{{ $lastAttempt->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div class="score-badge" style="background: #16a34a;">
                {{ round(($lastAttempt->score / $total) * 100) }}%
            </div>
        </div>
    @endif
</div>

<form method="POST" action="{{ route('kuis.submit', $quiz->id) }}">
    @csrf

    @foreach($quiz->questions as $index => $question)
    <div class="card">
        <span class="question-text">{{ $index + 1 }}. {{ $question->question }}</span>

        @foreach($question->options as $option)
            @php
                $optionClass = '';
                $iconName = '';
                if($review) {
                    $qReview = $review[$question->id] ?? null;
                    if($qReview) {
                        if($option->id == $qReview['correct_id']) {
                            $optionClass = 'correct';
                            $iconName = 'check-circle';
                        } 
                        elseif($option->id == $qReview['selected_id'] && !$qReview['is_correct']) {
                            $optionClass = 'wrong';
                            $iconName = 'x-circle';
                        }
                    }
                }
            @endphp

            <div class="option {{ $optionClass }} {{ $review ? 'disabled' : '' }}">
                <label>
                    <input type="radio"
                           name="answers[{{ $question->id }}]"
                           value="{{ $option->id }}"
                           {{ $review ? 'disabled' : '' }}
                           {{ ($review && $review[$question->id]['selected_id'] == $option->id) ? 'checked' : '' }}
                           required>
                    <span>{{ $option->option_text }}</span>
                    @if($iconName) 
                        <span class="status-icon">
                            <i data-lucide="{{ $iconName }}" style="width:20px; height:20px;"></i>
                        </span> 
                    @endif
                </label>
            </div>
        @endforeach
    </div>
    @endforeach

    <div style="margin-top: 30px;">
        @if($review)
            <a href="{{ route('kuis.show', $quiz->id) }}" class="btn btn-secondary">
                <i data-lucide="refresh-cw" style="width:20px; height:20px;"></i>
                Coba Lagi & Perbaiki Nilai
            </a>
        @else
            <button type="submit" class="btn btn-primary">
                @if($lastAttempt)
                    <i data-lucide="rocket" style="width:20px; height:20px;"></i>
                    Kirim & Perbarui Nilai
                @else
                    <i data-lucide="check-check" style="width:20px; height:20px;"></i>
                    Selesai & Kirim Jawaban
                @endif
            </button>
        @endif
    </div>

    <div style="text-align: center;">
        <a href="{{ route('kursus.show', $quiz->module->course_id) }}?materi={{ $quiz->module_id }}" class="back-link">
            <i data-lucide="arrow-left" style="width:16px; height:16px;"></i>
            Kembali ke Materi
        </a>
    </div>
</form>

</div>

<script>
    // Jalankan Lucide Icons
    lucide.createIcons();
</script>

</body>
</html>