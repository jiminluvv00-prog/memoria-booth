@extends('admin.layouts.app')

@section('content')

<div class="topbar">
    <h2>Cek Bentrok Jadwal</h2>
</div>

<div style="
background:white;
padding:25px;
border-radius:15px;
">

@if($duplicates->count() == 0)

<div style="
padding:20px;
background:#dcfce7;
border-radius:10px;
font-weight:bold;
color:#166534;
">
✅ Tidak ada jadwal yang bentrok
</div>

@else

<div style="
padding:20px;
background:#fee2e2;
border-radius:10px;
font-weight:bold;
color:#991b1b;
margin-bottom:20px;
">
⚠ Ditemukan jadwal bentrok
</div>

<table
    width="100%"
    cellpadding="10"
    style="
        text-align:center;
        border-collapse:collapse;
    "
>

<tr>
    <th>Tanggal</th>
    <th>Jam</th>
    <th>Jumlah Booking</th>
</tr>

@foreach($duplicates as $item)

<tr>
    <td>{{ $item->event_date }}</td>
    <td>{{ $item->event_time }}</td>
    <td>{{ $item->total }}</td>
</tr>

@endforeach

</table>

@endif

</div>

@endsection