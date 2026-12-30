<?php
include 'koneksi.php';
include 'auth.php';
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Jadwal</title>
</head>
<body>
    <hh1>Tambah jadwal Pelajaran</h1>
    <form action="proses_tambah_jadwal.php" method="POST">
        <label>Hari</label><br>
        <select name="hari" required>
           <option value="">-- Pilih Hari --</option>
           <option value="">Senin</option>
           <option value="">Selasa</option>
           <option value="">Rabu</option>
           <option value="">Kamis</option>
           <option value="">Jumat</option>
           <option value="">Sabtu</option>
</select><br><br>

<label>Jam Mulai</label><br>
<imput type="time" name="jam_mulai" required><br><br>
<label>Jam Selesai</label><br>
<imput type="time" name="jam_Selesai" required><br><br>
<label>Kelas</label><br>
<imput type="text" name="kelas" required><br><br>
<label>Mata Pelajaran</label><br>
<imput type="text" name="mapel" required><br><br>

<button type="submit" name="tambah">Simpan Jadwal</button>
</form>
<br>
<a href="jadwal.php">Kembali</a>
</body>
</html>
