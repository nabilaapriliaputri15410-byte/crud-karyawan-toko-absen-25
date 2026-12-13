<?php
include 'config/koneksi.php';
wajib_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    set_pesan("ID karyawan tidak valid.", "danger");
    kembali("index.php");
}

$sql = "SELECT id_karyawan, nama, jabatan FROM karyawan_toko WHERE id_karyawan = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    set_pesan("Data karyawan tidak ditemukan.", "danger");
    kembali("index.php");
}

$nama = $data['nama'];
$jabatan = $data['jabatan'];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');

    if ($nama === '' || $jabatan === '') {
        $error = "Nama dan jabatan wajib diisi!";
    } else {
        $sql_update = "UPDATE karyawan_toko SET nama = ?, jabatan = ? WHERE id_karyawan = ?";
        $stmt_update = mysqli_prepare($koneksi, $sql_update);
        mysqli_stmt_bind_param($stmt_update, "ssi", $nama, $jabatan, $id);

        if (mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);
            set_pesan("Data karyawan berhasil diperbarui.", "success");
            kembali("index.php");
        } else {
            $error = "Gagal memperbarui data: " . mysqli_stmt_error($stmt_update);
            mysqli_stmt_close($stmt_update);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Karyawan Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Edit Data Karyawan Toko</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($error !== '') { ?>
                        <div class="alert alert-danger"><?php echo e($error); ?></div>
                    <?php } ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

                        <div class="mb-3">
                            <label class="form-label">Nama Karyawan</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                value="<?php echo e($nama); ?>"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Jabatan</label>
                            <input
                                type="text"
                                name="jabatan"
                                class="form-control"
                                value="<?php echo e($jabatan); ?>"
                                required
                            >
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-warning">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>