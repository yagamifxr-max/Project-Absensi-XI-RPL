<?php

include 'koneksi.php';
include 'auth.php';

if(isset($_GET['id'])) {
    $id_jadwal = (int) $_GET['id'];
    $id_guru = (int) $_SESSION['id_user'];
    $query = "DELETE FROM jadwal WHERE id_jadwal = '$id_jadwal' AND id_guru = '$id_guru'";
    mysqli_query($koneksi, $query);
}
header("location: jadwal.php");
exit;
?>