<?php
include 'koneksi.php';
include 'auth.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="tambah_siswa.css">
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