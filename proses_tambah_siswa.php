<?php
include 'koneksi.php';
include 'auth.php';

if (isset ($_POST['tambah'])) {
    $nis = $_POST['nis'];
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $query = "INSERT INTO siswa (nis, nama_siswa, kelas) VALUES ('$nis', '$nama_siswa', '$kelas')";
    mysqli_query($koneksi, $query);
    header("location: siswa.php");
    exit;
}
?>