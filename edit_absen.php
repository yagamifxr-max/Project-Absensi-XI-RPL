
<?php
include 'koneksi.php';
include 'auth.php';

$id_guru = $_SESSION['id_user'];

$query_sesi = "SELECT sesi_absen.*, jadwal.mapel, jadwal.kelas
               FROM sesi_absen
               JOIN jadwal ON sesi_absen.id_jadwal = jadwal.id_jadwal
               WHERE sesi_absen.id_guru = '$id_guru'
               ORDER BY sesi_absen.tanggal DESC";

$hasil_sesi = mysqli_query($koneksi, $query_sesi);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Absensi</title>
</head>
<body>

    <h1>Edit Absensi</h1>

    <h2>Daftar Sesi Absensi</h2>

    <table border="1" cellpadding="8">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Mata Pelajaran</th>
            <th>Kelas</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($hasil_sesi)) {
        ?>

        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['tanggal']; ?></td>
            <td><?php echo $data['mapel']; ?></td>
            <td><?php echo $data['kelas']; ?></td>
            <td>
                <a href="edit_absen.php?id=<?php echo $data['id_sesi']; ?>">Edit</a>
            </td>
        </tr>

        <?php } ?>
    </table>

    <?php
    if (isset($_GET['id'])) {
        $id_sesi = (int) $_GET['id'];

        $query_cek = "SELECT * FROM sesi_absen
                      WHERE id_sesi = '$id_sesi'
                      AND id_guru = '$id_guru'";
        $hasil_cek = mysqli_query($koneksi, $query_cek);

        if (mysqli_num_rows($hasil_cek) == 0) {
            die("Sesi absensi tidak ditemukan.");
        }

        $query_detail = "SELECT detail_absen.*, siswa.nis, siswa.nama_siswa
                         FROM detail_absen
                         JOIN siswa ON detail_absen.id_siswa = siswa.id_siswa
                         WHERE detail_absen.id_sesi = '$id_sesi'
                         ORDER BY siswa.nama_siswa";
        $hasil_detail = mysqli_query($koneksi, $query_detail);
    ?>

    <h2>Ubah Status Absensi</h2>
    <form action="proses_edit_absen.php" method="POST">
        <input type="hidden" name="id_sesi" value="<?php echo $id_sesi; ?>">

        <table border="1" cellpadding="8">
            <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Status</th>
            </tr>

            <?php
            $no = 1;
            while ($data_siswa = mysqli_fetch_assoc($hasil_detail)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($data_siswa['nis']); ?></td>
                <td><?php echo htmlspecialchars($data_siswa['nama_siswa']); ?></td>
                <td>
                    <select name="status[<?php echo $data_siswa['id_siswa']; ?>]">
                        <option value="Hadir" <?php if ($data_siswa['status'] == 'Hadir') echo 'selected'; ?>>Hadir</option>
                        <option value="Izin" <?php if ($data_siswa['status'] == 'Izin') echo 'selected'; ?>>Izin</option>
                        <option value="Sakit" <?php if ($data_siswa['status'] == 'Sakit') echo 'selected'; ?>>Sakit</option>
                        <option value="Alpa" <?php if ($data_siswa['status'] == 'Alpa') echo 'selected'; ?>>Alpa</option>
                    </select>
                </td>
            </tr>

            <?php } ?>

        </table>

        <br>

        <button type="submit" name="update">Simpan Perubahan</button>

    </form>

    <?php } ?>

    <br>
    <a href="index.php">Kembali ke Dashboard</a>

</body>
</html>
