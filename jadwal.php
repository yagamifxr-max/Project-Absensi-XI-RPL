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
        <style>
            * {
                font-family: Arial, sans-serif;
            }

            body {
                min-height: 100vh;
                background-color: #f3ebdd;
                color: #1f3d3b;
                padding: 24px 16px;
            }


            .display {
                display: flex;
                align-items: center;
                gap:12px;
                margin: 16px 0;
            }

            a {
                text-decoration: none;
                color: #eef4f3;
                padding: 10px 15px;
                background-color: #1f3d3b;
                border-radius: 6px;
                font-weight: bold;
                cursor: pointer;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                background-color: #ffffff;
                font-size: 14px;
                
            }

            th, td {
                padding: 12px 12px;
                text-align: left;
                border-bottom: #e2dacb 1px solid;
                border: 2px solid #e2dacb;
            }

            th {
                background-color: #1f3d3b;
                color: #eef4f3;
            }

            td {
                background-color: #faf7f0;
            }

            td a {
                color: #1f3d3b;
                text-decoration: none;
                font-weight: bold;
            }

            td a:hover {
                text-decoration: underline;
         }

            td a{
            display: flex;
            justify-content: space-around;
        }

        </style>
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

        </tr>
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
    <td>
        <a href="edit_jadwal.php?id=<?php echo $data['id_jadwal']; ?>">Edit</a> |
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