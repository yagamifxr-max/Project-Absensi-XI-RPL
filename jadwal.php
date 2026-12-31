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
        <link rel="stylesheet" href="jadwal.css">
</head>
<body>
    <h1>Jadwal Pelajaran</h1>
    <div class="display">
    <a class="a" href="index.php">Dashboard</a> 
    <a class="a a-logout"href="logout.php">Logout</a>
    <a class="a" href="tambah_jadwal.php">Tambah Jadwal</a>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Hari</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
            <th>Kelas</th>
            <th>Mata Pelajaran</th>
            <th>Aksi</th>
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
    <td class="minggir">
        <a href="edit_jadwal.php?id=<?php echo $data['id_jadwal']; ?>">Edit</a> 
        <a href="hapus_jadwal.php?id=<?php echo $data['id_jadwal']; ?>" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">Hapus</a>
    </td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='7'>Belum ada jadwal.</td></tr>";
}
?>
</table>
</body>
</html>