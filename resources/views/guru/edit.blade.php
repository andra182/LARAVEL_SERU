<!DOCTYPE html>
<html>
<head>
    <title>Edit Guru</title>
    <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
</head>
<body>
    <form method="POST" action="{{ route('guru.update', $guru->id) }}">
        @csrf
        @method('PUT')
        <label for="nama_guru">Edit Nama Guru:</label>
        <input type="text" id="nama_guru" name="nama_guru" value="{{ $guru->nama_guru }}" required>
        <button type="submit">Update</button>
    </form>
</body>
</html>
