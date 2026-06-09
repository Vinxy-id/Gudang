<?php
/** @var mysqli $conn */
// barang/index.php
session_start();

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';

// Ambil Kategori untuk Dropdown Form
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$result_kategori = mysqli_query($conn, $query_kategori);
$list_kategori = [];
while ($row = mysqli_fetch_assoc($result_kategori)) {
    $list_kategori[] = $row;
}

// Inisialisasi parameter pencarian
$search = '';
$where_clause = '';

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));
    if ($search !== '') {
        // Implementasi Modul 4: String LOWER() untuk pencarian case-insensitive
        $where_clause = " WHERE LOWER(b.nama_barang) LIKE LOWER('%$search%') 
                          OR LOWER(b.kode_barang) LIKE LOWER('%$search%') 
                          OR LOWER(b.lokasi_rak) LIKE LOWER('%$search%') ";
    }
}

// Ambil semua barang dengan JOIN ke kategori (Modul 3: DML - SELECT & Modul 6: JOIN - INNER JOIN)
$query_barang = "SELECT b.*, k.nama_kategori 
                 FROM barang b 
                 INNER JOIN kategori k ON b.id_kategori = k.id_kategori" 
                 . $where_clause . 
                 " ORDER BY b.id_barang DESC";
$result_barang = mysqli_query($conn, $query_barang);

// Load data untuk form EDIT jika parameter edit dikirim
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int)$_GET['edit'];
    $query_edit = "SELECT * FROM barang WHERE id_barang = $edit_id";
    $result_edit = mysqli_query($conn, $query_edit);
    if ($row_edit = mysqli_fetch_assoc($result_edit)) {
        $edit_data = $row_edit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Barang | Sistem Gudang</title>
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
                        <a class="nav-link active fw-medium px-3 text-primary" href="index.php">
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
                <?php 
                    if ($_GET['sukses'] == 'tambah') echo "Data barang berhasil ditambahkan!";
                    elseif ($_GET['sukses'] == 'edit') echo "Data barang berhasil diperbarui!";
                    elseif ($_GET['sukses'] == 'hapus') echo "Data barang berhasil dihapus!";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?php 
                    if ($_GET['error'] == 'kode_duplikat') echo "Gagal: Kode barang sudah digunakan oleh barang lain!";
                    elseif ($_GET['error'] == 'db_gagal') echo "Gagal: Kesalahan pada operasi database.";
                    elseif ($_GET['error'] == 'input_tidak_lengkap') echo "Gagal: Semua field form wajib diisi dengan benar.";
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Panel Utama CRUD -->
        <div class="card bg-white border">
            <div class="card-header bg-white py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <h5 class="fw-bold text-primary mb-0">
                    <i class="bi bi-box me-2"></i>Daftar Barang Gudang
                </h5>
                
                <div class="d-flex gap-2 flex-wrap">
                    <!-- Form Pencarian (LOWER pencarian) -->
                    <form action="" method="GET" class="d-flex align-items-center gap-2">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari barang..." value="<?= htmlspecialchars($search); ?>">
                            <?php if ($search !== ''): ?>
                                <a href="index.php" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                            <?php endif; ?>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
                        </div>
                    </form>

                    <!-- Tombol Tambah Barang -->
                    <button class="btn btn-success fw-medium" data-bs-toggle="modal" data-bs-target="#modalTambah">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Barang
                    </button>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-3" style="width: 50px;">No</th>
                                <th>Kode Barang</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Min. Stok</th>
                                <th>Lokasi Rak</th>
                                <th class="text-center" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1;
                            if (mysqli_num_rows($result_barang) > 0):
                                while ($row = mysqli_fetch_assoc($result_barang)): 
                                    $is_low = $row['stok_saat_ini'] < $row['stok_minimum'];
                            ?>
                                <tr>
                                    <td class="px-3 text-muted"><?= $no++; ?></td>
                                    <td class="fw-bold text-primary"><?= htmlspecialchars($row['kode_barang']); ?></td>
                                    <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($row['nama_kategori']); ?></span>
                                    </td>
                                    <td class="text-center fw-bold">
                                        <span class="badge <?= $is_low ? 'bg-danger' : 'bg-success' ?> px-2.5 py-1.5 text-white">
                                            <?= htmlspecialchars($row['stok_saat_ini']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center text-muted"><?= htmlspecialchars($row['stok_minimum']); ?></td>
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            Rak: <?= htmlspecialchars($row['lokasi_rak'] ?: '-'); ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="index.php?edit=<?= $row['id_barang']; ?><?= $search ? '&search='.urlencode($search) : ''; ?>" class="btn btn-warning" title="Edit Barang">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <a href="proses.php?aksi=hapus&id=<?= $row['id_barang']; ?>" class="btn btn-danger" title="Hapus Barang" onclick="return confirm('Apakah Anda yakin ingin menghapus barang <?= htmlspecialchars($row['nama_barang']); ?>? Riwayat transaksi barang ini juga akan terhapus!')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php 
                                endwhile; 
                            else: 
                            ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="bi bi-search display-6 mb-3 d-block"></i>
                                        Tidak ada data barang ditemukan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH BARANG -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-white text-dark border shadow">
                <div class="modal-header">
                    <h5 class="modal-title text-primary" id="modalTambahLabel"><i class="bi bi-plus-circle me-2"></i>Tambah Barang Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="proses.php?aksi=tambah" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="kode_barang" name="kode_barang" placeholder="contoh: BRG-100" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" placeholder="Nama barang" required>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="stok_saat_ini" class="form-label">Stok Awal</label>
                                <input type="number" class="form-control" id="stok_saat_ini" name="stok_saat_ini" value="0" min="0">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="stok_minimum" class="form-label">Stok Minimum</label>
                                <input type="number" class="form-control" id="stok_minimum" name="stok_minimum" value="5" min="1">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="id_kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="id_kategori" name="id_kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($list_kategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="lokasi_rak" class="form-label">Lokasi Rak</label>
                            <input type="text" class="form-control" id="lokasi_rak" name="lokasi_rak" placeholder="contoh: A-01">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT BARANG -->
    <?php if ($edit_data): ?>
    <div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content bg-white text-dark border shadow">
                <div class="modal-header">
                    <h5 class="modal-title text-warning" id="modalEditLabel"><i class="bi bi-pencil-square me-2"></i>Edit Data Barang</h5>
                    <!-- Button close modal should redirect to list page to clear edit state from URL -->
                    <a href="index.php<?= $search ? '?search='.urlencode($search) : ''; ?>" class="btn-close"></a>
                </div>
                <form action="proses.php?aksi=edit" method="POST">
                    <input type="hidden" name="id_barang" value="<?= $edit_data['id_barang']; ?>">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_kode_barang" name="kode_barang" value="<?= htmlspecialchars($edit_data['kode_barang']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="edit_nama_barang" name="nama_barang" value="<?= htmlspecialchars($edit_data['nama_barang']); ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label for="edit_stok_saat_ini" class="form-label">Stok Saat Ini</label>
                                <input type="number" class="form-control" id="edit_stok_saat_ini" name="stok_saat_ini" value="<?= $edit_data['stok_saat_ini']; ?>" min="0">
                            </div>
                            <div class="col-6 mb-3">
                                <label for="edit_stok_minimum" class="form-label">Stok Minimum</label>
                                <input type="number" class="form-control" id="edit_stok_minimum" name="stok_minimum" value="<?= $edit_data['stok_minimum']; ?>" min="1">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_id_kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select" id="edit_id_kategori" name="id_kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($list_kategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori']; ?>" <?= ($kat['id_kategori'] == $edit_data['id_kategori']) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($kat['nama_kategori']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_lokasi_rak" class="form-label">Lokasi Rak</label>
                            <input type="text" class="form-control" id="edit_lokasi_rak" name="lokasi_rak" value="<?= htmlspecialchars($edit_data['lokasi_rak']); ?>">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <a href="index.php<?= $search ? '?search='.urlencode($search) : ''; ?>" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning text-dark">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="text-center text-muted py-4 mt-5 border-top bg-white">
        <div class="container">
            <p class="mb-0 small">&copy; 2026 Universitas Bhinneka PGRI - UAS Basis Data</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script to Trigger Edit Modal Automatically if $_GET['edit'] is present -->
    <?php if ($edit_data): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var myModal = new bootstrap.Modal(document.getElementById('modalEdit'), {
                keyboard: false,
                backdrop: 'static'
            });
            myModal.show();
        });
    </script>
    <?php endif; ?>
</body>
</html>
