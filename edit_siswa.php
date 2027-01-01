<?php
include 'koneksi.php';
include 'auth.php';

if (isset($_GET['id_siswa'])) {
    header("Location: siswa.php");
    exit;
}

$id_siswa = (int) $_GET['id'];
$query = "SELECT * FROM siswa WHERE id_siswa = $id_siswa";
$hasil = mysqli_query($koneksi, $query);

if (mysqli_num_rows($hasil) === 0) {
    header("Location: siswa.php");
    exit;
}

$data = mysqli_fetch_assoc($hasil);
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="edit_siswa.css">
</head>
<body>
    <h1>Edit Data Siswa</h1>
    <div class="form">
    <form action="proses_edit_siswa.php" method="POST">

        <input type="hidden" name="id_siswa" value="<?php echo $data['id_siswa']; ?>">

        <label>NIS</label><br>
        <input type="text" name="nis" value="<?php echo htmlspecialchars($data['nis']); ?>" required><br><br>

        <label>Nama Siswa</label><br>
        <input type="text" name="nama_siswa" value="<?php echo htmlspecialchars($data['nama_siswa']); ?>" required><br><br>

        <label>Kelas</label><br>
        <input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas']); ?>" required><br><br>

        <button type="submit" name="edit">Simpan Perubahan</button>
    </form>
    </div>
</body>
</html>