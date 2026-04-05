<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket - Admin Area</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #064e3b;
            --primary-light: #f0fdf4;
            --accent: #d97706;
            --bg: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --white: #ffffff;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-main);
            min-height: 100vh;
        }

        /* --- TOPBAR --- */
        .topbar {
            height: 75px;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 18px;
            font-weight: 800;
            color: var(--primary);
        }

        .topbar-title svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        .topbar-right {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .topbar-right span {
            color: var(--text-main);
            font-weight: 700;
        }

        /* --- MAIN CONTENT --- */
        .main {
            padding: 36px 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header-section {
            margin-bottom: 32px;
        }

        .btn-back {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 20px;
            transition: 0.2s;
        }

        .btn-back svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .btn-back:hover { color: var(--primary); }

        .header-section h1 {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 8px;
        }

        /* --- CARD & FORM --- */
        .card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--border);
            padding: 32px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02), 0 2px 4px -1px rgba(0,0,0,0.01);
        }

        .form-section-title {
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--accent);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section-title::after {
            content: "";
            height: 1px;
            flex: 1;
            background: var(--border);
        }

        .form-group { margin-bottom: 24px; }

        label {
            display: block;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            font-size: 14px;
            font-weight: 500;
            font-family: inherit;
            transition: all 0.2s;
            color: var(--text-main);
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(6, 78, 59, 0.08);
        }

        /* --- DYNAMIC FITUR --- */
        .fitur-item {
            display: flex;
            gap: 8px;
            margin-bottom: 12px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-remove {
            background: #fee2e2;
            color: #ef4444;
            border: none;
            padding: 0 15px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            transition: 0.2s;
        }

        .btn-remove:hover {
            background: #ef4444;
            color: white;
        }

        .btn-add {
            background: var(--primary-light);
            color: var(--primary);
            border: 1px dashed var(--primary);
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-add:hover {
            background: var(--primary);
            color: white;
        }

        /* --- PREVIEW BOX --- */
        .price-preview {
            background: #f1f5f9;
            padding: 24px;
            border-radius: 16px;
            margin: 32px 0;
            text-align: center;
        }

        .btn-submit {
            background: var(--primary);
            color: white;
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 10px 15px -3px rgba(6, 78, 59, 0.2);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            background: #043d2e;
        }

        .helper-text {
            font-size: 12px;
            color: var(--text-muted);
            margin-top: 6px;
        }

        @media (max-width: 768px) {
            .topbar {
                padding: 0 16px;
                height: auto;
                min-height: 70px;
                gap: 12px;
                flex-wrap: wrap;
            }

            .topbar-right {
                display: none;
            }

            .main {
                padding: 20px 16px;
            }

            .card {
                padding: 20px;
            }

            .header-section h1 {
                font-size: 22px;
            }
        }

        @media (max-width: 640px) {
            .price-grid {
                grid-template-columns: 1fr !important;
                gap: 0 !important;
            }
        }
    </style>
</head>
<body>

<header class="topbar">
    <div class="topbar-left">
        <div class="topbar-title">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 7H4"></path>
                <path d="M20 12H4"></path>
                <path d="M20 17H4"></path>
                <path d="M16 3H8l-1 4h10l-1-4z"></path>
            </svg>
            Edit Paket
        </div>
    </div>

    <div class="topbar-right">
        Admin: <span>{{ auth()->user()->name }}</span>
    </div>
</header>

<main class="main">
    <div class="container">
        <div class="header-section">
            <a href="{{ route('admin.courses.index') }}" class="btn-back">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"></polyline>
                </svg>
                Kembali ke List
            </a>

            <h1>Edit Informasi Paket</h1>
            <p class="helper-text">Perubahan akan langsung tampil di halaman depan (Home) dan Checkout.</p>
        </div>

        <div class="card">
            <form method="POST" action="{{ route('admin.courses.update', $course->id) }}" id="priceForm">
                @csrf
                @method('PUT')

                <div class="form-section-title">Informasi Dasar</div>

                <div class="form-group">
                    <label>Nama Paket</label>
                    <input type="text" name="nama_paket" value="{{ old('nama_paket', $course->nama_paket) }}" placeholder="Misal: Paket Pro Al-Fatih" required>
                </div>

                <div class="form-group">
                    <label>Sub Judul (Slogan)</label>
                    <input type="text" name="sub_judul" value="{{ old('sub_judul', $course->sub_judul) }}" placeholder="Misal: Belajar dari Nol sampai Mahir">
                </div>

                <div class="form-section-title">Pengaturan Harga</div>

                <div class="price-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Harga Asli (Rp)</label>
                        <input type="number" id="harga_asli" name="harga_asli" value="{{ old('harga_asli', $course->harga_asli) }}" required>
                        <p class="helper-text">Isi 0 jika gratis.</p>
                    </div>

                    <div class="form-group">
                        <label>Harga Diskon (Rp)</label>
                        <input type="number" id="harga_diskon" name="harga_diskon" value="{{ old('harga_diskon', $course->harga_diskon) }}">
                        <p class="helper-text">Kosongkan jika tidak ada diskon.</p>
                    </div>
                </div>

                <div class="form-section-title">Fitur & Batch</div>

                <div class="form-group">
                    <label>Fitur Kelas</label>
                    <div id="fitur-wrapper">
                        @php $fiturList = old('fitur', $course->fitur ?? []); @endphp
                        @foreach($fiturList as $fitur)
                            <div class="fitur-item">
                                <input type="text" name="fitur[]" value="{{ $fitur }}" placeholder="Tulis fitur di sini...">
                                <button type="button" class="btn-remove" onclick="this.parentElement.remove()">✕</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn-add" onclick="addFitur()">+ Tambah Baris Fitur Baru</button>
                </div>

                <div class="form-group">
                    <label>Pilih Batch Aktif</label>
                    <select name="batch_id">
                        <option value="">-- Nonaktifkan Pendaftaran --</option>
                        @foreach($course->links as $batch)
                            <option value="{{ $batch->id }}" {{ old('batch_id', $course->current_batch_id) == $batch->id ? 'selected' : '' }}>
                                {{ $batch->batch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="price-preview">
                    <p style="font-size: 12px; font-weight: 700; color: var(--text-muted); margin-bottom: 8px; text-transform: uppercase;">Tampilan Harga di User:</p>
                    <div>
                        <span id="prevFinal" style="font-size:28px; font-weight:800; color:var(--primary);"></span>
                        <span id="prevAsli" style="text-decoration:line-through; color:#ef4444; margin-left:12px; font-size: 16px; font-weight: 600;"></span>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Simpan Perubahan Paket</button>
            </form>
        </div>
    </div>
</main>

<script>
    const inputAsli = document.getElementById('harga_asli');
    const inputDiskon = document.getElementById('harga_diskon');
    const prevAsli = document.getElementById('prevAsli');
    const prevFinal = document.getElementById('prevFinal');

    function updatePreview() {
        const asli = parseInt(inputAsli.value) || 0;
        const diskon = parseInt(inputDiskon.value) || 0;

        if (diskon > 0 && diskon < asli) {
            prevFinal.innerText = 'Rp ' + diskon.toLocaleString('id-ID');
            prevAsli.innerText = 'Rp ' + asli.toLocaleString('id-ID');
        } else {
            prevFinal.innerText = asli === 0 ? 'GRATIS' : 'Rp ' + asli.toLocaleString('id-ID');
            prevAsli.innerText = '';
        }
    }

    function addFitur() {
        const wrapper = document.getElementById('fitur-wrapper');
        const div = document.createElement('div');
        div.className = 'fitur-item';
        div.innerHTML = `
            <input type="text" name="fitur[]" placeholder="Tulis fitur di sini...">
            <button type="button" class="btn-remove" onclick="this.parentElement.remove()">✕</button>
        `;
        wrapper.appendChild(div);
    }

    inputAsli.addEventListener('input', updatePreview);
    inputDiskon.addEventListener('input', updatePreview);
    updatePreview();
</script>

</body>
</html>