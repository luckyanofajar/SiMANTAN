<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Profil Pengguna — SIMANTAN</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Poppins',sans-serif;background:#ecfdf5}

/* NAVBAR */
.navbar{
background:linear-gradient(135deg,#166534,#15803d);
padding:15px 30px;
display:flex;
justify-content:space-between;
align-items:center;
color:white;
}

.brand{display:flex;gap:12px;align-items:center;font-weight:700}
.brand img{width:40px;height:40px;border-radius:10px}

.nav a{color:white;text-decoration:none;margin-left:20px;font-weight:500}

/* MAIN */
.main{max-width:850px;margin:40px auto;padding:0 20px}

/* HEADER */
.page-head{
display:flex;
align-items:center;
gap:15px;
margin-bottom:25px;
}

.back{
background:#e5e7eb;
padding:10px 16px;
border-radius:10px;
text-decoration:none;
color:#374151;
font-weight:600;
}

.title{
font-size:26px;
font-weight:700;
color:#166534;
}

/* CARD */
.card{
background:white;
border-radius:20px;
box-shadow:0 20px 40px rgba(0,0,0,.08);
overflow:hidden;
}

/* PROFILE TOP */
.profile-top{
background:linear-gradient(135deg,#166534,#15803d);
color:white;
padding:30px;
text-align:center;
}

.avatar{
width:90px;
height:90px;
border-radius:50%;
background:white;
display:inline-flex;
align-items:center;
justify-content:center;
font-size:40px;
color:#166534;
margin-bottom:10px;
}

.name{font-size:20px;font-weight:700}
.email{opacity:.9}

/* FORM */
.form{
padding:30px;
}

.grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.group{margin-bottom:18px}

label{
font-weight:600;
font-size:14px;
}

input, textarea{
width:100%;
margin-top:6px;
padding:13px;
border-radius:10px;
border:1px solid #e5e7eb;
font-size:14px;
outline:none;
transition:border-color .2s;
}

input:focus, textarea:focus{
border-color:#22c55e;
}

textarea{height:90px;resize:none}

input[readonly]{
background:#f3f4f6;
color:#6b7280;
}

/* ROLE BADGE */
.role{
display:inline-block;
background:#dcfce7;
color:#166534;
padding:6px 12px;
border-radius:20px;
font-weight:600;
margin-top:6px;
}

/* BUTTONS */
.actions{
display:flex;
gap:15px;
margin-top:25px;
}

.btn-save{
flex:1;
background:linear-gradient(135deg,#22c55e,#16a34a);
border:none;
color:white;
padding:15px;
border-radius:12px;
font-weight:700;
cursor:pointer;
font-size:15px;
transition:transform .1s, box-shadow .2s;
}

.btn-save:hover{
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(34,197,94,.3);
}

.btn-save:active{
transform:translateY(0);
}

.btn-pass{
flex:1;
background:linear-gradient(135deg,#2563eb,#1d4ed8);
color:white;
padding:15px;
border-radius:12px;
text-decoration:none;
font-weight:600;
display:flex;
align-items:center;
justify-content:center;
gap:8px;
font-size:15px;
transition:transform .1s, box-shadow .2s;
border:none;
cursor:pointer;
}

.btn-pass:hover{
transform:translateY(-2px);
box-shadow:0 8px 20px rgba(37,99,235,.3);
}

.btn-pass:active{
transform:translateY(0);
}

/* Notif */
.notif{
position:fixed;
top:20px;
right:20px;
background:#22c55e;
color:white;
padding:15px 25px;
border-radius:12px;
box-shadow:0 10px 30px rgba(0,0,0,.15);
display:none;
font-weight:600;
z-index:1000;
}
</style>
</head>

<body>

<!-- NOTIF SUKSES -->
<div id="notif" class="notif">✅ Profil berhasil diperbarui!</div>

<!-- MAIN -->
<div class="main">

<div class="page-head">
<a href="{{ route('dashboard') }}" class="back">← Kembali</a>
<h1 class="title">Edit Profil</h1>
</div>

<div class="card">

<!-- HEADER PROFILE -->
<div class="profile-top">
<div class="avatar">
<i class="fas fa-user"></i>
</div>
<div class="name">{{ auth()->user()->name }}</div>
<div class="email">{{ auth()->user()->email }}</div>
</div>

@if(session('success'))
<div style="background:#dcfce7;color:#166534;padding:12px;border-radius:8px;margin-bottom:15px;">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background:#fee2e2;color:#991b1b;padding:12px;border-radius:8px;margin-bottom:15px;">
    {{ session('error') }}
</div>
@endif

<!-- FORM -->
<div class="form">

<form id="formProfile" action="{{ route('profile.update') }}" method="POST">
@csrf
@method('PUT') <!-- Tambahin ini kalo update biasanya pake PUT/PATCH bro -->

<div class="grid">

<div class="group">
<label>Nama Lengkap</label>
<input type="text" name="name" value="{{ auth()->user()->name }}" required>
</div>

<div class="group">
<label>Email</label>
<input type="email" value="{{ auth()->user()->email }}" readonly>
</div>

<div class="group">
<label>No Phone</label>
<input type="text" name="phone" value="{{ auth()->user()->phone ?? '' }}" placeholder="Masukin nomor HP">
</div>

<div class="group">
<label>Sebagai</label><br>
<span class="role">{{ ucfirst(auth()->user()->role) }}</span>
</div>

</div>

<div class="group">
<label>Alamat</label>
<textarea name="alamat" placeholder="Masukin alamat lengkap">{{ auth()->user()->alamat ?? '' }}</textarea>
</div>

<div class="actions">
<!-- FIX 1: Tambahin type="submit" biar form kekirim -->
<button type="submit" class="btn-save">
💾 Simpan Perubahan
</button>

<!-- FIX 2: Ganti href="#" jadi route yang bener -->
<a href="{{ route('password.change') }}" class="btn-pass">
<i class="fas fa-lock"></i> Ubah Password
</a>
</div>

</form>

</div>
</div>
</div>

<script>
// Optional: Tambahin notif sukses biar keren
document.getElementById('formProfile').addEventListener('submit', function(e) {
    // Kalo mau pake AJAX, prevent default disini
    // e.preventDefault();
    
    // Tampilin notif
    const notif = document.getElementById('notif');
    notif.style.display = 'block';
    setTimeout(() => {
        notif.style.display = 'none';
    }, 3000);
});
</script>

</body>
</html>