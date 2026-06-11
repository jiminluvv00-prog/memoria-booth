@extends('admin.layouts.app')

@section('content')

<div class="topbar">
    <h2>Manajemen Pelanggan</h2>
</div>

<div style="
background:white;
padding:25px;
border-radius:12px;
">

<h3>Daftar Pelanggan</h3>

<br>

<table width="100%" cellpadding="10">

<thead>
<tr>
    <th>ID</th>
    <th>Nama</th>
    <th>Email</th>
    <th>Role</th>
    <th>Tanggal Daftar</th>
</tr>
</thead>

<tbody>

@forelse($customers as $customer)

<tr>
    <td>{{ $customer->id }}</td>
    <td>{{ $customer->name }}</td>
    <td>{{ $customer->email }}</td>
    <td>{{ ucfirst($customer->role) }}</td>
    <td>{{ $customer->created_at }}</td>
</tr>

@empty

<tr>
    <td colspan="5">
        Belum ada pelanggan
    </td>
</tr>

@endforelse

</tbody>

</table>

</div>

@endsection