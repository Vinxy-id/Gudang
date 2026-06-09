<?php
/** @var mysqli $conn */
// barang/proses.php
session_start();

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

require_once '../config/database.php';

// Memeriksa parameter aksi
$aksi = $_GET['aksi'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. PROSES TAMBAH BARANG (Modul 3: DML - INSERT)
    if ($aksi == 'tambah') {
        $kode_barang = mysqli_real_escape_string($conn, strtoupper(trim($_POST['kode_barang'])));
        $nama_barang = mysqli_real_escape_string($conn, trim($_POST['nama_barang']));
        $stok_saat_ini = (int)$_POST['stok_saat_ini'];
        $stok_minimum = (int)$_POST['stok_minimum'];
        $id_kategori = (int)$_POST['id_kategori'];
        $lokasi_rak = mysqli_real_escape_string($conn, trim($_POST['lokasi_rak']));

        // Validasi kelengkapan data
        if (empty($kode_barang) || empty($nama_barang) || empty($id_kategori)) {
            header("Location: index.php?error=input_tidak_lengkap");
            exit;
        }

        // Validasi keunikan kode_barang
        $cek_query = "SELECT id_barang FROM barang WHERE kode_barang = ?";
        $stmt_cek = mysqli_prepare($conn, $cek_query);
        mysqli_stmt_bind_param($stmt_cek, "s", $kode_barang);
        mysqli_stmt_execute($stmt_cek);
        mysqli_stmt_store_result($stmt_cek);
        $jumlah_duplikat = mysqli_stmt_num_rows($stmt_cek);
        mysqli_stmt_close($stmt_cek);

        if ($jumlah_duplikat > 0) {
            header("Location: index.php?error=kode_duplikat");
            exit;
        }

        // Insert ke database menggunakan prepared statement
        $insert_query = "INSERT INTO barang (kode_barang, nama_barang, stok_saat_ini, stok_minimum, lokasi_rak, id_kategori) 
                         VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = mysqli_prepare($conn, $insert_query);
        
        if ($stmt_insert) {
            mysqli_stmt_bind_param($stmt_insert, "ssiisi", $kode_barang, $nama_barang, $stok_saat_ini, $stok_minimum, $lokasi_rak, $id_kategori);
            
            if (mysqli_stmt_execute($stmt_insert)) {
                header("Location: index.php?sukses=tambah");
            } else {
                header("Location: index.php?error=db_gagal");
            }
            mysqli_stmt_close($stmt_insert);
        } else {
            header("Location: index.php?error=db_gagal");
        }
        exit;
    }

    // 2. PROSES EDIT BARANG (Modul 3: DML - UPDATE)
    if ($aksi == 'edit') {
        $id_barang = (int)$_POST['id_barang'];
        $kode_barang = mysqli_real_escape_string($conn, strtoupper(trim($_POST['kode_barang'])));
        $nama_barang = mysqli_real_escape_string($conn, trim($_POST['nama_barang']));
        $stok_saat_ini = (int)($_POST['stok_saat_ini'] ?? 0);
        $stok_minimum = (int)$_POST['stok_minimum'];
        $id_kategori = (int)$_POST['id_kategori'];
        $lokasi_rak = mysqli_real_escape_string($conn, trim($_POST['lokasi_rak']));

        // Validasi input wajib
        if (empty($id_barang) || empty($kode_barang) || empty($nama_barang) || empty($id_kategori)) {
            header("Location: index.php?error=input_tidak_lengkap");
            exit;
        }

        // Validasi keunikan kode_barang (abaikan milik data ini sendiri)
        $cek_query = "SELECT id_barang FROM barang WHERE kode_barang = ? AND id_barang != ?";
        $stmt_cek = mysqli_prepare($conn, $cek_query);
        mysqli_stmt_bind_param($stmt_cek, "si", $kode_barang, $id_barang);
        mysqli_stmt_execute($stmt_cek);
        mysqli_stmt_store_result($stmt_cek);
        $jumlah_duplikat = mysqli_stmt_num_rows($stmt_cek);
        mysqli_stmt_close($stmt_cek);

        if ($jumlah_duplikat > 0) {
            header("Location: index.php?error=kode_duplikat&edit=" . $id_barang);
            exit;
        }

        // Update ke database
        $update_query = "UPDATE barang SET kode_barang = ?, nama_barang = ?, stok_saat_ini = ?, stok_minimum = ?, lokasi_rak = ?, id_kategori = ? 
                         WHERE id_barang = ?";
        $stmt_update = mysqli_prepare($conn, $update_query);
        
        if ($stmt_update) {
            mysqli_stmt_bind_param($stmt_update, "ssiisii", $kode_barang, $nama_barang, $stok_saat_ini, $stok_minimum, $lokasi_rak, $id_kategori, $id_barang);
            
            if (mysqli_stmt_execute($stmt_update)) {
                header("Location: index.php?sukses=edit");
            } else {
                header("Location: index.php?error=db_gagal");
            }
            mysqli_stmt_close($stmt_update);
        } else {
            header("Location: index.php?error=db_gagal");
        }
        exit;
    }
}

// 3. PROSES HAPUS BARANG (Modul 3: DML - DELETE)
if ($aksi == 'hapus') {
    $id_barang = (int)$_GET['id'];

    if (empty($id_barang)) {
        header("Location: index.php?error=input_tidak_lengkap");
        exit;
    }

    // Eksekusi delete dengan prepared statement
    $delete_query = "DELETE FROM barang WHERE id_barang = ?";
    $stmt_delete = mysqli_prepare($conn, $delete_query);
    
    if ($stmt_delete) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id_barang);
        
        if (mysqli_stmt_execute($stmt_delete)) {
            header("Location: index.php?sukses=hapus");
        } else {
            header("Location: index.php?error=db_gagal");
        }
        mysqli_stmt_close($stmt_delete);
    } else {
        header("Location: index.php?error=db_gagal");
    }
    exit;
}

// Jika ada request aneh-aneh, kembalikan ke index
header("Location: index.php");
exit;
?>
