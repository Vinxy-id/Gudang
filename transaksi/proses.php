<?php
/** @var mysqli $conn */
// transaksi/proses.php
session_start();

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';

$aksi = $_GET['aksi'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 1. PROSES TRANSAKSI MASUK (Modul 3: DML - INSERT & UPDATE)
    if ($aksi == 'masuk') {
        $id_barang = (int)$_POST['id_barang'];
        $jumlah = (int)$_POST['jumlah'];
        $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
        $keterangan = mysqli_real_escape_string($conn, trim($_POST['keterangan']));

        // Validasi input
        if (empty($id_barang) || empty($jumlah) || empty($tanggal)) {
            header("Location: masuk.php?error=input_tidak_lengkap");
            exit;
        }

        // Start transaction for database integrity
        mysqli_begin_transaction($conn);

        try {
            // A. Simpan log transaksi masuk
            $query_masuk = "INSERT INTO transaksi_masuk (id_barang, jumlah, tanggal, keterangan) VALUES (?, ?, ?, ?)";
            $stmt_masuk = mysqli_prepare($conn, $query_masuk);
            mysqli_stmt_bind_param($stmt_masuk, "iiss", $id_barang, $jumlah, $tanggal, $keterangan);
            mysqli_stmt_execute($stmt_masuk);
            mysqli_stmt_close($stmt_masuk);

            // B. Tambah stok barang (Modul 3: DML - UPDATE)
            $query_update = "UPDATE barang SET stok_saat_ini = stok_saat_ini + ? WHERE id_barang = ?";
            $stmt_update = mysqli_prepare($conn, $query_update);
            mysqli_stmt_bind_param($stmt_update, "ii", $jumlah, $id_barang);
            mysqli_stmt_execute($stmt_update);
            mysqli_stmt_close($stmt_update);

            // Commit transaction
            mysqli_commit($conn);
            header("Location: masuk.php?sukses=1");
        } catch (Exception $e) {
            mysqli_rollback($conn);
            header("Location: masuk.php?error=db_gagal");
        }
        exit;
    }

    // 2. PROSES TRANSAKSI KELUAR (Modul 3: DML - INSERT & UPDATE)
    if ($aksi == 'keluar') {
        $id_barang = (int)$_POST['id_barang'];
        $jumlah = (int)$_POST['jumlah'];
        $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
        $tujuan = mysqli_real_escape_string($conn, trim($_POST['tujuan']));
        $penerima = mysqli_real_escape_string($conn, trim($_POST['penerima']));

        // Validasi input
        if (empty($id_barang) || empty($jumlah) || empty($tanggal) || empty($tujuan) || empty($penerima)) {
            header("Location: keluar.php?error=input_tidak_lengkap");
            exit;
        }

        // A. Cek stok saat ini terlebih dahulu sebelum memproses
        $query_cek = "SELECT stok_saat_ini FROM barang WHERE id_barang = ?";
        $stmt_cek = mysqli_prepare($conn, $query_cek);
        mysqli_stmt_bind_param($stmt_cek, "i", $id_barang);
        mysqli_stmt_execute($stmt_cek);
        $result_cek = mysqli_stmt_get_result($stmt_cek);
        $row_cek = mysqli_fetch_assoc($result_cek);
        mysqli_stmt_close($stmt_cek);

        if (!$row_cek) {
            header("Location: keluar.php?error=db_gagal");
            exit;
        }

        $stok_saat_ini = $row_cek['stok_saat_ini'];

        // Cek apakah stok cukup
        if ($stok_saat_ini < $jumlah) {
            header("Location: keluar.php?error=stok_kurang");
            exit;
        }

        // Start transaction for database integrity
        mysqli_begin_transaction($conn);

        try {
            // B. Simpan log transaksi keluar
            $query_keluar = "INSERT INTO transaksi_keluar (id_barang, jumlah, tanggal, tujuan, penerima) VALUES (?, ?, ?, ?, ?)";
            $stmt_keluar = mysqli_prepare($conn, $query_keluar);
            mysqli_stmt_bind_param($stmt_keluar, "iisss", $id_barang, $jumlah, $tanggal, $tujuan, $penerima);
            mysqli_stmt_execute($stmt_keluar);
            mysqli_stmt_close($stmt_keluar);

            // C. Kurangi stok barang (Modul 3: DML - UPDATE)
            $query_update = "UPDATE barang SET stok_saat_ini = stok_saat_ini - ? WHERE id_barang = ?";
            $stmt_update = mysqli_prepare($conn, $query_update);
            mysqli_stmt_bind_param($stmt_update, "ii", $jumlah, $id_barang);
            mysqli_stmt_execute($stmt_update);
            mysqli_stmt_close($stmt_update);

            // Commit transaction
            mysqli_commit($conn);
            header("Location: keluar.php?sukses=1");
        } catch (Exception $e) {
            mysqli_rollback($conn);
            header("Location: keluar.php?error=db_gagal");
        }
        exit;
    }
}

// Jika ada request tidak valid, kembalikan ke dashboard
header("Location: ../dashboard.php");
exit;
?>
