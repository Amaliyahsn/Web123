<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kuis - Arabic Amiyah</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #064e3b;
            --primary-light: #ecfdf5;
            --accent: #d97706;
            --accent-light: #fffbeb;
            --bg: #f1f5f9;
            --white: #ffffff;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            line-height: 1.6;
            padding-bottom: 100px;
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
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: var(--primary);
            font-size: 15px;
        }

        .topbar-title svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .btn-back {
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-back svg { width: 14px; height: 14px; }

        .container {
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: var(--white);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid var(--border);
            margin-bottom: 24px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }

        .card h3 {
            margin-bottom: 20px;
            font-size: 18px;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card h3 svg { width: 18px; height: 18px; flex-shrink: 0; }

        .form-group { margin-bottom: 18px; }
        label {
            font-size: 12px;
            font-weight: 700;
            display: block;
            margin-bottom: 8px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid var(--border);
            background: #fcfcfc;
            font-family: inherit;
            font-size: 14px;
            transition: 0.2s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 4px var(--primary-light);
        }

        .question-card {
            border-left: 6px solid var(--accent);
            background: var(--white);
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            position: sticky;
            bottom: 20px;
            background: rgba(255, 255, 255, 0.95);
            padding: 15px;
            border-radius: 20px;
            backdrop-filter: blur(8px);
            border: 1px solid var(--border);
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        }

        button {
            padding: 14px 28px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        button svg { width: 16px; height: 16px; flex-shrink: 0; }

        .btn-primary { background: var(--primary); color: white; flex: 2; }
        .btn-accent  { background: var(--accent);  color: white; flex: 1; }
        .btn-danger  { background: var(--danger);  color: white; }

        button:hover { opacity: 0.95; transform: translateY(-2px); }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; min-width: 600px; }
        th { text-align: left; padding: 15px; font-size: 11px; text-transform: uppercase; color: var(--text-muted); border-bottom: 2px solid var(--border); }
        td { padding: 15px; border-bottom: 1px solid var(--border); font-size: 14px; }

.user-box{
    display:inline-flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    background:var(--primary-light);
    color:var(--primary);
    padding:8px 12px;
    border-radius:12px;
    min-width:56px;
    line-height:1.1;
}

.user-box strong{
    font-size:16px;
    font-weight:800;
}

.user-box span{
    font-size:10px;
    color:var(--primary);
    margin-top:3px;
}

        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        /* Alert */
        .alert-success {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            border-left: 5px solid #22c55e;
            font-size: 14px;
        }

        .alert-success svg { width: 16px; height: 16px; flex-shrink: 0; }

        /* Answer label with icon */
        .answer-label {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .answer-label svg { width: 13px; height: 13px; }

        @media (max-width: 768px) {
            .container { margin: 15px auto; }
            .card { padding: 18px; }
            .topbar { padding: 0 15px; }
            .btn-group {
                bottom: 10px;
                flex-direction: column-reverse;
                gap: 8px;
                padding: 10px;
            }
            .btn-primary, .btn-accent { width: 100%; flex: none; }
        }

        @media (max-width: 600px) {
            .options-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <div class="topbar-title">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
            <polyline points="14 2 14 8 20 8"/>
            <line x1="16" y1="13" x2="8" y2="13"/>
            <line x1="16" y1="17" x2="8" y2="17"/>
            <polyline points="10 9 9 9 8 9"/>
        </svg>
        Kelola Kuis
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn-back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Kembali
    </a>
</div>

<div class="container">

    @if(session('success'))
    <div class="alert-success">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    <form method="POST" action="{{ route('admin.kuis.store') }}">
        @csrf

        <div class="card">
            <h3>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3"/>
                    <path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/>
                    <path d="M16.24 7.76a6 6 0 0 1 0 8.49M7.76 7.76a6 6 0 0 0 0 8.49"/>
                </svg>
                Header Kuis
            </h3>

            <div class="form-group">
                <label>Pilih Kelas</label>
                <select id="courseSelect" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}">{{ $course->nama_paket }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Materi (Modul)</label>
                <select name="module_id" id="moduleSelect" required>
                    <option value="">-- Pilih Materi --</option>
                </select>
            </div>

            <div class="form-group">
                <label>Nama Kuis</label>
                <input type="text" name="title" placeholder="Contoh: Kuis Harian Bab 1" required>
            </div>
        </div>

        <div id="questionContainer"></div>

        <div class="btn-group">
            <button type="button" class="btn-accent" onclick="addQuestion()">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
                Tambah Soal
            </button>
            <button type="submit" class="btn-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                    <polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
                </svg>
                Simpan Kuis &amp; Publikasikan
            </button>
        </div>
    </form>

    <div class="card" style="margin-top: 50px;">
        <h3 style="color: var(--text-main);">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted);">
                <line x1="8" y1="6" x2="21" y2="6"/>
                <line x1="8" y1="12" x2="21" y2="12"/>
                <line x1="8" y1="18" x2="21" y2="18"/>
                <line x1="3" y1="6" x2="3.01" y2="6"/>
                <line x1="3" y1="12" x2="3.01" y2="12"/>
                <line x1="3" y1="18" x2="3.01" y2="18"/>
            </svg>
            Daftar Kuis Aktif
        </h3>
        <div class="table-responsive">
            <table>
<thead>
    <tr>
        <th style="width: 22%;">Judul Kuis</th>
        <th style="width: 43%;">Materi</th>
        <th style="width: 15%; text-align: center;">Peserta</th>
        <th style="width: 20%; text-align: right;">Aksi</th>
    </tr>
</thead>
                <tbody>
                    @foreach($quizzes as $quiz)
                    <tr>
                        <td><strong>{{ $quiz->title }}</strong></td>
                        <td style="font-size: 12px; color: var(--text-muted);">{{ $quiz->module->judul }}</td>
                        <td style="text-align: center;">
                            <div class="user-box">
                                <strong>{{ $quiz->attempts()->count() }}</strong>
                                <span>User</span>
                            </div>
                        </td>
                        <td style="text-align: right;">
                            <div style="display:flex; gap:8px; justify-content: flex-end;">
                                        <a href="{{ route('admin.kuis.edit', $quiz->id) }}"
                                        style="background:#0ea5e9; color:white; padding:6px 12px; border-radius:8px; text-decoration:none; font-size:11px; font-weight:700; display:inline-flex; align-items:center; gap:5px;">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.12 2.12 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z"/>
                                            </svg>
                                            Edit
                                        </a>

                                <a href="{{ route('admin.kuis.result',$quiz->id) }}"
                                   style="background:var(--accent); color:white; padding:6px 12px; border-radius:8px; text-decoration:none; font-size:11px; font-weight:700; display:inline-flex; align-items:center; gap:5px;">
                                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                                    </svg>
                                    Nilai
                                </a>
                                <form action="{{ route('admin.kuis.delete',$quiz->id) }}" method="POST" onsubmit="return confirm('Hapus kuis ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-danger" style="padding:6px 12px; border-radius:8px; font-size:11px;">
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                            <path d="M10 11v6"/><path d="M14 11v6"/>
                                            <path d="M9 6V4h6v2"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    let courses = @json($courses);
    let questionIndex = 0;

    document.getElementById('courseSelect').addEventListener('change', function(){
        let courseId = this.value;
        let moduleSelect = document.getElementById('moduleSelect');
        moduleSelect.innerHTML = '<option value="">-- Pilih Materi --</option>';

        let selectedCourse = courses.find(c => c.id == courseId);
        if(selectedCourse && selectedCourse.modules){
            selectedCourse.modules.forEach(module => {
                moduleSelect.innerHTML += `<option value="${module.id}">${module.judul}</option>`;
            });
        }
    });

    const iconQuestion = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>`;
    const iconTarget = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>`;

    function addQuestion(){
        let container = document.getElementById('questionContainer');
        let html = `
        <div class="card question-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                <h3 style="margin-bottom:0; color:var(--accent); display:flex; align-items:center; gap:8px;">
                    ${iconQuestion}
                    Soal #${questionIndex + 1}
                </h3>
                <span style="font-size:11px; font-weight:700; color:var(--accent); background:var(--accent-light); padding:4px 10px; border-radius:10px; letter-spacing:0.5px;">PILIHAN GANDA</span>
            </div>

            <div class="form-group">
                <label>Isi Pertanyaan</label>
                <textarea name="questions[${questionIndex}]" rows="3" placeholder="Apa yang dimaksud dengan..." required></textarea>
            </div>

            <div class="options-grid">
                <div class="form-group">
                    <label>Opsi A</label>
                    <input type="text" name="options[${questionIndex}][0]" placeholder="Jawaban A" required>
                </div>
                <div class="form-group">
                    <label>Opsi B</label>
                    <input type="text" name="options[${questionIndex}][1]" placeholder="Jawaban B" required>
                </div>
                <div class="form-group">
                    <label>Opsi C</label>
                    <input type="text" name="options[${questionIndex}][2]" placeholder="Jawaban C" required>
                </div>
                <div class="form-group">
                    <label>Opsi D</label>
                    <input type="text" name="options[${questionIndex}][3]" placeholder="Jawaban D" required>
                </div>
            </div>

            <div class="form-group" style="margin-top:10px; max-width: 250px;">
                <label>
                    <span class="answer-label">${iconTarget} Jawaban Benar</span>
                </label>
                <select name="correct[${questionIndex}]" style="border: 2px solid var(--accent); background: var(--accent-light)">
                    <option value="0">Pilihan A</option>
                    <option value="1">Pilihan B</option>
                    <option value="2">Pilihan C</option>
                    <option value="3">Pilihan D</option>
                </select>
            </div>
        </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        questionIndex++;

        if(questionIndex > 1) {
            window.scrollTo({ top: window.scrollY + 300, behavior: 'smooth' });
        }
    }

    window.onload = function() {
        if(questionIndex === 0) addQuestion();
    };
</script>

</body>
</html>