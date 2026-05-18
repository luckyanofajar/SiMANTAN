<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0fdf4; min-height: 100vh; }
        .navbar { background: linear-gradient(135deg, #166534, #15803d); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; position: fixed; width: 100%; top: 0; z-index: 1000; }
        .navbar-brand { display: flex; align-items: center; gap: 12px; font-weight: 700; font-size: 1.3rem; color: white; text-decoration: none; }
        .navbar-brand img { width: 40px; height: 40px; border-radius: 10px; }
        .navbar-nav { display: flex; gap: 10px; align-items: center; }
        .navbar-nav a { color: rgba(255,255,255,0.9); text-decoration: none; padding: 10px 18px; border-radius: 10px; transition: all 0.3s; font-weight: 500; }
        .navbar-nav a:hover, .navbar-nav a.active { color: white; background: rgba(255,255,255,0.15); }
        .btn-logout { background: rgba(255,255,255,0.15); border: none; color: white; padding: 10px 18px; border-radius: 10px; cursor: pointer; font-family: 'Poppins', sans-serif; font-weight: 500; }
        .main-content { margin-top: 80px; padding: 30px; }
        .container { max-width: 1400px; margin: 0 auto; }
        .welcome-card { background: linear-gradient(135deg, #16a34a, #15803d); color: white; padding: 35px; border-radius: 20px; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .welcome-text h1 { font-size: 2rem; margin-bottom: 8px; font-weight: 700; }
        .date-badge { background: rgba(255,255,255,0.15); padding: 10px 20px; border-radius: 12px; font-size: 0.95rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: 0; left: 0; width: 5px; height: 100%; }
        .stat-card.blue::before { background: #3b82f6; } .stat-card.green::before { background: #22c55e; } .stat-card.orange::before { background: #f97316; } .stat-card.purple::before { background: #8b5cf6; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 15px; }
        .stat-icon.blue { background: #dbeafe; color: #2563eb; } .stat-icon.green { background: #dcfce7; color: #16a34a; } .stat-icon.orange { background: #ffedd5; color: #ea580c; } .stat-icon.purple { background: #f3e8ff; color: #9333ea; }
        .stat-number { font-size: 2rem; font-weight: 700; color: #1f2937; margin-bottom: 5px; }
        .stat-label { color: #6b7280; font-size: 0.9rem; }
        .content-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-bottom: 25px; }
        .chart-card, .actions-card, .table-card { background: white; padding: 25px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; font-size: 0.8rem; font-weight: 600; color: #6b7280; text-transform: uppercase; background: #f9fafb; }
        td { padding: 15px; border-bottom: 1px solid #f3f4f6; }
        .td-code { font-weight: 700; color: #1f2937; }
        .user-avatar { width: 35px; height: 35px; background: linear-gradient(135deg, #16a34a, #22c55e); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.9rem; margin-right: 10px; }
        .status-badge { padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .status-pending { background: #fef3c7; color: #d97706; } .status-selesai { background: #dcfce7; color: #16a34a; } .status-berlangsung { background: #cffafe; color: #0891b2; }
        .action-btn { display: flex; align-items: center; gap: 15px; padding: 18px 20px; border-radius: 12px; text-decoration: none; margin-bottom: 12px; color: white; }
        .action-btn.primary { background: linear-gradient(135deg, #16a34a, #22c55e); }
        @media (max-width: 768px) { .stats-grid { grid-template-columns: 1fr; } .content-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <img src="{{ asset('images/logo1.png') }}" alt="Logo">
            <span>SiMANTAN</span>
        </a>
        <div class="navbar-nav">
            <a href="{{ route('dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('alat.index') }}">Alat</a>
            <a href="{{ route('penyewaan.index') }}">Penyewaan</a>
            <a href="{{ route('admin.users') }}">Data User</a>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit" class="btn-logout">
        <i class="fas fa-sign-out-alt"></i> Logout
    </button>
</form>
    </nav>

    <main class="main-content">
        <div class="container">
            <div class="welcome-card">
                <div class="welcome-text">
                    <h1>Dashboard Admin</h1>
                    <p>Selamat datang, {{ auth()->user()->name }}</p>
                </div>
                <div class="date-badge"><i class="far fa-calendar-alt"></i> {{ now()->format('d M Y') }}</div>
            </div>

            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
                    <div class="stat-number">{{ $stats['total_penyewaan'] ?? 0 }}</div>
                    <div class="stat-label">Total Penyewaan</div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                    <div class="stat-number">{{ $stats['penyewaan_pending'] ?? 0 }}</div>
                    <div class="stat-label">Menunggu</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div class="stat-number">{{ $stats['penyewaan_selesai'] ?? 0 }}</div>
                    <div class="stat-label">Selesai</div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-icon purple"><i class="fas fa-tractor"></i></div>
                    <div class="stat-number">{{ $stats['total_alat'] ?? 0 }}</div>
                    <div class="stat-label">Total Alat</div>
                </div>
            </div>

            <div class="content-grid">
                <div class="chart-card">
                    <h3 style="margin-bottom: 20px;"><i class="fas fa-chart-bar" style="color: #16a34a;"></i> Statistik Penyewaan</h3>
                    <canvas id="chart" height="100"></canvas>
                </div>
                <div style="background:white;padding:25px;border-radius:16px;margin-top:25px;">
    <h3>Penyewaan Menunggu Persetujuan</h3>

    @forelse($pending_list as $p)
        <div style="border-bottom:1px solid #eee;padding:12px 0;display:flex;justify-content:space-between;">
            <div>
                <strong>{{ $p->kode_penyewaan }}</strong><br>
                {{ optional($p->user)->name ?? 'User tidak ditemukan' }}
-
{{ optional($p->alat)->nama_alat ?? 'Alat tidak ditemukan' }}
            </div>

            <form action="{{ route('penyewaan.approve',$p->id) }}" method="POST">
                @csrf
                <button style="background:#16a34a;color:white;border:none;padding:8px 14px;border-radius:8px;">
                    Approve
                </button>
            </form>
        </div>
    @empty
        <p>Tidak ada permintaan pending</p>
    @endforelse
</div>

<div style="background:white;padding:25px;border-radius:16px;margin-top:25px;">
    <h3>Alat Sedang Dipakai</h3>

@forelse($alat_dipakai as $a)

    @php
        $sewa = \App\Models\Penyewaan::where('alat_id',$a->id)
            ->where('status','berlangsung')
            ->latest()
            ->first();
    @endphp

    <div style="border-bottom:1px solid #eee;padding:12px 0;display:flex;justify-content:space-between;align-items:center;">

        <div>
            🚜 {{ $a->nama_alat }} <br>
            <small>Penyewa: {{ $sewa->user->name ?? '-' }}</small>
        </div>

        @if($sewa)
        <form action="{{ route('penyewaan.selesai',$sewa->id) }}" method="POST">
            @csrf
            <button
                style="background:#16a34a;color:white;border:none;padding:8px 14px;border-radius:8px;">
                Selesai
            </button>
        </form>
        @endif

    </div>

@empty
    <p>Semua alat tersedia</p>
@endforelse

</div>
                <div class="actions-card">
                    <h3 style="margin-bottom: 20px;">Aksi Cepat</h3>
                    <a href="{{ route('alat.create') }}" class="action-btn primary"><i class="fas fa-plus"></i> Tambah Alat</a>
                    <a href="{{ route('penyewaan.index') }}" class="action-btn primary" style="background: #3b82f6;"><i class="fas fa-clipboard-check"></i> Konfirmasi</a>
                </div>
            </div>

            <div class="table-card">
                <div class="table-header">
                    <h3><i class="fas fa-history" style="color: #16a34a;"></i> Penyewaan Terbaru</h3>
                    <a href="{{ route('penyewaan.index') }}" style="color: #16a34a; text-decoration: none;">Lihat Semua</a>
                </div>
                <table>
                    <thead>
                        <tr><th>Kode</th><th>Petani</th><th>Alat</th><th>Tanggal</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse($penyewaan_terbaru ?? [] as $sewa)
                        <tr>
                            <td class="td-code">{{ $sewa->kode_penyewaan }}</td>
                            <td><span class="user-avatar">{{ substr($sewa->user->name ?? 'P', 0, 1) }}</span>{{ $sewa->user->name ?? '-' }}</td>
                            <td>{{ $sewa->alat->nama_alat ?? '-' }}</td>
                            <td>{{ $sewa->created_at->format('d M Y') }}</td>
                            <td>Rp {{ number_format($sewa->total_biaya, 0, ',', '.') }}</td>
                            <td><span class="status-badge status-{{ $sewa->status }}">{{ ucfirst($sewa->status) }}</span></td>
                        </tr>
                        @empty
                        <tr><td colspan="6" style="text-align: center; padding: 40px; color: #9ca3af;"><i class="fas fa-inbox" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>Belum ada data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'), {
    type: 'bar', 
    data: {
        labels: @json($grafik_bulan), 
        datasets: [{
            label: 'Jumlah Penyewaan',
            data: @json($grafik_data), 
            backgroundColor: '#16a34a', 
            borderRadius: 8
        }]
    }, 
    options: {
        responsive: true,
        plugins: { 
            legend: { display: false } 
        }, 
        scales: { 
            y: { 
                beginAtZero: true,
                ticks: { precision: 0 } // biar ga ada koma
            } 
        }
    }
});
</script>
</body>
</html>