# 📖 Penjelasan Baris Per Baris: `transaksi/masuk.php`

> **File:** `transaksi/masuk.php`  
> **Fungsi:** Halaman pencatatan barang masuk baru dan menampilkan riwayat barang masuk  
> **Total Baris:** 229  
> **Tingkat Kesulitan:** ⭐⭐⭐ Menengah

---

## 🎯 Fungsi File Ini

1. Menampilkan **form catat barang masuk** yang terintegrasi dengan data barang aktif di database.
2. Menampilkan **riwayat log transaksi barang masuk** yang digabungkan dengan detail kode dan nama barang.
3. Menunjukkan format nomor transaksi otomatis seperti `TRX-M-00001` menggunakan gabungan fungsi SQL `CONCAT()` dan `LPAD()`.
4. Menyediakan umpan balik visual (alert) jika transaksi berhasil ditambahkan atau gagal.

---

## 📖 BAGIAN 1: PHP LOGIC (Baris 1-24)

### Baris 1-15: Proteksi Halaman & Pengambilan Dropdown Barang

```php
<?php
// transaksi/masuk.php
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
```

**Baca:** "Mulai session, pastikan user sudah login. Muat koneksi database. Ambil kolom ID, kode, nama, dan stok saat ini dari tabel barang untuk dijadikan daftar pilihan (dropdown) pada form pencatatan."

---

### Baris 17-23: Query Riwayat Transaksi (JOIN, CONCAT, & LPAD)

```php
// Ambil riwayat transaksi masuk dengan JOIN & CONCAT (Modul 4: String - CONCAT, Modul 6: JOIN - INNER JOIN)
$query_history = "SELECT tm.*, b.nama_barang, b.kode_barang,
                         CONCAT('TRX-M-', LPAD(tm.id_masuk, 5, '0')) AS kode_transaksi 
                  FROM transaksi_masuk tm
                  INNER JOIN barang b ON tm.id_barang = b.id_barang 
                  ORDER BY tm.tanggal DESC, tm.id_masuk DESC";
$result_history = mysqli_query($conn, $query_history);
?>
```

**Penjelasan Query SQL Tingkat Lanjut:**

1. **`INNER JOIN`:** Menggabungkan tabel `transaksi_masuk` (alias `tm`) dengan tabel `barang` (alias `b`) berdasarkan kecocokan ID barang.
2. **`CONCAT('TRX-M-', LPAD(tm.id_masuk, 5, '0')) AS kode_transaksi`:**
   - `LPAD(tm.id_masuk, 5, '0')` → Mengubah ID angka biasa menjadi 5 karakter diisi dengan nol di depan.
     - ID `1` → `"00001"`
     - ID `12` → `"00012"`
   - `CONCAT('TRX-M-', ...)` → Menggabungkan teks `"TRX-M-"` dengan angka ber-padding nol tadi.
     - Hasil: `"TRX-M-00001"`
3. **`ORDER BY tm.tanggal DESC, tm.id_masuk DESC`:** Urutkan berdasarkan tanggal terbaru dan ID transaksi terbesar (paling baru diinput ditaruh paling atas).

---

## 📖 BAGIAN 2: ALERTS & NOTIFIKASI (Baris 94-112)

```php
<?php if (isset($_GET['sukses'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>Berhasil!</strong> Transaksi barang masuk berhasil dicatat dan stok barang telah bertambah.
        ...
    </div>
<?php endif; ?>
```

**Baca:** "Jika URL mengandung `?sukses=1` (berarti proses transaksi di database berhasil), MAKA tampilkan alert hijau yang menyatakan transaksi barang masuk berhasil dicatat dan stok bertambah."

---

## 📖 BAGIAN 3: FORM INPUT BARANG MASUK (Baris 116-158)

Form ini mengirimkan data dengan metode **POST** ke file `proses.php?aksi=masuk`.

### Elemen-Elemen Form Penting:

1. **Dropdown Barang (`<select>`):**
   ```php
   <select class="form-select" id="id_barang" name="id_barang" required>
       <option value="">-- Pilih Barang --</option>
       <?php while ($row = mysqli_fetch_assoc($result_barang)): ?>
           <option value="<?= $row['id_barang']; ?>">
               <?= htmlspecialchars($row['kode_barang']); ?> - <?= htmlspecialchars($row['nama_barang']); ?> (Stok: <?= $row['stok_saat_ini']; ?>)
           </option>
       <?php endwhile; ?>
   </select>
   ```
   **Baca:** "Looping data barang dari database. Tampilkan kode barang, nama barang, dan stok saat ini sebagai teks opsi, tetapi nilainya (`value`) adalah `id_barang` yang bertipe angka unik."

2. **Tanggal Default Otomatis:**
   ```php
   <input type="date" class="form-control" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
   ```
   **Baca:** "Atur nilai default input tanggal menggunakan fungsi PHP `date('Y-m-d')` yang menghasilkan tanggal hari ini secara otomatis (format: Tahun-Bulan-Hari)."

---

## 📖 BAGIAN 4: TABEL RIWAYAT TRANSAKSI (Baris 160-213)

Tabel ini menampilkan daftar seluruh log barang masuk yang telah tercatat sebelumnya di database.

### Baris 181-198: Render Riwayat Transaksi

```php
<?php if (mysqli_num_rows($result_history) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result_history)): ?>
        <tr>
            <td class="px-3 fw-bold text-success small"><?= htmlspecialchars($row['kode_transaksi']); ?></td>
            <td>
                <span class="d-block fw-bold"><?= htmlspecialchars($row['nama_barang']); ?></span>
                <span class="text-muted small"><?= htmlspecialchars($row['kode_barang']); ?></span>
            </td>
            <td class="text-center fw-bold text-success bg-light">
                +<?= htmlspecialchars($row['jumlah']); ?>
            </td>
            <td class="text-center small text-muted">
                <?= date('d M Y', strtotime($row['tanggal'])); ?>
            </td>
            <td class="text-muted small">
                <?= htmlspecialchars($row['keterangan'] ?: '-'); ?>
            </td>
        </tr>
    <?php endwhile; ?>
```

**Penjelasan Penting:**
1. **Kode Transaksi:** Ditampilkan dengan warna hijau (`text-success`) karena merupakan transaksi masuk (stok bertambah). Contoh: `TRX-M-00005`.
2. **Format Tanggal:** Tanggal dari database yang semula bertformat `YYYY-MM-DD` diubah agar lebih mudah dibaca menggunakan `date('d M Y', strtotime($row['tanggal']))`. Contoh: `2026-06-08` menjadi `08 Jun 2026`.
3. **Kondisional Keterangan:** `htmlspecialchars($row['keterangan'] ?: '-')` berarti jika kolom keterangan kosong (bernilai null atau ""), tampilkan tanda strip (`-`).

---

## 🔑 Kata Kunci Penting

| Fungsi / Operator | Arti |
|---|---|
| `CONCAT()` | Menggabungkan beberapa string/teks menjadi satu dalam query SQL. |
| `LPAD()` | Left Pad, menambahkan karakter tertentu di depan string hingga panjang target tercapai. |
| `strtotime()` | Mengubah string tanggal menjadi format timestamp Unix agar bisa di-format ulang oleh fungsi `date()`. |
| `date('d M Y')` | Fungsi PHP untuk mencetak tanggal dengan format: `tanggal nama-bulan-singkat tahun` (contoh: 08 Jun 2026). |
| `?:` | Operator Shorthand Ternary (Elvis Operator), mengembalikan nilai kiri jika ada/tidak kosong, jika kosong gunakan nilai kanan. |
