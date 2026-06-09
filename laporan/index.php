<?php
/** @var mysqli $conn */
// laporan/index.php
session_start();

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';

// Query 1: Agregasi Lengkap (INNER JOIN, GROUP BY, HAVING, ORDER BY DESC)
$sql_laporan_stok = "SELECT k.nama_kategori, 
                            COUNT(b.id_barang) as jumlah_barang, 
                            SUM(b.stok_saat_ini) as total_stok, 
                            AVG(b.stok_saat_ini) as rata_stok,
                            MAX(b.stok_saat_ini) as stok_terbanyak,
                            MIN(b.stok_saat_ini) as stok_tersedikit
                     FROM barang b 
                     INNER JOIN kategori k ON b.id_kategori = k.id_kategori 
                     GROUP BY k.id_kategori
                     HAVING jumlah_barang > 0
                     ORDER BY total_stok DESC";
$result_laporan_stok = mysqli_query($conn, $sql_laporan_stok);

// Query 2: Laporan kategori tanpa barang (LEFT JOIN & ORDER BY ASC)
$sql_laporan_kosong = "SELECT k.nama_kategori, k.created_at 
                       FROM kategori k 
                       LEFT JOIN barang b ON k.id_kategori = b.id_kategori 
                       WHERE b.id_barang IS NULL
                       ORDER BY k.nama_kategori ASC";
$result_laporan_kosong = mysqli_query($conn, $sql_laporan_kosong);

// Query 3: Daftar Semua Kategori & Barang (RIGHT JOIN)
$sql_laporan_right = "SELECT k.nama_kategori, b.nama_barang, b.stok_saat_ini 
                      FROM barang b 
                      RIGHT JOIN kategori k ON b.id_kategori = k.id_kategori 
                      ORDER BY k.nama_kategori ASC, b.nama_barang ASC";
$result_laporan_right = mysqli_query($conn, $sql_laporan_right);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Agregasi & Join | Sistem Gudang</title>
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
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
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
                        <a class="nav-link fw-medium px-3 text-success" href="../transaksi/masuk.php">
                            <i class="bi bi-box-arrow-in-down me-1"></i> Barang Masuk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium px-3 text-danger" href="../transaksi/keluar.php">
                            <i class="bi bi-box-arrow-up me-1"></i> Barang Keluar
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fw-medium px-3 text-primary" href="index.php">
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
                        <a class="btn btn-outline-danger btn-sm px-3" href="../logout.php"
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

        <!-- Header Halaman -->
        <div class="mb-4">
            <h3 class="fw-bold text-primary"><i class="bi bi-file-earmark-bar-graph-fill me-2"></i>Laporan & Analitik
                Gudang</h3>
            <p class="text-muted mb-0">Halaman ini menampilkan data analisis gudang menggunakan fungsi agregasi SQL dan
                relasi JOIN tabel.</p>
        </div>

        <div class="row g-4">
            <!-- 1. Laporan Stok per Kategori -->
            <div class="col-12">
                <div class="card bg-white border">
                    <div
                        class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="bi bi-tag-fill text-primary me-2"></i>Laporan Stok Per Kategori (Agregasi & Inner
                            Join)
                        </h5>
                        <span class="badge bg-primary fw-bold">INNER JOIN</span>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-3">
                            Menggunakan <strong>INNER JOIN</strong> dan <strong>GROUP BY</strong>, beserta fungsi
                            agregat <code>COUNT</code>, <code>SUM</code>, <code>AVG</code>, <code>MAX</code>, dan
                            <code>MIN</code>. Menggunakan <strong>HAVING</strong> untuk memfilter kategori dengan barang
                            > 0, dan <strong>ORDER BY DESC</strong> untuk mengurutkan stok terbanyak.
                        </p>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3" style="width: 60px;">No</th>
                                        <th>Nama Kategori</th>
                                        <th class="text-center">Jumlah Jenis Barang</th>
                                        <th class="text-center">Total Stok</th>
                                        <th class="text-center">Rata-Rata</th>
                                        <th class="text-center">Stok Max</th>
                                        <th class="text-center">Stok Min</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    if (mysqli_num_rows($result_laporan_stok) > 0):
                                        while ($row = mysqli_fetch_assoc($result_laporan_stok)):
                                            ?>
                                            <tr>
                                                <td class="px-3 text-dark"><?= $no++; ?></td>
                                                <td class="fw-bold text-dark"><?= htmlspecialchars($row['nama_kategori']); ?>
                                                </td>
                                                <td class="text-center text-dark fw-bold">
                                                    <?= number_format($row['jumlah_barang']); ?></td>
                                                <td class="text-center text-dark fw-bold">
                                                    <?= number_format($row['total_stok']); ?></td>
                                                <td class="text-center text-dark"><?= number_format($row['rata_stok'], 2); ?>
                                                </td>
                                                <td class="text-center fw-bold text-dark">
                                                    <?= number_format($row['stok_terbanyak']); ?></td>
                                                <td class="text-center fw-bold text-dark">
                                                    <?= number_format($row['stok_tersedikit']); ?></td>
                                            </tr>
                                        <?php
                                        endwhile;
                                    else:
                                        ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-dark">Belum ada data barang
                                                kategori.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. Laporan Kategori Tanpa Barang -->
            <div class="col-12">
                <div class="card bg-white border">
                    <div
                        class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="bi bi-folder-x text-danger me-2"></i>Daftar Kategori Tanpa Barang (Left Join &
                            Null Filter)
                        </h5>
                        <span class="badge bg-warning text-dark fw-bold">LEFT JOIN & ORDER BY ASC</span>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-3">
                            Menggunakan <strong>LEFT JOIN</strong> dari tabel <code>kategori</code> ke
                            <code>barang</code> (dengan <code>WHERE b.id_barang IS NULL</code>) dan diurutkan
                            menggunakan <strong>ORDER BY ASC</strong> berdasarkan nama kategori.
                        </p>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3" style="width: 60px;">No</th>
                                        <th>Nama Kategori</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Status Kategori</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    if (mysqli_num_rows($result_laporan_kosong) > 0):
                                        while ($row = mysqli_fetch_assoc($result_laporan_kosong)):
                                            ?>
                                            <tr>
                                                <td class="px-3 text-dark"><?= $no++; ?></td>
                                                <td class="fw-bold text-danger"><?= htmlspecialchars($row['nama_kategori']); ?>
                                                </td>
                                                <td class="text-dark small">
                                                    <?= date('d M Y H:i', strtotime($row['created_at'])); ?></td>
                                                <td>
                                                    <span class="badge bg-danger text-white px-2 py-1.5 small">
                                                        Kosong (Tidak Ada Barang)
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php
                                        endwhile;
                                    else:
                                        ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-success fw-medium">
                                                <i class="bi bi-check-circle me-1"></i> Semua kategori terdaftar sudah
                                                memiliki barang di dalamnya.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Laporan RIGHT JOIN -->
            <div class="col-12">
                <div class="card bg-white border">
                    <div
                        class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="bi bi-layout-text-sidebar-reverse text-info me-2"></i>Daftar Semua Kategori &
                            Barang (Right Join)
                        </h5>
                        <span class="badge bg-info text-dark fw-bold">RIGHT JOIN</span>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-3">
                            Menggunakan <strong>RIGHT JOIN</strong> dari <code>barang</code> ke <code>kategori</code>.
                            Ini akan memastikan semua data kategori tampil secara urut abjad, baik yang memiliki barang
                            maupun tidak (data barang akan bernilai NULL).
                        </p>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover table-bordered align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3" style="width: 60px;">No</th>
                                        <th>Nama Kategori</th>
                                        <th>Nama Barang</th>
                                        <th class="text-center">Stok Saat Ini</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    if (mysqli_num_rows($result_laporan_right) > 0):
                                        while ($row = mysqli_fetch_assoc($result_laporan_right)):
                                            ?>
                                            <tr>
                                                <td class="px-3 text-dark"><?= $no++; ?></td>
                                                <td class="fw-bold text-dark"><?= htmlspecialchars($row['nama_kategori']); ?>
                                                </td>
                                                <td><?= $row['nama_barang'] ? htmlspecialchars($row['nama_barang']) : '<span class="text-danger small fst-italic">Tidak ada barang</span>'; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?= $row['stok_saat_ini'] !== null ? htmlspecialchars($row['stok_saat_ini']) : '-'; ?>
                                                </td>
                                            </tr>
                                        <?php
                                        endwhile;
                                    else:
                                        ?>
                                        <tr>
                                            <td colspan="4" class="text-center py-4 text-dark">Belum ada data.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. BUKTI QUERY SQL UNTUK PRESENTASI UAS -->
            <!-- <div class="col-12">
                <div class="card bg-white border border-secondary border-opacity-50">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h5 class="fw-bold text-primary mb-0">
                            <i class="bi bi-code-square me-2"></i>Bukti Query SQL (Materi Presentasi UAS)
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-muted small mb-4">Berikut adalah kode query SQL mentah yang digunakan untuk
                            menarik data di atas secara langsung dari database MySQL:</p>

                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-arrow-right-short text-primary"></i>
                                Query 1: Agregasi Lengkap (INNER JOIN, GROUP BY, HAVING, ORDER BY DESC, COUNT, SUM, AVG,
                                MAX, MIN)</h6>
                            <pre
                                class="bg-light text-dark border border-secondary border-opacity-50 p-3 rounded font-monospace"><?= htmlspecialchars($sql_laporan_stok); ?></pre>
                        </div>

                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-arrow-right-short text-primary"></i>
                                Query 2: Laporan Kategori Kosong (LEFT JOIN, IS NULL, ORDER BY ASC)</h6>
                            <pre
                                class="bg-light text-dark border border-secondary border-opacity-50 p-3 rounded font-monospace"><?= htmlspecialchars($sql_laporan_kosong); ?></pre>
                        </div>

                        <div>
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-arrow-right-short text-primary"></i>
                                Query 3: Daftar Semua Kategori & Barang (RIGHT JOIN, ORDER BY ASC)</h6>
                            <pre
                                class="bg-light text-dark border border-secondary border-opacity-50 p-3 rounded font-monospace"><?= htmlspecialchars($sql_laporan_right); ?></pre>
                        </div>
                    </div>
                </div>
            </div> -->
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