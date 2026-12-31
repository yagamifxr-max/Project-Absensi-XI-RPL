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
        <style>* {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

      

        p {
            margin-top: 4px;
        }

        h2 {
            margin-bottom: 14px;
        }

        body {
            min-height: 100vh;
            background-color: #f3ebdd;
            color: #1f3d3b;
            padding: 24px 16px;
        }

        .container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
        }

        .header-card {
         background-color: #013230;
        color: #ffffff;
        padding: 22px 24px;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: nowrap;
        box-shadow: 0 4px 16px rgba(1, 50, 48, 0.14);
          }

        .header-card > div {
            flex: 1;
            min-width: 0;
        }

        .header-card h1 {
            font-size: 22px;
            margin-bottom: 4px;
        }

        .header-card p {
            font-size: 14px;
            color: #d6e7e5;
            line-height: 1.4;
            overflow-wrap: anywhere;
            margin-top: 4px;
        }

        .btn-logout {
            background-color: #ffffff;
            color: #013230;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            flex-shrink: 0;
            white-space: nowrap;
            display: inline-block;
            margin-top: 10px;
        }

        .btn-logout:hover {
            background-color: #dcebe9;
        }


        .btn-logout:hover {
            background-color: #dcebe9;
        }

        .section-card {
            background-color: #ffffff;
            margin-top: 18px;
            padding: 22px 24px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(1, 50, 48, 0.08);
        }

        .section-card h2 {
            color: #013230;
            font-size: 18px;
            margin-bottom: 14px;
        }

        .menu-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .menu-nav a {
            background-color: #013230;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
        }

        .menu-nav a:hover {
            background-color: #024946;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            padding: 10px 12px;
            border: 1px solid #d5e2e0;
            text-align: left;
        }

        th {
            background-color: #013230;
            color: #ffffff;
        }

        tr:nth-child(even) td {
            background-color: #f6faf9;
        }

        .empty-row {
            text-align: center;
            color: #475569;
            padding: 18px;
        }

        .second-card {
            margin-top: 20px;
            background-color: #ffffff;
            padding: 22px 24px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(1, 50, 48, 0.08);
        }
        </style>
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

<head>
    <title>Dashboard Absensi</title>
</head>
<body>

    <h1>Dashboard Absensi</h1>

    <p>Selamat datang, <?php echo $_SESSION['nama_guru']; ?>!</p>

    <a href="logout.php">Logout</a>
    <hr>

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


    <a href="siswa.php">Data Siswa</a> |
    <a href="jadwal.php">Jadwal Pelajaran</a> |
    <a href="absen.php">Absensi</a> |
    <a href="rekap.php">Rekap Absensi</a>

    <hr>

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