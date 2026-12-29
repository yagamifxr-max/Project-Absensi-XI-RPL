<?php
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Guru</title>
</head>
<body>
    <h2>Register Guru</h2>
    <form action="proses_register.php" method="POST">
        <label>Nama Guru</label>
        <input type="text" name="nama_guru" required><br><br>
        <label>Username</label>
        <input type="text" name="username" required><br><br>
        <label>Password</label>
        <input type="password" name="password" required><br><br>
        <button type="submit" name="register">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
</body>
</html>
