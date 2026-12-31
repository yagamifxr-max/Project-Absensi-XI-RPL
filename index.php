<?php
include 'koneksi.php';
include 'auth.php';

$hari_ini = date('l');

$daftar_hari = [
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu',
    'Sunday' => 'Minggu'
];

$hari = $daftar_hari[$hari_ini];
$id_guru = $_SESSION['id_user'];

$query = "SELECT * FROM jadwal WHERE hari = '$hari' AND id_guru = '$id_guru'";
$hasil = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard Absensi</title>
        <link rel="stylesheet" href="index.css">
</head>
<body>
    <div class="container">
    <div class="header">
        <div>
            <h1>Dashboard Absensi</h1>
            <p>Selamat datang, <?php echo $_SESSION['nama_guru']; ?>!</p>
        </div>
             <a class="btn-logout" href="logout.php">Logout</a>
    </div>
<div class="section-card">
    <h2>Menu Aplikasi</h2>
    <nav class="menu-nav">
        <a href="siswa.php">Data Siswa</a>  
        <a href="jadwal.php">Jadwal Pelajaran</a> 
        <a href="absen.php">Absensi</a> 
        <a href="rekap.php">Rekap Absensi</a>
    </nav>
</div>

<div class="section-card">
    <div class="second-card">
    <h2>Jadwal Hari Ini (<?php echo $hari; ?>)</h2>
    <div class="table-wrap">
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kelas</th>
            <th>Mata Pelajaran</th>
            <th>Jam Mulai</th>
            <th>Jam Selesai</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($hasil) > 0) {
            while ($data = mysqli_fetch_assoc($hasil)) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $data['kelas']; ?></td>
                <td><?php echo $data['mapel']; ?></td>
                <td><?php echo $data['jam_mulai']; ?></td>
                <td><?php echo $data['jam_selesai']; ?></td>
            </tr>
        <?php
            }
        } else {
            echo "<tr><td colspan='5' class='empty-row'>Tidak ada jadwal hari ini.</td></tr>";
        }
        ?>

        </table>
        </div>
    </div>
</div>
</div>
    </table>
</body>
</html>