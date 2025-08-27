function tampilkan_login_siswa() {
    document.getElementById("login_siswa").style.display = "block";
    document.getElementById("login_guru").style.display = "none";
    document.getElementById("login_admin").style.display = "none";
}

function tampilkan_login_guru() {
    document.getElementById("login_siswa").style.display = "none";
    document.getElementById("login_guru").style.display = "block";
    document.getElementById("login_admin").style.display = "none";
}

function tampilkan_login_admin() {
    document.getElementById("login_siswa").style.display = "none";
    document.getElementById("login_guru").style.display = "none";
    document.getElementById("login_admin").style.display = "block";
}
