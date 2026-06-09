# 📖 Penjelasan Baris Per Baris: `transaksi/keluar.php`

> **File:** `transaksi/keluar.php`  
> **Fungsi:** Halaman pencatatan barang keluar baru dan menampilkan riwayat barang keluar  
> **Total Baris:** 239  
> **Tingkat Kesulitan:** ⭐⭐⭐ Menengah

---

## 🎯 Fungsi File Ini

1. Menampilkan **form catat barang keluar** lengkap dengan input wajib tujuan divisi/lab dan nama penerima.
2. Menampilkan **riwayat log transaksi barang keluar** yang terintegrasi dengan data barang.
3. Menunjukkan format nomor transaksi otomatis seperti `TRX-K-00001` (K = Keluar) menggunakan fungsi SQL `CONCAT()` dan `LPAD()`.
4. Menyediakan penanganan alert khusus jika jumlah barang yang dikeluarkan melebihi stok yang tersedia (`stok_kurang`).

---

## 📖 BAGIAN 1: PHP LOGIC (Baris 1-24)

### Baris 17-23: Query Riwayat Transaksi Keluar (JOIN, CONCAT & LPAD)

```php
// Ambil riwayat transaksi keluar dengan JOIN & CONCAT (Modul 4: String - CONCAT, Modul 6: JOIN - INNER JOIN)
$query_history = "SELECT tk.*, b.nama_barang, b.kode_barang,
                         CONCAT('TRX-K-', LPAD(tk.id_keluar, 5, '0')) AS kode_transaksi 
                  FROM transaksi_keluar tk
                  INNER JOIN barang b ON tk.id_barang = b.id_barang 
                  ORDER BY tk.tanggal DESC, tk.id_keluar DESC";
$result_history = mysqli_query($conn, $query_history);
?>
```

**Penjelasan Kode:**
- `INNER JOIN barang b` → Menghubungkan tabel log barang keluar dengan tabel barang utama agar nama barang bisa ditampilkan.
- `CONCAT('TRX-K-', LPAD(tk.id_keluar, 5, '0'))` → Mengubah ID angka (misal `5`) menjadi string format kode transaksi keluar (`"TRX-K-00005"`).
- `ORDER BY ... DESC` → Mengurutkan riwayat transaksi keluar dari yang paling baru diinput.

---

## 📖 BAGIAN 2: ALERTS & NOTIFIKASI KHAS (Baris 94-113)

```php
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
```

**Baca:** "Jika URL mengandung `?error=stok_kurang`, tampilkan alert merah dengan pesan khusus: **'Jumlah keluar melebihi stok barang yang tersedia saat ini!'**"
> **Penting:** Ini adalah validasi krusial pada sistem gudang. Kita tidak boleh mengeluarkan barang dalam jumlah yang lebih banyak daripada stok yang terdaftar di database untuk menghindari stok minus.

---

## 📖 BAGIAN 3: FORM INPUT BARANG KELUAR (Baris 117-164)

Form ini mengirimkan data dengan metode **POST** ke file `proses.php?aksi=keluar`.

### Input Tambahan Dibanding Transaksi Masuk:

1. **Tujuan Divisi/Lab (`tujuan`):**
   ```html
   <input type="text" class="form-control" id="tujuan" name="tujuan" placeholder="contoh: Lab Komputer A" required>
   ```
   Menyimpan informasi ke bagian/divisi mana barang gudang tersebut didistribusikan.

2. **Nama Penerima (`penerima`):**
   ```html
   <input type="text" class="form-control" id="penerima" name="penerima" placeholder="contoh: Dr. Budi Santoso" required>
   ```
   Menyimpan nama penanggung jawab atau orang yang mengambil barang tersebut agar terdokumentasi dengan baik.

---

## 📖 BAGIAN 4: TABEL RIWAYAT TRANSAKSI KELUAR (Baris 167-224)

Menampilkan data riwayat keluar yang tersimpan di database.

```php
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
```

**Detail Perbedaan Visual:**
- Kode transaksi ditampilkan dengan prefix `TRX-K-` dan diberi warna merah (`text-danger`) untuk menandakan pengeluaran.
- Kolom jumlah menggunakan tanda minus (`-`) berwarna merah (`-Jumlah`).
- Kolom `tujuan` dan `penerima` ditampilkan sebagai pertanggungjawaban keluar barang.

---

## 🔑 Kata Kunci Penting

| Variabel/Atribut | Arti |
|---|---|
| `TRX-K-` | Singkatan kode transaksi keluar (K = Keluar). |
| `stok_kurang` | Parameter error penanda bahwa jumlah keluar > stok tersedia. |
| `tujuan` | Kolom database mencatat lab/divisi pengiriman barang. |
| `penerima` | Kolom database mencatat nama orang yang bertanggung jawab mengambil barang. |
