<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - Arabic Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #064e3b;
            --primary-soft: #ecfdf5;
            --accent: #d97706;
            --light: #f8fafc;
            --white: #ffffff;
            --dark: #0f172a;
            --border: #e2e8f0;
            --success: #10b981;
            --danger: #ef4444;
            --text-muted: #64748b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--light); color: var(--dark); line-height: 1.6; }

        .main { display: flex; flex-direction: column; min-height: 100vh; }

        header {
            min-height: 70px; background: white; display: flex; align-items: center;
            padding: 10px 20px; border-bottom: 1px solid var(--border); gap: 15px;
            position: sticky; top: 0; z-index: 100; flex-wrap: wrap;
        }

        .btn-back {
            text-decoration: none; color: var(--text-muted); font-size: 13px; font-weight: 700;
            display: flex; align-items: center; gap: 8px; padding: 8px 15px;
            border-radius: 10px; background: #f1f5f9; transition: 0.3s; white-space: nowrap;
        }

        .content { padding: 20px; max-width: 1400px; margin: 0 auto; width: 100%; }

        .filter-bar {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 16px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filter-form {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .filter-form label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .filter-form select {
            padding: 10px 14px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            background: white;
        }

        .filter-form button {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 14px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
        }

        .filter-note {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 600;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .stats-container { display: flex; flex-direction: column; gap: 20px; }

        .stat-card {
            background: white; padding: 20px; border-radius: 20px; border: 1px solid var(--border);
            position: relative; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            flex: 1;
        }

        .stat-card::after {
            content: ''; position: absolute; right: -15px; bottom: -15px;
            width: 80px; height: 80px; background: var(--primary-soft);
            border-radius: 50%; opacity: 0.5;
        }

        .stat-card span { font-size: 10px; font-weight: 800; color: var(--text-muted); letter-spacing: 1px; text-transform: uppercase; }
        .stat-card h2 { font-size: 24px; margin: 5px 0; color: var(--dark); position: relative; z-index: 1; }

        .stat-meta {
            display: flex; align-items: center; gap: 6px;
            font-size: 11px; font-weight: 700;
        }

        .stat-meta svg { width: 13px; height: 13px; flex-shrink: 0; }

        .chart-card {
            background: white; padding: 20px; border-radius: 20px; border: 1px solid var(--border);
            min-height: 350px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
            display: flex; flex-direction: column;
        }

        .chart-container { flex: 1; min-height: 250px; position: relative; }

        .data-card { background: white; padding: 20px; border-radius: 20px; border: 1px solid var(--border); }
        .table-header { margin-bottom: 20px; }
        .table-header h3 { font-size: 18px; color: var(--dark); }

        .table-responsive { width: 100%; overflow-x: auto; margin-top: 10px; }
        table { width: 100%; border-collapse: collapse; min-width: 850px; }
        th { text-align: left; padding: 15px; background: #f8fafc; font-size: 11px; color: var(--text-muted); text-transform: uppercase; border-bottom: 2px solid var(--border); }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; font-size: 13px; vertical-align: middle; }

        .user-info strong { display: block; color: var(--dark); font-size: 14px; }
        .user-info small { color: var(--text-muted); font-size: 11px; }

        .badge { padding: 5px 10px; border-radius: 6px; font-size: 10px; font-weight: 800; display: inline-block; }
        .badge-pending { background: #fffbeb; color: #b45309; border: 1px solid #fef3c7; }

        .proof-link {
            text-decoration: none; font-weight: 700; font-size: 12px;
            padding: 6px 10px; background: #eff6ff; color: #2563eb; border-radius: 8px;
            display: inline-block;
        }

        .btn-approve {
            background: var(--primary); color: white; border: none;
            padding: 8px 16px; border-radius: 10px; cursor: pointer;
            font-weight: 700; font-size: 12px; white-space: nowrap;
        }

        .alert { padding: 15px; border-radius: 12px; margin-bottom: 25px; font-size: 14px; }

        .empty-state {
            display: flex; align-items: center; justify-content: center;
            gap: 8px; color: var(--text-muted); font-weight: 600;
        }

        .empty-state svg { width: 18px; height: 18px; opacity: 0.5; }

        @media (max-width: 1024px) {
            .dashboard-grid { grid-template-columns: 1fr; }
            .stats-container { flex-direction: row; }
        }

        @media (max-width: 768px) {
            header { padding: 10px 15px; }
            .stats-container { flex-direction: column; }
            .stat-card h2 { font-size: 20px; }
            .content { padding: 15px; }
            .chart-card { min-height: 300px; }
        }

        @media (max-width: 480px) {
            header strong { font-size: 16px; }
            .table-header h3 { font-size: 16px; }
        }

        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.75);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            padding: 20px;
            cursor: pointer;
        }

        .modal-box {
            position: relative;
            max-width: 95vw;
            max-height: 90vh;
            cursor: default;
        }

        .modal-content {
            display: block;
            max-width: 100%;
            max-height: 82vh;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            background: white;
        }

        .modal-close {
            position: absolute;
            top: -12px;
            right: -12px;
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 50%;
            background: white;
            color: #0f172a;
            font-size: 22px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
        }

        .modal-caption {
            margin-top: 10px;
            text-align: center;
            color: white;
            font-size: 13px;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <main class="main">
        <div class="modal-overlay" id="proofModal" onclick="closeModal()">
            <div class="modal-box" onclick="event.stopPropagation()">
                <button type="button" class="modal-close" onclick="closeModal()">×</button>
                <img src="" id="modalImg" class="modal-content" alt="Bukti Transfer">
                <div class="modal-caption" id="modalCaption">Bukti Transfer</div>
            </div>
        </div>

        <header>
            <a href="{{ route('admin.dashboard') }}" class="btn-back">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
                Dashboard
            </a>
            <strong style="letter-spacing: -0.5px; display: flex; align-items: center; gap: 8px;">
                Manajemen Keuangan
            </strong>
        </header>

        <div class="content">

            @if(session('success'))
                <div class="alert" style="background: #dcfce7; color: #166534; border-left: 5px solid var(--success);">
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
            @endif

            <div class="filter-bar">
                <form method="GET" class="filter-form">
                    <label for="period">Recap Periode</label>
                    <select name="period" id="period">
                        <option value="week" {{ ($period ?? 'week') == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="month" {{ ($period ?? '') == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                        <option value="year" {{ ($period ?? '') == 'year' ? 'selected' : '' }}>Tahun Ini</option>
                    </select>
                    <button type="submit">Terapkan</button>
                </form>

                <div class="filter-note">
                    Statistik dan grafik mengikuti periode:
                    <strong>{{ $periodLabel ?? 'Minggu Ini' }}</strong>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="stats-container">

                    <div class="stat-card">
                        <span>OMSET PERIODE INI</span>
                        <h2 style="color: var(--primary);">Rp {{ number_format($omzetPeriode, 0, ',', '.') }}</h2>
                        <div class="stat-meta" style="color: var(--success);">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/>
                                <polyline points="17 6 23 6 23 12"/>
                            </svg>
                            Akumulasi {{ strtolower($periodLabel ?? 'minggu ini') }}
                        </div>
                    </div>

                    <div class="stat-card">
                        <span>PENDING KONFIRMASI</span>
                        <h2 style="color: var(--accent);">{{ $pendingTransactions->count() }}</h2>
                        <div class="stat-meta" style="color: var(--text-muted);">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"/>
                                <line x1="12" y1="8" x2="12" y2="12"/>
                                <line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            Silakan terima jika sudah sesuai
                        </div>
                    </div>

                </div>

                <div class="chart-card">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
                        <h3 style="font-size: 14px; color: var(--dark); font-weight: 700;">Trend Pendapatan</h3>
                        <small style="font-size: 11px; color: var(--text-muted);">{{ $periodLabel ?? 'Minggu Ini' }}</small>
                    </div>
                    <div class="chart-container">
                        <canvas id="omzetChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="data-card">
                <div class="table-header">
                    <h3>Antrean Konfirmasi</h3>
                    <p style="font-size: 12px; color: var(--text-muted);">Verifikasi bukti transfer member di bawah ini</p>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Member</th>
                                <th>Paket</th>
                                <th>Nominal</th>
                                <th>Bukti</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingTransactions as $trx)
                                @php
                                    $proofUrl = null;

                                    if (!empty($trx->bukti_transfer)) {
                                        if (\Illuminate\Support\Str::startsWith($trx->bukti_transfer, ['http://', 'https://'])) {
                                            $proofUrl = $trx->bukti_transfer;
                                        } elseif (\Illuminate\Support\Str::startsWith($trx->bukti_transfer, 'bukti_transfer/')) {
                                            $proofUrl = asset('storage/' . $trx->bukti_transfer);
                                        } else {
                                            $proofUrl = asset('bukti_transfer/' . $trx->bukti_transfer);
                                        }
                                    }
                                @endphp

                                <tr>
                                    <td style="white-space: nowrap;">
                                        <div style="font-weight:700">{{ $trx->created_at->format('d/m/y') }}</div>
                                        <div style="font-size:11px; color:var(--text-muted)">{{ $trx->created_at->format('H:i') }}</div>
                                    </td>
                                    <td>
                                        <div class="user-info">
                                            <strong>{{ Str::limit($trx->user->name ?? 'User', 20) }}</strong>
                                            <small>{{ $trx->user->email ?? '-' }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span style="font-size: 11px; font-weight: 600; background: #f1f5f9; padding: 3px 6px; border-radius: 4px;">
                                            {{ $trx->package_name ?? 'Kursus' }}
                                        </span>
                                    </td>
                                    <td style="font-weight: 800; color: var(--primary);">
                                        Rp{{ number_format($trx->harga, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @if($proofUrl)
                                            <button type="button"
                                                    class="proof-link"
                                                    onclick="openModal('{{ $proofUrl }}', '{{ e($trx->user->name ?? 'Member') }}')">
                                                Lihat
                                            </button>
                                        @else
                                            <span style="color: var(--danger); font-size: 11px;">No file</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-pending">{{ $trx->status }}</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.transaction.approve', $trx->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-approve" onclick="return confirm('Konfirmasi pembayaran ini?')">
                                                Terima
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="text-align: center; padding: 50px 0;">
                                        <div class="empty-state">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M18 8h1a4 4 0 0 1 0 8h-1"/>
                                                <path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/>
                                                <line x1="6" y1="1" x2="6" y2="4"/>
                                                <line x1="10" y1="1" x2="10" y2="4"/>
                                                <line x1="14" y1="1" x2="14" y2="4"/>
                                            </svg>
                                            Tidak ada antrean konfirmasi.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        const chartDataRaw = @json($chartData);
        const selectedPeriod = @json($period ?? 'week');

        const labels = chartDataRaw.map(item => {
            if (selectedPeriod === 'year') {
                const date = new Date(item.date + '-01');
                return date.toLocaleDateString('id-ID', { month: 'short' });
            } else {
                const date = new Date(item.date);
                return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
            }
        });

        const totals = chartDataRaw.map(item => parseFloat(item.total));

        const ctx = document.getElementById('omzetChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 250);
        gradient.addColorStop(0, 'rgba(6, 78, 59, 0.2)');
        gradient.addColorStop(1, 'rgba(6, 78, 59, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    data: totals,
                    borderColor: '#064e3b',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#064e3b'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: v => 'Rp' + v.toLocaleString('id-ID'),
                            font: { size: 10 }
                        }
                    },
                    x: { ticks: { font: { size: 10 } } }
                }
            }
        });

        function openModal(imageSrc, memberName = 'Member') {
            const modal = document.getElementById('proofModal');
            const modalImg = document.getElementById('modalImg');
            const modalCaption = document.getElementById('modalCaption');

            modalImg.src = imageSrc;
            modalCaption.textContent = 'Bukti Transfer - ' + memberName;
            modal.style.display = 'flex';
        }

        function closeModal() {
            const modal = document.getElementById('proofModal');
            const modalImg = document.getElementById('modalImg');

            modal.style.display = 'none';
            modalImg.src = '';
        }
    </script>
</body>
</html>