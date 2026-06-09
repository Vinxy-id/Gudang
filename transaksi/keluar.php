<?php
/** @var mysqli $conn */
// transaksi/keluar.php
session_start();

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';

// Ambil data barang untuk dropdown form
$query_barang = "SELECT id_barang, kode_barang, nama_barang, stok_saat_ini FROM barang ORDER BY nama_barang ASC";
$result_barang = mysqli_query($conn, $query_barang);

// Ambil riwayat transaksi keluar dengan JOIN & CONCAT (Modul 4: String - CONCAT, Modul 6: JOIN - INNER JOIN)
$query_history = "SELECT tk.*, b.nama_barang, b.kode_barang,
                         CONCAT('TRX-K-', LPAD(tk.id_keluar, 5, '0')) AS kode_transaksi 
                  FROM transaksi_keluar tk
                  INNER JOIN barang b ON tk.id_barang = b.id_barang 
                  ORDER BY tk.tanggal DESC, tk.id_keluar DESC";
$result_history = mysqli_query($conn, $query_history);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang Keluar | Sistem Gudang</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="../dashboard.php">
                <i class="bi bi-box-seam text-primary me-2 fs-3"></i>
                <span class="fw-bold">INVENTORY GUDANG</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3" href="../dashboard.php">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3" href="../barang/index.php">
                            <i class="bi bi-archive me-1"></i> Data Barang
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3 text-success" href="masuk.php">
                            <i class="bi bi-box-arrow-in-down me-1"></i> Barang Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fw-medium px-3 text-danger" href="keluar.php">
                            <i class="bi bi-box-arrow-up me-1"></i> Barang Keluar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3" href="../laporan/index.php">
                            <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan
                        </a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <span class="badge bg-secondary py-2 px-3 text-capitalize mb-2 mb-lg-0">
                            <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['username']); ?> (<?= htmlspecialchars($_SESSION['role']); ?>)
                        </span>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-danger btn-sm px-3" href="../logout.php" onclick="return confirm('Apakah Anda yakin ingin logout?')">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        
        <!-- Alerts Notifikasi Sukses / Error -->
        <?php if (isset($_GET['sukses'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <strong>Berhasil!</strong> Transaksi barang keluar berhasil dicatat dan stok barang telah dikurangi.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <strong>Gagal!</strong>
                <?php 
                    if ($_GET['error'] == 'stok_kurang') echo "Jumlah keluar melebihi stok barang yang tersedia saat ini!";
                    elseif ($_GET['error'] == 'input_tidak_lengkap') echo "Semua kolom form transaksi wajib diisi dengan benar.";
                    elseif ($_GET['error'] == 'db_gagal') echo "Terjadi kesalahan saat memproses transaksi di database.";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Form Input Barang Keluar -->
            <div class="col-lg-4">
                <div class="card bg-white border h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-danger mb-0">
                            <i class="bi bi-box-arrow-up me-2"></i>Catat Barang Keluar
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="proses.php?aksi=keluar" method="POST">
                            <div class="mb-3">
                                <label for="id_barang" class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                                <select class="form-select" id="id_barang" name="id_barang" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php while ($row = mysqli_fetch_assoc($result_barang)): ?>
                                        <option value="<?= $row['id_barang']; ?>">
                                            <?= htmlspecialchars($row['kode_barang']); ?> - <?= htmlspecialchars($row['nama_barang']); ?> (Stok: <?= $row['stok_saat_ini']; ?>)
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="jumlah" class="form-label">Jumlah Keluar <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" placeholder="Jumlah unit" required>
                            </div>

                            <div class="mb-3">
                                <label for="tanggal" class="form-label">Tanggal Transaksi <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="tujuan" class="form-label">Tujuan Divisi/Lab <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="tujuan" name="tujuan" placeholder="contoh: Lab Komputer A" required>
                            </div>

                            <div class="mb-4">
                                <label for="penerima" class="form-label">Nama Penerima <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="penerima" name="penerima" placeholder="contoh: Dr. Budi Santoso" required>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 fw-semibold">
                                <i class="bi bi-check-circle me-1"></i> Simpan Transaksi
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Tabel Riwayat Barang Keluar -->
            <div class="col-lg-8">
                <div class="card bg-white border h-100">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-primary mb-0">
                            <i class="bi bi-clock-history me-2"></i>Riwayat Barang Keluar
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3">Kode Transaksi</th>
                                        <th>Barang</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Tanggal</th>
                                        <th>Tujuan</th>
                                        <th>Penerima</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($result_history) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($result_history)): ?>
                                            <tr>
                                                <td class="px-3 fw-bold text-danger small"><?= htmlspecialchars($row['kode_transaksi']); ?></td>
                                                <td>
                                                    <span class="d-block fw-bold"><?= htmlspecialchars($row['nama_barang']); ?></span>
                                                    <span class="text-muted small"><?= htmlspecialchars($row['kode_barang']); ?></span>
                                                </td>
                                                <td class="text-center fw-bold text-danger bg-light">
                                                    -<?= htmlspecialchars($row['jumlah']); ?>
                                                </td>
                                                <td class="text-center small text-muted">
                                                    <?= date('d M Y', strtotime($row['tanggal'])); ?>
                                                </td>
                                                <td class="small text-dark">
                                                    <?= htmlspecialchars($row['tujuan']); ?>
                                                </td>
                                                <td class="text-muted small">
                                                    <?= htmlspecialchars($row['penerima']); ?>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="bi bi-inbox-fill display-6 mb-3 d-block text-muted"></i>
                                                Belum ada riwayat transaksi barang keluar.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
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
