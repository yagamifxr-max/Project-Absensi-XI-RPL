<?php
include 'koneksi.php';

if (isset($_POST['register'])) {
    $nama_guru = mysqli_real_escape_string($koneksi, $_POST['nama_guru']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $cek = mysqli_query($koneksi, "SELECT id_user FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek) > 0) {
        echo "Username sudah dipakai! <a href='register.php'>Coba lagi</a>";
        exit;
    }

    $query = "INSERT INTO users (nama_guru, username, password) VALUES ('$nama_guru', '$username', '$password')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: login.php");
        exit;
    } else {
        echo "Gagal daftar: " . mysqli_error($koneksi);
    }
}
?>
