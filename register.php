<?php
include 'koneksi.php';

if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Guru</title>
   <link rel="stylesheet" href="register.css">
</head>
<body>
    <div class="auth-card">
        <h2>Register Guru</h2>
        <form action="proses_register.php" method="POST">
            <div class="form-group">
                <label>Nama Guru</label>
                <input type="text" name="nama_guru" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" name="register">Daftar</button>
        </form>
        <p class="auth-link">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </div>
</body>
</html>
