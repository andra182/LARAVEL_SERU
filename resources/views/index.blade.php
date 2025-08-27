<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href={{ asset('CSS/index.css') }}>
</head>

<body>

<div class="header">
    <img src={{ asset('gambar/banner.png') }}>
</div>

<div class="menu">
    <b>
        <a href="/" class="active">Home</a>
        <a href="guru">Guru</a>
        <a href="siswa">Siswa</a>
    </b>
    <a href="/logout">
        <button>Logout</button>
    </a>
</div>

<div class="kiri">
    <fieldset>
        <legend></legend>
        <center>
            <button onclick="tampilkan_login_siswa()" class="button button1">Siswa</button>
            <button onclick="tampilkan_login_guru()" class="button button-info">Guru</button>
            <button onclick="tampilkan_login_admin()" class="button button-danger">Admin</button>
        </center>

        <br>
        Pilih login yang sesuai dengan anda
        <hr>

        <div id="login_siswa" style="display: none">
            <strong>Login Siswa</strong>
            <form action="/login_siswa" method="POST">
                @csrf
                <table>
                    <tr>
                        <td width="25%"><strong>NIS</strong></td>
                        <td width="25%"><input type="text" name="nis" maxlength="10" required></td>
                    </tr>
                    <tr>
                        <td width="25%"><strong>Password</strong></td>
                        <td width="25%"><input type="password" name="password" required></td>
                    </tr>
                </table>
                <center>
                    <button class="button button-success" type="submit" name="button">Login</button>
                </center>
            </form>
        </div>

        <div id="login_guru" style="display: none">
            <strong>Login Guru</strong>
            <br>
            <form action="/login_guru" method="POST">
                @csrf
                <table>
                    <tr>
                        <td width="25%"><strong>NIP</strong></td>
                        <td width="25%"><input type="text" name="nip" maxlength="10" required></td>
                    </tr>
                    <tr>
                        <td width="25%"><strong>Password</strong></td>
                        <td width="25%"><input type="password" name="password" required></td>
                    </tr>
                </table>
                <center>
                    <button class="button button-success" type="submit" name="button">Login</button>
                </center>
            </form>
        </div>

        <div id="login_admin" style="display: none">
            <strong>Login Admin</strong>
            <br>
            <form action="/login_admin" method="POST">
                @csrf
                <table>
                    <tr>
                        <td width="25%"><strong>Username Admin</strong></td>
                        <td width="25%"><input type="text" name="username" maxlength="10" required></td>
                    </tr>
                    <tr>
                        <td width="25%"><strong>Password</strong></td>
                        <td width="25%"><input type="password" name="password" required></td>
                    </tr>
                </table>
                <center>
                    <button class="button button-success" type="submit" name="button">Login</button>
                </center>
            </form>
        </div>
    </fieldset>
</div>

<div class="kanan">
    <center>
        <h1>
            SELAMAT DATANG
            <br>
            Di Website Penilaian SMK Negeri 1 Cibinong
        </h1>
    </center>
</div>

<div class="kirkuyy">
    <div class="gallery">
        <h3>Galeri</h3>
        <div class="">
            <img src={{ asset('gambar/galeri.png') }}>
            <div class="deskripsi">SMK BISA 2022</div>
        </div>
    </div>
</div>

<div class="footer">
    <center>
        <p>&copy; 2025 -- <strong>Rivandra</strong></p>
    </center>
</div>

</body>
<script src={{ asset('js/script.js') }}></script>
</html>
