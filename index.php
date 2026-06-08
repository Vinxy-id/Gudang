<?php
// index.php
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}

require_once 'config/database.php';

$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Email dan password wajib diisi!";
    } else {
        // prepared statement untuk keamanan dari SQL injection (Modul 3: DML - SELECT)
        $query = "SELECT * FROM user WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);

            if ($row = mysqli_fetch_assoc($result)) {
                // Verifikasi password hash
                if (password_verify($password, $row['password'])) {
                    // Set session
                    $_SESSION['login'] = true;
                    $_SESSION['id_user'] = $row['id_user'];
                    $_SESSION['username'] = $row['username'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['role'] = $row['role'];

                    header("Location: dashboard.php");
                    exit;
                } else {
                    $error = "Password salah!";
                }
            } else {
                $error = "Email tidak terdaftar!";
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = "Terjadi kesalahan sistem.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Informasi Gudang</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light text-dark min-vh-100 d-flex align-items-center justify-content-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card bg-white border p-4">
                    <div class="card-body">
                        <!-- Judul dan Logo Sistem -->
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary mb-1">INVENTORY GUDANG</h2>
                            <p class="text-muted small">Sistem Informasi Pengelolaan Stok Barang</p>
                        </div>

                        <!-- Alert Pesan Kesalahan -->
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <strong>Gagal!</strong> <?= htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Form Login -->
                        <form action="" method="POST" novalidate>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="contoh: admin@gudang.com" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control form-control-lg" id="password" name="password" placeholder="••••••••" required>
                            </div>

                            <button type="submit" name="login" class="btn btn-primary btn-lg w-100 fw-semibold mb-3">
                                Masuk ke Sistem
                            </button>
                        </form>

                        <!-- Info Akun Uji Coba -->
                        <div class="bg-light p-3 rounded mt-3 border">
                            <span class="text-primary fw-bold d-block mb-1 small">Akun Uji Coba (Demo):</span>
                            <div class="row text-muted small">
                                <div class="col-6">
                                    <strong>Admin:</strong><br>
                                    email: admin@gudang.com<br>
                                    pass: admin123
                                </div>
                                <div class="col-6">
                                    <strong>Staff:</strong><br>
                                    email: staff@gudang.com<br>
                                    pass: staff123
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <span class="text-muted small">&copy; 2026 Universitas Bhinneka PGRI - UAS Basis Data</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>