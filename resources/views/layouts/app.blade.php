<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIMANTAN</title>
    
    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0fdf4;
        }
        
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
        
        .navbar-brand {
            font-size: 1.3rem;
            font-weight: 700;
            text-decoration: none;
            color: white;
        }
        
        .navbar-nav {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .navbar-nav a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            transition: background 0.3s;
        }
        
        .navbar-nav a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .btn-logout {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
        }
        
        /* Main Content */
        .main-content {
            margin-top: 70px;
            padding: 30px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Alert */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        /* Buttons */
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #16a34a;
            color: white;
        }
        
        .btn-primary:hover {
            background: #15803d;
        }
        
        .btn-secondary {
            background: #e5e7eb;
            color: #374151;
        }
        
        /* Card */
        .card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        
        /* Table */
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .table th {
            background: #f9fafb;
            font-weight: 600;
        }
        
        /* Badge */
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        
        .badge-tersedia { background: #d1fae5; color: #065f46; }
        .badge-disewa { background: #fef3c7; color: #92400e; }
        .badge-pending { background: #fef3c7; color: #92400e; }
        .badge-disetujui { background: #dbeafe; color: #1e40af; }
        .badge-selesai { background: #d1fae5; color: #065f46; }

/* Notifikasi Dropdown Styles */
.notif-dropdown {
    position: relative;
}

#notifPanel::-webkit-scrollbar {
    width: 6px;
}

#notifPanel::-webkit-scrollbar-track {
    background: #f1f1f1;
}

#notifPanel::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.notif-item {
    padding: 14px 18px;
    border-bottom: 1px solid #f3f4f6;
    cursor: pointer;
    transition: background 0.2s;
    display: flex;
    gap: 12px;
    align-items: flex-start;
}

.notif-item:hover {
    background: #f9fafb;
}

.notif-item.unread {
    background: #f0fdf4;
}

.notif-item.unread:hover {
    background: #dcfce7;
}

.notif-icon {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 0.9rem;
}

.notif-icon.reminder {
    background: #d1fae5;
    color: #065f46;
}

.notif-icon.warning {
    background: #fef3c7;
    color: #92400e;
}

.notif-content {
    flex: 1;
    min-width: 0;
}

.notif-title {
    font-weight: 600;
    color: #1f2937;
    font-size: 0.85rem;
    margin-bottom: 3px;
    line-height: 1.3;
}

.notif-message {
    color: #6b7280;
    font-size: 0.8rem;
    line-height: 1.4;
    margin-bottom: 4px;
}

.notif-time {
    color: #9ca3af;
    font-size: 0.75rem;
}

.notif-dot {
    width: 8px;
    height: 8px;
    background: #22c55e;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 6px;
}
    </style>
    
    @stack('styles')
</head>
<body>
    @auth
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="navbar-brand">
            <i class="fas fa-leaf"></i> SIMANTAN
        </a>
        
        <div class="navbar-nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            
            @if(auth()->user()->isAdmin())
                <a href="{{ route('alat.index') }}">Data Barang</a>
            @endif
            
            <a href="{{ route('penyewaan.index') }}">Penyewaan</a>
            
            <!-- 🔥 NOTIFIKASI DROPDOWN -->
            <div class="notif-dropdown" style="position: relative;">
                <button id="notifBtn" style="background: none; border: none; color: white; cursor: pointer; position: relative; padding: 8px; font-size: 1.1rem;">
                    <i class="fas fa-bell"></i>
                    <span id="notifBadge" style="
                        position: absolute;
                        top: 2px;
                        right: 2px;
                        background: #ef4444;
                        color: white;
                        font-size: 0.65rem;
                        padding: 2px 6px;
                        border-radius: 10px;
                        display: none;
                        font-weight: 700;
                        min-width: 18px;
                        text-align: center;
                    ">0</span>
                </button>
                
                <div id="notifPanel" style="
                    display: none;
                    position: absolute;
                    right: -10px;
                    top: 45px;
                    width: 380px;
                    background: white;
                    border-radius: 16px;
                    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
                    z-index: 1001;
                    overflow: hidden;
                ">
                    <div style="padding: 16px 20px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                        <h3 style="font-size: 1rem; color: #1f2937; margin: 0; font-weight: 600;">Notifikasi</h3>
                        <button onclick="markAllRead()" style="background: none; border: none; color: #16a34a; font-size: 0.8rem; cursor: pointer; font-weight: 500;">
                            Tandai semua dibaca
                        </button>
                    </div>
                    <div id="notifList" style="max-height: 420px; overflow-y: auto;">
                        <div style="text-align: center; padding: 40px; color: #9ca3af;">
                            <i class="fas fa-spinner fa-spin" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                    <div style="padding: 12px; text-align: center; border-top: 1px solid #e5e7eb;">
                        <a href="{{ route('notifikasi.all') }}" style="color: #16a34a; text-decoration: none; font-size: 0.9rem; font-weight: 500;">
                            Lihat Semua Notifikasi →
                        </a>
                    </div>
                </div>
            </div>
            
            <span style="opacity: 0.8;">
                <i class="fas fa-user"></i> {{ auth()->user()->name }}
                ({{ auth()->user()->role }})
            </span>
            
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </nav>
    @endauth
    
    <main class="main-content">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>
    
    @stack('scripts')
    <script>
        // =====================
        // NOTIFIKASI SYSTEM
        // =====================
        let notifOpen = false;

        document.getElementById('notifBtn').addEventListener('click', function(e) {
            e.stopPropagation();
            notifOpen = !notifOpen;
            document.getElementById('notifPanel').style.display = notifOpen ? 'block' : 'none';
            if (notifOpen) loadNotifikasi();
        });

        document.addEventListener('click', function(e) {
            if (!e.target.closest('.notif-dropdown')) {
                notifOpen = false;
                document.getElementById('notifPanel').style.display = 'none';
            }
        });

        function loadNotifikasi() {
            fetch('{{ route("notifikasi.index") }}')
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('notifBadge');
                    const list = document.getElementById('notifList');
                    
                    if (data.belum_dibaca > 0) {
                        badge.textContent = data.belum_dibaca > 99 ? '99+' : data.belum_dibaca;
                        badge.style.display = 'block';
                    } else {
                        badge.style.display = 'none';
                    }
                    
                    if (data.notifikasis.length === 0) {
                        list.innerHTML = `
                            <div style="text-align: center; padding: 40px; color: #9ca3af;">
                                <i class="fas fa-bell-slash" style="font-size: 2rem; margin-bottom: 10px; display: block;"></i>
                                <p style="font-size: 0.9rem;">Belum ada notifikasi</p>
                            </div>
                        `;
                        return;
                    }
                    
                    list.innerHTML = data.notifikasis.map(n => `
                        <div class="notif-item ${n.dibaca ? '' : 'unread'}" onclick="markRead(${n.id}, this)">
                            <div class="notif-icon ${n.tipe}">
                                <i class="fas ${n.tipe === 'warning' ? 'fa-exclamation-triangle' : 'fa-bell'}"></i>
                            </div>
                            <div class="notif-content">
                                <div class="notif-title">${n.judul}</div>
                                <div class="notif-message">${n.pesan}</div>
                                <div class="notif-time">${timeAgo(n.created_at)}</div>
                            </div>
                            ${!n.dibaca ? '<div class="notif-dot"></div>' : ''}
                        </div>
                    `).join('');
                })
                .catch(err => {
                    document.getElementById('notifList').innerHTML = `
                        <div style="text-align: center; padding: 30px; color: #9ca3af;">
                            <p>Gagal memuat notifikasi</p>
                        </div>
                    `;
                });
        }

        function markRead(id, el) {
            fetch(`{{ url('/notifikasi') }}/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            }).then(() => {
                el.classList.remove('unread');
                const dot = el.querySelector('.notif-dot');
                if (dot) dot.remove();
                loadNotifikasi();
            }).catch(err => console.error(err));
        }

        function markAllRead() {
            fetch('{{ route("notifikasi.read-all") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            }).then(() => {
                loadNotifikasi();
            }).catch(err => console.error(err));
        }

        function timeAgo(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);
            
            if (seconds < 60) return 'Baru saja';
            const minutes = Math.floor(seconds / 60);
            if (minutes < 60) return `${minutes} menit lalu`;
            const hours = Math.floor(minutes / 60);
            if (hours < 24) return `${hours} jam lalu`;
            const days = Math.floor(hours / 24);
            if (days < 30) return `${days} hari lalu`;
            return date.toLocaleDateString('id-ID');
        }

        // Auto-check notifikasi setiap 30 detik
        document.addEventListener('DOMContentLoaded', () => {
            // Load badge count pertama kali
            fetch('{{ route("notifikasi.index") }}')
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('notifBadge');
                    if (data.belum_dibaca > 0) {
                        badge.textContent = data.belum_dibaca > 99 ? '99+' : data.belum_dibaca;
                        badge.style.display = 'block';
                    }
                });

            // Polling setiap 30 detik
            setInterval(() => {
                if (!notifOpen) {
                    fetch('{{ route("notifikasi.index") }}')
                        .then(res => res.json())
                        .then(data => {
                            const badge = document.getElementById('notifBadge');
                            if (data.belum_dibaca > 0) {
                                badge.textContent = data.belum_dibaca > 99 ? '99+' : data.belum_dibaca;
                                badge.style.display = 'block';
                            } else {
                                badge.style.display = 'none';
                            }
                        });
                }
            }, 30000);
        });
    </script>
    @stack('scripts')
    
</body>
</html>