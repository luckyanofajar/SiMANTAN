<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Alat - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0fdf4; min-height: 100vh; }
        .navbar { background: linear-gradient(135deg, #166534, #15803d); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; position: fixed; width: 100%; top: 0; z-index: 1000; }
        .navbar-brand { display: flex; align-items: center; gap: 12px; font-weight: 700; font-size: 1.3rem; color: white; text-decoration: none; }
        .navbar-brand img { width: 40px; height: 40px; border-radius: 10px; }
        .btn-logout { background: rgba(255,255,255,0.15); border: none; color: white; padding: 10px 18px; border-radius: 10px; cursor: pointer; font-family: 'Poppins', sans-serif; font-weight: 500; }
        .main-content { margin-top: 80px; padding: 30px; }
        .container { max-width: 600px; margin: 0 auto; }
        .card { background: white; padding: 35px; border-radius: 16px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .card h2 { color: #166534; margin-bottom: 25px; font-size: 1.5rem; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #374151; font-weight: 500; font-size: 0.9rem; }
        .form-group input, .form-group select { width: 100%; padding: 14px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 1rem; font-family: 'Poppins', sans-serif; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #16a34a; }
        .btn-submit { width: 100%; padding: 16px; background: linear-gradient(135deg, #16a34a, #22c55e); color: white; border: none; border-radius: 12px; font-size: 1rem; font-weight: 600; cursor: pointer; font-family: 'Poppins', sans-serif; }
        .btn-back { display: inline-block; margin-bottom: 20px; color: #6b7280; text-decoration: none; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
            <span>SIMANTAN</span>
        </a>
        <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    </nav>

    <main class="main-content">
        <div class="container">
            <a href="{{ route('alat.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
            <div class="card">
                <h2><i class="fas fa-plus-circle" style="color: #16a34a; margin-right: 10px;"></i>Tambah Alat Baru</h2>
                <form method="POST" action="{{ route('alat.store') }}">
    @csrf

    <div class="form-group">
        <label>Kode Alat</label>
        <input type="text" name="kode_alat" placeholder="Contoh: ALT-001" required>
    </div>

    <div class="form-group">
        <label>Nama Alat</label>
        <input type="text" name="nama_alat" placeholder="Nama alat" required>
    </div>

    <div class="form-group">
        <label>Merk</label>
        <input type="text" name="merk" placeholder="Contoh: Kubota" required>
    </div>

    <div class="form-group">
        <label>Kategori</label>
        <input type="text" name="kategori" placeholder="Contoh: Traktor, Pompa" required>
    </div>

    <div class="form-group">
        <label>Spesifikasi</label>
        <input type="text" name="spesifikasi" placeholder="Opsional">
    </div>

    <div class="form-group">
        <label>Harga Sewa per Hari</label>
        <input type="number" name="harga_sewa_per_hari" placeholder="100000" required>
    </div>

    <button type="submit" class="btn-submit">
        <i class="fas fa-save"></i> Simpan
    </button>
</form>
            </div>
        </div>
    </main>
</body>
</html>