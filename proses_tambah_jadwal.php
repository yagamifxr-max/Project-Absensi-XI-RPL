<?php
include 'koneksi.php';
include 'auth.php';

if (isset($_POST['tambah'])) {
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $kelas = $_POST['kelas'];
    $mapel = $_POST['mapel'];
    $id_guru = (int) $_SESSION['id_user'];
    $query = "INSERT INTO jadwal (hari, jam_mulai, jam_selesai, kelas, mapel, id_guru) VALUES ('$hari', '$jam_mulai', '$jam_selesai', '$kelas', '$mapel', '$id_guru')";
    mysqli_query($koneksi, $query);
    header("location: jadwal.php");
    exit;
}
?>
