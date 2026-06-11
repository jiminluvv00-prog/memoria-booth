<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi PhotoBooth</title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; font-size: 12px; }
        .header { border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #8b5cf6; }
        .subtitle { font-size: 14px; color: #555; margin-top: 5px; }
        .meta { margin-bottom: 20px; font-size: 11px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #f3f4f6; padding: 10px; text-align: left; border-bottom: 2px solid #ddd; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .total-box { margin-top: 20px; padding: 15px; background: #f0fdf4; border-left: 4px solid #22c55e; font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <div class="title">PhotoBooth</div>
        <div class="subtitle">Laporan Transaksi & Keuangan Resmi</div>
    </div>

    <div class="meta">
        Periode Laporan: {{ request('from') ? date('d M Y', strtotime(request('from'))) : 'Semua Periode' }} 
        s/d {{ request('to') ? date('d M Y', strtotime(request('to'))) : 'Sekarang' }} <br>
        Tanggal Cetak Dokumen: {{ date('d F Y') }}
    </div>

    <div class="total-box">
        TOTAL OMZET BERHASIL (LUNAS): Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Pelanggan</th>
                <th>Tanggal Acara</th>
                <th>Bank</th>
                <th>Total Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
            <tr>
                <td>{{ $report->id }}</td>
                <td><strong>{{ $report->customer_name }}</strong></td>
                <td>{{ date('d M Y', strtotime($report->event_date)) }}</td>
                <td>{{ strtoupper($report->bank_name) }}</td>
                <td>Rp {{ number_format($report->total, 0, ',', '.') }}</td>
                <td>{{ strtoupper($report->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>