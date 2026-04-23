<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Logout Berhasil</title>

<style>
body {
    font-family: Arial;
    background: #e8f5e9;
    display:flex;
    align-items:center;
    justify-content:center;
    height:100vh;
}

.card {
    background:white;
    padding:40px;
    border-radius:18px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.btn {
    background:#16a34a;
    color:white;
    padding:12px 22px;
    border-radius:10px;
    text-decoration:none;
    display:inline-block;
    margin-top:20px;
}
</style>
</head>

<body>

<div class="card">
    <h2>👋 Logout Berhasil</h2>
    <p>Terima kasih telah menggunakan SIMANTAN</p>

    <a href="{{ route('login') }}" class="btn">
        Login Kembali
    </a>
</div>

</body>
</html>