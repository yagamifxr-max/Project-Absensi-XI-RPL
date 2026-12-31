<?php
include 'koneksi.php';
include 'auth.php';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Jadwal</title>
        <style>
            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
                font-family: Arial, sans-serif;
            }

            body {
                min-height: 100vh;  
                background-color: #f3ebdd;      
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

            .form input {
                width: 100%;
                padding: 10px 12px;
                border: 1px solid #cbd5e1;
                border-radius: 6px;
                font-size: 14px;
                outline: none;
            }

            .form select {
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
            }

            .btn:hover, button:hover {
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
    <h1>Tambah jadwal Pelajaran</h1>
    <div class="form">
    <form action="proses_tambah_jadwal.php" method="POST">
        <label>Hari</label><br>
        <select name="hari" required>
           <option value="">-- Pilih Hari --</option>
           <option value="Senin">Senin</option>
           <option value="Selasa">Selasa</option>
           <option value="Rabu">Rabu</option>
           <option value="Kamis">Kamis</option>
           <option value="Jumat">Jumat</option>
           <option value="Sabtu">Sabtu</option>
</select><br><br>

<label>Jam Mulai</label><br>
<input type="time" name="jam_mulai" required><br><br>
<label>Jam Selesai</label><br>
<input type="time" name="jam_selesai" required><br><br>
<label>Kelas</label><br>
<input type="text" name="kelas" required><br><br>
<label>Mata Pelajaran</label><br>
<input type="text" name="mapel" required><br><br>

<div class="display">
<button type="submit" name="tambah">Simpan Jadwal</button>
<a class="btn" href="jadwal.php">Kembali</a>
</div>
</form>
</div>

</body>
</html>
