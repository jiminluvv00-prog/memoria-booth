@extends('admin.layouts.app')

@section('content')

<div class="topbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2>Laporan Transaksi & Keuangan</h2>
    <a href="/reports/pdf?from={{ request('from') }}&to={{ request('to') }}" style="background: #10b981; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 8px;">
    Unduh Laporan PDF
</a>
</div>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 25px;">
    
    <div style="background: white; padding: 20px; border-radius: 12px; border-left: 5px solid #22c55e; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <label style="font-size: 14px; color: #6b7280; display: block; margin-bottom: 5px;">Total Pendapatan (Lunas)</label>
        <span style="font-size: 24px; font-weight: bold; color: #166534;">
            Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
        </span>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; border-left: 5px solid #3b82f6; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <label style="font-size: 14px; color: #6b7280; display: block; margin-bottom: 5px;">Transaksi Terverifikasi</label>
        <span style="font-size: 24px; font-weight: bold; color: #1e40af;">
            {{ $totalSukses }} Pesanan
        </span>
    </div>

    <div style="background: white; padding: 20px; border-radius: 12px; border-left: 5px solid #eab308; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
        <label style="font-size: 14px; color: #6b7280; display: block; margin-bottom: 5px;">Menunggu Verifikasi</label>
        <span style="font-size: 24px; font-weight: bold; color: #854d0e;">
            {{ $totalPending }} Pesanan
        </span>
    </div>

</div>

<div style="background: white; padding: 20px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
    <form action="/reports" method="GET" style="display: flex; gap: 15px; align-items: flex-end;">
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-size: 13px; font-weight: bold; color: #4b5563;">Dari Tanggal</label>
            <input type="date" name="from" value="{{ request('from') }}" style="padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none;">
        </div>
        
        <div style="display: flex; flex-direction: column; gap: 5px;">
            <label style="font-size: 13px; font-weight: bold; color: #4b5563;">Sampai Tanggal</label>
            <input type="date" name="to" value="{{ request('to') }}" style="padding: 8px 12px; border: 1px solid #d1d5db; border-radius: 6px; outline: none;">
        </div>

        <button type="submit" style="background: #8b5cf6; color: white; border: none; padding: 9px 20px; border-radius: 6px; cursor: pointer; font-weight: bold;">
            Saring Laporan
        </button>

        @if(request('from') || request('to'))
            <a href="/reports" style="color: #6b7280; font-size: 13px; margin-bottom: 10px; text-decoration: underline;">Reset Filter</a>
        @endif
    </form>
</div>

<div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
    <h3 style="margin-top: 0; margin-bottom: 20px; color: #374151;">Detail Riwayat Transaksi</h3>

    <table width="100%" cellpadding="12" style="border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: #f9fafb; border-bottom: 2px solid #e5e7eb;">
                <th style="color: #4b5563; font-size: 13px; text-transform: uppercase;">ID</th>
                <th style="color: #4b5563; font-size: 13px; text-transform: uppercase;">Nama Pelanggan</th>
                <th style="color: #4b5563; font-size: 13px; text-transform: uppercase;">Tanggal Acara</th>
                <th style="color: #4b5563; font-size: 13px; text-transform: uppercase;">Bank</th>
                <th style="color: #4b5563; font-size: 13px; text-transform: uppercase;">Total Bayar</th>
                <th style="color: #4b5563; font-size: 13px; text-transform: uppercase;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reports as $report)
            <tr style="border-bottom: 1px solid #f3f4f6;">
                <td>{{ $report->id }}</td>
                <td><strong>{{ $report->customer_name }}</strong></td>
                <td>{{ date('d M Y', strtotime($report->event_date)) }}</td>
                <td>{{ strtoupper($report->bank_name) }}</td>
                <td><strong>Rp {{ number_format($report->total, 0, ',', '.') }}</strong></td>
                <td>
                    @if($report->status == 'pending')
                    <span style="background: #fef3c7; color: #d97706; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold;">
                        Pending
                    </span>
                    @elseif($report->status == 'verified')
                    <span style="background: #dcfce7; color: #15803d; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: bold;">
                        Verified
                    </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; color: #9ca3af; padding: 30px;">
                    Tidak ada data transaksi pada periode ini.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection