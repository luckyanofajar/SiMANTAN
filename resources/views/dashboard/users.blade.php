<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data User - SIMANTAN</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:#f0fdf4;
}

/* NAVBAR */
.navbar{
    background:linear-gradient(135deg,#166534,#15803d);
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:fixed;
    width:100%;
    top:0;
    z-index:1000;
}

.navbar-brand{
    display:flex;
    align-items:center;
    gap:12px;
    text-decoration:none;
    color:white;
    font-size:1.3rem;
    font-weight:700;
}

.navbar-brand img{
    width:42px;
    height:42px;
    border-radius:12px;
    object-fit:cover;
}

.navbar-nav{
    display:flex;
    gap:10px;
}

.navbar-nav a{
    text-decoration:none;
    color:rgba(255,255,255,0.85);
    padding:10px 18px;
    border-radius:12px;
    transition:0.3s;
    font-weight:500;
}

.navbar-nav a:hover,
.navbar-nav a.active{
    background:rgba(255,255,255,0.15);
    color:white;
}

.btn-logout{
    background:rgba(255,255,255,0.15);
    border:none;
    color:white;
    padding:10px 18px;
    border-radius:12px;
    cursor:pointer;
    font-family:'Poppins',sans-serif;
    font-weight:600;
}

/* MAIN */
.main{
    margin-top:100px;
    padding:30px;
}

.container{
    max-width:1300px;
    margin:auto;
}

/* HEADER */
.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    flex-wrap:wrap;
    gap:20px;
}

.page-title{
    font-size:2rem;
    color:#166534;
    font-weight:700;
}

.page-subtitle{
    color:#6b7280;
    margin-top:5px;
}

.user-count{
    background:#16a34a;
    color:white;
    padding:12px 18px;
    border-radius:14px;
    font-weight:700;
}

/* TABLE */
.table-card{
    background:white;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.table-header{
    padding:22px 30px;
    border-bottom:1px solid #f3f4f6;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.table-header h2{
    color:#166534;
    font-size:1.2rem;
}

.user-table{
    width:100%;
    border-collapse:collapse;
}

.user-table th{
    background:#f9fafb;
    color:#6b7280;
    text-align:left;
    padding:18px 25px;
    font-size:0.85rem;
    font-weight:600;
}

.user-table td{
    padding:20px 25px;
    border-bottom:1px solid #f3f4f6;
}

.user-info{
    display:flex;
    align-items:center;
    gap:15px;
}

.avatar{
    width:55px;
    height:55px;
    border-radius:50%;
    object-fit:cover;
}

.avatar-default{
    width:55px;
    height:55px;
    border-radius:50%;
    background:#dcfce7;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#166534;
    font-size:22px;
}

.user-name{
    font-weight:700;
    color:#111827;
    margin-bottom:4px;
}

.user-id{
    color:#9ca3af;
    font-size:0.85rem;
}

.badge{
    padding:7px 14px;
    border-radius:999px;
    font-size:0.75rem;
    font-weight:700;
}

.badge.admin{
    background:#dbeafe;
    color:#1d4ed8;
}

.badge.petani{
    background:#dcfce7;
    color:#166534;
}

.actions{
    display:flex;
    gap:10px;
}

.btn-action{
    width:42px;
    height:42px;
    border:none;
    border-radius:12px;
    color:white;
    cursor:pointer;
    font-size:15px;
}

.btn-reset{
    background:#f59e0b;
}

.btn-delete{
    background:#dc2626;
}

.empty{
    text-align:center;
    padding:50px;
    color:#9ca3af;
}

/* MOBILE */
@media(max-width:900px){

    .table-card{
        overflow-x:auto;
    }

    .user-table{
        min-width:850px;
    }

}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar">

    <a href="{{ route('dashboard') }}" class="navbar-brand">
        <img src="{{ asset('images/logo1.png') }}" alt="Logo">
        <span>SiMANTAN</span>
    </a>

    <div class="navbar-nav">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('alat.index') }}">Alat</a>
        <a href="{{ route('penyewaan.index') }}">Penyewaan</a>
        <a href="{{ route('admin.users') }}" class="active">User</a>
    </div>

    <form action="{{ route('logout') }}" method="POST">
        @csrf

        <button type="submit" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i>
            Logout
        </button>
    </form>

</nav>

<!-- MAIN -->
<div class="main">

<div class="container">

    @if(session('success'))
    <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

    <!-- HEADER -->
    <div class="page-header">

        <div>
            <div class="page-title">
                Data User
            </div>

            <div class="page-subtitle">
                Kelola akun pengguna SIMANTAN
            </div>
        </div>

        <div class="user-count">
            {{ $users->count() }} User
        </div>

    </div>

    <!-- TABLE -->
    <div class="table-card">

        <div class="table-header">

            <h2>
                <i class="fas fa-users"></i>
                Manajemen User
            </h2>

        </div>

        @if($users->count())

        <table class="user-table">

            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th width="140">Action</th>
                </tr>
            </thead>

            <tbody>

                @foreach($users as $user)

                <tr>

                    <td>

                        <div class="user-info">

                            @if($user->avatar)

                                <img src="{{ asset('storage/'.$user->avatar) }}"
                                     class="avatar">

                            @else

                                <div class="avatar-default">
                                    <i class="fas fa-user"></i>
                                </div>

                            @endif

                            <div>

                                <div class="user-name">
                                    {{ $user->name }}
                                </div>

                                <div class="user-id">
                                    ID: {{ $user->id }}
                                </div>

                            </div>

                        </div>

                    </td>

                    <td>
                        {{ $user->email }}
                    </td>

                    <td>
                        {{ $user->phone ?? '-' }}
                    </td>

                    <td>

                        @if($user->role == 'admin')

                            <span class="badge admin">
                                Admin
                            </span>

                        @else

                            <span class="badge petani">
                                Petani
                            </span>

                        @endif

                    </td>

                    <td>

                        <div class="actions">

                            <!-- RESET -->
                            <form action="{{ route('admin.reset.password',$user->id) }}"
                                  method="POST">

                                @csrf

                                <button class="btn-action btn-reset">
                                    <i class="fas fa-key"></i>
                                </button>

                            </form>

                            <!-- DELETE -->
                            <form action="{{ route('admin.delete.user',$user->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin hapus user ini?')">

                                @csrf
                                @method('DELETE')

                                <button class="btn-action btn-delete">
                                    <i class="fas fa-trash"></i>
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

        @else

        <div class="empty">
            Belum ada user
        </div>

        @endif

    </div>

</div>

</div>

</body>
</html>