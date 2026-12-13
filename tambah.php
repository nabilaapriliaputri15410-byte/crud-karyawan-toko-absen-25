<?php
include 'config/koneksi.php';
wajib_login();

$nama = '';
$jabatan = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $nama = trim($_POST['nama'] ?? '');
    $jabatan = trim($_POST['jabatan'] ?? '');

    if ($nama === '' || $jabatan === '') {
        $error = "Nama dan jabatan wajib diisi!";
    } else {
        $sql = "INSERT INTO karyawan_toko (nama, jabatan) VALUES (?, ?)";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "ss", $nama, $jabatan);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            set_pesan("Data karyawan berhasil ditambahkan.", "success");
            kembali("index.php");
        } else {
            $error = "Gagal menambahkan data: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Karyawan Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Tambah Data Karyawan Toko</h5>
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
                                placeholder="Contoh: Andi Wijaya"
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
                                placeholder="Contoh: Kasir"
                                required
                            >
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-secondary">Kembali</a>
                            <button type="submit" class="btn btn-success">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>