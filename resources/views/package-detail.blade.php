<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Paket - FotoBooth</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background: #f8f9fc;
            color: #1f2937;
            padding-bottom: 60px;
        }

        /* Navbar Minimalis */
        .navbar {
            background: white;
            padding: 20px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
            margin-bottom: 40px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #6D4AFF;
            text-decoration: none;
        }

        .back-link {
            text-decoration: none;
            color: #4b5563;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Container Detail */
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .main-box {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            border: 1px solid #e5e7eb;
            display: flex;
            gap: 50px;
        }

        /* Kolom Kiri: Info Utama */
        .info-column {
            flex: 1.2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .package-badge {
            background: #eff6ff;
            color: #1e40af;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .package-title {
            font-size: 36px;
            color: #111827;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .package-price {
            font-size: 28px;
            color: #6D4AFF;
            font-weight: 800;
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 16px;
            color: #111827;
            font-weight: 700;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .package-desc {
            color: #4b5563;
            line-height: 1.8;
            font-size: 15px;
            margin-bottom: 30px;
        }

        /* Tombol Booking Besar */
        .booking-btn {
            background: #6D4AFF;
            color: white;
            text-align: center;
            text-decoration: none;
            padding: 16px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            display: block;
            box-shadow: 0 6px 20px rgba(109, 74, 255, 0.25);
            transition: all 0.2s ease;
        }

        .booking-btn:hover {
            background: #5b3be6;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(109, 74, 255, 0.35);
        }

        /* Kolom Kanan: Fasilitas */
        .facilities-column {
            flex: 1;
            background: #fafafa;
            border-radius: 16px;
            padding: 30px;
            border: 1px solid #f3f4f6;
        }

        .facility-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .facility-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 15px;
            color: #374151;
            font-weight: 500;
        }

        .check-icon {
            width: 20px;
            height: 20px;
            color: #10b981;
            flex-shrink: 0;
            margin-top: 2px;
        }

        /* Responsif untuk HP */
        @media (max-width: 768px) {
            .navbar { padding: 20px; }
            .main-box { flex-direction: column; padding: 25px; gap: 30px; }
            .package-title { font-size: 28px; }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="/" class="logo">FotoBooth</a>
        <a href="/" class="back-link">← Kembali ke Beranda</a>
    </div>

    <div class="container">
        <div class="main-box">
            
            <div class="info-column">
                <div>
                    <span class="package-badge">Sesi {{ $package->duration }} Jam</span>
                    <h1 class="package-title">{{ $package->name }}</h1>
                    <div class="package-price">Rp {{ number_format($package->price, 0, ',', '.') }}</div>
                    
                    <div class="section-title">Deskripsi Paket</div>
                    <p class="package-desc">
                        {{ $package->description ?? 'Nikmati layanan photobooth premium terbaik untuk mengabadikan momen berharga Anda. Sangat cocok untuk pesta pernikahan, wisuda, perayaan ulang tahun, hingga gathering formal perusahaan.' }}
                    </p>
                </div>

                <a href="/booking/create/{{ $package->id }}" class="booking-btn">
                    Booking Sekarang & Amankan Jadwal
                </a>
            </div>

            <div class="facilities-column">
                <div class="section-title" style="margin-bottom: 20px; color: #4b5563;">Fasilitas Yang Didapat:</div>
                
                <ul class="facility-list">
                    <li class="facility-item">
                        <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Unlimited Cetak Foto Selama Sesi
                    </li>
                    <li class="facility-item">
                        <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Custom Frame Eksklusif (Bisa Request Desain/Nama)
                    </li>
                    <li class="facility-item">
                        <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Softcopy Semua File Foto (Akses Google Drive)
                    </li>
                    <li class="facility-item">
                        <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Crew Standby Full Acara (Ramah & Profesional)
                    </li>
                    <li class="facility-item">
                        <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Pilihan Background Premium / Green Screen
                    </li>
                    <li class="facility-item">
                        <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Properti Foto Lucu & Lengkap (Kacamata, Topeng, Tulisan)
                    </li>
                    <li class="facility-item">
                        <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Album Digital Eksklusif
                    </li>
                    <li class="facility-item">
                        <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Free Video Highlight Acara Singkat
                    </li>
                    <li class="facility-item">
                        <svg class="check-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        Free Transportasi & Akomodasi Dalam Kota
                    </li>
                </ul>
            </div>

        </div>
    </div>

</body>
</html>