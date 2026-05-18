<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Petani - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0fdf4; }
        
        .navbar {
            background: linear-gradient(135deg, #166534, #15803d);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }
        .navbar-brand { display: flex; align-items: center; gap: 12px; font-weight: 700; font-size: 1.3rem; color: white; text-decoration: none; }
        .navbar-nav { display: flex; gap: 25px; align-items: center; }
        .navbar-nav a { color: white; text-decoration: none; padding: 8px 16px; border-radius: 8px; transition: 0.3s; }
        .navbar-nav a:hover { background: rgba(255,255,255,0.2); }
        .btn-logout { background: rgba(255,255,255,0.2); border: none; color: white; padding: 8px 16px; border-radius: 8px; cursor: pointer; }
        
        .main-content { margin-top: 80px; padding: 30px; }
        .container { max-width: 1200px; margin: 0 auto; }
        
        .welcome-card {
            background: linear-gradient(135deg, #16a34a, #15803d);
            color: white;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .welcome-text h1 { font-size: 1.8rem; margin-bottom: 5px; }
        .welcome-text p { opacity: 0.9; }
        .welcome-icon { font-size: 4rem; opacity: 0.3; }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .stat-icon { width: 55px; height: 55px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; }
        .bg-blue { background: #3b82f6; }
        .bg-green { background: #22c55e; }
        .bg-orange { background: #f97316; }
        .bg-purple { background: #8b5cf6; }
        .stat-number { font-size: 1.6rem; font-weight: 700; color: #1f2937; }
        .stat-label { color: #6b7280; font-size: 0.9rem; }
        
        .section-title { font-size: 1.3rem; color: #1f2937; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .menu-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            text-decoration: none;
            color: #374151;
            transition: 0.3s;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .menu-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .menu-card i { font-size: 2.5rem; color: #16a34a; margin-bottom: 15px; }
        .menu-card h3 { font-size: 1rem; }
        
        .table-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-sm { padding: 8px 16px; background: #16a34a; color: white; text-decoration: none; border-radius: 8px; font-size: 0.9rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px 12px; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { color: #6b7280; font-weight: 600; font-size: 0.9rem; }
        .badge { padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-berlangsung { background: #dbeafe; color: #1e40af; }
        .badge-selesai { background: #d1fae5; color: #065f46; }
        .badge-disetujui { background: #c7d2fe; color: #3730a3; }
        .empty-state { text-align: center; padding: 40px; color: #6b7280; }
        .empty-state i { font-size: 3rem; margin-bottom: 15px; color: #d1d5db; }
    
        .quick-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 22px;
    margin-top: 25px;
}

.quick-card {
    background: white;
    padding: 28px;
    border-radius: 18px;
    text-decoration: none;
    color: #1f2937;
    display: flex;
    align-items: center;
    gap: 18px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    transition: all .25s ease;
    border: 2px solid transparent;
}

.quick-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.12);
    border-color: #22c55e;
}

.quick-icon {
    width: 58px;
    height: 58px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    color: white;
}

.icon-green { background: linear-gradient(135deg,#16a34a,#22c55e); }
.icon-blue { background: linear-gradient(135deg,#2563eb,#3b82f6); }
.icon-purple { background: linear-gradient(135deg,#7c3aed,#a855f7); }

.quick-title {
    font-size: 1.05rem;
    font-weight: 600;
}

.quick-desc {
    font-size: 0.85rem;
    color: #6b7280;
}
    </style>

</head>
<body>
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <img src="{{ asset('images/logo1.png') }}" style="width: 40px; height: 40px; border-radius: 10px;">
            SIMANTAN
        </a>
        <div class="navbar-nav">
            <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
            <a href="{{ route('penyewaan.index') }}"><i class="fas fa-list"></i> Riwayat</a>
            <a href="{{ route('penyewaan.create') }}"><i class="fas fa-plus"></i> Sewa Alat</a>
            <span style="opacity: 0.9;"><i class="fas fa-user"></i> {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            
            <div class="welcome-card">
                <div class="welcome-text">
                    <h1>Halo, {{ auth()->user()->name }}! 👋</h1>
                    <p>Selamat datang di SiMANTAN - Gapoktan Fadhilah Desa Randusari</p>
                </div>
                <div class="welcome-icon"><i class="fas fa-tractor"></i></div>
            </div>
                <!-- 🔥 ALERT NOTIFIKASI BELUM DIBACA -->
            @if($notifikasi_belum_dibaca > 0)
            <div style="background: linear-gradient(135deg, #fef3c7, #fde68a); padding: 18px 24px; border-radius: 16px; margin-bottom: 25px; display: flex; align-items: center; gap: 15px; border: 1px solid #fbbf24; animation: pulse 2s infinite;">
                <div style="width: 42px; height: 42px; background: #f59e0b; border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.2rem;">
                    <i class="fas fa-bell"></i>
                </div>
                <div style="flex: 1;">
                    <div style="font-weight: 600; color: #92400e; font-size: 0.95rem;">
                        {{ $notifikasi_belum_dibaca }} notifikasi belum dibaca
                    </div>
                    <div style="color: #b45309; font-size: 0.85rem;">
                        Ada pengingat pengembalian alat untukmu
                    </div>
                </div>
                <a href="{{ route('notifikasi.all') }}" style="background: #f59e0b; color: white; padding: 8px 16px; border-radius: 8px; text-decoration: none; font-weight: 500; font-size: 0.85rem;">
                    Lihat
                </a>
            </div>
            <style>
                @keyframes pulse {
                    0%, 100% { box-shadow: 0 0 0 0 rgba(251, 191, 36, 0.4); }
                    50% { box-shadow: 0 0 0 10px rgba(251, 191, 36, 0); }
                }
            </style>
            @endif

            <!-- 🔥 PENGINGAT PENGEMBALIAN -->
            @if($pengingat_pengembalian->count() > 0)
            <div style="margin-bottom: 25px;">
                <h2 class="section-title" style="margin-bottom: 15px;">
                    <i class="fas fa-clock" style="color: #ef4444;"></i> 
                    Pengingat Pengembalian
                </h2>
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    @foreach($pengingat_pengembalian as $sewa)
                    <div style="background: white; padding: 18px 22px; border-radius: 14px; display: flex; align-items: center; gap: 16px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-left: 4px solid {{ $sewa->sudah_overdue ? '#ef4444' : '#f59e0b' }};">
                        <div style="width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; color: white; background: {{ $sewa->sudah_overdue ? 'linear-gradient(135deg, #ef4444, #f87171)' : 'linear-gradient(135deg, #f59e0b, #fbbf24)' }};">
                            <i class="fas {{ $sewa->sudah_overdue ? 'fa-exclamation-circle' : 'fa-clock' }}"></i>
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 600; color: #1f2937; font-size: 0.95rem; margin-bottom: 3px;">
                                {{ $sewa->alat->nama_alat ?? 'Alat' }}
                            </div>
                            <div style="color: #6b7280; font-size: 0.85rem;">
                                @if($sewa->sudah_overdue)
                                    <span style="color: #ef4444; font-weight: 600;">Terlambat {{ abs($sewa->sisa_hari) }} hari</span> • 
                                    Batas: {{ $sewa->tanggal_kembali_rencana->format('d M Y') }}
                                @elseif($sewa->sisa_hari == 0)
                                    <span style="color: #f59e0b; font-weight: 600;">Hari ini</span> • 
                                    Segera kembalikan!
                                @else
                                    <span style="color: #f59e0b; font-weight: 600;">{{ $sewa->sisa_hari }} hari lagi</span> • 
                                    {{ $sewa->tanggal_kembali_rencana->format('d M Y') }}
                                @endif
                            </div>
                        </div>
                        <a href="{{ route('penyewaan.show', $sewa->id) }}" style="color: #6b7280; text-decoration: none; font-size: 0.85rem; padding: 6px 12px; border-radius: 6px; background: #f3f4f6;">
                            Detail <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon bg-blue"><i class="fas fa-hand-holding-usd"></i></div>
                    <div>
                        <div class="stat-number">{{ $total_penyewaan ?? 0 }}</div>
                        <div class="stat-label">Total Penyewaan</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-green"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <div class="stat-number">{{ $selesai ?? 0 }}</div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-orange"><i class="fas fa-clock"></i></div>
                    <div>
                        <div class="stat-number">{{ $berlangsung ?? 0 }}</div>
                        <div class="stat-label">Berlangsung</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-purple"><i class="fas fa-hourglass-half"></i></div>
                    <div>
                        <div class="stat-number">{{ $pending ?? 0 }}</div>
                        <div class="stat-label">Menunggu</div>
                    </div>
                </div>
            </div>

            <h2 class="section-title"><i class="fas fa-bolt" style="color: #fbbf24;"></i> Fitur Gapoktan</h2>
            <div class="menu-grid">
                <a href="{{ route('penyewaan.create') }}" class="menu-card">
                    <i class="fas fa-plus-circle"></i>
                    <h3>Sewa Alat Baru</h3>
                </a>
                <a href="{{ route('penyewaan.index') }}" class="menu-card">
                    <i class="fas fa-history"></i>
                    <h3>Riwayat Penyewaan</h3>
                </a>
                <a href="{{ route('profile.edit') }}" class="menu-card">
    <div class="menu-grid">
        <i class="fas fa-user-edit"></i>
    </div>
    <h3>Edit Profil</h3>
</a>
            </div>

            <div class="table-card">
                <div class="table-header">
                    <h2 class="section-title" style="margin: 0;"><i class="fas fa-list-alt" style="color: #16a34a;"></i> Penyewaan Terbaru</h2>
                    <a href="{{ route('penyewaan.index') }}" class="btn-sm">Lihat Semua</a>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Alat</th>
                            <th>Tanggal Sewa</th>
                            <th>Durasi</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penyewaan_saya ?? [] as $sewa)
                        <tr>
                            <td><strong>{{ $sewa->kode_penyewaan }}</strong></td>
                            <td>{{ $sewa->alat->nama_alat ?? '-' }}</td>
                            <td>{{ $sewa->tanggal_sewa->format('d M Y') }}</td>
                            <td>{{ $sewa->durasi_hari }} hari</td>
                            <td>Rp {{ number_format($sewa->total_biaya, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge badge-{{ $sewa->status }}">
                                    {{ ucfirst($sewa->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p>Belum ada penyewaan. Yuk sewa alat sekarang!</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </main>
</body>
</html>