<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Alat - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0fdf4; min-height: 100vh; }

        /* NAVBAR - SAMA PERSIS KAYA INDEX */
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
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
        }

        /* NOTIFIKASI CAKEP */
        .alert {
            position: fixed;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
            padding: 15px 30px;
            border-radius: 12px;
            font-weight: 500;
            z-index: 999;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { transform: translate(-50%, -20px); opacity: 0; }
            to { transform: translate(-50%, 0); opacity: 1; }
        }

        .alert-success {
            background: #dcfce7;
            color: #16a34a;
            border: 1px solid #86efac;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fca5a5;
        }

        .main-content {
            margin-top: 80px;
            padding: 30px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            color: #6b7280;
            text-decoration: none;
            font-weight: 500;
        }

        .btn-back:hover {
            color: #166534;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .card h2 {
            color: #166534;
            margin-bottom: 25px;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 14px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.2s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #16a34a;
        }

        .form-group input.error {
            border-color: #dc2626;
            background: #fef2f2;
        }

        .hint {
            font-size: 12px;
            color: #6b7280;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .error-msg {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #16a34a, #22c55e);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(22, 163, 74, 0.3);
        }
    </style>
</head>
<body>

    <!-- NAVBAR - SAMA PERSIS KAYA INDEX -->
    <nav class="navbar">

    <!-- LOGO -->
    <a href="{{ route('dashboard') }}" class="navbar-brand">
        <img src="{{ asset('images/logo1.png') }}" alt="Logo">
        <span>SiMANTAN</span>
    </a>

    <!-- MENU -->
    <div class="navbar-nav">

        <a href="{{ route('dashboard') }}"
           class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('alat.index') }}"
           class="{{ request()->routeIs('alat.*') ? 'active' : '' }}">
            Alat
        </a>

        <a href="{{ route('penyewaan.index') }}"
           class="{{ request()->routeIs('penyewaan.*') ? 'active' : '' }}">
            Penyewaan
        </a>

        <a href="{{ route('admin.users') }}"
           class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
            User
        </a>

    </div>

    <!-- LOGOUT -->
    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </button>
    </form>

</nav>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <main class="main-content">
        <div class="container">
            <a href="{{ route('alat.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>

            <div class="card">
                <h2>
                    <i class="fas fa-edit" style="color: #16a34a;"></i>
                    Edit Alat
                </h2>

                <form method="POST" action="{{ route('alat.update', $alat->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Kode Alat</label>
                        <input type="text" name="kode_alat" value="{{ old('kode_alat', $alat->kode_alat) }}" required class="{{ $errors->has('kode_alat') ? 'error' : '' }}">
                        @error('kode_alat')
                            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nama Alat</label>
                        <input type="text" name="nama_alat" value="{{ old('nama_alat', $alat->nama_alat) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Merk</label>
                        <input type="text" name="merk" value="{{ old('merk', $alat->merk) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" name="kategori" value="{{ old('kategori', $alat->kategori) }}" required class="{{ $errors->has('kategori') ? 'error' : '' }}">
                        <p class="hint">
                            <i class="fas fa-info-circle"></i>
                            Pilihan: traktor, pompa, sprayer, cultivator, mesin_panen, lainnya
                        </p>
                        @error('kategori')
                            <p class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Spesifikasi</label>
                        <textarea name="spesifikasi" rows="3">{{ old('spesifikasi', $alat->spesifikasi) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Harga Sewa per Hari</label>
                        <input type="number" name="harga_sewa_per_hari" value="{{ old('harga_sewa_per_hari', $alat->harga_sewa_per_hari) }}" required>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Update Alat
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- Auto hide alert -->
    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translate(-50%, -20px)';
                setTimeout(() => el.remove(), 300);
            });
        }, 4000);
    </script>

</body>
</html>