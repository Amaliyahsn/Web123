<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
</head>
<body style="font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px;">
    <div style="background: #ffffff; padding: 30px; border-radius: 10px;">

        <h2 style="color: #064e3b;">
            Selamat {{ $transaction->user->name }} 🎉
        </h2>

        <p>
            Kamu berhasil terdaftar di kelas:
            <strong>{{ $transaction->course->nama_paket }}</strong>
        </p>

        {{-- ✅ AMBIL DARI activeBatch --}}
        @php
            $batch = $transaction->course->activeBatch ?? null;
        @endphp

        @if($batch && $batch->whatsapp_link)

            <p>
                <strong>Batch:</strong> {{ $batch->batch_name }}
            </p>

            <p>
                Silakan bergabung ke grup WhatsApp melalui link berikut:
            </p>

            <p>
                <a href="{{ $batch->whatsapp_link }}"
                   style="background: #25D366; color: white; padding: 12px 20px; text-decoration: none; border-radius: 6px; font-weight: bold;">
                   Masuk Grup WhatsApp
                </a>
            </p>

        @else
            <p style="color: #b45309;">
                Silakan cek secara berkala. Admin akan segera menambahkan kamu ke grup WhatsApp setelah proses verifikasi selesai.
            </p>
        @endif

        <br>

        <p>
            Masa aktif kelas Anda hingga:
            <strong>{{ $transaction->expired_at->format('d M Y') }}</strong>
        </p>

        <br>

        <p>Terima kasih 🙏</p>
        <p><strong>Arabic Amiyah</strong></p>
    </div>
</body>
</html>