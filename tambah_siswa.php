
<?php
include 'koneksi.php';
include 'auth.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
</head>
<body>

    <h1>Tambah Data Siswa</h1>

    <form action="proses_tambah_siswa.php" method="POST">

        <label>NIS</label><br>
        <input type="text" name="nis" required>

        <br><br>

        <label>Nama Siswa</label><br>
        <input type="text" name="nama_siswa" required>

        <br><br>

        <label>Kelas</label><br>
        <input type="text" name="kelas" required>

        <br><br>

        <button type="submit" name="tambah">Simpan</button>

    </form>

    <br>

    <a href="siswa.php">Kembali</a>

</body>
</html>
