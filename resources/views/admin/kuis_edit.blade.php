<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kuis - Arabic Amiyah</title>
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
        }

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
        }

        .question-card {
            border-left: 6px solid var(--accent);
        }

        .options-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            position: sticky;
            bottom: 20px;
            background: rgba(255,255,255,0.95);
            padding: 15px;
            border-radius: 20px;
            border: 1px solid var(--border);
        }

        button, .btn-back {
            padding: 14px 28px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary { background: var(--primary); color: white; flex: 2; }
        .btn-accent { background: var(--accent); color: white; flex: 1; }
        .btn-back { color: var(--text-muted); background: #f8fafc; }

        @media (max-width: 768px) {
            .btn-group { flex-direction: column; }
            .options-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<div class="topbar">
    <strong style="color: var(--primary);">Edit Kuis</strong>
    <a href="{{ route('admin.kuis.index') }}" class="btn-back">Kembali</a>
</div>

<div class="container">
    <form method="POST" action="{{ route('admin.kuis.update', $quiz->id) }}">
        @csrf
        @method('PUT')

        <div class="card">
            <h3>Header Kuis</h3>

            <div class="form-group">
                <label>Pilih Kelas</label>
                <select id="courseSelect" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ $quiz->module && $quiz->module->course_id == $course->id ? 'selected' : '' }}>
                            {{ $course->nama_paket }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Pilih Materi (Modul)</label>
                <select name="module_id" id="moduleSelect" required>
                    <option value="">-- Pilih Materi --</option>
                    @if($quiz->module && $quiz->module->course)
                        @foreach($quiz->module->course->modules as $module)
                            <option value="{{ $module->id }}" {{ $quiz->module_id == $module->id ? 'selected' : '' }}>
                                {{ $module->judul }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <div class="form-group">
                <label>Nama Kuis</label>
                <input type="text" name="title" value="{{ $quiz->title }}" required>
            </div>
        </div>

        <div id="questionContainer">
            @foreach($quiz->questions as $qIndex => $question)
                @php
                    $correctIndex = 0;
                    foreach ($question->options as $idx => $opt) {
                        if ($opt->is_correct) {
                            $correctIndex = $idx;
                        }
                    }
                @endphp

                <div class="card question-card">
                    <div class="form-group">
                        <label>Isi Pertanyaan</label>
                        <textarea name="questions[{{ $qIndex }}]" rows="3" required>{{ $question->question }}</textarea>
                    </div>

                    <div class="options-grid">
                        @for($i = 0; $i < 4; $i++)
                            <div class="form-group">
                                <label>Opsi {{ chr(65 + $i) }}</label>
                                <input type="text" name="options[{{ $qIndex }}][{{ $i }}]"
                                       value="{{ $question->options[$i]->option_text ?? '' }}" required>
                            </div>
                        @endfor
                    </div>

                    <div class="form-group" style="margin-top:10px; max-width:250px;">
                        <label>Jawaban Benar</label>
                        <select name="correct[{{ $qIndex }}]" style="border: 2px solid var(--accent); background: var(--accent-light)">
                            <option value="0" {{ $correctIndex == 0 ? 'selected' : '' }}>Pilihan A</option>
                            <option value="1" {{ $correctIndex == 1 ? 'selected' : '' }}>Pilihan B</option>
                            <option value="2" {{ $correctIndex == 2 ? 'selected' : '' }}>Pilihan C</option>
                            <option value="3" {{ $correctIndex == 3 ? 'selected' : '' }}>Pilihan D</option>
                        </select>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="btn-group">
            <button type="submit" class="btn-primary">Update Kuis</button>
        </div>
    </form>
</div>

<script>
    let courses = @json($courses);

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
</script>

</body>
</html>