<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memoria Co. - Abadikan Momen Spesial Anda</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background: #f8f9fc;
            color: #111827;
            padding-top: 80px; /* Jarak aman karena navbar posisi fixed */
        }

        /* NAVBAR PREMIUM FIXED */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            padding: 18px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 15px rgba(0,0,0,.04);
            border-bottom: 1px solid #f3f4f6;
        }

        .logo {
            font-size: 26px;
            font-weight: 800;
            color: #6D4AFF;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .menu a {
            text-decoration: none;
            color: #4b5563;
            font-weight: 600;
            font-size: 15px;
            margin-left: 30px;
            transition: color 0.2s;
        }

        .menu a:hover {
            color: #6D4AFF;
        }

        .login-btn {
            background: #6D4AFF;
            color: white !important;
            padding: 10px 22px;
            border-radius: 10px;
            box-shadow: 0 4px 14px rgba(109, 74, 255, 0.2);
            transition: all 0.2s !important;
        }

        .login-btn:hover {
            background: #5b3be6;
            transform: translateY(-1px);
        }

        /* HERO SECTION LUXURY */
        .hero {
            padding: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, #ffffff 0%, #f5f3ff 100%);
            min-height: 80vh;
            gap: 40px;
        }

        .hero-text {
            width: 50%;
        }

        .hero-text h1 {
            font-size: 48px;
            color: #111827;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -1px;
        }

        .hero-text h1 span {
            color: #6D4AFF;
            display: block;
            margin-top: 5px;
        }

        .hero-text p {
            color: #4b5563;
            font-size: 16px;
            line-height: 1.8;
        }

        .hero-btn {
            display: inline-block;
            margin-top: 30px;
            background: #6D4AFF;
            color: white;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 6px 20px rgba(109, 74, 255, 0.25);
            transition: all 0.2s;
        }

        .hero-btn:hover {
            background: #5b3be6;
            transform: translateY(-2px);
        }

        .hero-image {
            width: 45%;
            display: flex;
            justify-content: center;
        }

        /* Efek Lembaran Foto Miring Estetik */
        .hero-image-box {
            width: 100%;
            max-width: 400px;
            height: 480px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.06);
            border: 8px solid white;
            background: #e5e7eb;
            overflow: hidden;
            transform: rotate(2.5deg);
            transition: transform 0.3s ease;
        }

        .hero-image-box:hover {
            transform: rotate(0deg) scale(1.02);
        }

        .hero-image-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* DAFTAR HARGA PAKET */
        .section {
            padding: 90px 80px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-size: 32px;
            color: #111827;
            font-weight: 800;
        }

        .cards {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            background: white;
            width: 340px;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 4px 20px rgba(0,0,0,.04);
            border: 1px solid #e5e7eb;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(109, 74, 255, 0.08);
        }

        .card h3 {
            color: #111827;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .price {
            font-size: 28px;
            color: #6D4AFF;
            margin-bottom: 15px;
            font-weight: 800;
        }

        .duration-badge {
            background: #eff6ff;
            color: #1e40af;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 10px;
        }

        .detail-btn {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 12px;
            background: #6D4AFF;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 14px;
            transition: background 0.2s;
        }

        .detail-btn:hover {
            background: #5b3be6;
        }

        footer {
            background: #111827;
            color: #9ca3af;
            text-align: center;
            padding: 30px;
            font-size: 14px;
            border-top: 1px solid #1f2937;
        }

        /* RESPONSIF HP */
        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; }
            .menu a { margin-left: 15px; font-size: 14px; }
            .hero { flex-direction: column; padding: 40px 20px; text-align: center; }
            .hero-text { width: 100%; }
            .hero-text h1 { font-size: 32px; }
            .hero-image { width: 100%; margin-top: 30px; }
            .hero-image-box { height: 360px; transform: rotate(0); }
            .section { padding: 60px 20px; }
        }
    </style>
</head>

<body>

@if(session('success'))
<div style="max-width:1140px; margin:20px auto; background:#dcfce7; color:#166534; padding:15px 20px; border-radius:12px; font-weight:bold; box-shadow:0 2px 10px rgba(0,0,0,.05);">
    ✅ {{ session('success') }}
</div>
@endif

<nav class="navbar">
    <a href="/" class="logo">📸 Memoria Co.</a>
    <div class="menu">
        <a href="/">Beranda</a>
        <a href="#paket-section">Pilihan Paket</a>
        <a href="/login" class="login-btn">Login Admin</a>
    </div>
</nav>

<header class="hero">
    <div class="hero-text">
        <h1>
            Abadikan Momen Spesial
            <span>Bersama Photobooth Kami</span>
        </h1>
        <p>
            Layanan photobooth kilat, instan, dan premium untuk berbagai kemeriahan pesta Anda. Cetak kegembiraan tak terbatas bersama para sahabat dengan kualitas jepretan studio terbaik!
        </p>
        <a href="#paket-section" class="hero-btn">Pesan Paket Sekarang</a>
    </div>

    <div class="hero-image">
        <div class="hero-image-box">
            <img src="{{ asset('img/hero-photobooth.png') }}" alt="Keseruan Acara Photobooth">
        </div>
    </div>
</header>

<section class="section" id="paket-section">
    <div class="section-title">
        <h2>Pilihan Paket Photobooth Resmi</h2>
    </div>

    <div class="cards">
        @foreach($packages as $package)
        <div class="card">
            <div>
                <h3>{{ $package->name }}</h3>
                <div class="price">
                    Rp {{ number_format($package->price,0,',','.') }}
                </div>
                <span class="duration-badge">
                    ⏱ Durasi Sesi: {{ $package->duration }} Jam
                </span>
            </div>
            <a href="/package/{{ $package->id }}" class="detail-btn">
                Lihat Keuntungan Detail
            </a>
        </div>
        @endforeach
    </div>
</section>

<footer>
    © 2026 Memoria Co. Booking System • All Rights Reserved.
</footer>

</body>
</html>