<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Penyewaan - SIMANTAN</title>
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
        
        .page-header { margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .page-header h1 { color: #166534; font-size: 1.8rem; display: flex; align-items: center; gap: 15px; }
        .btn-tambah { background: linear-gradient(135deg, #22c55e, #16a34a); color: white; padding: 12px 25px; border-radius: 10px; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        
        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-box {
            background: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .stat-box i { font-size: 2rem; margin-bottom: 10px; }
        .stat-box.pending i { color: #fbbf24; }
        .stat-box.disetujui i { color: #3b82f6; }
        .stat-box.berlangsung i { color: #8b5cf6; }
        .stat-box.selesai i { color: #22c55e; }
        .stat-box h3 { font-size: 1.8rem; color: #1f2937; }
        .stat-box p { color: #6b7280; font-size: 0.9rem; }
        
        .table-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .filter-bar {
            display: flex;
            gap: 15px;
            margin-bottom: 25px;
        }
        .filter-bar select, .filter-bar input {
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 0.95rem;
        }
        
        table { width: 100%; border-collapse: collapse; }
        th { background: #f9fafb; padding: 15px; text-align: left; color: #6b7280; font-weight: 600; font-size: 0.9rem; }
        td { padding: 20px 15px; border-bottom: 1px solid #e5e7eb; }
        tr:hover { background: #f9fafb; }
        
        .kode { font-weight: 700; color: #166534; }
        .alat-name { font-weight: 500; color: #1f2937; }
        .alat-kode { font-size: 0.85rem; color: #6b7280; }
        
        .badge {
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-disetujui { background: #dbeafe; color: #1e40af; }
        .badge-berlangsung { background: #c7d2fe; color: #3730a3; }
        .badge-selesai { background: #d1fae5; color: #065f46; }
        .badge-ditolak { background: #fee2e2; color: #991b1b; }
        
        .harga { font-weight: 600; color: #16a34a; }
        
        .btn-detail {
            padding: 8px 15px;
            background: #e5e7eb;
            color: #374151;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .btn-detail:hover { background: #d1d5db; }
        
        .empty-state { text-align: center; padding: 60px; color: #6b7280; }
        .empty-state i { font-size: 4rem; margin-bottom: 20px; color: #d1d5db; }
        .empty-state h3 { margin-bottom: 10px; color: #1f2937; }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .badge{
    padding:6px 14px;
    border-radius:20px;
    font-size:0.8rem;
    font-weight:600;
}

.badge-pending{
    background:#fef3c7;
    color:#d97706;
}

.badge-approved{
    background:#dbeafe;
    color:#2563eb;
}

.badge-ongoing{
    background:#dcfce7;
    color:#16a34a;
}

.badge-done{
    background:#bbf7d0;
    color:#15803d;
}

.badge-reject{
    background:#fee2e2;
    color:#dc2626;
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
            <span style="opacity: 0.9;"><i class="fas fa-user"></i> {{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
            </form>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <div class="page-header">
                <h1><i class="fas fa-history" style="color: #16a34a;"></i> Riwayat Penyewaan</h1>
                <a href="{{ route('penyewaan.create') }}" class="btn-tambah"><i class="fas fa-plus"></i> Sewa Baru</a>
            </div>

            @if(session('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <div class="stats-row">
                <div class="stat-box pending">
                    <i class="fas fa-clock"></i>
                    <h3>{{ $penyewaans->where('status', 'pending')->count() }}</h3>
                    <p>Menunggu</p>
                </div>
                <div class="stat-box disetujui">
                    <i class="fas fa-check"></i>
                    <h3>{{ $penyewaans->where('status', 'disetujui')->count() }}</h3>
                    <p>Disetujui</p>
                </div>
                <div class="stat-box berlangsung">
                    <i class="fas fa-spinner"></i>
                    <h3>{{ $penyewaans->where('status', 'berlangsung')->count() }}</h3>
                    <p>Berlangsung</p>
                </div>
                <div class="stat-box selesai">
                    <i class="fas fa-check-circle"></i>
                    <h3>{{ $penyewaans->where('status', 'selesai')->count() }}</h3>
                    <p>Selesai</p>
                </div>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Alat</th>
                            <th>Tanggal</th>
                            <th>Durasi</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
@forelse($penyewaans as $sewa)
<tr>

    <td>{{ $sewa->kode_penyewaan }}</td>

    <td>
        {{ $sewa->alat->nama_alat ?? '-' }}
    </td>

    <td>
        {{ $sewa->tanggal_sewa->format('d M Y') }}
        <br>
        s/d {{ $sewa->tanggal_kembali_rencana->format('d M Y') }}
    </td>

    <td>{{ $sewa->durasi_hari }} hari</td>

    <td>
        Rp {{ number_format($sewa->total_biaya, 0, ',', '.') }}
    </td>

    <!-- 🔥 STATUS BADGE SUPER REAL -->
    <td>

        @if($sewa->status == 'pending')
            <span class="badge badge-pending">🟡 Pending</span>

        @elseif($sewa->status == 'disetujui')
            <span class="badge badge-approved">🔵 Disetujui</span>

        @elseif($sewa->status == 'berlangsung')
            <span class="badge badge-ongoing">🟢 Berlangsung</span>

        @elseif($sewa->status == 'selesai')
            <span class="badge badge-done">✅ Selesai</span>

        @elseif($sewa->status == 'ditolak')
            <span class="badge badge-reject">❌ Ditolak</span>

        @else
            <span class="badge">-</span>
        @endif

    </td>

    <td>
        <a href="{{ route('penyewaan.show', $sewa->id) }}">
            Detail
        </a>
    </td>

</tr>

@empty
<tr>
    <td colspan="7" style="text-align:center;">
        Belum ada riwayat penyewaan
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