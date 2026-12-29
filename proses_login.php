<?php
include 'koneksi.php';
<<<<<<< HEAD
if (isset($_POST['login'])) {
=======
if (isset($_POST['login']) {
>>>>>>> d29d61118fc70c98ed11498075f40f99cbfa4f2e
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $query = "SELECT * FROM users WHERE username = '$username'";
    $hasil = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($hasil) > 0) {
        $data = mysqli_fetch_assoc($hasil);
        if (password_verify($password, $data['password'])) {
            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['nama_guru'] = $data['nama_guru'];

            header("location: index.php");
            exit;
        } else {
            echo "Password Salah!";
        }
    } else {
        echo "Username tidak ditemukan!";
    }
} 
?>