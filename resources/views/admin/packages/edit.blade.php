<!DOCTYPE html>
<html>
<head>
    <title>Edit Paket</title>
</head>
<body>

<h1>Edit Paket</h1>

<form action="/packages/{{ $package->id }}" method="POST">

    @csrf
    @method('PUT')

    <p>Nama Paket</p>
    <input
        type="text"
        name="name"
        value="{{ $package->name }}"
    >

    <br><br>

    <p>Harga</p>
    <input
        type="number"
        name="price"
        value="{{ $package->price }}"
    >

    <br><br>

    <p>Durasi (Jam)</p>
    <input
        type="number"
        name="duration"
        value="{{ $package->duration }}"
    >

    <br><br>

    <p>Deskripsi</p>

    <textarea
        name="description"
        rows="4"
        cols="50"
    >{{ $package->description }}</textarea>

    <br><br>

    <p>Fasilitas</p>

    <textarea
        name="facilities"
        rows="6"
        cols="50"
    >{{ $package->facilities }}</textarea>

    <br><br>

    <button type="submit">
        Update Paket
    </button>

</form>

</body>
</html>