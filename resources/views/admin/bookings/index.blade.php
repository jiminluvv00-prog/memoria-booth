@extends('admin.layouts.app')

@section('content')

<div class="topbar">
    <h2>Manajemen Booking</h2>
</div>

<div style="
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 2px 10px rgba(0,0,0,.05);
">

    <h3>Daftar Booking</h3>

    <br>

    <table width="100%" cellpadding="12" style="border-collapse:collapse;">

        <thead>

            <tr style="background:#f3f4f6;">

                <th>ID</th>

                <th>Pelanggan</th>

                <th>Paket</th>

                <th>Tanggal</th>

                <th>Jam</th>

                <th>Lokasi</th>

                <th>Total</th>

                <th>Status</th>

                <th>Aksi</th>

            </tr>

        </thead>

        <tbody>

        @forelse($bookings as $booking)

            <tr style="border-bottom:1px solid #eee;">

                <td>{{ $booking->id }}</td>

                <td>{{ $booking->customer_name }}</td>

                <td>{{ $booking->package_name }}</td>

                <td>{{ $booking->event_date }}</td>

                <td>{{ $booking->event_time }}</td>

                <td>{{ $booking->location }}</td>

                <td>
                    Rp {{ number_format($booking->total_price,0,',','.') }}
                </td>

                <td>

                    @if($booking->status == 'pending')

                        <span style="
                        background:#fff3cd;
                        color:#856404;
                        padding:6px 10px;
                        border-radius:8px;
                        ">
                            Pending
                        </span>

                    @elseif($booking->status == 'confirmed')

                        <span style="
                        background:#d4edda;
                        color:#155724;
                        padding:6px 10px;
                        border-radius:8px;
                        ">
                            Confirmed
                        </span>

                    @elseif($booking->status == 'completed')

                        <span style="
                        background:#d1ecf1;
                        color:#0c5460;
                        padding:6px 10px;
                        border-radius:8px;
                        ">
                            Completed
                        </span>

                    @elseif($booking->status == 'cancelled')

                        <span style="
                        background:#f8d7da;
                        color:#721c24;
                        padding:6px 10px;
                        border-radius:8px;
                        ">
                            Cancelled
                        </span>

                    @endif

                </td>

                <td>

                    <a href="/bookings/{{ $booking->id }}"
                       style="
                       background:#6d28d9;
                       color:white;
                       padding:8px 12px;
                       text-decoration:none;
                       border-radius:8px;
                       ">
                        Detail
                    </a>

                </td>

            </tr>

        @empty

            <tr>

                <td colspan="9" style="text-align:center;padding:20px;">
                    Belum ada data booking
                </td>

            </tr>

        @endforelse

        </tbody>

    </table>

</div>

@endsection