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
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f3ebdd;
            padding: 20px;
        }

        .auth-card {
            width: 100%;
            max-width: 380px;
            background-color: #ffffff;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
        }

        .auth-card h2 {
            text-align: center;
            color: #0f172a;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
        }

        .form-group input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #2563eb;
        }

        button[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            background-color: #013230;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button[type="submit"]:hover {
          background-color: #024946;
        }

        .auth-link {
            text-align: center;
            margin-top: 16px;
            font-size: 14px;
            color: #475569;
        }

        .auth-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }
    </style>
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
