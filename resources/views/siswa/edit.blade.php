<!DOCTYPE html>
<html>
<head>
    <title>Edit siswa</title>
    <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
</head>
<body>
    <form method="POST" action="{{ route('siswa.update', $siswa->id) }}">
        @csrf
        @method('PUT')
        <label for="nama_siswa">Edit Nama siswa:</label>
        <input type="text" id="nama_siswa" name="nama_siswa" value="{{ $siswa->nama_siswa }}" required>
        <button type="submit">Update</button>
    </form>
</body>
</html>
