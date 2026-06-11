<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Bukti Pembayaran - Memoria Co.</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Arial, sans-serif; }
        body { background: #f8f9fc; color: #1f2937; padding: 40px 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .upload-card { background: white; max-width: 500px; width: 100%; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #e5e7eb; }
        .logo { font-size: 24px; font-weight: bold; color: #6D4AFF; text-align: center; margin-bottom: 30px; }
        h1 { font-size: 22px; color: #111827; font-weight: 700; margin-bottom: 5px; text-align: center; }
        .sub { font-size: 14px; color: #6b7280; text-align: center; margin-bottom: 25px; }
        .info-box { background: #f0fdf4; border-left: 4px solid #10b981; padding: 15px; border-radius: 8px; margin-bottom: 25px; }
        .info-box label { font-size: 12px; color: #15803d; font-weight: 600; text-transform: uppercase; }
        .info-box .price { font-size: 24px; font-weight: 800; color: #166534; margin-top: 2px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; color: #374151; margin-bottom: 8px; }
        .form-group input[type="text"] { width: 100%; padding: 12px; border: 1px solid #d1d5db; border-radius: 8px; outline: none; font-size: 15px; transition: border-color 0.2s; }
        .form-group input[type="text"]:focus { border-color: #6D4AFF; }
        .file-input-wrapper { border: 2px dashed #d1d5db; padding: 20px; border-radius: 8px; text-align: center; background: #fafafa; cursor: pointer; position: relative; }
        .file-input-wrapper:hover { border-color: #6D4AFF; }
        .file-input-wrapper input[type="file"] { position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .btn-submit { background: #6D4AFF; color: white; border: none; width: 100%; padding: 14px; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; box-shadow: 0 4px 12px rgba(109, 74, 255, 0.2); margin-top: 10px; transition: all 0.2s; }
        .btn-submit:hover { background: #5b3be6; transform: translateY(-1px); }
    </style>
</head>
<body>

<div class="upload-card">
    <div class="logo">Memoria Co.</div>
    <h1>Upload Bukti Pembayaran</h1>
    <p class="sub">Booking ID: <strong>#{{ $booking->id }}</strong></p>

    <div class="info-box">
        <label>Total Yang Harus Ditransfer:</label>
        <div class="price">Rp {{ number_format($booking->total_price ?? $booking->price ?? 0, 0, ',', '.') }}</div>
    </div>

    <form action="/payment/store" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
        <input type="hidden" name="total" value="{{ $booking->total_price ?? $booking->price ?? 0 }}">

        <div class="form-group">
            <label>Nama Bank Anda</label>
            <input type="text" name="bank_name" placeholder="Contoh: BCA, Mandiri, BRI" required>
        </div>

        <div class="form-group">
            <label>Nama Pemilik Rekening</label>
            <input type="text" name="account_name" placeholder="Nama sesuai di buku tabungan/ATM" required>
        </div>

        <div class="form-group">
            <label>Upload Bukti Transfer (Gambar)</label>
            <div class="file-input-wrapper">
                <span style="color: #6b7280; font-size: 14px;">📂 Klik di sini untuk memilih file gambar</span>
                <input type="file" name="proof" accept="image/*" required onchange="this.previousElementSibling.innerText = '✓ ' + this.files[0].name; this.previousElementSibling.style.color = '#10b981';">
            </div>
        </div>

        <button type="submit" class="btn-submit">
            Kirim Konfirmasi Pembayaran
        </button>
    </form>
</div>

</body>
</html>