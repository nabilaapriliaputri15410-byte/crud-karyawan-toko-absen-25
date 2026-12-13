<?php
include 'config/koneksi.php';

// Kalau sudah login, langsung lempar ke index.php
if (!empty($_SESSION['login'])) {
    kembali("index.php");
}

$pesan = $_SESSION['pesan'] ?? '';
$jenis = $_SESSION['jenis_pesan'] ?? 'danger';
unset($_SESSION['pesan'], $_SESSION['jenis_pesan']);

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = "Username dan password wajib diisi!";
    } else {
        // Cek username di database menggunakan prepared statement
        $sql = "SELECT id_user, username, password FROM users WHERE username = ?";
        $stmt = mysqli_prepare($koneksi, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        // Verifikasi password yang di-hash
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['username'] = $user['username'];

            set_pesan("Selamat datang, " . $user['username'] . "!");
            kembali("index.php");
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Manajemen Karyawan Toko</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Login Admin Toko</h4>
                </div>
                <div class="card-body p-4">
                    <?php if ($pesan !== '') { ?>
                        <div class="alert alert-<?php echo e($jenis); ?>">
                            <?php echo e($pesan); ?>
                        </div>
                    <?php } ?>

                    <?php if ($error !== '') { ?>
                        <div class="alert alert-danger">
                            <?php echo e($error); ?>
                        </div>
                    <?php } ?>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" value="<?php echo e($username); ?>" placeholder="Masukkan username" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Masuk</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>