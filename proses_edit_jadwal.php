<?php
include 'koneksi.php';
include 'auth.php';

if (isset($_POST['edit'])) {
    $id_jadwal = $_POST['id_jadwal'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $kelas = $_POST['kelas'];
    $mapel = $_POST['mapel'];

    $query = "UPDATE jadwal SET hari = '$hari', jam_mulai = '$jam_mulai', jam_selesai = '$jam_selesai', kelas = '$kelas', mapel = '$mapel' WHERE id_jadwal = '$id_jadwal'";
    mysqli_query($koneksi, $query);
    header("location: jadwal.php");
    exit;
}
?>