<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">

<title>Admin Photobooth</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Segoe UI,sans-serif;
}

body{
display:flex;
background:#f7f8fc;
}

.sidebar{
width:250px;
height:100vh;
background:#ffffff;
border-right:1px solid #e5e7eb;
padding:30px;
position:fixed;
}

.logo{
font-size:24px;
font-weight:bold;
color:#6d28d9;
margin-bottom:40px;
}

.menu a{
display:block;
padding:15px;
margin-bottom:10px;
text-decoration:none;
color:#374151;
border-radius:10px;
}

.menu a:hover{
background:#ede9fe;
color:#6d28d9;
}

.content{
margin-left:250px;
width:100%;
padding:40px;
}

.topbar{
background:white;
padding:20px;
border-radius:12px;
margin-bottom:20px;
box-shadow:0 2px 8px rgba(0,0,0,.05);
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
📸 Memoria Co.
</div>

<div class="menu">

<a href="/dashboard">Dashboard</a>

<a href="/packages">Paket</a>

<a href="/bookings">Booking</a>


<a href="/data-payments">Pembayaran</a>


<a href="/reports">Laporan</a>

<a href="/login">Logout</a>

</div>

</div>

<div class="content">

@yield('content')

</div>

</body>
</html>