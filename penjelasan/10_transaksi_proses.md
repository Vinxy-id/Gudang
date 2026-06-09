# 📖 Penjelasan Baris Per Baris: `transaksi/proses.php`

> **File:** `transaksi/proses.php`  
> **Fungsi:** Mengelola database transaction (Integritas Data) untuk barang masuk dan barang keluar  
> **Total Baris:** 127  
> **Tingkat Kesulitan:** ⭐⭐⭐⭐⭐ Tinggi (Konsep Database Transaction)

---

## 🎯 Fungsi File Ini

File ini bertindak sebagai **pengendali transaksi** (*transaction controller*). File ini sangat penting karena menggunakan konsep **Database Transaction** (`begin_transaction`, `commit`, dan `rollback`). 

Konsep ini menjamin integritas data (agar data tidak timpang). Misalnya, saat barang masuk dicatat, ada 2 proses database:
1. Menyimpan data ke log `transaksi_masuk` (INSERT)
2. Menambah stok barang di tabel `barang` (UPDATE)

Jika proses pertama berhasil tetapi proses kedua gagal (misal mati lampu atau server error), database transaction akan membatalkan seluruhnya (*rollback*) agar data stok tidak meleset.

---

## 📖 BAGIAN 1: PROSES BARANG MASUK (Baris 18-56)

```php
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
```

**Baca:** "Ambil data input dari form. Jika ID barang, jumlah, atau tanggal kosong, batalkan transaksi dan redirect kembali ke `masuk.php` dengan membawa parameter error."

---

### Penerapan Database Transaction (Baris 31-55)

```php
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
```

**Alur Kerja Blok `try-catch` & Transaction:**

1. **`mysqli_begin_transaction($conn);`**  
   "Mulai transaksi. Matikan penyimpanan otomatis (*autocommit*). Database berada dalam mode 'menunggu persetujuan'."
2. **Proses A (INSERT Log):** Menyimpan log ke tabel `transaksi_masuk`.
3. **Proses B (UPDATE Stok):** Memperbarui stok barang dengan menjumlahkan nilai lama dengan nilai input (`stok_saat_ini = stok_saat_ini + ?`).
4. **`mysqli_commit($conn);`**  
   "Jika kedua proses di atas (A dan B) berhasil berjalan tanpa error, simpan secara permanen seluruh perubahan ke database."
5. **`mysqli_rollback($conn);`** (di dalam blok `catch`)  
   "Jika di tengah jalan terjadi error/exception, segera **batalkan seluruh perubahan** yang terjadi di blok try dan kembalikan database ke kondisi semula sebelum transaksi dimulai."

---

## 📖 BAGIAN 2: PROSES BARANG KELUAR (Baris 59-121)

Proses barang keluar memiliki alur yang mirip dengan barang masuk, tetapi dengan satu **langkah validasi tambahan** yang sangat penting.

### Baris 72-92: Cek & Validasi Kecukupan Stok

Sebelum mengurangi stok, program wajib memastikan apakah stok barang di gudang mencukupi untuk dikeluarkan.

```php
    // A. Cek stok saat ini terlebih dahulu sebelum memproses
    $query_cek = "SELECT stok_saat_ini FROM barang WHERE id_barang = ?";
    $stmt_cek = mysqli_prepare($conn, $query_cek);
    ...
    $stok_saat_ini = $row_cek['stok_saat_ini'];

    // Cek apakah stok cukup
    if ($stok_saat_ini < $jumlah) {
        header("Location: keluar.php?error=stok_kurang");
        exit;
    }
```

**Baca Logika:**
1. Ambil jumlah stok barang saat ini di database berdasarkan `id_barang`.
2. JIKA stok di database (`$stok_saat_ini`) kurang dari jumlah yang ingin dikeluarkan (`$jumlah`), segera alihkan user kembali ke `keluar.php` dengan pesan error `stok_kurang` dan **batalkan proses**.

---

### Eksekusi Database Transaction Barang Keluar (Baris 94-119)

Jika stok mencukupi, barulah database transaction dimulai:

```php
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
        ...
        mysqli_commit($conn);
        header("Location: keluar.php?sukses=1");
    } catch (Exception $e) {
        mysqli_rollback($conn);
        header("Location: keluar.php?error=db_gagal");
    }
```

**Penjelasan Perbedaan Utama:**
- Pada Proses C, query UPDATE berfungsi **mengurangi** stok barang:
  `UPDATE barang SET stok_saat_ini = stok_saat_ini - ? WHERE id_barang = ?`

---

## 🔑 Kata Kunci Penting (Database Transaction)

| Istilah | Arti |
|---|---|
| **`mysqli_begin_transaction()`** | Perintah untuk memulai sesi transaksi di MySQL. |
| **`mysqli_commit()`** | Perintah untuk meresmikan/menyimpan seluruh query di dalam transaksi ke database secara permanen. |
| **`mysqli_rollback()`** | Perintah untuk membatalkan seluruh query dalam transaksi jika salah satu query gagal. |
| **`try-catch`** | Blok program untuk menangkap error (exception) agar program tidak langsung crash. |
| **Integritas Data** | Jaminan bahwa data yang disimpan di database konsisten, akurat, dan tidak ada kejanggalan. |
