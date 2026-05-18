<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penyewaan - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0fdf4; color: #1f2937; }
        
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
        
        .main-content { margin-top: 80px; padding: 30px 15px; }
        .container { max-width: 600px; margin: 0 auto; } /* Disesuaikan ukurannya agar pas seperti layout mobile */
        
        .page-header { margin-bottom: 25px; display: flex; justify-content: space-between; align-items: center; }
        .page-header h1 { color: #166534; font-size: 1.5rem; display: flex; align-items: center; gap: 10px; }
        .btn-back { color: #166534; text-decoration: none; font-weight: 500; display: flex; align-items: center; gap: 5px; }

        .form-card {
            background: white;
            padding: 25px 20px;
            border-radius: 20px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 8px; color: #374151; }
        .form-group label span { color: #ef4444; }
        
        .form-control {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: 0.2s;
            outline: none;
            background-color: #fff;
        }
        .form-control:focus { border-color: #16a34a; }
        
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }

        /* Alat Info Card */
        .alat-card {
            background: #f9fafb;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: none;
            border: 1px solid #e5e7eb;
        }
        .alat-card.show { display: block; }
        .alat-card h4 { color: #166534; font-size: 1rem; margin-bottom: 5px; }
        .alat-card p { font-size: 0.85rem; color: #6b7280; }
        .alat-card .harga { font-weight: 700; color: #16a34a; font-size: 1.1rem; margin-top: 10px; }

        /* Dynamic Payment Box Info */
        .payment-info-box {
            background: #f0fdf4;
            border: 1px dashed #16a34a;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: none;
        }
        .payment-info-box.show { display: block; }
        .payment-info-box h4 { font-size: 0.95rem; color: #166534; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
        .qris-image { display: block; max-width: 200px; margin: 10px auto; border-radius: 10px; }
        
        .rek-detail { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; font-size: 0.9rem; }
        .rek-detail .label { color: #6b7280; }
        .rek-detail .value { font-weight: 600; color: #1f2937; display: flex; align-items: center; gap: 8px; }
        
        .copy-btn {
            background: #e5e7eb; border: none; padding: 4px 8px; border-radius: 6px; color: #374151;
            font-size: 0.75rem; cursor: pointer; font-weight: 500;
        }
        .copy-btn:hover { background: #d1d5db; }

        /* Upload Box Style matching Mobile Image */
        .upload-area {
            border: 2px dashed #d1d5db;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            background: #f9fafb;
            cursor: pointer;
            position: relative;
        }
        .upload-area i { font-size: 2rem; color: #9ca3af; margin-bottom: 8px; }
        .upload-area p { font-size: 0.85rem; color: #6b7280; }
        .upload-area input[type="file"] {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;
        }

        /* Biaya Preview Card */
        .biaya-preview {
            background: #f9fafb;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            border: 1px solid #e5e7eb;
        }
        .biaya-preview h3 { font-size: 1rem; color: #1f2937; margin-bottom: 12px; }
        .biaya-item { display: flex; justify-content: space-between; font-size: 0.9rem; color: #4b5563; margin-bottom: 8px; }
        .biaya-item.total { border-top: 1px solid #e5e7eb; padding-top: 8px; font-weight: 700; color: #166534; font-size: 1.05rem; }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }
        .btn-submit:hover { opacity: 0.9; }

        .error-text { color: #ef4444; font-size: 0.8rem; margin-top: 4px; display: block; }
        .info-text { font-size: 0.8rem; margin-top: 6px; display: block; }
        .info-text.required { color: #f59e0b; }
        .info-text.optional { color: #10b981; }

        .alert-success {
            background: #d1fae5; color: #065f46; padding: 15px; border-radius: 10px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px; font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <img src="{{ asset('images/logo1.png') }}" style="width: 40px; height: 40px; border-radius: 10px;" onerror="this.src='https://via.placeholder.com/40'">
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
                <form action="{{ route('penyewaan.store') }}" method="POST" enctype="multipart/form-data" id="formSewa">
                    @csrf

                    <div class="form-group">
                        <label>Pilih Alat <span>*</span></label>
                        <select name="alat_id" id="alat_id" class="form-control" required onchange="pilihAlat(this)">
                            <option value="">-- Pilih Alat --</option>
                            @foreach($alats as $alat)
                            <option 
                                value="{{ $alat->id }}" 
                                data-harga="{{ $alat->harga_sewa_per_hari }}" 
                                data-nama="{{ $alat->nama_alat }}" 
                                data-merk="{{ $alat->merk }}" 
                                data-kategori="{{ $alat->kategori }}" 
                                data-kode="{{ $alat->kode_alat }}"
                                data-spesifikasi="{{ $alat->spesifikasi }}"
                            >
                                {{ $alat->nama_alat }} ({{ $alat->kode_alat }})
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
                        
                        <div style="margin-top:10px; background:#fff; padding:10px; border-radius:8px; border-left:4px solid #16a34a;">
                            <p style="font-size:0.75rem; color:#6b7280; font-weight:600; margin-bottom:2px;">SPESIFIKASI ALAT</p>
                            <p id="spesifikasiAlat" style="color:#374151; font-size:0.85rem; line-height:1.5;">-</p>
                        </div>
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
                        <label>Metode Pembayaran <span>*</span></label>
                        <select name="payment_method" id="payment_method" class="form-control" required onchange="togglePaymentInfo()">
                            <option value="">-- Pilih Metode Pembayaran --</option>
                            <option value="cash">Bayar ke Admin</option>
                            <option value="dana">Dana</option>
                            <option value="gopay">GoPay</option>
                            <option value="ovo">OVO</option>
                            <option value="transfer">BCA (Transfer Bank)</option>
                        </select>
                        @error('payment_method')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="payment-info-box" id="qrisInfo">
                        <h4><i class="fas fa-qrcode"></i> Informasi Pembayaran E-Wallet</h4>
                        <div style="background: #e8f5e9; padding: 12px; border-radius: 8px; margin-bottom: 10px; text-align: center;">
                            <p style="font-weight: 600; font-size: 0.95rem; color: #1b5e20;">Dana / OVO / GoPay</p>
                            <p style="font-size: 1.1rem; font-weight: 700; color: #2e7d32; margin: 4px 0;">087843907992</p>
                            <p style="font-size: 0.8rem; color: #666;">Transfer sesuai metode pembayaran yang dipilih.</p>
                        </div>
                        @if(isset($paymentInfo['qris']['qris_image']))
                            <img src="{{ $paymentInfo['qris']['qris_image'] }}" alt="QRIS" class="qris-image" onerror="this.style.display='none'">
                        @endif
                    </div>

                    <div class="payment-info-box" id="transferInfo">
                        <h4><i class="fas fa-university"></i> Transfer Bank BCA</h4>
                        <div class="rek-detail">
                            <p class="label">Bank</p>
                            <p class="value"><i class="fas fa-landmark"></i> {{ $paymentInfo['transfer']['bank'] ?? 'BCA' }}</p>
                        </div>
                        <div class="rek-detail">
                            <p class="label">Nomor Rekening</p>
                            <p class="value">
                                <span>{{ $paymentInfo['transfer']['no_rek'] ?? '8420xxxxxx' }}</span>
                                <button type="button" class="copy-btn" onclick="copyRek('{{ $paymentInfo['transfer']['no_rek'] ?? '8420xxxxxx' }}')">
                                    <i class="fas fa-copy"></i> Copy
                                </button>
                            </p>
                        </div>
                        <div class="rek-detail">
                            <p class="label">Atas Nama</p>
                            <p class="value"><i class="fas fa-user"></i> {{ $paymentInfo['transfer']['nama'] ?? 'Lucyanofajarna' }}</p>
                        </div>
                    </div>

                    <div class="form-group" id="uploadGroup">
                        <label>Upload Bukti Pembayaran <span id="uploadRequired">*</span></label>
                        <div class="upload-area">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p id="uploadPrompt">Klik atau Seret file gambar ke sini untuk upload</p>
                            <input type="file" name="payment_proof" id="payment_proof" accept="image/*" onchange="fileSelected(this)">
                        </div>
                        <small id="uploadInfo" class="info-text required">
                            <i class="fas fa-exclamation-circle"></i> Wajib upload bukti pembayaran untuk metode ini
                        </small>
                        @error('payment_proof')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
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
                document.getElementById('spesifikasiAlat').textContent = option.dataset.spesifikasi || 'Tidak ada spesifikasi';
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

        function togglePaymentInfo() {
            const method = document.getElementById('payment_method').value;
            const uploadInput = document.getElementById('payment_proof');
            const uploadRequired = document.getElementById('uploadRequired');
            const uploadInfo = document.getElementById('uploadInfo');
            const qrisInfo = document.getElementById('qrisInfo');
            const transferInfo = document.getElementById('transferInfo');
            const uploadGroup = document.getElementById('uploadGroup');
            
            // Reset block display
            qrisInfo.classList.remove('show');
            transferInfo.classList.remove('show');
            uploadGroup.style.display = 'block';
            
            if (method === 'dana' || method === 'gopay' || method === 'ovo') {
                qrisInfo.classList.add('show');
                uploadInput.required = true;
                uploadRequired.style.display = 'inline';
                uploadInfo.className = 'info-text required';
                uploadInfo.innerHTML = '<i class="fas fa-exclamation-circle"></i> Wajib upload screenshot bukti transfer E-Wallet';
            } else if (method === 'transfer') {
                transferInfo.classList.add('show');
                uploadInput.required = true;
                uploadRequired.style.display = 'inline';
                uploadInfo.className = 'info-text required';
                uploadInfo.innerHTML = '<i class="fas fa-exclamation-circle"></i> Wajib upload bukti transfer bank';
            } else if (method === 'cash') {
                uploadGroup.style.display = 'none';
                uploadInput.required = false;
                uploadRequired.style.display = 'none';
            } else {
                uploadInput.required = false;
                uploadRequired.style.display = 'none';
                uploadInfo.className = 'info-text';
                uploadInfo.innerHTML = '<i class="fas fa-info-circle"></i> Pilih metode pembayaran terlebih dahulu';
            }
        }

        function fileSelected(input) {
            const prompt = document.getElementById('uploadPrompt');
            if(input.files && input.files[0]) {
                prompt.textContent = "File terpilih: " + input.files[0].name;
                prompt.style.color = "#16a34a";
            } else {
                prompt.textContent = "Klik atau Seret file gambar ke sini untuk upload";
                prompt.style.color = "#6b7280";
            }
        }

        function copyRek(rek) {
            navigator.clipboard.writeText(rek).then(function() {
                alert('Nomor rekening ' + rek + ' berhasil disalin!');
            }, function() {
                const textArea = document.createElement("textarea");
                textArea.value = rek;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand("copy");
                document.body.removeChild(textArea);
                alert('Nomor rekening ' + rek + ' berhasil disalin!');
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            togglePaymentInfo();
        });
    </script>
</body>
</html>