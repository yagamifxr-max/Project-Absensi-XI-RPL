<?php
include 'koneksi.php';
include 'auth.php';

$query = "SELECT jadwal.*, users.nama_guru FROM jadwal JOIN users ON jadwal.id_guru = users.id_user WHERE jadwal.id_guru = '".$_SESSION['id_user']."' ORDER BY jadwal.hari, jadwal.jam_mulai";
$hasil = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Jadwal Pelajaran</title>
</head>
<body>
    <h1>Jadwal Pelajaran</h1>
    <a href="index.php">Dashboard</a> 
    <a href="logout.php">Logout</a>
    <br><br>
    <a href="tambah_jadwal.php">+ Tambah Jadwal</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Hari</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Kelas</th>
            <th>Mata Pelajaran</th>
</tr>

<?php
$no = 1;
if (mysqli_num_rows($hasil) > 0) {
    while ($data = mysqli_fetch_assoc($hasil)) {
        ?>
        <tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo htmlspecialchars($data['hari']); ?></td>
    <td><?php echo htmlspecialchars($data['jam_mulai']); ?></td>
    <td><?php echo htmlspecialchars($data['jam_selesai']); ?></td>
    <td><?php echo htmlspecialchars($data['kelas']); ?></td>
    <td><?php echo htmlspecialchars($data['mapel']); ?></td>
</tr>
<?php
    }
} else {
    echo "<tr><td colspan='6'>Belum ada jadwal.</td></tr>";
}
?>
</table>
</body>
</html>