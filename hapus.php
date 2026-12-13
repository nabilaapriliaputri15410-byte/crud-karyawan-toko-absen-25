<?php
include 'config/koneksi.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_pesan("Metode request tidak diizinkan.", "danger");
    kembali("index.php");
}

cek_csrf();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_pesan("ID karyawan tidak valid.", "danger");
    kembali("index.php");
}

$sql = "DELETE FROM karyawan_toko WHERE id_karyawan = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        set_pesan("Data karyawan berhasil dihapus.", "success");
    } else {
        set_pesan("Data karyawan tidak ditemukan.", "warning");
    }
} else {
    set_pesan("Gagal menghapus data: " . mysqli_stmt_error($stmt), "danger");
}

mysqli_stmt_close($stmt);
kembali("index.php");