<?php
include 'koneksi.php';
include 'auth.php';

if (isset($_POST['simpan'])) {
    $id_jadwal = (int) $_POST['id_jadwal'];
    $id_guru = (int) $_SESSION['id_user'];
    $tanggal = date('y-m-d');

    $query_jadwal = "SELECT *FROM jadwal WHERE id_jadwal = '$id_jadwal' AND id_guru = '$id_guru'";
    $hasil_jadwal = mysqli_query($koneksi, $query_jadwal);
    if (mysqli_num_rows($hasil_jadwal) == 0) {
        die("Jadwal tidak ditemukan atau bukan milik guru ini.");
    }

    $query_cek = "SELECT * FROM sesi_absen WHERE id_jadwal = '$id_jadwal' AND tanggal = '$tanggal'";
    $hasil_cek = mysqli_query($koneksi, $query_cek);

    if (mysqli_num_rows($hasil_cek) > 0) {
        die("Absensi untuk jadwal ini hari ini sudah dibuat.");
    }

    mysqli_begin_transaction($koneksi);

    $query_sesi = "INSERT INTO sesi_absen (id_jadwal, id_guru, tanggal) VALUES ('$id_jadwal', '$id_guru', '$tanggal')";

    if (!mysqli_query($koneksi, $query_sesi)) {
        mysqli_rollback($koneksi);
        die("Gagal membuat sesi absensi.");
    }

    $id_sesi = mysqli_insert_id($koneksi);

    foreach ($_POST['status'] as $id_siswa => $status) {
        $id_siswa = (int) $id_siswa;

        $daftar_status = ['Hadir', 'Izin', 'Sakit', 'Alpa'];

        if (!in_array($status, $daftar_status)) {
            mysqli_rollback($koneksi);
            die("Status absensi tidak valid.");
        }

        $query_detail = "INSERT INTO detail_absen (id_sesi, id_siswa, status) VALUES ('$id_sesi', '$id_siswa', '$status')";

        if (!mysqli_query($koneksi, $query_detail)) {
            mysqli_rollback($koneksi);
            die("Gagal menyimpan data absensi.");
        }
    }

    mysqli_commit($koneksi);

    header("Location: index.php");
    exit;
}
?>