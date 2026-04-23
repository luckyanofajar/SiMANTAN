<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ubah Password</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#166534,#15803d);
    display:flex;
    align-items:center;
    justify-content:center;
    height:100vh;
    margin:0;
}

.card{
    background:white;
    padding:35px;
    border-radius:16px;
    width:350px;
    box-shadow:0 20px 40px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#166534;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
    outline:none;
}

input:focus{
    border-color:#22c55e;
}

button{
    width:100%;
    padding:12px;
    background:#22c55e;
    color:white;
    border:none;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
}

button:hover{
    background:#16a34a;
}

.alert{
    padding:10px;
    margin-bottom:10px;
    border-radius:8px;
    font-size:14px;
}

.error{
    background:#fee2e2;
    color:#991b1b;
}

.success{
    background:#dcfce7;
    color:#166534;
}

.back{
    display:block;
    margin-top:10px;
    text-align:center;
    text-decoration:none;
    color:#166534;
    font-size:14px;
}
</style>
</head>
<body>

<div class="card">

<h2>🔐 Ubah Password</h2>

@if(session('error'))
<div class="alert error">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="alert error">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('password.change.update') }}">
    @csrf

    <input type="password" name="current_password" placeholder="Password Lama" required>

    <input type="password" name="new_password" placeholder="Password Baru" required>

    <input type="password" name="new_password_confirmation" placeholder="Konfirmasi Password" required>

    <button type="submit">Update Password</button>
</form>

<a href="{{ route('profile.edit') }}" class="back">← Kembali ke Profil</a>

</div>

</body>
</html>