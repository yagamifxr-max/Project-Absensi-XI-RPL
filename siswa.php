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
    <style>

         * {
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background-color: #f3ebdd;
            color: #1f3d3b;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
        }
        
        

        .display {
          display: flex;
          align-items: center;
          gap:12px;
          margin: 16px 0;
        }

        .a {
          text-decoration: none;
          color: #eef4f3;
          padding: 10px 15px;
          background-color: #1f3d3b;
          border-radius: 6px;
          font-weight: bold;
          cursor: pointer;
        }

        .a:hover {
          background-color: #024946;
        }

        .a-logout {
        
        }

        .table{
            width: 100%;
            border-collapse: collapse;
            background-color: #ffffff;
            border-radius: 6px;
            font-size: 14px;
        }

        th, td {
            padding: 12px 12px;
            text-align: left;
            border-bottom: 1px solid #e2dacb;
        }

        th {
            background-color: #1f3d3b;
            color: #eef4f3;
        }

         td {
         background-color: #faf7f0; /* belang krem sangat tipis di baris genap */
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