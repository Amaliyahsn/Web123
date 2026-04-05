<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $currentModule->judul ?? 'Materi' }} - {{ $course->nama_paket }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --primary: #064e3b;
            --accent: #d97706;
            --bg-light: #f3f4f6;
            --sidebar-w: 320px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            user-select: none;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex;
            height: 100vh;
            overflow: hidden;
            background: var(--bg-light);
            flex-direction: row;
        }

        @media print {
            body { display: none !important; }
        }

        .sidebar-materi {
            width: var(--sidebar-w);
            background: var(--primary);
            color: white;
            display: flex;
            flex-direction: column;
            height: 100vh;
            transition: transform 0.3s ease;
            z-index: 1000;
        }

        .materi-list {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            list-style: none;
        }

        .materi-item {
            padding: 15px;
            border-radius: 10px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
            font-size: 14px;
            margin-bottom: 8px;
            transition: 0.2s;
        }

        .materi-item.active {
            background: rgba(255,255,255,0.1);
            color: var(--accent);
            font-weight: 700;
        }

        .main-container {
            flex: 1;
            overflow-y: auto;
            background: white;
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .navbar {
            min-height: 70px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 25px;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .navbar-title span:first-child {
            font-size: 10px;
            color: #9ca3af;
            letter-spacing: 1px;
            display: block;
        }

        .navbar-title span:last-child {
            font-weight: 700;
            font-size: 16px;
            color: var(--primary);
        }

        .btn-menu-materi {
            display: none;
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .navbar-exit {
            color: #ef4444;
            font-weight: 600;
            text-decoration: none;
            font-size: 13px;
        }

        .video-wrapper {
            padding: 20px 5%;
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
        }

        .video-box {
            width: 100%;
            aspect-ratio: 16/9;
            background: #000;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .tabs {
            display: flex;
            gap: 15px;
            border-bottom: 2px solid #f3f4f6;
            margin-top: 25px;
            overflow-x: auto;
            white-space: nowrap;
        }

        .tab-item {
            padding: 12px 5px;
            cursor: pointer;
            color: #6b7280;
            font-weight: 600;
            border-bottom: 3px solid transparent;
            font-size: 14px;
        }

        .tab-item.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }

        .content-section {
            padding: 20px 0;
            display: none;
            min-height: 200px;
        }

        .content-section.active {
            display: block;
        }

        .pdf-container {
            position: relative;
            width: 100%;
            height: 600px;
            border-radius: 12px;
            overflow: hidden;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
        }

        .empty-state {
            text-align: center;
            padding: 30px;
            background: #f9fafb;
            border-radius: 15px;
            border: 2px dashed #e5e7eb;
            color: #9ca3af;
            font-size: 14px;
        }

        .btn-finish {
            background: #fde68a;
            color: #92400e;
            padding: 14px 0;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 800;
            display: block;
            text-align: center;
            margin: 20px 0;
        }

        .quiz-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 15px;
            margin-top: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-start-quiz {
            background: var(--primary);
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 12px;
            border: none;
            display: inline-block;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }

        @media (max-width: 850px) {
            .sidebar-materi {
                position: fixed;
                left: 0;
                transform: translateX(-100%);
            }

            .sidebar-materi.open {
                transform: translateX(0);
            }

            .btn-menu-materi {
                display: block;
            }

            .sidebar-overlay.active {
                display: block;
            }

            .navbar-title {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .video-wrapper {
                padding: 15px;
            }

            .pdf-container {
                height: 420px;
            }

            .tabs {
                gap: 10px;
            }

            .tab-item {
                font-size: 13px;
                padding: 10px 5px;
            }
        }

        .btn-pdf-control {
            display: flex; 
            align-items: center; 
            gap: 6px; 
            padding: 7px 15px; 
            cursor: pointer; 
            border-radius: 8px; 
            border: 1px solid #d1d5db; 
            background: white; 
            font-size: 13px; 
            font-weight: 600; 
            color: #374151; 
            transition: 0.2s;
        }

        .btn-pdf-control:hover {
            background: #f3f4f6;
        }
    </style>
</head>

<body oncontextmenu="return false;">

<div class="sidebar-overlay" id="overlay"></div>

<aside class="sidebar-materi" id="sidebar">
    <div style="padding:25px;font-weight:800;font-size:1.1rem;color:var(--accent); display:flex; justify-content:space-between; align-items:center;">
        ArabicAmiyah.
        <span style="font-size:20px; cursor:pointer; display:none;" id="closeSidebar" class="btn-menu-materi">✕</span>
    </div>

    <ul class="materi-list">
        <p style="font-size:10px; opacity:0.5; text-transform:uppercase; margin-bottom:15px; letter-spacing:1px;">
            Kurikulum Kelas
        </p>

        @foreach($course->modules as $modul)
            <a href="{{ route('kursus.show', $course->id) }}?materi={{ $modul->id }}"
               class="materi-item {{ ($currentModule && $currentModule->id == $modul->id) ? 'active' : '' }}">
                <span style="margin-right:12px;">
                    {{ ($currentModule && $currentModule->id == $modul->id) ? '▶' : '○' }}
                </span>
                {{ $modul->judul }}
            </a>
        @endforeach
    </ul>
</aside>

<div class="main-container">
    <header class="navbar">
        <button class="btn-menu-materi" id="openSidebar">☰ Kurikulum</button>

        <div class="navbar-title">
            <span>JUDUL MATERI:</span>
            <span>{{ $currentModule->judul ?? 'Materi Belum Tersedia' }}</span>
        </div>

        <a href="{{ route('kursus.index') }}" class="navbar-exit">Kembali</a>
    </header>

    <div class="video-wrapper">
        @if($currentModule)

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
                if (!empty($currentModule->quiz_id)) {
                    $quizUrl = route('kuis.show', $currentModule->quiz_id);
                } elseif (!empty($currentModule->kuis_id)) {
                    $quizUrl = route('kuis.show', $currentModule->kuis_id);
                } elseif (!empty($currentModule->quiz) && !empty($currentModule->quiz->id)) {
                    $quizUrl = route('kuis.show', $currentModule->quiz->id);
                } elseif (!empty($currentModule->kuis) && !empty($currentModule->kuis->id)) {
                    $quizUrl = route('kuis.show', $currentModule->kuis->id);
                }

                $nextModule = $course->modules->firstWhere('id', '>', $currentModule->id);
                $nextUrl = $nextModule
                    ? route('kursus.show', $course->id) . '?materi=' . $nextModule->id
                    : route('kursus.index');
            @endphp

            <div class="video-box">
                @if($videoId)
                    <iframe
                        width="100%"
                        height="100%"
                        src="https://www.youtube.com/embed/{{ $videoId }}?rel=0&modestbranding=1&controls=1"
                        frameborder="0"
                        allowfullscreen>
                    </iframe>
                @else
                    <div style="display:flex;height:100%;align-items:center;justify-content:center;color:white;font-size:14px;">
                        Video tidak tersedia.
                    </div>
                @endif
            </div>

            <div class="tabs">
                <div class="tab-item active" id="tab-deskripsi" onclick="openTab(event,'deskripsi')">Deskripsi</div>
                <div class="tab-item" id="tab-pdf" onclick="openTab(event,'pdf')">Modul (PDF)</div>
                <div class="tab-item" id="tab-kuis" onclick="openTab(event,'kuis')">Latihan Soal</div>
            </div>

            <div id="deskripsi" class="content-section active">
                <div style="line-height:1.7; color:#374151; font-size:14px;">
                    {!! $currentModule->deskripsi ?? 'Belum ada deskripsi.' !!}
                </div>
            </div>

            <div id="pdf" class="content-section">
                @if($pdfUrl)
                    <div style="position: sticky; top: 0; z-index: 20; background: #ffffff; padding: 12px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: center; gap: 10px; border-radius: 12px 12px 0 0; box-shadow: 0 2px 5px rgba(0,0,0,0.05);">
                        
                        <button onclick="zoomPdf(0.2)" class="btn-pdf-control">
                            <i data-lucide="zoom-in" style="width:18px;height:18px;"></i>
                            Perbesar
                        </button>

                        <button onclick="zoomPdf(-0.2)" class="btn-pdf-control">
                            <i data-lucide="zoom-out" style="width:18px;height:18px;"></i>
                            Perkecil
                        </button>

                        <button onclick="resetZoom()" class="btn-pdf-control">
                            <i data-lucide="refresh-cw" style="width:18px;height:18px;"></i>
                            Reset
                        </button>
                    </div>

                    <div id="pdf-scroll-container" style="height: 650px; overflow: auto; background: #525659; padding: 30px 15px; border-radius: 0 0 12px 12px; border: 1px solid #e5e7eb; border-top: none;">
                        <div id="pdf-zoom-container" style="display: inline-block; min-width: 100%; transition: transform 0.2s ease; transform-origin: top center;">
                            <div id="pdf-pages-wrapper" style="display: flex; flex-direction: column; align-items: center; gap: 25px;"></div>
                        </div>
                    </div>
                @else
                    <div class="empty-state">Modul PDF belum tersedia untuk materi ini.</div>
                @endif
            </div>

            <div id="kuis" class="content-section">
                @if($quizUrl)
                    <div class="quiz-card">
                        <div>
                            <div style="font-weight:700; color:var(--primary); margin-bottom:4px;">Latihan Soal Tersedia</div>
                            <div style="font-size:13px; color:#64748b;">Klik tombol di samping untuk mulai mengerjakan latihan soal.</div>
                        </div>
                        <a href="{{ $quizUrl }}" class="btn-start-quiz">Mulai Soal</a>
                    </div>
                @else
                    <div class="empty-state">
                        Latihan soal belum tersedia untuk materi ini.
                    </div>
                @endif
            </div>

            <a href="{{ $nextUrl }}" class="btn-finish">SELESAI & LANJUT →</a>

        @else
            <div style="padding:100px 20px; text-align:center;">
                <div class="empty-state">
                    <h2 style="margin-bottom:10px;">⚠️ Materi Belum Tersedia</h2>
                    <p>Maaf, modul yang kamu pilih belum memiliki konten atau tidak ditemukan.</p>
                    <a href="{{ route('kursus.index') }}" style="display:inline-block; margin-top:20px; color:var(--primary);">
                        Kembali ke Daftar Kelas
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    // Inisialisasi Lucide Icons
    lucide.createIcons();

    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const openBtn = document.getElementById('openSidebar');

    if (openBtn) {
        openBtn.onclick = () => {
            sidebar.classList.add('open');
            overlay.classList.add('active');
        };
    }

    if (overlay) {
        overlay.onclick = () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        };
    }

    function openTab(evt, tabName) {
        let content = document.getElementsByClassName("content-section");
        for (let i = 0; i < content.length; i++) {
            content[i].classList.remove("active");
        }

        let tabs = document.getElementsByClassName("tab-item");
        for (let i = 0; i < tabs.length; i++) {
            tabs[i].classList.remove("active");
        }

        document.getElementById(tabName).classList.add("active");
        evt.currentTarget.classList.add("active");

        if (window.innerWidth < 850) {
            document.querySelector('.tabs').scrollIntoView({ behavior: 'smooth' });
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');

        if (activeTab && ['deskripsi', 'pdf', 'kuis'].includes(activeTab)) {
            const trigger = document.getElementById('tab-' + activeTab);
            if (trigger) {
                trigger.click();
            }
        }
    });

    document.addEventListener('contextmenu', e => e.preventDefault());
    document.onkeydown = function (e) {
        if ((e.ctrlKey && ['s','p','u','c','i','j'].includes(e.key.toLowerCase())) || e.keyCode === 123) {
            return false;
        }
    };
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js"></script>

<script>
    const pdfUrl = "{{ $pdfUrl }}";
    const wrapper = document.getElementById('pdf-pages-wrapper');
    const zoomContainer = document.getElementById('pdf-zoom-container');
    let currentScale = 1.0;
    const RENDER_QUALITY = 2.0;

    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.worker.min.js';

    if (pdfUrl) {
        pdfjsLib.getDocument(pdfUrl).promise.then(pdf => {
            for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                renderPage(pdf, pageNum);
            }
        }).catch(err => console.error("Error loading PDF: ", err));
    }

    function renderPage(pdf, num) {
        const canvas = document.createElement('canvas');
        canvas.style.display = "block";
        canvas.style.boxShadow = "0 10px 30px rgba(0,0,0,0.5)";
        canvas.style.maxWidth = "100%";
        canvas.style.height = "auto";
        wrapper.appendChild(canvas);

        const ctx = canvas.getContext('2d', { alpha: false });

        pdf.getPage(num).then(page => {
            const viewport = page.getViewport({ scale: RENDER_QUALITY });
            canvas.width = viewport.width;
            canvas.height = viewport.height;

            const displayWidth = viewport.width / RENDER_QUALITY;
            canvas.style.width = displayWidth + "px";

            const renderContext = {
                canvasContext: ctx,
                viewport: viewport
            };
            page.render(renderContext);
        });
    }

    function zoomPdf(delta) {
        currentScale += delta;
        currentScale = Math.min(Math.max(0.6, currentScale), 2.5);
        applyZoom();
    }

    function resetZoom() {
        currentScale = 1.0;
        applyZoom();
    }

    function applyZoom() {
        zoomContainer.style.transform = `scale(${currentScale})`;
        if (currentScale > 1.0) {
            zoomContainer.style.width = (100 * currentScale) + "%";
        } else {
            zoomContainer.style.width = "100%";
        }
    }
</script>
</body>
</html>