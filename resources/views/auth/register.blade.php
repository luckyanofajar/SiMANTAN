<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #166534 0%, #15803d 100%);
        }

        .register-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Left Side - Visual */
        .register-visual {
            flex: 1;
            background: linear-gradient(135deg, rgba(22, 101, 52, 0), rgb(20, 83, 45)),
                        url('images/bac.jpg') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .visual-content {
            max-width: 500px;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .visual-content h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .visual-content p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.8;
            margin-bottom: 40px;
        }

        .visual-features {
            text-align: left;
        }

        .v-feature {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            padding: 15px;
            background: rgba(255,255,255,0.1);
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .v-feature i {
            width: 45px;
            height: 45px;
            background: #fbbf24;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #166534;
            font-size: 1.2rem;
        }

        /* Right Side - Form */
        .register-form {
            flex: 1;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px;
        }

        .form-container {
            width: 100%;
            max-width: 450px;
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            margin: 0 auto 20px;
        }

        .form-header h1 {
            font-size: 1.8rem;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .form-header p {
            color: #6b7280;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .form-control {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #16a34a;
            box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1);
        }

        .btn-register {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(22, 163, 74, 0.4);
        }

        .form-footer {
            text-align: center;
            margin-top: 30px;
            color: #6b7280;
        }

        .form-footer a {
            color: #16a34a;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            color: #6b7280;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .error-text {
            color: #ef4444;
            font-size: 0.85rem;
            margin-top: 5px;
            display: block;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .register-visual {
                display: none;
            }
            
            .register-form {
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Left Side -->
        <div class="register-visual">
            <div class="visual-content">
                <h2>Bergabung dengan SIMANTAN</h2>
                <p>Daftar sekarang dan nikmati kemudahan mengelola inventaris pertanian bersama GAPOKTAN Fadhilah Desa Randusari.</p>
                
                <div class="visual-features">
                    <div class="v-feature">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Kelola inventaris secara digital</span>
                    </div>
                    <div class="v-feature">
                        <i class="fas fa-hand-holding-usd"></i>
                        <span>Pinjam alat dengan mudah</span>
                    </div>
                    <div class="v-feature">
                        <i class="fas fa-chart-line"></i>
                        <span>Monitoring real-time</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side -->
        <div class="register-form">
            <div class="form-container">
                <div class="form-header">
                    <div class="logo-icon" style="background: transparent; padding: 0;">
    <img src="{{ asset('images/logo1.png') }}" alt="SIMANTAN Logo" style="width: 70px; height: 70px; border-radius: 20px; object-fit: cover;">
</div>
                    <h1>Buat Akun Baru</h1>
                    <p>Isi data diri Anda untuk mendaftar</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <div class="input-group">
                            <i class="fas fa-user"></i>
                            <input type="text" name="name" class="form-control" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
                        </div>
                        @error('name')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email" value="{{ old('email') }}" required>
                        </div>
                        @error('email')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon</label>
                        <div class="input-group">
                            <i class="fas fa-phone"></i>
                            <input type="tel" name="phone" class="form-control" placeholder="Masukkan nomor telepon" value="{{ old('phone') }}" required>
                        </div>
                        @error('phone')
                            <span class="error-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
    <label>Alamat</label>
    <div class="input-group">
        <i class="fas fa-map-marker-alt"></i>
        <input type="text" name="alamat" class="form-control" placeholder="Masukkan alamat lengkap" value="{{ old('alamat') }}">
    </div>
    @error('alamat')
        <span class="error-text">{{ $message }}</span>
    @enderror
</div>

                    <!-- Password -->
<div class="form-group">
    <label>Password</label>
    <div style="position: relative; width: 100%;">
        <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #9ca3af;"></i>
        <input type="password" name="password" id="password" placeholder="Minimal 6 karakter" required 
               style="width: 100%; padding: 14px 45px 14px 45px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 1rem;">
        <i class="fas fa-eye" id="togglePassword" onclick="togglePassword('password', 'togglePassword')" 
           style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #9ca3af; cursor: pointer;"></i>
    </div>
    @error('password')
        <span class="error-text">{{ $message }}</span>
    @enderror
</div>

<!-- Konfirmasi Password -->
<div class="form-group">
    <label>Konfirmasi Password</label>
    <div style="position: relative; width: 100%;">
        <i class="fas fa-lock" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #9ca3af;"></i>
        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Ulangi password" required 
               style="width: 100%; padding: 14px 45px 14px 45px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 1rem;">
        <i class="fas fa-eye" id="toggleConfirmPassword" onclick="togglePassword('password_confirmation', 'toggleConfirmPassword')" 
           style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); color: #9ca3af; cursor: pointer;"></i>
    </div>
</div>

                    <button type="submit" class="btn-register">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </button>
                </form>

                <div class="form-footer">
                    <p>Sudah punya akun? <a href="{{ route('login') }}">Login sekarang</a></p>
                    <a href="{{ route('home') }}" class="back-link">
                        <i class="fas fa-arrow-left"></i> Kembali ke beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
    <script>
function togglePassword(inputId, iconId) {
    var passwordInput = document.getElementById(inputId);
    var eyeIcon = document.getElementById(iconId);
    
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