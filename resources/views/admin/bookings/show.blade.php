@extends('admin.layouts.app')

@section('content')

<div class="topbar">
    <h2>Detail Booking</h2>
</div>

<div style="
background:white;
padding:30px;
border-radius:12px;
">

<p><b>Pelanggan :</b> {{ $booking->customer_name }}</p>
<br>

<p><b>No HP :</b> {{ $booking->phone }}</p>
<br>

<p><b>Paket :</b> {{ $booking->package_name }}</p>
<br>

<p><b>Tanggal :</b> {{ $booking->event_date }}</p>
<br>

<p><b>Jam :</b> {{ $booking->event_time }}</p>
<br>

<p><b>Lokasi :</b> {{ $booking->location }}</p>
<br>

<p><b>Total :</b>
Rp {{ number_format($booking->total_price,0,',','.') }}
</p>

<br>

<p><b>Status :</b> {{ $booking->status }}</p>

</div>

@endsection