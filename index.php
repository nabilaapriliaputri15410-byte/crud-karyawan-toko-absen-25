<?php
include 'config/koneksi.php';
wajib_login();

// Mengambil pesan notifikasi
$pesan = $_SESSION['pesan'] ?? '';
$jenis = $_SESSION['jenis_pesan'] ?? 'success';
unset($_SESSION['pesan'], $_SESSION['jenis_pesan']);

// Mengambil kata kunci pencarian
$cari = trim($_GET['cari'] ?? '');

// Query data karyawan toko menggunakan prepared statement
$sql = "SELECT id_karyawan, nama, jabatan FROM karyawan_toko";
$params = [];

if ($cari !== '') {
    $sql .= " WHERE nama LIKE ? OR jabatan LIKE ?";
    $keyword = "%" . $cari . "%";
    $params = [$keyword, $keyword];
}

$sql .= " ORDER BY id_karyawan DESC";

$stmt = mysqli_prepare($koneksi, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, "ss", $params[0], $params[1]);
}
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// Menghitung total data karyawan toko
$query_jumlah = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM karyawan_toko");
$data_jumlah = mysqli_fetch_assoc($query_jumlah);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Karyawan Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold text-success mb-1">Dashboard & Data Karyawan Toko</h2>
            <p class="text-muted mb-0">
                Login sebagai: <strong><?php echo e($_SESSION['username'] ?? 'admin'); ?></strong>
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="tambah.php" class="btn btn-success">+ Tambah Karyawan</a>
            <a href="logout.php" class="btn btn-outline-secondary">Logout</a>
        </div>
    </div>

    <!-- Notifikasi -->
    <?php if ($pesan !== '') { ?>
        <div class="alert alert-<?php echo e($jenis); ?> alert-dismissible fade show" role="alert">
            <?php echo e($pesan); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <!-- Ringkasan Dashboard Sederhana -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Karyawan Terdaftar</h6>
                    <h3 class="fw-bold text-success mb-0"><?php echo e($data_jumlah['jumlah'] ?? 0); ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Data Ditampilkan Saat Ini</h6>
                    <h3 class="fw-bold text-primary mb-0"><?php echo mysqli_num_rows($result); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Pencarian -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <form method="GET" action="index.php" class="row g-2">
                <div class="col-md-10">
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari nama atau jabatan karyawan..."
                        value="<?php echo e($cari); ?>"
                    >
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Data Karyawan Toko -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Daftar Karyawan Toko</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-success">
                        <tr>
                            <th width="70">No</th>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th width="170">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($data = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo e($data['id_karyawan']); ?></td>
                            <td><?php echo e($data['nama']); ?></td>
                            <td><?php echo e($data['jabatan']); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo e($data['id_karyawan']); ?>" class="btn btn-warning btn-sm">Edit</a>
                                <form
                                    action="hapus.php"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data karyawan ini?')"
                                >
                                    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">
                                    <input type="hidden" name="id" value="<?php echo e($data['id_karyawan']); ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Data karyawan tidak ditemukan.</td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php mysqli_stmt_close($stmt); ?>