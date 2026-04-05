<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selesaikan Pembayaran - {{ $course->nama_paket }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <style>
        :root { --primary: #064e3b; --accent: #d97706; --light: #f8fafc; --border: #e2e8f0; }
        
        * { box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--light); 
            padding: 20px 15px; 
            color: #1e293b; 
            margin: 0;
        }

        .checkout-container { max-width: 550px; margin: 10px auto; width: 100%; }

        .card { 
            background: white; 
            padding: 30px; 
            border-radius: 24px; 
            border: 1px solid var(--border); 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
        }
        
        .selected-package { 
            background: #f0fdf4; 
            padding: 15px; 
            border-radius: 16px; 
            border: 1px solid #dcfce7; 
            margin-bottom: 25px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            gap: 10px;
        }
        
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; color: #475569; }
        
        input, select { 
            width: 100%; 
            padding: 12px 15px; 
            border-radius: 12px; 
            border: 1px solid var(--border); 
            outline: none; 
            font-size: 14px; 
            background: #fff; 
            transition: 0.3s; 
        }

        input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(6, 78, 59, 0.05); }

        .payment-instruction { 
            display: none; background: #fffbeb; border: 2px dashed #f59e0b; 
            padding: 20px; border-radius: 16px; margin-top: 15px; text-align: center; 
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(-5px); } to { opacity: 1; transform: translateY(0); } }
        
        .account-number { font-size: 22px; font-weight: 800; color: #b45309; margin: 5px 0; display: block; letter-spacing: 1px; }

        .preview-box { display: none; margin-top: 15px; border: 1px solid #ddd; padding: 8px; border-radius: 12px; text-align: center; }
        #preview-img { max-width: 100%; max-height: 250px; border-radius: 8px; }

        .btn-submit { 
            width: 100%; background: var(--primary); color: white; border: none; padding: 18px; 
            border-radius: 12px; font-weight: 800; font-size: 16px; cursor: pointer; margin-top: 20px;
            transition: 0.3s; box-shadow: 0 4px 6px rgba(6, 78, 59, 0.2);
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .btn-submit:hover { background: #043d2e; transform: translateY(-2px); }

        .btn-back {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 15px; padding: 15px; 
            border-radius: 12px; border: 2px solid var(--border); color: #64748b; 
            text-decoration: none; font-weight: 700; font-size: 14px; transition: 0.3s;
        }
        .btn-back:hover { background: #f1f5f9; color: #1e293b; }

        .error-list { background: #fef2f2; border-left: 4px solid #ef4444; padding: 12px; margin-bottom: 20px; border-radius: 8px; }
        .error-list ul { margin: 0; padding-left: 20px; color: #991b1b; font-size: 13px; }

        .copy-btn {
            display: inline-flex; align-items: center; gap: 6px;
            margin-top: 8px; padding: 8px 16px; border: none; 
            background: var(--primary); color: white; border-radius: 8px; 
            cursor: pointer; font-size: 12px; font-weight: 600;
        }

        @media (max-width: 480px) {
            .card { padding: 20px; }
            .selected-package { flex-direction: column; align-items: flex-start; gap: 5px; }
            .account-number { font-size: 18px; }
        }
    </style>
</head>
<body>

<div class="checkout-container">
    <div class="card">
        <h2 style="text-align: center; margin-bottom: 5px; color: var(--primary);">Konfirmasi Pendaftaran</h2>
        <p style="text-align: center; font-size: 13px; color: #64748b; margin-bottom: 25px;">Lengkapi data untuk mendapatkan akses akun</p>

        <div class="selected-package">
            <div>
                <small style="font-weight: 700; color: #166534; display: block; font-size: 11px;">PAKET PILIHAN:</small>
                <div style="font-weight: 800; color: var(--primary); font-size: 16px;">{{ $course->nama_paket }}</div>
            </div>
            <strong style="color: var(--accent); font-size: 18px;">
                @if($course->harga_asli <= 0) Gratis @else Rp {{ number_format($course->harga_asli, 0, ',', '.') }} @endif
            </strong>
        </div>

        @if ($errors->any())
            <div class="error-list">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.store', $course->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
            </div>
            
            <div class="form-group">
                <label>Email (Untuk Login)</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="contoh@email.com" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div class="form-group">
                    <label>Buat Password</label>
                    <input type="password" name="password" placeholder="Min. 8 karakter" required>
                </div>
                <div class="form-group">
                    <label>Ulangi Password</label>
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi" required>
                </div>
            </div>
            
            @if($course->harga_asli > 0)
                <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">

                <div class="form-group">
                    <label>Pilih Metode Pembayaran</label>
                    <select name="metode_pembayaran" id="metode" onchange="tampilInstruksi()" required>
                        <option value="">-- Pilih Pembayaran --</option>
                        <option value="BSI">BSI - a/n ( Elza Amelia Firdaus )</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>

                <div id="box-instruksi" class="payment-instruction">
                    <div id="rekening-box">
                        <p style="font-size: 13px; margin: 0; color: #92400e;">Silakan transfer ke:</p>
                        <span id="ins-norek" class="account-number"></span>
                        <button type="button" onclick="copyRekening()" class="copy-btn">
                            <i data-lucide="copy" style="width: 14px; height: 14px;"></i>
                            Salin Nomor
                        </button>
                    </div>

                    <div id="qris-box" style="display:none;">
                        <p style="font-size:13px;color:#92400e;margin-bottom:10px;">Scan QRIS berikut:</p>
                        <img src="{{ asset('images/qris.png') }}" style="max-width:220px;border-radius:12px;border:1px solid #ddd;">
                    </div>

                    <p style="font-size: 11px; color: #b45309; font-weight: 600; margin-top:15px; display: flex; align-items: center; justify-content: center; gap: 5px;">
                        <i data-lucide="alert-triangle" style="width: 14px; height: 14px;"></i>
                        Pastikan nominal sesuai hingga digit terakhir
                    </p>
                </div>

                <div class="form-group" style="margin-top: 20px;">
                    <label>Upload Bukti Transfer</label>
                    <input type="file" name="bukti_transfer" accept="image/*" onchange="previewImage()" required>
                    <div id="preview-box" class="preview-box">
                        <img id="preview-img" src="#">
                    </div>
                </div>
            @endif

            <button type="submit" class="btn-submit">
                <i data-lucide="user-plus" style="width: 20px; height: 20px;"></i>
                {{ $course->harga_asli <= 0 ? 'Daftar Sekarang' : 'Daftar & Konfirmasi Pembayaran' }}
            </button>
            
            <a href="{{ url('/') }}" class="btn-back">
                <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
                Kembali ke Beranda
            </a>
        </form>

        <div style="margin-top: 30px; padding: 20px; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
            <h4 style="color: var(--primary); font-size: 14px; margin-bottom: 10px; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="info" style="width: 18px; height: 18px;"></i>
                Informasi Penting:
            </h4>
            <ul style="font-size: 12px; color: #64748b; padding-left: 15px; line-height: 1.8; margin: 0;">
                <li>Proses aktivasi akun manual oleh tim admin (Cek berkala dalam 1x24 jam).</li>
                @if($course->harga_asli > 0)
                <li>Pastikan bukti transfer terlihat jelas (nominal & tanggal).</li>
                @endif
                <li><strong>Butuh bantuan?</strong> Hubungi WA: 
                    <a href="https://wa.me/6285746645059" style="color: var(--accent); font-weight: 700; text-decoration: none;">0857-4664-5059</a>.
                </li>
            </ul>
        </div>
    </div>
</div>

<script>
    // Initialize Lucide
    lucide.createIcons();

    const infoBank = {
        'BSI': '7339962876',
    };

    function tampilInstruksi() {
        const metode = document.getElementById('metode').value;
        const box = document.getElementById('box-instruksi');
        const rekeningBox = document.getElementById('rekening-box');
        const qrisBox = document.getElementById('qris-box');

        if (metode) {
            box.style.display = 'block';
            if (metode === 'QRIS') {
                rekeningBox.style.display = 'none';
                qrisBox.style.display = 'block';
            } else {
                rekeningBox.style.display = 'block';
                qrisBox.style.display = 'none';
                document.getElementById('ins-norek').innerText = infoBank[metode];
            }
        } else {
            box.style.display = 'none';
        }
    }

    function copyRekening() {
        const nomor = document.getElementById('ins-norek').innerText;
        navigator.clipboard.writeText(nomor);
        alert("Nomor rekening berhasil disalin!");
    }

    function previewImage() {
        const fileInput = document.querySelector('input[name="bukti_transfer"]');
        const previewBox = document.getElementById('preview-box');
        const previewImg = document.getElementById('preview-img');
        
        if (fileInput.files && fileInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                previewBox.style.display = 'block';
            }
            reader.readAsDataURL(fileInput.files[0]);
        }
    }
</script>

</body>
</html>