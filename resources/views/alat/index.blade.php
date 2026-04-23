<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Alat - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0fdf4; min-height: 100vh; }

        .navbar {
            background: linear-gradient(135deg, #166534, #15803d);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.3rem;
            color: white;
            text-decoration: none;
        }

        .navbar-brand img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
        }

        .navbar-nav {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .navbar-nav a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 500;
        }

        .navbar-nav a.active {
            background: rgba(255,255,255,0.15);
            color: white;
        }

        .btn-logout {
            background: rgba(255,255,255,0.15);
            border: none;
            color: white;
            padding: 10px 18px;
            border-radius: 10px;
            cursor: pointer;
        }

        .main-content {
            margin-top: 80px;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .btn-add {
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        table { width: 100%; border-collapse: collapse; }

        th {
            text-align: left;
            padding: 15px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #6b7280;
            background: #f9fafb;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #f3f4f6;
        }

        .status-tersedia {
            background: #dcfce7;
            color: #16a34a;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-disewa {
            background: #fee2e2;
            color: #dc2626;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .btn-action {
            padding: 8px 12px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            margin-right: 5px;
        }

        .btn-edit { background: #dbeafe; color: #2563eb; }
        .btn-delete { background: #fee2e2; color: #dc2626; }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="navbar-brand">
        <img src="{{ asset('images/logo1.png') }}" alt="Logo">
        <span>SIMANTAN</span>
    </a>

    <div class="navbar-nav">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('alat.index') }}" class="active">Alat</a>
        <a href="{{ route('penyewaan.index') }}">Penyewaan</a>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </button>
    </form>
</nav>

{{-- Notifikasi --}}
@if(session('success'))
    <div style="background: #dcfce7; color: #16a34a; padding: 15px 30px; margin-top: 80px; text-align: center; font-weight: 500;">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background: #fee2e2; color: #dc2626; padding: 15px 30px; margin-top: 80px; text-align: center; font-weight: 500;">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
@endif

<main class="main-content">
<div class="container">

    <div class="header-section">
        <h1><i class="fas fa-tractor" style="color:#16a34a;"></i> Data Alat</h1>
        <a href="{{ route('alat.create') }}" class="btn-add">
            <i class="fas fa-plus"></i> Tambah Alat
        </a>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Merk</th>
                    <th>Harga/Hari</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($alats as $alat)
                <tr>
                    <td><strong>{{ $alat->kode_alat }}</strong></td>
                    <td>{{ $alat->nama_alat }}</td>
                    <td>{{ $alat->kategori }}</td>
                    <td>{{ $alat->merk }}</td>
                    <td>
                        Rp {{ number_format($alat->harga_sewa_per_hari, 0, ',', '.') }}
                    </td>

                    <td>
                        <span class="status-{{ $alat->status }}">
                            {{ ucfirst($alat->status) }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('alat.edit', $alat->id) }}"
                           class="btn-action btn-edit">
                           <i class="fas fa-edit"></i>
                        </a>

                        <form action="{{ route('alat.destroy', $alat->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn-action btn-delete"
                                    onclick="return confirm('Yakin hapus?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:40px;">
                        Belum ada data alat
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