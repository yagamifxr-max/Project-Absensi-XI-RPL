<?php
include 'koneksi.php';
include 'auth.php';

$id_guru = $_SESSION['id_user'];
$query = "SELECT *FROM jadwal WHERE id_guru = '$id_guru' ORDER BY hari, jam_mulai";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Absensi Kelas</title>
</head>
<body>

    <h1>Absensi Kelas</h1>

    <form action="absen.php" method="POST">

        <label>Pilih Jadwal Pelajaran</label><br>
        <select name="id_jadwal" required>
            <option value="">-- Pilih Jadwal --</option>

            <?php while ($data = mysqli_fetch_assoc($hasil)) { ?>
                <option value="<?php echo $data['id_jadwal']; ?>">
                    <?php echo $data['hari'] . " - " . $data['mapel'] . " (" . $data['kelas'] . ")"; ?>
                </option>
            <?php } ?>

        </select>

        <br><br>

        <button type="submit" name="pilih">Lanjutkan</button>

    </form>

    <br>
    <a href="index.php">Kembali ke Dashboard</a>

</body>
</html>