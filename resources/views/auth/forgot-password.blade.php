<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lupa Password - SIMANTAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400 ;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css ">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; min-height: 100vh; display: flex; 
               background: linear-gradient(135deg, #166534 0%, #15803d 100%); align-items: center; justify-content: center; }
        .card {
            background: white; padding: 50px; border-radius: 20px; width: 100%; max-width: 450px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.2); text-align: center;
        }
        .logo-icon {
            width: 70px; height: 70px; background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 20px; display: flex; align-items: center; justify-content: center;
            color: white; font-size: 2rem; margin: 0 auto 20px;
        }
        h1 { color: #1f2937; margin-bottom: 10px; font-size: 1.5rem; }
        p { color: #6b7280; margin-bottom: 30px; }
        .form-group { margin-bottom: 25px; text-align: left; }
        label { display: block; margin-bottom: 8px; color: #374151; font-weight: 500; }
        input {
            width: 100%; padding: 14px; border: 2px solid #e5e7eb; border-radius: 12px;
            font-size: 1rem; transition: all 0.3s;
        }
        input:focus { outline: none; border-color: #16a34a; box-shadow: 0 0 0 4px rgba(22, 163, 74, 0.1); }
        button {
            width: 100%; padding: 16px; background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white; border: none; border-radius: 12px; font-size: 1rem; font-weight: 600;
            cursor: pointer; transition: all 0.3s;
        }
        button:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(22, 163, 74, 0.4); }
        .back-link { display: inline-flex; align-items: center; gap: 8px; margin-top: 25px; 
                     color: #6b7280; text-decoration: none; font-size: 0.9rem; }
        .alert-success { background: #d1fae5; color: #065f46; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 10px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="logo-icon" style="background: transparent; padding: 0;">
    <img src="{{ asset('images/LOGO.png') }}" alt="SIMANTAN Logo" style="width: 70px; height: 70px; border-radius: 20px; object-fit: cover;">
</div>   
        <h1>Lupa Password?</h1>
        <p>Masukkan email Anda dan kami akan kirimkan link untuk reset password.</p>

        @if(session('success'))
            <div class="alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif

        @error('email')
            <div class="alert-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
        @enderror

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email Anda" required autofocus>
            </div>
            <button type="submit"><i class="fas fa-paper-plane"></i> Kirim Link Reset</button>
        </form>

        <a href="{{ route('login') }}" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke login</a>
    </div>
</body>
</html>