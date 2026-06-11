<!DOCTYPE html>
<html>
<head>
    <title>Booking Paket</title>

    <style>

        body{
            font-family:Arial, sans-serif;
            background:#f5f6fa;
            padding:40px;
        }

        .container{
            max-width:900px;
            margin:auto;
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 2px 15px rgba(0,0,0,.08);
        }

        h1{
            margin-bottom:25px;
        }

        input,
        textarea{
            width:100%;
            padding:12px;
            border:1px solid #ddd;
            border-radius:8px;
            margin-top:5px;
        }

        button{
            background:#6d28d9;
            color:white;
            border:none;
            padding:15px 25px;
            border-radius:10px;
            cursor:pointer;
        }

        button:hover{
            opacity:.9;
        }

        .alert{
            background:#fee2e2;
            color:#991b1b;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
        }

        .schedule-box{
            background:#f3f4f6;
            padding:20px;
            border-radius:12px;
            margin-bottom:25px;
        }

        .schedule-item{
            padding:10px 0;
            border-bottom:1px solid #ddd;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>
        Booking {{ $package->name }}
    </h1>

    <p>
        Harga :
        <b>
            Rp {{ number_format($package->price,0,',','.') }}
        </b>
    </p>

    <p>
        Durasi :
        <b>
            {{ $package->duration }} Jam
        </b>
    </p>

    @if(session('error'))

        <div class="alert">
            {{ session('error') }}
        </div>

    @endif

    <div class="schedule-box">

        <h3>Jadwal Yang Sudah Terisi</h3>

        @forelse($bookings as $booking)

            <div class="schedule-item">

                <b>{{ $booking->event_date }}</b>

                |

                {{ substr($booking->event_time,0,5) }}

                -

                {{
                    date(
                        'H:i',
                        strtotime(
                            $booking->event_time .
                            " +{$booking->duration} hour"
                        )
                    )
                }}

            </div>

        @empty

            <p>Belum ada booking.</p>

        @endforelse

    </div>

    <form action="/booking/store" method="POST">

        @csrf

        <input
            type="hidden"
            name="package_id"
            value="{{ $package->id }}"
        >

        <p>Nama Lengkap</p>

        <input
            type="text"
            name="customer_name"
            required
        >

        <p>No HP</p>

        <input
            type="text"
            name="phone"
            required
        >

        <p>Tanggal Acara</p>

        <input
            type="date"
            name="event_date"
            required
        >

        <p>Jam Acara</p>

        <input
            type="time"
            name="event_time"
            required
        >

        <p>Lokasi Acara</p>

        <textarea
            name="location"
            required
        ></textarea>

        <p>Catatan</p>

        <textarea
            name="notes"
        ></textarea>

        <br><br>

        <button type="submit">
            Pesan Sekarang
        </button>

    </form>

</div>

</body>
</html>