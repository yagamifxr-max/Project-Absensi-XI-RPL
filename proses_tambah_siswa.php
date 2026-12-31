<?php
include 'koneksi.php';
include 'auth.php';

if (isset ($_POST['tambah'])) {
    $nis = $_POST['nis'];
    $nama_siswa = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $cek = mysqli_query($koneksi, "SELECT id_siswa FROM siswa WHERE nis = '$nis'");
if (mysqli_num_rows($cek) > 0) {
    echo "NIS sudah terdaftar! <a href='tambah_siswa.php'>Kembali</a>";
    exit;
}
    $query = "INSERT INTO siswa (nis, nama_siswa, kelas) VALUES ('$nis', '$nama_siswa', '$kelas')";
    mysqli_query($koneksi, $query);
    header("location: siswa.php");
    exit;
}
?>