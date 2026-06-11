@extends('admin.layouts.app')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <h2 style="color: #111827; font-size: 24px; font-weight: 700; margin: 0;">Tambah Paket Photobooth</h2>
    <a href="/packages" style="text-decoration: none; color: #4b5563; background: white; padding: 10px 20px; border-radius: 10px; font-weight: 600; font-size: 14px; border: 1px solid #e5e7eb; transition: all 0.2s;" onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
        ⬅ Kembali ke Daftar
    </a>
</div>

<div class="form-container-card">
    
    <form action="/packages" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Nama Paket Layanan</label>
            <input type="text" id="name" name="name" placeholder="Contoh: Paket Premium Diamond" required autocomplete="off">
        </div>

        <div class="form-row">
            <div class="form-group flex-1">
                <label for="price">Harga Paket (Rupiah)</label>
                <div class="input-price-wrapper">
                    <span class="prefix-rp">Rp</span>
                    <input type="number" id="price" name="price" placeholder="Contoh: 1500000" required>
                </div>
            </div>

            <div class="form-group flex-1">
                <label for="duration">Durasi Sesi (Jam)</label>
                <input type="number" id="duration" name="duration" placeholder="Contoh: 3" min="1" required>
            </div>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Ringkas Paket</label>
            <textarea id="description" name="description" rows="3" placeholder="Jelaskan secara singkat mengenai paket photobooth ini..." required></textarea>
        </div>

        <div class="form-group">
            <label for="facilities">Fasilitas yang Didapatkan</label>
            <p style="font-size: 12px; color: #6b7280; margin-bottom: 6px; font-weight: 500;">💡 Tips: Tuliskan per baris agar tampilan di halaman customer rapi.</p>
            <textarea id="facilities" name="facilities" rows="5" placeholder="Contoh:&#10;• Unlimited Cetak Foto&#10;• Custom Frame Design&#10;• Softcopy Semua Foto via Google Drive&#10;• 2 Orang Crew Standby" required></textarea>
        </div>

        <div style="margin-top: 30px; border-top: 1px solid #f3f4f6; padding-top: 20px; text-align: right;">
            <button type="submit" class="btn-submit-package">
                ✨ Simpan & Publikasikan Paket
            </button>
        </div>

    </form>

</div>

<style>
    .form-container-card {
        background: white;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,.02);
        border: 1px solid #e5e7eb;
        max-width: 800px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-row {
        display: flex;
        gap: 20px;
    }

    .flex-1 {
        flex: 1;
    }

    .form-container-card label {
        display: block;
        font-size: 14px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Styling semua elemen Input & Textarea */
    .form-container-card input[type="text"],
    .form-container-card input[type="number"],
    .form-container-card textarea {
        width: 100%;
        padding: 13px 16px;
        border: 1.5px solid #e5e7eb;
        border-radius: 12px;
        outline: none;
        font-size: 15px;
        color: #111827;
        font-weight: 500;
        background: #fafafa;
        transition: all 0.2s ease;
    }

    /* Efek Interaktif Fokus Elemen Form */
    .form-container-card input:focus,
    .form-container-card textarea:focus {
        background: white;
        border-color: #6D4AFF;
        box-shadow: 0 0 0 4px rgba(109, 74, 255, 0.1);
    }

    /* Khusus Pembungkus Input Harga Rp */
    .input-price-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .prefix-rp {
        position: absolute;
        left: 16px;
        color: #6b7280;
        font-weight: 700;
        font-size: 15px;
        pointer-events: none;
    }

    .input-price-wrapper input {
        padding-left: 45px !important;
    }

    /* Desain Tombol Submit Ungu */
    .btn-submit-package {
        background: #6D4AFF;
        color: white;
        border: none;
        padding: 14px 28px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(109, 74, 255, 0.25);
        transition: all 0.2s ease;
    }

    .btn-submit-package:hover {
        background: #5b3be6;
        transform: translateY(-1px);
        box-shadow: 0 6px 18px rgba(109, 74, 255, 0.35);
    }

    /* Responsif jika diakses di layar kecil */
    @media (max-width: 600px) {
        .form-row {
            flex-direction: column;
            gap: 0;
        }
    }
</style>

@endsection