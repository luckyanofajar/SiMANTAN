<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Alat - SIMANTAN</title>
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SweetAlert2 -->
    <script src="https://jsdelivr.net"></script>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0fdf4; color: #1f2937; }
        
        /* Navbar */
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
        .btn-logout { background: rgba(255,255,255,0.2); border: none; color: white; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-family: 'Poppins'; }
        
        /* Layout */
        .main-content { margin-top: 80px; padding: 30px; }
        .container { max-width: 800px; margin: 0 auto; }
        
        .page-header { margin-bottom: 30px; display: flex; align-items: center; gap: 15px; }
        .page-header h1 { color: #166534; font-size: 1.8rem; }
        .btn-back { background: #e5e7eb; color: #374151; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-size: 0.9rem; }
        
        /* Form Card */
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
            font-family: inherit;
        }
        .form-control:focus { outline: none; border-color: #16a34a; box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1); }
        
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        
        /* Info Alat (Hidden by Default) */
        .alat-card {
            background: #f0fdf4;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            display: none;
            border: 2px solid #bbf7d0;
        }
        .alat-card.show { display: block; animation: slideDown 0.3s ease; }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Biaya Preview */
        .biaya-preview {
            background: linear-gradient(135deg, #166534, #15803d);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin: 25px 0;
            display: none;
        }
        .biaya-preview h3 { margin-bottom: 15px; display: flex; align-items: center; gap: 10px; font-size: 1.1rem; }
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

            <div class="form-card">
                <form action="{{ route('penyewaan.store') }}" method="POST" enctype="multipart/form-data" id="formSewa">
                    @csrf

                    <div class="form-group">
                        <label>Pilih Alat <span>*</span></label>
                        <select name="alat_id" id="alat_id" class="form-control" required onchange="pilihAlat(this)">
                            <option value="">-- Pilih Alat --</option>
                            @foreach($alats as $alat)
                            <option value="{{ $alat->id }}" data-harga="{{ $alat->harga_sewa_per_hari }}" data-nama="{{ $alat->nama_alat }}">
                                {{ $alat->nama_alat }} ({{ $alat->kode_alat }}) - Rp {{ number_format($alat->harga_sewa_per_hari, 0, ',', '.') }}/hari
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="alat-card" id="alatInfo">
                        <h4 id="namaAlatTitle" style="color: #166534;"></h4>
                        <p id="hargaAlatLabel" style="font-weight: 600; color: #16a34a;"></p>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Tanggal Sewa <span>*</span></label>
                            <input type="date" name="tanggal_sewa" id="tanggal_sewa" class="form-control" min="{{ date('Y-m-d') }}" required onchange="hitungBiaya()">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Kembali <span>*</span></label>
                            <input type="date" name="tanggal_kembali" id="tanggal_kembali" class="form-control" min="{{ date('Y-m-d') }}" required onchange="hitungBiaya()">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Metode Pembayaran <span>*</span></label>
                        <select name="metode_pembayaran" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            <option value="Transfer">Transfer Bank</option>
                            <option value="Tunai">Bayar Tunai ke Admin</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Upload Bukti Pembayaran</label>
                        <input type="file" name="bukti_pembayaran" class="form-control">
                        <small style="color: #6b7280;">Kosongkan jika bayar langsung ke admin</small>
                    </div>

                    <div class="form-group">
                        <label>Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Keperluan penyewaan..."></textarea>
                    </div>

                    <div class="biaya-preview" id="previewBiaya">
                        <h3><i class="fas fa-receipt"></i> Estimasi Biaya</h3>
                        <div class="biaya-item">
                            <span>Durasi Sewa</span>
                            <span id="labelDurasi">0 Hari</span>
                        </div>
                        <div class="biaya-item total">
                            <span>Total Pembayaran</span>
                            <span id="labelTotal">Rp 0</span>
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
        function pilihAlat(select) {
            const option = select.options[select.selectedIndex];
            const info = document.getElementById('alatInfo');
            if(select.value) {
                document.getElementById('namaAlatTitle').innerText = option.dataset.nama;
                document.getElementById('hargaAlatLabel').innerText = "Harga: Rp " + parseInt(option.dataset.harga).toLocaleString('id-ID') + " /hari";
                info.classList.add('show');
            } else {
                info.classList.remove('show');
            }
            hitungBiaya();
        }

        function hitungBiaya() {
            const tglSewa = new Date(document.getElementById('tanggal_sewa').value);
            const tglKembali = new Date(document.getElementById('tanggal_kembali').value);
            const select = document.getElementById('alat_id');
            const preview = document.getElementById('previewBiaya');

            if (tglSewa && tglKembali && select.value && tglKembali >= tglSewa) {
                const diffTime = Math.abs(tglKembali - tglSewa);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
                const harga = select.options[select.selectedIndex].dataset.harga;
                
                document.getElementById('labelDurasi').innerText = diffDays + " Hari";
                document.getElementById('labelTotal').innerText = "Rp " + (diffDays * harga).toLocaleString('id-ID');
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        }

        // SweetAlert pas Submit
        document.getElementById('formSewa').addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Konfirmasi Pengajuan?',
                text: "Pastikan data yang diisi sudah benar.",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Kirim!',
                cancelButtonText: 'Cek Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Pengajuan Anda sedang dikirim ke admin.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    setTimeout(() => { this.submit(); }, 2000);
                }
            });
        });
    </script>
</body>
</html>