@extends('admin.layouts.app')

@section('content')

<div class="topbar-dashboard" style="margin-bottom: 25px;">
    <h2 style="color: #111827; font-size: 24px; font-weight: 700; margin: 0;">Dashboard Utama Admin</h2>
</div>

<div class="main-dashboard-card">

    <div class="welcome-box">
        <h1>Selamat Datang Admin Vendor Photobooth 📸</h1>
        <p>Pantau seluruh aktivitas ringkasan bisnis, konfirmasi pembayaran, dan jadwal operasional booking dari satu panel kendali ini.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Total Booking</h3>
            <h1>{{ $totalBooking }}</h1>
        </div>

        <div class="stat-card">
            <h3>Total Pembayaran</h3>
            <h1>{{ $totalPayment }}</h1>
        </div>

        <div class="stat-card">
            <h3>Total Omzet</h3>
            <h1 class="omzet-text">
                Rp {{ number_format($totalOmzet, 0, ',', '.') }}
            </h1>
        </div>
    </div>

    <div class="menu-grid">
        <a href="/packages" class="menu-card">
            <span class="icon">📦</span> Kelola Paket Photobooth
        </a>

        <a href="/bookings" class="menu-card">
            <span class="icon">📋</span> Data Booking Pesanan
        </a>

        <a href="/payments" class="menu-card">
            <span class="icon">💳</span> Verifikasi Pembayaran Masuk
        </a>

        <a href="/reports" class="menu-card">
            <span class="icon">📊</span> Cetak Laporan Finansial PDF
        </a>
    </div>

    <div class="upcoming-table-section">
        <h2>📅 Jadwal Booking Terdekat</h2>
        
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Tanggal Acara</th>
                    <th>Jam Sesi</th>
                    <th>Nama Pelanggan</th>
                    <th>Lokasi Penempatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($upcomingBookings as $booking)
                <tr>
                    <td><strong style="color: #111827;">{{ $booking->event_date }}</strong></td>
                    <td>
                        <span class="badge-time">{{ $booking->event_time }}</span>
                    </td>
                    <td>{{ $booking->customer_name }}</td>
                    <td style="color: #4b5563;">📍 {{ $booking->location }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #9ca3af; padding: 30px;">
                        Belum ada jadwal booking terdekat untuk minggu ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

<style>
    .main-dashboard-card {
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,.03);
        border: 1px solid #e5e7eb;
    }

    .welcome-box h1 {
        font-size: 28px;
        color: #111827;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .welcome-box p {
        color: #6b7280;
        margin-bottom: 35px;
        font-size: 15px;
    }

    /* Merubah susunan grid menjadi 3 kolom pasca penghapusan pelanggan */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-bottom: 35px;
    }

    .stat-card {
        background: #f8fafc;
        padding: 30px 20px;
        border-radius: 16px;
        text-align: center;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
    }

    .stat-card h3 {
        margin-bottom: 8px;
        color: #4b5563;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-card h1 {
        font-size: 36px;
        color: #6D4AFF;
        font-weight: 800;
    }

    .stat-card h1.omzet-text {
        font-size: 30px;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 45px;
    }

    .menu-card {
        display: flex;
        align-items: center;
        background: #f3efff;
        padding: 22px 28px;
        border-radius: 14px;
        text-decoration: none;
        font-weight: 700;
        color: #6D4AFF;
        font-size: 15px;
        border: 1px solid #e1d5ff;
        transition: all 0.2s ease;
    }

    .menu-card .icon {
        margin-right: 12px;
        font-size: 20px;
    }

    .menu-card:hover {
        background: #e9e2ff;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(109, 74, 255, 0.08);
    }

    /* Styling Tampilan Tabel Jadwal Terdekat */
    .upcoming-table-section {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #e5e7eb;
        padding: 25px;
    }

    .upcoming-table-section h2 {
        font-size: 18px;
        color: #111827;
        font-weight: 700;
        margin-bottom: 15px;
    }

    .modern-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .modern-table th {
        background: #f9fafb;
        padding: 14px 20px;
        color: #4b5563;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        border-bottom: 2px solid #e5e7eb;
    }

    .modern-table td {
        padding: 16px 20px;
        border-bottom: 1px solid #f3f4f6;
        font-size: 14px;
        color: #374151;
    }

    .modern-table tr:last-child td {
        border-bottom: none;
    }

    .badge-time {
        background: #eff6ff;
        color: #1e40af;
        padding: 4px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 13px;
    }
</style>

@endsection