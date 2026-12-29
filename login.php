<?php
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<<<<<<< HEAD
<head>
    <title>Login Guru</title>
=======
    <head>
        <title>Login Guru</title>
>>>>>>> d29d61118fc70c98ed11498075f40f99cbfa4f2e
</head>
<body>
    <h2>Login Guru</h2>
    <form action="proses_login.php" method="POST">
        <label>Username</label>
        <input type="text" name="username" required><br><br>
        <label>Password</label>
        <input type="password" name="password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Belum punya akun? <a href="register.php">Daftar di sini</a></p>
</body>
</html>
