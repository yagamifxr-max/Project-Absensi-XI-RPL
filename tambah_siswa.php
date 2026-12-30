<?php
include 'koneksi.php';
include 'auth.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

         body {
                min-height: 100vh;  
                background-color: #f1f5f9;;      
        }

        h1 {
            color: #013230;
            margin: 20px 0;
            text-align: center;
        }

        .form {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 50%;
            margin-left: 50%;
            transform: translateX(-50%);
        }

        .form label {
            display: block;
            margin-bottom: 2px;
            font-weight: bold;
            color: #013230;
        }

        form input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        .btn,button {
            padding: 10px 20px;
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            background-color: #013230;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            line-height: 1.2;
            border: none;
            font-size: 14px;
        }

        .btn:hover,button:hover {
            background-color: #024946;
        }

        

        .display {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 10px;
            gap:100px;
        }
        </style>
</head>
<body>

    <h1>Tambah Data Siswa</h1>
  <div class="form">
    <form action="proses_tambah_siswa.php" method="POST">

        <label>NIS</label><br>
        <input type="text" name="nis" required><br><br>

        <label>Nama Siswa</label><br>
        <input type="text" name="nama_siswa" required><br><br>

        <label>Kelas</label><br>
        <input type="text" name="kelas" required><br><br>
    <div class="display">
        <button type="submit" name="tambah">Simpan</button>
        <a class="btn" href="siswa.php">Kembali</a>
    </div>
    </form>
    </div>

    

</body>
</html>