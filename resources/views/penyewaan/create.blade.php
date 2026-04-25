<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sewa Alat - SIMANTAN</title>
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
        .container { max-width: 800px; margin: 0 auto; }
        
        .page-header { margin-bottom: 30px; display: flex; align-items: center; gap: 15px; }
        .page-header h1 { color: #166534; font-size: 1.8rem; }
        .btn-back { background: #e5e7eb; color: #374151; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 0.9rem; }
        
        .form-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 8px; color: #374151; font-weight: 500; }
        .form-group label span { color: #ef4444; }
        
        .form-control {
            width: 100%;
            padding: 14px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: 0.3s;
        }
        .form-control:focus { outline: none; border-color: #16a34a; box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1); }
        
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        .alat-card {
            background: #f0fdf4;
            padding: 20px;
            border-radius: 15px;
            margin-top: 15px;
            display: none;
            border: 2px solid #bbf7d0;
        }
        .alat-card.show { display: block; animation: slideDown 0.3s ease; }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .alat-card h4 { color: #166534; margin-bottom: 10px; font-size: 1.2rem; }
        .alat-card p { color: #6b7280; margin-bottom: 5px; }
        .alat-card .harga { font-size: 1.5rem; color: #16a34a; font-weight: 700; margin-top: 10px; }
        
        .biaya-preview {
            background: linear-gradient(135deg, #166534, #15803d);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin: 30px 0;
        }
        .biaya-preview h3 { margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .biaya-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.2); }
        .biaya-item.total { border-bottom: none; font-size: 1.3rem; font-weight: 700; margin-top: 10px; padding-top: 10px; border-top: 2px solid rgba(255,255,255,0.3); }
        
        .btn-submit {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(22, 163, 74, 0.4); }
        
        .error-text { color: #ef4444; font-size: 0.85rem; margin-top: 5px; }
        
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
                <a href="{{ route('dashboard') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
                <h1><i class="fas fa-hand-holding-usd" style="color: #16a34a;"></i> Sewa Alat</h1>
            </div>

            @if(session('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <div class="form-card">
                <form action="{{ route('penyewaan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label>Pilih Alat <span>*</span></label>
                        <select name="alat_id" id="alat_id" class="form-control" required onchange="pilihAlat(this)">
                            <option value="">-- Pilih Alat --</option>
                            @foreach($alats as $alat)
                            <option value="{{ $alat->id }}" data-harga="{{ $alat->harga_sewa_per_hari }}" data-nama="{{ $alat->nama_alat }}" data-merk="{{ $alat->merk }}" data-kategori="{{ $alat->kategori }}" data-kode="{{ $alat->kode_alat }}">
                                {{ $alat->nama_alat }} ({{ $alat->kode_alat }}) - Rp {{ number_format($alat->harga_sewa_per_hari, 0, ',', '.') }}/hari
                            </option>
                            @endforeach
                        </select>
                        @error('alat_id')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="alat-card" id="alatInfo">
                        <h4 id="namaAlat"><i class="fas fa-tractor"></i> -</h4>
                        <p id="kodeAlat">Kode: -</p>
                        <p id="detailAlat">-</p>
                        <p class="harga" id="hargaAlat">Rp 0/hari</p>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Sewa <span>*</span></label>
                            <input type="date" name="tanggal_sewa" id="tanggal_sewa" class="form-control" min="{{ date('Y-m-d') }}" required onchange="hitungBiaya()">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Kembali <span>*</span></label>
                            <input type="date" name="tanggal_kembali_rencana" id="tanggal_kembali" class="form-control" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required onchange="hitungBiaya()">
                        </div>
                    </div>
                    
                    <div class="form-group">
    <label>Metode Pembayaran</label>

    <select name="payment_method" class="form-control" required>
        <option value="">-- Pilih --</option>
        <option value="qris">QRIS / E-Wallet</option>
        <option value="transfer">Transfer Bank</option>
        <option value="cash">Bayar ke Admin</option>
    </select>
</div>

<div class="form-group">
    <label>Upload Bukti Pembayaran</label>
    <input type="file" name="payment_proof" class="form-control" accept="image/*">
    <small style="color:#6b7280;">Kosongkan jika bayar langsung ke admin</small>
</div>

                    <div class="form-group">
                        <label>Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keperluan penyewaan..."></textarea>
                    </div>

                    <div class="biaya-preview" id="biayaPreview" style="display: none;">
                        <h3><i class="fas fa-calculator"></i> Ringkasan Biaya</h3>
                        <div class="biaya-item">
                            <span>Durasi Sewa:</span>
                            <span id="durasi">0 hari</span>
                        </div>
                        <div class="biaya-item">
                            <span>Harga per Hari:</span>
                            <span id="hargaPerHari">Rp 0</span>
                        </div>
                        <div class="biaya-item total">
                            <span>Total Biaya:</span>
                            <span id="totalBiaya">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Ajukan Penyewaan
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
        let hargaPerHari = 0;

        function pilihAlat(select) {
            const option = select.options[select.selectedIndex];
            const info = document.getElementById('alatInfo');
            
            if (select.value) {
                hargaPerHari = parseInt(option.dataset.harga);
                document.getElementById('namaAlat').innerHTML = '<i class="fas fa-tractor"></i> ' + option.dataset.nama;
                document.getElementById('kodeAlat').textContent = 'Kode: ' + option.dataset.kode;
                document.getElementById('detailAlat').textContent = option.dataset.merk + ' | ' + option.dataset.kategori;
                document.getElementById('hargaAlat').textContent = 'Rp ' + hargaPerHari.toLocaleString('id-ID') + '/hari';
                info.classList.add('show');
            } else {
                info.classList.remove('show');
                hargaPerHari = 0;
            }
            
            hitungBiaya();
        }

        function hitungBiaya() {
            const tglSewa = document.getElementById('tanggal_sewa').value;
            const tglKembali = document.getElementById('tanggal_kembali').value;
            const preview = document.getElementById('biayaPreview');
            
            if (tglSewa && tglKembali && hargaPerHari > 0) {
                const sewa = new Date(tglSewa);
                const kembali = new Date(tglKembali);
                const diffTime = kembali - sewa;
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                
                if (diffDays > 0) {
                    const total = diffDays * hargaPerHari;
                    
                    document.getElementById('durasi').textContent = diffDays + ' hari';
                    document.getElementById('hargaPerHari').textContent = 'Rp ' + hargaPerHari.toLocaleString('id-ID');
                    document.getElementById('totalBiaya').textContent = 'Rp ' + total.toLocaleString('id-ID');
                    preview.style.display = 'block';
                } else {
                    preview.style.display = 'none';
                }
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
</body>
</html>