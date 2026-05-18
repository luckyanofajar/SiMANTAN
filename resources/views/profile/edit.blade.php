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
position:fixed;
width:100%;
top:0;
z-index:1000;
}

.brand{display:flex;gap:12px;align-items:center;font-weight:700;color:white;text-decoration:none}
.brand img{width:40px;height:40px;border-radius:10px}

.nav{display:flex;gap:25px;align-items:center;}
.nav a{color:white;text-decoration:none;font-weight:500;padding:8px 16px;border-radius:8px;transition:0.3s}
.nav a:hover{background:rgba(255,255,255,0.2)}
.btn-logout{background:rgba(255,255,255,0.2);border:none;color:white;padding:8px 16px;border-radius:8px;cursor:pointer}

/* MAIN */
.main{max-width:850px;margin:100px auto 40px;padding:0 20px}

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
padding:40px 30px 30px;
text-align:center;
position:relative;
}

/* ✅ AVATAR WRAPPER */
.avatar-wrapper{
position:relative;
display:inline-block;
margin-bottom:12px;
}

.avatar{
width:110px;
height:110px;
border-radius:50%;
object-fit:cover;
border:4px solid rgba(255,255,255,0.3);
background:white;
display:block;
}

.avatar-default{
width:110px;
height:110px;
border-radius:50%;
background:white;
display:inline-flex;
align-items:center;
justify-content:center;
font-size:50px;
color:#166534;
border:4px solid rgba(255,255,255,0.3);
}

/* ✅ UPLOAD BUTTON OVERLAY */
.upload-btn{
position:absolute;
bottom:5px;
right:5px;
width:36px;
height:36px;
background:#22c55e;
border:3px solid white;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
cursor:pointer;
color:white;
font-size:14px;
transition:0.2s;
box-shadow:0 2px 8px rgba(0,0,0,0.2);
}

.upload-btn:hover{
background:#16a34a;
transform:scale(1.1);
}

#avatarInput{display:none}

.name{font-size:20px;font-weight:700}
.email{opacity:.9;font-size:14px}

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
color:#374151;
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
font-family:'Poppins',sans-serif;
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
font-size:13px;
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
animation:slideIn 0.3s ease;
}

@keyframes slideIn{
from{transform:translateX(100%);opacity:0}
to{transform:translateX(0);opacity:1}
}

/* ✅ FILE INFO */
.file-info{
font-size:12px;
color:#6b7280;
margin-top:6px;
}

/* Alert */
.alert{
padding:12px 16px;
border-radius:8px;
margin-bottom:15px;
font-size:14px;
}

.alert-success{background:#dcfce7;color:#166534}
.alert-error{background:#fee2e2;color:#991b1b}

/* Responsive */
@media(max-width:640px){
.grid{grid-template-columns:1fr}
.main{margin-top:90px}
}
</style>
</head>

<body>

<!-- NOTIF SUKSES -->
<div id="notif" class="notif">✅ Profil berhasil diperbarui!</div>

<!-- NAVBAR -->
<nav class="navbar">
<a href="{{ route('dashboard') }}" class="brand">
<img src="{{ asset('images/logo1.png') }}" alt="Logo">
SIMANTAN
</a>
<div class="nav">
<a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a>
<a href="{{ route('penyewaan.index') }}"><i class="fas fa-list"></i> Riwayat</a>
<a href="{{ route('penyewaan.create') }}"><i class="fas fa-plus"></i> Sewa Alat</a>
<span style="opacity:0.9"><i class="fas fa-user"></i> {{ auth()->user()->name }}</span>
<form action="{{ route('logout') }}" method="POST" style="display:inline">
@csrf
<button type="submit" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</button>
</form>
</div>
</nav>

<!-- MAIN -->
<div class="main">

<div class="page-head">
<a href="{{ route('dashboard') }}" class="back">← Kembali</a>
<h1 class="title">Edit Profil</h1>
</div>

<div class="card">

<!-- HEADER PROFILE -->
<div class="profile-top">

<!-- ✅ AVATAR DENGAN UPLOAD -->
<div class="avatar-wrapper">
@if(auth()->user()->avatar)
<img src="{{ asset('storage/' . auth()->user()->avatar) }}"
        alt="Avatar"
        class="avatar"
        id="avatarPreview">
@else
<div class="avatar-default" id="avatarPreview">
<i class="fas fa-user"></i>
</div>
@endif

<label for="avatarInput" class="upload-btn" title="Ganti foto">
<i class="fas fa-camera"></i>
</label>
</div>

<div class="name">{{ auth()->user()->name }}</div>
<div class="email">{{ auth()->user()->email }}</div>

</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-error">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="alert alert-error">
@foreach($errors->all() as $error)
<div>{{ $error }}</div>
@endforeach
</div>
@endif

<!-- FORM -->
<div class="form">

<!-- ✅ PENTING: enctype="multipart/form-data" -->
<form id="formProfile" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

<!-- Input file hidden, di-trigger oleh icon camera -->
<input type="file" name="avatar" id="avatarInput" accept="image/jpeg,image/png,image/jpg">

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

<div class="file-info">
<i class="fas fa-info-circle"></i> Format: JPG/PNG, maksimal 2MB. Klik icon <i class="fas fa-camera"></i> di foto untuk ganti.
</div>

<div class="actions">
<button type="submit" class="btn-save">
💾 Simpan Perubahan
</button>

<a href="{{ route('password.change') }}" class="btn-pass">
<i class="fas fa-lock"></i> Ubah Password
</a>
</div>

</form>

</div>
</div>
</div>

<script>
// ✅ Preview foto sebelum submit
document.getElementById('avatarInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Validasi ukuran (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('File terlalu besar! Maksimal 2MB.');
            this.value = '';
            return;
        }
        
        // Preview
        const reader = new FileReader();
        reader.onload = function(e) {
            let preview = document.getElementById('avatarPreview');
            
            // Kalo sebelumnya div (default), ganti jadi img
            if (preview.tagName === 'DIV') {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'avatar';
                img.id = 'avatarPreview';
                img.alt = 'Avatar';
                preview.parentNode.replaceChild(img, preview);
            } else {
                preview.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }
});

// Notif sukses
@if(session('success'))
    const notif = document.getElementById('notif');
    notif.style.display = 'block';
    setTimeout(() => {
        notif.style.display = 'none';
    }, 3000);
@endif
</script>

</body>
</html>