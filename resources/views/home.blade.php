<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMANTAN - Sistem Informasi Pengelolaan Inventaris</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: all 0.3s ease;
            background: transparent;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.1);
            padding: 15px 5%;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.2rem;
            color: white;
            text-decoration: none;
        }

        .navbar.scrolled .logo {
            color: #166534;
        }

        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
        }

        .nav-links {
            display: flex;
            gap: 40px;
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: rgba(255,255,255,0.9);
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s;
        }

        .navbar.scrolled .nav-links a {
            color: #374151;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 10px 24px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.5);
        }

        .navbar.scrolled .btn-outline {
            color: #16a34a;
            border-color: #16a34a;
        }

        .btn-primary {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
        }

        /* Hero Section */
        .hero {
            min-height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            overflow: hidden;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(22, 101, 52, 0), rgba(20, 83, 45, 0.5)),
                        url('images/bac.jpg') center/cover;
            z-index: -2;
        }

        .hero-content {
            padding: 0 5%;
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-text {
            color: white;
            animation: slideInLeft 1s ease;
        }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            margin-bottom: 25px;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .badge i {
            color: #fbbf24;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 25px;
        }

        .hero h1 span {
            color: #fbbf24;
        }

        .hero p {
            font-size: 1.1rem;
            line-height: 1.8;
            opacity: 0.9;
            margin-bottom: 35px;
            max-width: 500px;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn-white {
            background: white;
            color: #166534;
            padding: 15px 35px;
        }

        .btn-white:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .btn-large {
            padding: 15px 35px;
            font-size: 1rem;
        }

        /* Hero Visual */
        .hero-visual {
            position: relative;
            animation: slideInRight 1s ease;
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .dashboard-preview {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 30px;
            border: 1px solid rgba(255,255,255,0.2);
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
            position: relative;
        }

        .preview-header {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
        }

        .dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }
        .dot-red { background: #ef4444; }
        .dot-yellow { background: #eab308; }
        .dot-green { background: #22c55e; }

        .preview-content {
            background: rgba(255,255,255,0.95);
            border-radius: 20px;
            padding: 25px;
            color: #1f2937;
        }

        .chart-placeholder {
            height: 150px;
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .chart-bars {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            height: 100px;
        }

        .bar {
            width: 30px;
            background: #16a34a;
            border-radius: 5px 5px 0 0;
            animation: growBar 2s ease infinite alternate;
        }

        .bar:nth-child(1) { height: 60%; animation-delay: 0s; }
        .bar:nth-child(2) { height: 80%; animation-delay: 0.2s; }
        .bar:nth-child(3) { height: 45%; animation-delay: 0.4s; }
        .bar:nth-child(4) { height: 90%; animation-delay: 0.6s; }
        .bar:nth-child(5) { height: 70%; animation-delay: 0.8s; }

        @keyframes growBar {
            from { transform: scaleY(0.8); }
            to { transform: scaleY(1); }
        }

        .preview-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .preview-stat {
            background: #f0fdf4;
            padding: 15px;
            border-radius: 12px;
            text-align: center;
        }

        .preview-stat i {
            color: #16a34a;
            font-size: 1.5rem;
            margin-bottom: 8px;
        }

        .preview-stat-value {
            font-weight: 700;
            font-size: 1.2rem;
            color: #166534;
        }

        .preview-stat-label {
            font-size: 0.8rem;
            color: #6b7280;
        }

        /* Floating Cards */
        .float-card {
            position: absolute;
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 12px;
            animation: floatCard 3s ease-in-out infinite;
        }

        .float-card-1 {
            top: -30px;
            right: -20px;
        }

        .float-card-2 {
            bottom: 50px;
            left: -40px;
            animation-delay: 1.5s;
        }

        @keyframes floatCard {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .float-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .float-text {
            font-weight: 600;
            color: #1f2937;
            font-size: 0.9rem;
        }

        .float-sub {
            font-size: 0.75rem;
            color: #6b7280;
        }

        /* Features Section */
        .features {
            padding: 100px 5%;
            background: white;
        }

        .section-header {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 60px;
        }

        .section-tag {
            display: inline-block;
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            color: #16a34a;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        .section-title {
            font-size: 2.5rem;
            color: #1f2937;
            margin-bottom: 15px;
            font-weight: 700;
        }

        .section-subtitle {
            color: #6b7280;
            font-size: 1.1rem;
            line-height: 1.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            padding: 40px 30px;
            border-radius: 24px;
            border: 1px solid #e5e7eb;
            transition: all 0.4s ease;
            text-align: center;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            border-color: transparent;
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #dcfce7, #bbf7d0);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #16a34a;
            margin: 0 auto 25px;
        }

        .feature-title {
            font-size: 1.3rem;
            color: #1f2937;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .feature-desc {
            color: #6b7280;
            line-height: 1.7;
            font-size: 0.95rem;
        }

        /* GALERI ALAT - SIMPLE & CLEAN */
        .tools-gallery {
            padding: 100px 5%;
            background: #f8fafc;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }

        .gallery-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            aspect-ratio: 4/3;
            background: #e5e7eb;
        }

        .gallery-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 30px 20px 20px;
            color: white;
        }

        .gallery-name {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
        }

        @media (max-width: 768px) {
            .gallery-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 480px) {
            .gallery-grid {
                grid-template-columns: 1fr;
            }
        }

        /* About Section */
        .about {
            padding: 100px 5%;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        }

        .about-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
        }

        .about-image {
            position: relative;
        }

        .about-img-main {
            width: 100%;
            border-radius: 30px;
            box-shadow: 0 25px 50px rgba(0,0,0,0.15);
            position: relative;
            z-index: 2;
        }

        .about-shape {
            position: absolute;
            width: 100%;
            height: 100%;
            background: #16a34a;
            border-radius: 30px;
            top: 30px;
            left: 30px;
            z-index: 1;
            opacity: 0.2;
        }

        .experience-badge {
            position: absolute;
            bottom: -20px;
            right: -20px;
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            text-align: center;
            z-index: 3;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .exp-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #16a34a;
            display: block;
        }

        .exp-text {
            font-size: 0.9rem;
            color: #6b7280;
            font-weight: 500;
        }

        .about-content h2 {
            font-size: 2.5rem;
            color: #1f2937;
            margin-bottom: 25px;
            line-height: 1.3;
        }

        .about-content p {
            color: #6b7280;
            line-height: 1.8;
            margin-bottom: 20px;
            font-size: 1.05rem;
        }

        .about-list {
            list-style: none;
            margin: 30px 0;
        }

        .about-list li {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            color: #1f2937;
            font-weight: 500;
        }

        .about-list i {
            width: 30px;
            height: 30px;
            background: #16a34a;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }

        /* CTA Section */
        .cta {
            padding: 100px 5%;
            background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .cta-container {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            color: white;
            position: relative;
            z-index: 1;
        }

        .cta h2 {
            font-size: 3rem;
            margin-bottom: 20px;
            font-weight: 800;
        }

        .cta p {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 40px;
            line-height: 1.8;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-cta {
            background: white;
            color: #16a34a;
            padding: 18px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
        }

        .btn-cta:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
        }

        .btn-cta-outline {
            background: transparent;
            color: white;
            border: 2px solid rgba(255,255,255,0.5);
        }

        .btn-cta-outline:hover {
            background: white;
            color: #16a34a;
        }

        /* Footer */
        footer {
            background: #0f172a;
            color: white;
            padding: 60px 5% 30px;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 60px;
            margin-bottom: 50px;
        }

        .footer-brand h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .footer-brand p {
            color: #94a3b8;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: #22c55e;
            transform: translateY(-3px);
        }

        .footer-links h4 {
            font-size: 1.1rem;
            margin-bottom: 25px;
            color: white;
        }

        .footer-links ul {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .footer-links a:hover {
            color: #22c55e;
            padding-left: 5px;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 30px;
            text-align: center;
            color: #64748b;
            font-size: 0.9rem;
        }

        @media (max-width: 968px) {
            .hero-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero-visual {
                display: none;
            }

            .about-container {
                grid-template-columns: 1fr;
                gap: 50px;
            }
            
            .footer-content {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
            
            .cta h2 {
                font-size: 2rem;
            }
        }

        @media (max-width: 640px) {
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .social-links {
                justify-content: center;
            }

            .nav-links {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <a href="#" class="logo">
            <div class="logo-icon" style="background: transparent; padding: 0;">
                <img src="{{ asset('images/logo1.png') }}" alt="SIMANTAN Logo" style="width: 45px; height: 45px; border-radius: 12px; object-fit: cover;">
            </div>
            <span>GAPOKTAN FADILAH</span>
        </a>
        
        <ul class="nav-links">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#features">Fitur</a></li>
            <li><a href="#alat">Alat</a></li>
            <li><a href="#about">Tentang</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
        
        <div class="nav-buttons">
            @guest
                <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
            @endguest
            
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-white">Dashboard</a>
            @endauth
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-bg"></div>
        
        <div class="hero-content">
            <div class="hero-text">
                <div class="badge">
                    <i class="fas fa-award"></i>
                    Desa Randusari Terdepan
                </div>
                
                <h1>Sistem Informasi Pengelolaan <span>Inventaris</span> dan <span>Monitoring</span></h1>
                
                <p>Mendukung transparansi dan efisiensi pengelolaan alat pertanian untuk kemajuan masyarakat Desa Randusari melalui teknologi digital terintegrasi.</p>
                
                <div class="hero-buttons">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-white btn-large">
                            <i class="fas fa-rocket"></i> Akses Sistem
                        </a>
                    @endguest
                    
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-white btn-large">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    @endauth
                    
                    <a href="#features" class="btn btn-outline btn-large">
                        <i class="fas fa-play-circle"></i> Pelajari Lebih
                    </a>
                </div>
            </div>
            
            <div class="hero-visual">
                <div class="dashboard-preview">
                    <div class="preview-header">
                        <div class="dot dot-red"></div>
                        <div class="dot dot-yellow"></div>
                        <div class="dot dot-green"></div>
                    </div>
                    <div class="preview-content">
                        <div class="chart-placeholder">
                            <div class="chart-bars">
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                            </div>
                        </div>
                        <div class="preview-stats">
                            <div class="preview-stat">
                                <i class="fas fa-tractor"></i>
                                <div class="preview-stat-value">25</div>
                                <div class="preview-stat-label">Alat Siap</div>
                            </div>
                            <div class="preview-stat">
                                <i class="fas fa-users"></i>
                                <div class="preview-stat-value">99</div>
                                <div class="preview-stat-label">Peminjam</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="float-card float-card-1">
                        <div class="float-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <div>
                            <div class="float-text">Peminjaman</div>
                            <div class="float-sub">Disetujui</div>
                        </div>
                    </div>
                    
                    <div class="float-card float-card-2">
                        <div class="float-icon">
                            <i class="fas fa-bell"></i>
                        </div>
                        <div>
                            <div class="float-text">Notifikasi</div>
                            <div class="float-sub">3 Pesan Baru</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="section-header">
            <div class="section-tag">Fitur Unggulan</div>
            <h2 class="section-title">Kelola Pertanian Lebih Mudah</h2>
            <p class="section-subtitle">SIMANTAN hadir dengan berbagai fitur canggih untuk memudahkan pengelolaan inventaris dan monitoring pertanian di desa Anda.</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3 class="feature-title">Inventaris Digital</h3>
                <p class="feature-desc">Catat dan kelola seluruh aset pertanian secara digital dengan sistem kode QR untuk tracking yang lebih akurat.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h3 class="feature-title">Peminjaman Online</h3>
                <p class="feature-desc">Ajukan peminjaman alat pertanian kapan saja dan dimana saja tanpa perlu datang ke kantor gapoktan.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="feature-title">Monitoring Real-time</h3>
                <p class="feature-desc">Pantau status peminjaman, kondisi alat, dan statistik penggunaan secara real-time melalui dashboard.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">Transparansi Penuh</h3>
                <p class="feature-desc">Seluruh transaksi dan penggunaan aset tercatat rapi dan dapat diakses oleh anggota gapoktan.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3 class="feature-title">Akses Mobile</h3>
                <p class="feature-desc">Aplikasi responsif yang dapat diakses melalui smartphone, tablet, maupun komputer desktop.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <h3 class="feature-title">Laporan Otomatis</h3>
                <p class="feature-desc">Generate laporan penggunaan aset, peminjaman, dan maintenance secara otomatis dalam format PDF.</p>
            </div>
        </div>
    </section>

    <!-- GALERI ALAT - SIMPLE -->
    <section class="tools-gallery" id="alat">
        <div class="section-header">
            <div class="section-tag">Inventaris Kami</div>
            <h2 class="section-title">Alat Pertanian Tersedia</h2>
            <p class="section-subtitle">Berbagai peralatan modern siap pakai untuk mendukung produktivitas pertanian Anda.</p>
        </div>

        <div class="gallery-grid">
            <!-- Foto 1 -->
            <div class="gallery-item">
                <img src="{{ asset('images/traktor roda 2.jpg') }}" alt="Traktor Roda 4">
                <div class="gallery-overlay">
                    <h3 class="gallery-name">Traktor Roda 2</h3>
                </div>
            </div>

            <!-- Foto 2 -->
            <div class="gallery-item">
                <img src="{{ asset('images/traktor roda 4.jpg') }}" alt="Hand Traktor">
                <div class="gallery-overlay">
                    <h3 class="gallery-name">Traktor Roda 4</h3>
                </div>
            </div>

            <!-- Foto 3 -->
            <div class="gallery-item">
                <img src="{{ asset('images/komben.jpg') }}" alt="Pompa Air">
                <div class="gallery-overlay">
                    <h3 class="gallery-name">Komben</h3>
                </div>
            </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-container">
            <div class="about-image">
                <img src="{{ asset('images/desa.jpg') }}" alt="DESA RADUSARY" class="about-img-main">
                <div class="about-shape"></div>
                <div class="experience-badge">
                    <span class="exp-number">5+</span>
                    <span class="exp-text">Tahun<br>Pengalaman</span>
                </div>
            </div>
            
            <div class="about-content">
                <div class="section-tag">Tentang Kami</div>
                <h2>GAPOKTAN Fadhilah Desa Randusari</h2>
                <p>Gabungan Kelompok Tani (GAPOKTAN) Fadhilah adalah organisasi petani yang berdedikasi untuk meningkatkan kesejahteraan masyarakat Desa Randusari melalui pengelolaan pertanian yang modern dan transparan.</p>
                <p>Dengan SIMANTAN, kami menghadirkan solusi digital untuk mengatasi tantangan pengelolaan inventaris pertanian yang selama ini dilakukan secara manual.</p>
                
                <ul class="about-list">
                    <li><i class="fas fa-check"></i> Terdaftar resmi di Dinas Pertanian</li>
                    <li><i class="fas fa-check"></i> Memiliki 6 kelompok tani aktif</li>
                    <li><i class="fas fa-check"></i> Menangani 250+ hektar lahan pertanian</li>
                    <li><i class="fas fa-check"></i> Berpengalaman sejak 2019</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta" id="contact">
        <div class="cta-container">
            <h2>Siap Bergabung dengan SiMANTAN?</h2>
            <p>Daftarkan diri Anda sekarang dan nikmati kemudahan mengelola inventaris pertanian bersama GAPOKTAN Fadhilah Desa Randusari.</p>
            <div class="cta-buttons">
                @guest
                    <a href="{{ route('register') }}" class="btn-cta">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn-cta btn-cta-outline">
                        <i class="fas fa-sign-in-alt"></i> Masuk Akun
                    </a>
                @endguest
                
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-cta">
                        <i class="fas fa-tachometer-alt"></i> Ke Dashboard
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <h3><i class="fas fa-leaf"></i> SiMANTAN</h3>
                <p>Sistem Informasi Pengelolaan Inventaris dan Monitoring untuk GAPOKTAN Fadhilah Desa Randusari. Mendukung transparansi dan efisiensi pertanian modern.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fas fa-envelope"></i></a>
                </div>
            </div>
            
            <div class="footer-links">
                <h4>Menu</h4>
                <ul>
                    <li><a href="#home"><i class="fas fa-chevron-right"></i> Beranda</a></li>
                    <li><a href="#features"><i class="fas fa-chevron-right"></i> Fitur</a></li>
                    <li><a href="#alat"><i class="fas fa-chevron-right"></i> Alat</a></li>
                    <li><a href="#about"><i class="fas fa-chevron-right"></i> Tentang</a></li>
                    <li><a href="#contact"><i class="fas fa-chevron-right"></i> Kontak</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Layanan</h4>
                <ul>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Peminjaman Alat</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Inventaris</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Laporan</a></li>
                    <li><a href="#"><i class="fas fa-chevron-right"></i> Monitoring</a></li>
                </ul>
            </div>
            
            <div class="footer-links">
                <h4>Kontak</h4>
                <ul>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> Desa Randusari</a></li>
                    <li><a href="#"><i class="fas fa-phone"></i> +62 812-3456-7890</a></li>
                    <li><a href="#"><i class="fas fa-envelope"></i> info@simantan.id</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2026 SiMANTAN - GAPOKTAN Fadhilah Desa Randusari. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>