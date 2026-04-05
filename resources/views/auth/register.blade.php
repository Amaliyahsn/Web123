<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar & Aktivasi Kelas - Arabic Course</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #064e3b;
            --primary-hover: #043d2e;
            --accent: #d97706;
            --bg-page: #f1f5f9;
            --border: #e2e8f0;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-page);
            color: var(--text-main);
            line-height: 1.6;
            padding: 40px 20px;
        }

        .main-container {
            max-width: 600px;
            margin: 0 auto;
        }

        .card-auth {
            background: white;
            padding: 50px 45px;
            border-radius: 30px;
            border: 1px solid var(--border);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        .header-auth {
            text-align: center;
            margin-bottom: 35px;
        }

        .header-auth h2 {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        .header-auth p {
            font-size: 15px;
            color: var(--text-muted);
            margin-top: 8px;
        }

        .package-selector-box { 
            background: #f0fdf4; 
            padding: 25px; 
            border-radius: 20px; 
            border: 2px solid #dcfce7; 
            margin-bottom: 30px; 
        }

        .form-group-custom { margin-bottom: 22px; }
        
        label { 
            display: block; 
            font-size: 14px; 
            font-weight: 700; 
            margin-bottom: 10px; 
            color: #334155; 
        }

        .input-custom { 
            width: 100%; 
            height: 52px;
            padding: 0 16px; 
            border-radius: 12px; 
            border: 1.5px solid var(--border); 
            outline: none; 
            font-size: 15px; 
            transition: 0.3s ease;
            font-family: inherit;
        }

        .input-custom:focus { 
            border-color: var(--primary); 
            box-shadow: 0 0 0 4px rgba(6, 78, 59, 0.08); 
        }

        select.input-custom {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: white;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg width='20' height='20' fill='%2364748b' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.51a.75.75 0 01-1.08 0l-4.25-4.51a.75.75 0 01.02-1.06z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 18px;
            padding-right: 45px;
            cursor: pointer;
        }

        .payment-instruction { 
            display: none; 
            background: #fffbeb; 
            border: 2px dashed #f59e0b; 
            padding: 25px; 
            border-radius: 20px; 
            margin-top: 20px; 
            text-align: center; 
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        .account-number { 
            font-size: 24px; 
            font-weight: 800; 
            color: #b45309; 
            display: block; 
            margin: 10px 0;
            letter-spacing: 1.5px; 
        }

        .btn-copy {
            background: var(--primary);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-copy:hover { background: var(--primary-hover); }

        .btn-submit-custom { 
            width: 100%; 
            background: var(--primary); 
            color: white; 
            border: none; 
            height: 60px;
            border-radius: 15px; 
            font-weight: 800; 
            font-size: 17px; 
            cursor: pointer; 
            margin-top: 30px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 15px -3px rgba(6, 78, 59, 0.2);
        }

        .btn-submit-custom:hover { 
            background: var(--primary-hover); 
            transform: translateY(-2px); 
            box-shadow: 0 15px 20px -5px rgba(6, 78, 59, 0.3);
        }

        .price-display { font-size: 26px; font-weight: 800; color: var(--accent); }

        @media (max-width: 640px) {
            body { padding: 0; background: white; }
            .main-container { max-width: 100%; }
            .card-auth { border-radius: 0; border: none; box-shadow: none; padding: 40px 24px; }
            .header-auth h2 { font-size: 24px; }
        }

        .upload-box {
            border: 2px dashed var(--border);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: 0.3s ease;
            background: #fafafa;
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .upload-box:hover {
            border-color: var(--primary);
            background: #f0fdf4;
        }

        .upload-box small {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: var(--text-muted);
        }

        #preview-img {
            display: block;
            margin: 15px auto 0 auto;
            max-width: 220px;
            max-height: 250px;
            border-radius: 12px;
            object-fit: contain;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }

        /* Style for Error List */
        .error-container {
            background-color: #fef2f2;
            border: 1px solid #fee2e2;
            color: #b91c1c;
            padding: 15px;
            border-radius: 15px;
            margin-bottom: 20px;
            list-style: none;
        }
        
        .error-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="main-container">
    <div class="card-auth">
        <div class="header-auth">
            <h2>Aktivasi Kelas</h2>
            <p>Langkah terakhir untuk bergabung di komunitas belajar.</p>
        </div>

        @if ($errors->any())
            <ul class="error-container">
                @foreach ($errors->all() as $error)
                    <li class="error-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf
            <div class="package-selector-box">
                <div class="form-group-custom">
                    <label style="color: var(--primary);">Paket yang dipilih:</label>
                    <select name="course_id" id="course_select" class="input-custom" onchange="updatePrice()" required>
                        <option value="">-- Pilih kelas --</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->course_id }}"
                                data-price="{{ ($batch->harga_diskon ?? 0) > 0 ? $batch->harga_diskon : ($batch->harga_asli ?? 0) }}"
                                data-batch="{{ $batch->batch_name }}">
                                {{ $batch->nama_paket }} - {{ $batch->batch_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 15px; border-top: 1px solid #dcfce7; padding-top: 15px;">
                    <span style="font-weight: 700; font-size: 15px; color: #166534;">Total Bayar:</span>
                    <span class="price-display" id="display_price">Rp 0</span>
                </div>
            </div>

            <div class="form-group-custom">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="input-custom" placeholder="Nama Lengkap" required>
            </div>

            <div class="form-group-custom">
                <label>Alamat Email</label>
                <input type="email" name="email" class="input-custom" placeholder="email@aktif.com" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group-custom">
                    <label>Buat Password</label>
                    <input type="password" name="password" class="input-custom" placeholder="Min. 8 karakter" required>
                </div>
                <div class="form-group-custom">
                    <label>Ulangi Password</label>
                    <input type="password" name="password_confirmation" class="input-custom" placeholder="Konfirmasi" required>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid #f1f5f9; margin: 30px 0;">

            <div class="form-group-custom">
                <label>Metode Pembayaran</label>
                <select name="metode_pembayaran" id="metode" class="input-custom" onchange="tampilInstruksi()" required>
                    <option value="">-- Pilih Pembayaran --</option>
                    <option value="BSI">BSI - a/n ( Elza Amelia Firdaus )</option>
                    <option value="QRIS">QRIS</option>
                </select>
            </div>

            <div id="box-instruksi" class="payment-instruction">
                <p style="font-size: 14px; margin-bottom: 5px; color: #92400e; font-weight: 600;">Transfer Tepat ke:</p>
                
                <div id="rekening-box">
                    <span id="ins-norek" class="account-number"></span>
                    <button type="button" class="btn-copy" onclick="copyRekening()">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path></svg>
                        Salin Nomor
                    </button>
                </div>

                <div id="qris-box" style="display:none;">
                    <p style="font-size:13px;color:#92400e;margin-bottom:10px;">Scan QRIS berikut:</p>
                    <img src="{{ asset('images/qris.png') }}" style="max-width:220px;border-radius:12px;border:1px solid #ddd;">
                </div>

                <p style="font-size: 12px; color: #b45309; margin-top:15px; font-weight: 500;">
                    Setelah transfer, silakan klik tombol di bawah untuk aktivasi.
                </p>
            </div>

            <div class="form-group-custom">
                <label>Upload Bukti Transfer</label>

                <div class="upload-box" onclick="document.getElementById('bukti').click()">
                    <input type="file" id="bukti" name="bukti_transfer" accept="image/*" onchange="previewImage(event)" hidden required>

                    <div id="upload-text" style="display: flex; flex-direction: column; align-items: center; gap: 8px; color: var(--text-main); font-weight: 700;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary);"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                        Klik untuk upload bukti transfer
                        <small>Format: JPG / PNG (Max 2MB)</small>
                    </div>

                    <img id="preview-img" style="display:none;">
                </div>
            </div>

            <button type="submit" class="btn-submit-custom">Konfirmasi & Daftar Sekarang</button>
            
            <p style="text-align: center; margin-top: 25px; font-size: 14px; color: var(--text-muted);">
                Sudah punya akun? <a href="/login" style="color: var(--accent); font-weight: 800; text-decoration: none;">Login</a>
            </p>
        </form>
    </div>
</div>

<script>
    const infoBank = {
        'BSI': '7339962876',
    };

    function updatePrice() {
        const select = document.getElementById('course_select');
        const price = select.options[select.selectedIndex].dataset.price;

        if (!price) {
            document.getElementById('display_price').innerText = 'Rp 0';
            return;
        }

        document.getElementById('display_price').innerText =
            'Rp ' + Number(price).toLocaleString('id-ID');
    }

    function tampilInstruksi() {
        const metode = document.getElementById('metode').value;
        const box = document.getElementById('box-instruksi');
        const rekBox = document.getElementById('rekening-box');
        const qrisBox = document.getElementById('qris-box');

        if (!metode) { box.style.display = 'none'; return; }
        
        box.style.display = 'block';
        if (metode === 'QRIS') {
            rekBox.style.display = 'none';
            qrisBox.style.display = 'block';
        } else {
            rekBox.style.display = 'block';
            qrisBox.style.display = 'none';
            document.getElementById('ins-norek').innerText = infoBank[metode];
        }
    }

    function copyRekening() {
        const nomor = document.getElementById('ins-norek').innerText;
        navigator.clipboard.writeText(nomor);
        alert("Nomor berhasil disalin!");
    }

    function previewImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('preview-img');
        const uploadText = document.getElementById('upload-text');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                uploadText.style.display = 'none';
            }
            reader.readAsDataURL(file);
        }
    }
</script>

</body>
</html>