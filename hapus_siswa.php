<?php 
include 'koneksi.php';
include 'auth.php';

if (isset($_GET['id'])) {
    $id_siswa = (int) $_GET['id'];
    $query = "DELETE FROM siswa WHERE id_siswa = $id_siswa";
    if (mysqli_query($koneksi, $query)) {
        header("Location: siswa.php");
        exit;
    } else {
        echo "Gagal Menghapus Data Siswa: " . mysqli_error($koneksi);
    }
}