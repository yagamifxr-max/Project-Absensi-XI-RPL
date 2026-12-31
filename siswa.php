<?php
include 'koneksi.php';
include 'auth.php';

$query = "SELECT * FROM siswa ORDER BY id_siswa ASC";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="siswa.css">
</head>
<body>
    <h1>Data Siswa</h1>
    <div class="display">
    <a class="a" href="index.php">Dashboard</a> 
    <a class="a a-logout" href="logout.php">Logout</a>
    <a class="a" href="tambah_siswa.php">Tambah Siswa</a>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama Siswa</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($hasil) > 0) {
            while ($data = mysqli_fetch_assoc($hasil)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo htmlspecialchars($data['nis']); ?></td>
            <td><?php echo htmlspecialchars($data['nama_siswa']); ?></td>
            <td><?php echo htmlspecialchars($data['kelas']); ?></td>
            <td>
                <a href="edit_siswa.php?id=<?php echo $data['id_siswa']; ?>">Edit</a> 
                <a href="hapus_siswa.php?id=<?php echo $data['id_siswa']; ?>" onclick="return confirm('Yakin ingin menghapus siswa ini?')">Hapus</a>
            </td>
        </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='5'>Belum ada data siswa.</td></tr>";
        }
        ?>
    </table>
</body>
</html>