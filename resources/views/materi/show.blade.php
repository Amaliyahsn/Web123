<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $course->nama_paket }} - Arabic Amiyah</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body {
    font-family:'Plus Jakarta Sans',sans-serif;
    margin:0;
    display:flex;
    height:100vh;
    background:#f8fafc;
}

.sidebar {
    width:260px;
    background:#064e3b;
    color:white;
    overflow-y:auto;
}

.sidebar h3 {
    padding:20px;
    color:#d97706;
    margin:0;
}

.sidebar a {
    display:block;
    padding:12px 20px;
    color:white;
    text-decoration:none;
    font-size:13px;
}

.sidebar a.active {
    background:rgba(255,255,255,0.1);
    color:#fbbf24;
}

.main {
    flex:1;
    padding:40px 10%;
    overflow-y:auto;
    background:white;
}

.video-container {
    aspect-ratio:16/9;
    margin-bottom:30px;
    background:#000;
    border-radius:12px;
    overflow:hidden;
}

.video-frame {
    width:100%;
    height:100%;
    border:none;
}

.tabs {
    display:flex;
    gap:20px;
    margin:20px 0 0;
    border-bottom:1px solid #e5e7eb;
}

.tab-btn {
    background:none;
    border:none;
    padding:12px 0;
    font-weight:600;
    color:#6b7280;
    cursor:pointer;
    border-bottom:3px solid transparent;
}

.tab-btn.active {
    color:#064e3b;
    border-bottom-color:#064e3b;
}

.tab-content {
    display:none;
    margin-top:20px;
}

.tab-content.active {
    display:block;
}

.pdf-box {
    margin-top:10px;
    border:1px solid #e5e7eb;
    border-radius:12px;
    overflow:hidden;
    background:#fff;
}

.pdf-frame {
    width:100%;
    height:650px;
    border:none;
    background:white;
}

.empty-box {
    margin-top:10px;
    padding:30px;
    border:1px dashed #d1d5db;
    border-radius:12px;
    text-align:center;
    color:#9ca3af;
    background:#f9fafb;
}

.btn {
    background:#fde68a;
    padding:14px 60px;
    border-radius:10px;
    text-decoration:none;
    font-weight:700;
    color:#92400e;
    display:inline-block;
}

.btn-quiz {
    background:#064e3b;
    color:white;
    padding:12px 18px;
    border-radius:10px;
    text-decoration:none;
    font-weight:700;
    display:inline-block;
}
</style>
</head>

<body oncontextmenu="return false;">

@php
    $videoId = '';

    if (!empty($currentModule->video_url)) {
        preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $currentModule->video_url, $match);
        $videoId = $match[1] ?? '';
    }

    $pdfUrl = null;

    if (!empty($currentModule->pdf_url)) {
        if (Route::has('secure.pdf')) {
            $pdfUrl = route('secure.pdf', $currentModule->id);
        } else {
            $pdfUrl = asset('storage/' . $currentModule->pdf_url);
        }
    }

    $quizUrl = null;

    if (!empty($currentModule->quizzes) && count($currentModule->quizzes) > 0) {
        $quizUrl = route('kuis.show', $currentModule->quizzes[0]->id);
    }
@endphp

<div class="sidebar">

    <h3>{{ $course->nama_paket }}</h3>

    @foreach($materiList as $item)
        <a href="{{ route('kursus.materi', [$course->id, $item->id]) }}"
           class="{{ $materi->id == $item->id ? 'active' : '' }}">
           ● {{ $item->judul }}
        </a>
    @endforeach

    <a href="{{ route('dashboard') }}" style="margin-top:30px;">
        Kembali Dashboard
    </a>

</div>

<div class="main">

    <h1>{{ $materi->judul }}</h1>
    <p style="color:#6b7280;">{{ $course->nama_paket }}</p>

    <div class="video-container">
        @if($videoId)
            <iframe
                class="video-frame"
                src="https://www.youtube.com/embed/{{ $videoId }}?rel=0&modestbranding=1&controls=1"
                allowfullscreen>
            </iframe>
        @else
            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:white;">
                Video tidak tersedia
            </div>
        @endif
    </div>

    <div class="tabs">
        <button class="tab-btn active" onclick="openTab(event, 'deskripsi')">Deskripsi</button>
        <button class="tab-btn" onclick="openTab(event, 'pdf')">Modul (PDF)</button>
        <button class="tab-btn" onclick="openTab(event, 'kuis')">Latihan Soal</button>
    </div>

    <div id="deskripsi" class="tab-content active">
        <div style="line-height:1.8;color:#4b5563;">
            {!! nl2br(e($materi->deskripsi ?? 'Belum ada deskripsi')) !!}
        </div>
    </div>

    <div id="pdf" class="tab-content">
        @if($pdfUrl)
            <div class="pdf-box">
                <iframe
                    class="pdf-frame"
                    src="{{ $pdfUrl }}">
                </iframe>
            </div>
        @else
            <div class="empty-box">
                Modul PDF belum tersedia.
            </div>
        @endif
    </div>

    <div id="kuis" class="tab-content">
        @if($quizUrl)
            <a href="{{ $quizUrl }}" class="btn-quiz">Mulai Latihan Soal</a>
        @else
            <div class="empty-box">
                Latihan soal belum tersedia.
            </div>
        @endif
    </div>

    <div style="margin-top:50px;text-align:center;">
        <a href="#" class="btn">SELESAI & LANJUT</a>
    </div>

</div>

<script>
function openTab(evt, tabId) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));

    document.getElementById(tabId).classList.add('active');
    evt.currentTarget.classList.add('active');
}

document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
});

document.addEventListener('copy', function(e) {
    e.preventDefault();
});

document.addEventListener('keydown', function (e) {
    const key = e.key.toLowerCase();

    if (
        e.keyCode === 123 ||
        (e.ctrlKey && ['s','p','u','c','i','j'].includes(key)) ||
        (e.ctrlKey && e.shiftKey && ['i','j','c'].includes(key))
    ) {
        e.preventDefault();
        alert('Aksi ini diblokir.');
        return false;
    }
});
</script>

</body>
</html>