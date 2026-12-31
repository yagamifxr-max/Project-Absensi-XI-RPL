<?php
include 'koneksi.php';
include 'auth.php';

if (isset($_POST['edit'])) {
   $id_siswa = (int) $_POST['id_siswa'];
   $nis = mysqli_real_escape_string($koneksi, $_POST['nis']);
   $nama_siswa = mysqli_real_escape_string($koneksi, $_POST['nama_siswa']);
   $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);

   $query = "UPDATE siswa SET nis = '$nis', nama_siswa = '$nama_siswa', kelas = '$kelas' WHERE id_siswa = $id_siswa";
   if (mysqli_query($koneksi, $query)) {
       header("Location: siswa.php");
       exit;
   } else {
       echo "Gagal Mengubah Data Siswa: " . mysqli_error($koneksi);
   }

} else {
   header("Location: siswa.php");
   exit;
}
?>