</html><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; min-height: 100vh; display: flex; background: linear-gradient(135deg, #166534 0%, #15803d 100%); }
        .login-container { display: flex; width: 100%; min-height: 100vh; }
        
        .login-visual {
            flex: 1;
            background: linear-gradient(135deg, rgba(22, 101, 52, 0), rgba(20, 83, 45, 0.85)),
                        url('images/bac.jpg') center/cover;
            display: flex; align-items: center; justify-content: center; padding: 60px; color: white; position: relative;
        }
        .visual-content { max-width: 500px; text-align: center; }
        .visual-content h2 { font-size: 2.5rem; margin-bottom: 20px; }
        .visual-content p { font-size: 1.1rem; opacity: 0.9; line-height: 1.8; margin-bottom: 40px; }
        .v-feature {
            display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding: 15px;
            background: rgba(255,255,255,0.1); border-radius: 12px; backdrop-filter: blur(10px);
        }
        .v-feature i { width: 45px; height: 45px; background: #fbbf24; border-radius: 10px; 
                       display: flex; align-items: center; justify-content: center; color: #166534; font-size: 1.2rem; }
        
        .login-form {
            flex: 1; background: white; display: flex; align-items: center; justify-content: center; padding: 60px;
            overflow-y: auto;
        }
        .form-container { width: 100%; max-width: 450px; }
        .form-header { text-align: center; margin-bottom: 35px; }
        .logo-icon {
            width: 70px; height: 70px; background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 20px; display: flex; align-items: center; justify-content: center;
            color: white; font-size: 2rem; margin: 0 auto 20px;
        }
        .form-header h1 { font-size: 1.8rem; color: #1f2937; margin-bottom: 10px; }
        .form-header p { color: #6b7280; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; color: #374151; font-weight: 500; font-size: 0.95rem; }
        .input-group { position: relative; }
        .input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #9ca3af; }
        .form-control { width: 100%; padding: 14px 15px 14px 45px; border: 2px solid #e5e7eb; 
                       border-radius: 12px; font-size: 1rem; transition: all 0.3s; }
        .form-control:focus { outline: none; border-color: #16a34a; box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1); }
        
        .form-options {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; font-size: 0.9rem;
        }
        .remember-me { display: flex; align-items: center; gap: 8px; color: #4b5563; cursor: pointer; }
        .remember-me input { width: 18px; height: 18px; accent-color: #16a34a; }
        .forgot-link { color: #16a34a; text-decoration: none; font-weight: 500; }
        .forgot-link:hover { text-decoration: underline; }
        
        .btn-login {
            width: 100%; padding: 16px; background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white; border: none; border-radius: 12px; font-size: 1rem; font-weight: 600;
            cursor: pointer; transition: all 0.3s; margin-bottom: 20px;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(22, 163, 74, 0.4); }
        
        /* 🔥 SOCIAL LOGIN STYLES */
        .divider {
            display: flex; align-items: center; margin: 20px 0; color: #9ca3af; font-size: 0.85rem;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #e5e7eb; margin: 0 15px;
        }
        
        .social-login {
            display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px;
        }
        .btn-social {
            display: flex; align-items: center; justify-content: center; gap: 10px;
            padding: 12px; border: 2px solid #e5e7eb; border-radius: 12px; background: white;
            cursor: pointer; transition: all 0.3s; text-decoration: none; color: #374151;
            font-weight: 500; font-size: 0.9rem;
        }
        .btn-social:hover {
            border-color: #16a34a; background: #f0fdf4; transform: translateY(-2px);
        }
        .btn-social i { font-size: 1.2rem; }
        .btn-google i { color: #ea4335; }
        .btn-facebook i { color: #1877f2; }
        
        .form-footer { text-align: center; color: #6b7280; font-size: 0.9rem; }
        .form-footer a { color: #16a34a; text-decoration: none; font-weight: 600; }
        .back-link { display: inline-flex; align-items: center; gap: 8px; margin-top: 15px; 
                     color: #6b7280; text-decoration: none; font-size: 0.9rem; transition: color 0.3s; }
        .back-link:hover { color: #16a34a; }
        
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 8px; 
                      margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 0.9rem; }
        
        @media (max-width: 968px) {
            .login-visual { display: none; }
            .login-form { padding: 40px 30px; }
        }
        @media (max-width: 480px) {
            .social-login { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side -->
        <div class="login-visual">
            <div class="visual-content">
                <h2>Selamat Datang Kembali</h2>
                <p>Masuk ke akun SIMANTAN Anda untuk mengelola inventaris dan peminjaman alat pertanian.</p>
                <div class="visual-features">
                    <div class="v-feature"><i class="fas fa-clipboard-list"></i><span>Kelola inventaris digital</span></div>
                    <div class="v-feature"><i class="fas fa-hand-holding-usd"></i><span>Pinjam alat dengan mudah</span></div>
                    <div class="v-feature"><i class="fas fa-chart-line"></i><span>Monitoring real-time</span></div>
                </div>
            </div>
        </div>

        <!-- Right Side -->
        <div class="login-form">
            <div class="form-container">
                <div class="form-header">
                    <div class="logo-icon" style="background: transparent; padding: 0;">
                        <img src="{{ asset('images/logo1.png') }}" alt="SIMANTAN Logo" style="width: 70px; height: 70px; border-radius: 20px; object-fit: cover;">
                    </div>   
                    <h1>Masuk ke SIMANTAN</h1>
                    <p>Masukkan kredensial Anda</p>
                </div>

                @if(session('error'))
                    <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div style="position: relative; width: 100%;">
                            <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #9ca3af;"></i>
                            <input type="password" name="password" id="password" placeholder="Masukkan password" required 
                                   style="width: 100%; padding: 14px 45px 14px 45px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 1rem;">
                            <i class="fas fa-eye" id="togglePassword" onclick="togglePassword()" 
                               style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #9ca3af; cursor: pointer;"></i>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember"> Ingat saya
                        </label>
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                    </div>

                    <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> Masuk</button>
                </form>

                <div class="form-footer">
                    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
                    <a href="{{ route('home') }}" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke beranda</a>
                </div>
            </div>
        </div>
    </div>

<script>
function togglePassword() {
    var passwordInput = document.getElementById('password');
    var eyeIcon = document.getElementById('togglePassword');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
    }
}
</script>
</body>
</html>