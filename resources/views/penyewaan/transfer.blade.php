<!DOCTYPE html>
<html>
<head>
<title>Transfer Pembayaran</title>
<style>
body {font-family:Arial;background:#f0fdf4;padding:40px;}
.card {max-width:500px;margin:auto;background:white;padding:30px;border-radius:12px;}
.copy {background:#16a34a;color:white;border:none;padding:8px 14px;border-radius:6px;cursor:pointer;}
</style>
</head>
<body>

<div class="card">

<h2>Transfer Pembayaran</h2>

<p><b>Kode:</b> {{ $p->kode_penyewaan }}</p>

<p><b>Total:</b> Rp {{ number_format($p->total_biaya,0,',','.') }}</p>

<hr>

<h3>Transfer ke:</h3>

<p><b>Bank:</b> {{ $rekening['bank'] }}</p>

<p>
<b>No Rekening:</b>
<span id="rek">{{ $rekening['no_rek'] }}</span>
<button class="copy" onclick="copyRek()">Copy</button>
</p>

<p><b>Atas Nama:</b> {{ $rekening['nama'] }}</p>

<hr>

<a href="{{ route('penyewaan.show',$p->id) }}">
Upload Bukti Pembayaran →
</a>

</div>

<script>
function copyRek() {
  const text = document.getElementById("rek").innerText;
  navigator.clipboard.writeText(text);
  alert("Nomor rekening disalin");
}
</script>

</body>
</html>