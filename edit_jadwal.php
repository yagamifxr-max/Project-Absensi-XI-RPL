<?php
include 'kineksi.php';
include 'auth.php';

$id_edit = $_GET['id'];
$query = "SELECT *FROM jadwal WHERE id_jadwal = '$id_edit'";
$hasil = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($hasil);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Edit Jadwal</title>
</head>
<body>
    <h1>Edit Jadwal Pelajaran</h1>
    <form action="proses_edit_jadwal.php" method="POST">
        <input type="hidden" name="id_jadwal" value="<?php echo $data['id_jadwal']; ?>">
        <label>Hari</label><br>
        <select name="hari" required>
            <option value="Senin" <?php if ($data['hari']=='Senin') echo 'selected'; ?>>Senin</option>
            <option value="Selasa" <?php if ($data['hari']=='Selasa') echo 'selected'; ?>>Selasa</option>
            <option value="Rabu" <?php if ($data['hari']=='Rabu') echo 'selected'; ?>>Rabu</option>
            <option value="Kamis" <?php if ($data['hari']=='Kamis') echo 'selected'; ?>>Kamis</option>
            <option value="Jumat" <?php if ($data['hari']=='Jumat') echo 'selected'; ?>>Jumat</option>
            <option value="Sabtu" <?php if ($data['hari']=='senin') echo 'selected'; ?>>Sabtu</option>
</select><br><br>

<label>Jam Mulai</label><br>
<input type="time" name="jam_mulai" value="<?php echo $data['jam_mulai']; ?>" required><br><br>
<label>Jam Selesai</label><br>
<input type="time" name="jam_selesai" value="<?php echo $data['jam_selesai']; ?>" required><br><br>
<label>Kelas</label><br>
<input type="text" name="kelas" value="<?php echo $data['kelas']; ?>" required><br><br>
<label>Mapel</label><br>
<input type="text" name="mapel" value="<?php echo $data['mapel']; ?>" required><br><br>

<button type="submit" name="edit">Simpan Perubahan</button>
</form>
<br>
<a href="jadwal.php">Kembali</a>
</body>
</html>