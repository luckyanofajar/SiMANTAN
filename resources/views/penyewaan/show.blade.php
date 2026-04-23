<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Penyewaan</title>

<style>
body { font-family: Arial; background:#e8f5e9; padding:40px; }

.card {
    max-width:600px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:12px;
}

.btn {
    margin-top:10px;
    background:#2e7d32;
    color:white;
    padding:10px 18px;
    border-radius:8px;
    text-decoration:none;
    border:none;
    cursor:pointer;
}

.btn-blue { background:#1976d2; }
.btn-red { background:#d32f2f; }

.badge {
    padding:5px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.pending { background:#fff3cd; color:#856404; }
.ongoing { background:#cff4fc; color:#055160; }
.done { background:#d1e7dd; color:#0f5132; }

img { margin-top:10px; border-radius:8px; }
</style>
</head>
<body>

<div class="card">

<h2>Detail Penyewaan</h2>

<p><strong>Kode:</strong> {{ $penyewaan->kode_penyewaan }}</p>
<p><strong>Penyewa:</strong> {{ $penyewaan->user->name }}</p>
<p><strong>Alat:</strong> {{ $penyewaan->alat->nama_alat }}</p>

<p><strong>Tanggal Mulai:</strong>
{{ \Carbon\Carbon::parse($penyewaan->tanggal_sewa)->format('d M Y') }}
</p>

<p><strong>Tanggal Selesai Rencana:</strong>
{{ \Carbon\Carbon::parse($penyewaan->tanggal_kembali_rencana)->format('d M Y') }}
</p>

<p><strong>Durasi:</strong> {{ $penyewaan->durasi_hari }} hari</p>

<p><strong>Status:</strong>
<span class="badge {{ $penyewaan->status == 'pending' ? 'pending' :
                       ($penyewaan->status == 'berlangsung' ? 'ongoing' : 'done') }}">
{{ ucfirst($penyewaan->status) }}
</span>
</p>

<p><strong>Total Biaya Sewa:</strong>
Rp {{ number_format($penyewaan->total_biaya,0,',','.') }}
</p>

<hr>

<h3>Pembayaran</h3>

<p><strong>Metode:</strong>
{{ strtoupper($penyewaan->payment_method ?? '-') }}
</p>

<p><strong>Status Pembayaran:</strong>
{{ ucfirst($penyewaan->payment_status ?? 'Belum bayar') }}
</p>

@if($penyewaan->payment_proof)
<p><strong>Bukti Pembayaran:</strong></p>
<img src="{{ asset('storage/'.$penyewaan->payment_proof) }}" width="250">
@endif

{{-- 🔥 TOMBOL INFO TRANSFER --}}
@if($penyewaan->payment_method == 'transfer'
    && $penyewaan->payment_status != 'lunas')

<a href="{{ route('penyewaan.transfer',$penyewaan->id) }}"
   class="btn btn-blue">
   Lihat Info Transfer
</a>

@endif

<hr>

<h3>Denda</h3>

<p><strong>Denda per Hari:</strong>
Rp {{ number_format($penyewaan->denda_per_hari ?? 0,0,',','.') }}
</p>

<p><strong>Total Denda:</strong>
Rp {{ number_format($penyewaan->denda_total ?? 0,0,',','.') }}
</p>

<p><strong>Total Akhir:</strong>
Rp {{ number_format(
$penyewaan->total_biaya + ($penyewaan->denda_total ?? 0),
0,',','.') }}
</p>

<hr>

{{-- ================= ADMIN ACTION ================= --}}
@if(auth()->user()->role == 'admin')

{{-- Verifikasi pembayaran --}}
@if($penyewaan->payment_status != 'lunas')
<form action="{{ route('penyewaan.verifikasi',$penyewaan->id) }}" method="POST">
@csrf
<button class="btn btn-blue">Verifikasi Pembayaran</button>
</form>
@endif

{{-- Approve --}}
@if($penyewaan->status == 'pending')
<form action="{{ route('penyewaan.approve',$penyewaan->id) }}" method="POST">
@csrf
<button class="btn">Setujui Penyewaan</button>
</form>
@endif

{{-- Selesai --}}
@if($penyewaan->status == 'berlangsung')
<form action="{{ route('penyewaan.selesai',$penyewaan->id) }}" method="POST">
@csrf
<button class="btn btn-red">Selesaikan & Hitung Denda</button>
</form>
@endif

@endif

<br>

<a href="{{ route('penyewaan.index') }}" class="btn">
Kembali
</a>

</div>
</body>
</html>