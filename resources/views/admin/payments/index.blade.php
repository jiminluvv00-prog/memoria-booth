@extends('admin.layouts.app')

@section('content')

@if(session('success'))
<div style="background: #dcfce7; color: #166534; padding: 15px 20px; border-radius: 10px; margin-bottom: 25px; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.02);">
    ✓ {{ session('success') }}
</div>
@endif

<div style="margin-bottom: 30px;">
    <h2 style="margin: 0; color: #111827; font-size: 26px; font-weight: 700;">Verifikasi Pembayaran Pelanggan</h2>
    <p style="margin: 5px 0 0 0; color: #6b7280; font-size: 14px;">Periksa data transfer masuk dan lakukan verifikasi untuk mengaktifkan jadwal pesanan secara otomatis</p>
</div>

<div style="background: white; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #e5e7eb; overflow: hidden;">
    
    <div style="padding: 20px 24px; border-bottom: 1px solid #f3f4f6; background: #ffffff;">
        <h3 style="margin: 0; color: #374151; font-size: 16px; font-weight: 600;">Daftar Transaksi Masuk</h3>
    </div>

    <table width="100%" style="border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: #f9fafb; border-bottom: 2px solid #e5e7eb;">
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase; width: 60px;">ID</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase;">Pelanggan</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase;">Total Nominal</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase;">Detail Rekening</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase; max-width: 150px;">Catatan</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase; text-align: center; width: 140px;">Bukti</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase; text-align: center; width: 120px;">Status</th>
                <th style="padding: 16px 24px; color: #4b5563; font-size: 13px; font-weight: 600; text-transform: uppercase; text-align: center; width: 130px;">Aksi</th>
            </tr>
        </thead>
        <tbody style="background-color: white;">
            @forelse($payments as $payment)
            <tr style="border-bottom: 1px solid #f3f4f6; transition: background-color 0.2s;">
                <td style="padding: 16px 24px; color: #6b7280; font-size: 14px;">#{{ $payment->id }}</td>
                <td style="padding: 16px 24px;">
                    <span style="color: #111827; font-weight: 600; font-size: 15px;">{{ $payment->customer_name ?? 'Pelanggan Umum' }}</span>
                </td>
                <td style="padding: 16px 24px;">
                    <span style="color: #111827; font-weight: 700; font-size: 14px;">
                        Rp {{ number_format($payment->total, 0, ',', '.') }}
                    </span>
                </td>
                <td style="padding: 16px 24px;">
                    <span style="font-weight: 600; color: #374151; display: block;">{{ strtoupper($payment->bank_name) }}</span>
                    <small style="color: #6b7280; font-size: 12px;">a/n {{ $payment->account_name }}</small>
                </td>
                <td style="padding: 16px 24px; font-style: italic; color: #6b7280; font-size: 13px; max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    {{ $payment->notes ?? '-' }}
                </td>
                <td style="padding: 12px 24px; text-align: center;">
                    @if($payment->proof)
                        <a href="{{ asset('uploads/payments/'.$payment->proof) }}" target="_blank" title="Klik untuk memperbesar gambar">
                            <img src="{{ asset('uploads/payments/'.$payment->proof) }}" width="70" height="50" style="border-radius: 6px; object-fit: cover; border: 1px solid #d1d5db; box-shadow: 0 2px 4px rgba(0,0,0,0.05); transition: transform 0.2s;">
                        </a>
                    @else
                        <span style="color: #9ca3af; font-size: 12px;">Tidak ada file</span>
                    @endif
                </td>
                <td style="padding: 16px 24px; text-align: center;">
                    @if($payment->status == 'pending')
                        <span style="background: #fffbeb; color: #b45309; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-block;">
                            Pending
                        </span>
                    @elseif($payment->status == 'verified')
                        <span style="background: #dcfce7; color: #15803d; padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; display: inline-block;">
                            Verified
                        </span>
                    @endif
                </td>
                <td style="padding: 16px 24px; text-align: center;">
                    @if($payment->status == 'pending')
                        <a href="/data-payments/{{ $payment->id }}/verify" style="background: #6D4AFF; color: white; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 13px; font-weight: bold; display: inline-block; box-shadow: 0 2px 6px rgba(109, 74, 255, 0.2); transition: all 0.2s;">
                            Verifikasi
                        </a>
                    @else
                        <span style="color: #10b981; font-weight: bold; font-size: 13px; display: inline-block; padding: 8px 0;">✓ Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; color: #9ca3af; padding: 40px; font-size: 14px;">
                    Belum ada data pembayaran masuk untuk saat ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection