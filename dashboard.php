<?php
// dashboard.php
session_start();

// Proteksi halaman - jika belum login, arahkan ke login
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

require_once 'config/database.php';

// 1. Ambil Statistik: Total Jenis Barang (Modul 5: Aggregate - COUNT)
$query_total_barang = "SELECT COUNT(id_barang) AS total FROM barang";
$result_total_barang = mysqli_query($conn, $query_total_barang);
$row_total_barang = mysqli_fetch_assoc($result_total_barang);
$total_barang = $row_total_barang['total'];

// 2. Ambil Statistik: Total Stok Barang (Modul 5: Aggregate - SUM)
$query_total_stok = "SELECT SUM(stok_saat_ini) AS total FROM barang";
$result_total_stok = mysqli_query($conn, $query_total_stok);
$row_total_stok = mysqli_fetch_assoc($result_total_stok);
$total_stok = $row_total_stok['total'] ?? 0;

// 3. Ambil Statistik: Stok Menipis (Modul 5: Aggregate - COUNT dengan WHERE)
$query_stok_kritis = "SELECT COUNT(id_barang) AS total FROM barang WHERE stok_saat_ini < stok_minimum";
$result_stok_kritis = mysqli_query($conn, $query_stok_kritis);
$row_stok_kritis = mysqli_fetch_assoc($result_stok_kritis);
$total_kritis = $row_stok_kritis['total'];

// 4. Ambil Daftar Barang dengan Stok Menipis (Modul 3: DML - SELECT & Modul 6: JOIN)
$query_daftar_kritis = "SELECT b.*, k.nama_kategori 
                        FROM barang b 
                        LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                        WHERE b.stok_saat_ini < b.stok_minimum 
                        ORDER BY b.stok_saat_ini ASC";
$result_daftar_kritis = mysqli_query($conn, $query_daftar_kritis);

// 5. Ambil Stok per Kategori untuk Progress Bar (Modul 5 & 6: Agregasi & JOIN)
$query_kategori_stok = "SELECT k.nama_kategori, COALESCE(SUM(b.stok_saat_ini), 0) AS total_kategori_stok 
                        FROM kategori k 
                        LEFT JOIN barang b ON k.id_kategori = b.id_kategori 
                        GROUP BY k.id_kategori";
$result_kategori_stok = mysqli_query($conn, $query_kategori_stok);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Sistem Informasi Gudang</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light text-dark">

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
                <i class="bi bi-box-seam text-primary me-2 fs-3"></i>
                <span class="fw-bold">INVENTORY GUDANG</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active fw-medium px-3 text-primary" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3" href="barang/index.php">
                            <i class="bi bi-archive me-1"></i> Data Barang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3 text-success" href="transaksi/masuk.php">
                            <i class="bi bi-box-arrow-in-down me-1"></i> Barang Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3 text-danger" href="transaksi/keluar.php">
                            <i class="bi bi-box-arrow-up me-1"></i> Barang Keluar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3" href="laporan/index.php">
                            <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <span class="badge bg-secondary py-2 px-3 text-capitalize mb-2 mb-lg-0">
                            <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['username']); ?>
                            (<?= htmlspecialchars($_SESSION['role']); ?>)
                        </span>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-danger btn-sm px-3" href="logout.php"
                            onclick="return confirm('Apakah Anda yakin ingin logout?')">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">

        <!-- Welcome Jumbotron -->
        <div class="p-4 mb-4 rounded bg-white border">
            <div class="container-fluid py-2">
                <h1 class="display-6 fw-bold text-primary">Selamat Datang,
                    <?= htmlspecialchars($_SESSION['username']); ?>!</h1>
                <p class="col-md-10 fs-6 text-muted mb-0">Sistem Pengelolaan Gudang Anda aktif. Anda login sebagai
                    <strong class="text-dark text-capitalize"><?= htmlspecialchars($_SESSION['role']); ?></strong>.
                    Gunakan panel kontrol di bawah ini untuk memantau stok, mencatat transaksi masuk/keluar, dan
                    mengunduh laporan.</p>
            </div>
        </div>

        <!-- 3 Cards Statistik -->
        <div class="row g-4 mb-5">
            <!-- Total Jenis Barang -->
            <div class="col-md-4">
                <div class="card bg-white border h-100">
                    <div class="card-body d-flex align-items-center justify-content-between p-4">
                        <div>
                            <p class="text-muted mb-1 fw-semibold text-uppercase small">Total Jenis Barang</p>
                            <h2 class="display-6 fw-bold text-dark mb-0"><?= number_format($total_barang); ?></h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-box-seam text-primary fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Total Stok Barang -->
            <div class="col-md-4">
                <div class="card bg-white border h-100">
                    <div class="card-body d-flex align-items-center justify-content-between p-4">
                        <div>
                            <p class="text-muted mb-1 fw-semibold text-uppercase small">Total Stok Terkumpul</p>
                            <h2 class="display-6 fw-bold text-dark mb-0"><?= number_format($total_stok); ?></h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-boxes text-success fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stok Menipis -->
            <div class="col-md-4">
                <div class="card bg-white border h-100">
                    <div class="card-body d-flex align-items-center justify-content-between p-4">
                        <div>
                            <p class="text-muted mb-1 fw-semibold text-uppercase small">Barang Stok Menipis</p>
                            <h2 class="display-6 fw-bold text-danger mb-0"><?= number_format($total_kritis); ?></h2>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded">
                            <i class="bi bi-exclamation-triangle-fill text-danger fs-2"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Daftar Barang Stok Menipis -->
            <div class="col-lg-7">
                <div class="card bg-white border h-100">
                    <div
                        class="card-header bg-white border-bottom py-3 px-4 d-flex align-items-center justify-content-between">
                        <h5 class="fw-bold text-danger mb-0">
                            <i class="bi bi-bell-fill me-2"></i>Peringatan Stok Menipis
                        </h5>
                        <span class="badge bg-danger fw-bold"><?= $total_kritis; ?> Barang Kritis</span>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <?php if (mysqli_num_rows($result_daftar_kritis) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-bordered align-middle mt-3 mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="px-3">Kode</th>
                                            <th>Nama Barang</th>
                                            <th class="text-center">Min. Stok</th>
                                            <th class="text-center">Stok Saat Ini</th>
                                            <th>Lokasi Rak</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($row = mysqli_fetch_assoc($result_daftar_kritis)): ?>
                                            <tr>
                                                <td class="px-3 fw-bold text-primary">
                                                    <?= htmlspecialchars($row['kode_barang']); ?></td>
                                                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                                <td class="text-center text-muted"><?= $row['stok_minimum']; ?></td>
                                                <td class="text-center">
                                                    <span class="badge bg-danger fw-bold px-2 py-1.5">
                                                        <?= $row['stok_saat_ini']; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border">
                                                        Rak: <?= htmlspecialchars($row['lokasi_rak'] ?: '-'); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="bi bi-check-circle text-success display-4 mb-3 d-block"></i>
                                <p class="text-muted mb-0">Stok semua barang aman! Tidak ada stok di bawah batas minimum.
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Distribusi Stok per Kategori (Progress Bar) -->
            <div class="col-lg-5">
                <div class="card bg-white border h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-primary mb-0">
                            <i class="bi bi-pie-chart-fill me-2"></i>Distribusi Kategori
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-4">Grafik representasi total jumlah unit stok barang berdasarkan
                            setiap kategori yang terdaftar.</p>

                        <?php
                        if ($total_stok > 0) {
                            while ($cat = mysqli_fetch_assoc($result_kategori_stok)) {
                                $percentage = ($cat['total_kategori_stok'] / $total_stok) * 100;
                                // Menentukan warna progress bar berdasarkan persentase
                                $bar_color = "bg-primary";
                                if ($percentage > 50) {
                                    $bar_color = "bg-success";
                                } elseif ($percentage < 15) {
                                    $bar_color = "bg-warning text-dark";
                                }
                                ?>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span
                                            class="fw-semibold text-dark"><?= htmlspecialchars($cat['nama_kategori']); ?></span>
                                        <span class="text-muted small">
                                            <strong><?= number_format($cat['total_kategori_stok']); ?></strong> unit
                                            (<?= number_format($percentage, 1); ?>%)
                                        </span>
                                    </div>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar <?= $bar_color; ?>" role="progressbar"
                                            style="width: <?= $percentage; ?>%;" aria-valuenow="<?= $percentage; ?>"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            <?php
                            }
                        } else {
                            ?>
                            <div class="text-center py-5">
                                <i class="bi bi-bar-chart text-muted display-4 mb-3 d-block"></i>
                                <p class="text-muted mb-0">Belum ada data stok barang untuk dikategorikan.</p>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <footer class="text-center text-muted py-4 mt-5 border-top bg-white">
        <div class="container">
            <p class="mb-0 small">&copy; 2026 Universitas Bhinneka PGRI - UAS Basis Data</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>