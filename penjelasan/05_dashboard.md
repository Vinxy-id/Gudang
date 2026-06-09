# 📖 Penjelasan Baris Per Baris: `dashboard.php`

> **File:** `dashboard.php` (root folder)  
> **Fungsi:** Halaman utama setelah login — menampilkan statistik & peringatan stok  
> **Total Baris:** 302  
> **Tingkat Kesulitan:** ⭐⭐⭐ Menengah

---

## 🎯 Fungsi File Ini

1. Menampilkan **3 kartu statistik** (total barang, total stok, stok menipis)
2. Menampilkan **tabel peringatan stok menipis**
3. Menampilkan **progress bar distribusi stok per kategori**
4. Navbar navigasi ke semua halaman

---

## 📖 BAGIAN 1: PHP LOGIC (Baris 1-45)

### Baris 1-11: Proteksi & Koneksi (Pola Standar)

```php
<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

require_once 'config/database.php';
```

**Baca:** "Mulai session, cek login, load koneksi database"  
> Pola ini akan SELALU muncul di setiap halaman yang butuh login. Sudah dijelaskan di file sebelumnya.

---

### Baris 13-17: Query 1 — COUNT (Total Jenis Barang)

```php
$query_total_barang = "SELECT COUNT(id_barang) AS total FROM barang";
$result_total_barang = mysqli_query($conn, $query_total_barang);
$row_total_barang = mysqli_fetch_assoc($result_total_barang);
$total_barang = $row_total_barang['total'];
```

**Baca step by step:**

| Step | Kode | Arti |
|------|------|------|
| 1 | `COUNT(id_barang)` | Hitung berapa baris dalam tabel barang |
| 2 | `AS total` | Beri nama alias `total` untuk hasilnya |
| 3 | `mysqli_query()` | Jalankan query |
| 4 | `mysqli_fetch_assoc()` | Ambil 1 baris hasil (karena COUNT hasilnya 1 baris) |
| 5 | `$row['total']` | Ambil nilai kolom `total` |

**Visualisasi:**
```
Query: SELECT COUNT(id_barang) AS total FROM barang

Hasil:
+-------+
| total |
+-------+
|  14   |
+-------+

$total_barang = 14
```

---

### Baris 19-23: Query 2 — SUM (Total Stok)

```php
$query_total_stok = "SELECT SUM(stok_saat_ini) AS total FROM barang";
$result_total_stok = mysqli_query($conn, $query_total_stok);
$row_total_stok = mysqli_fetch_assoc($result_total_stok);
$total_stok = $row_total_stok['total'] ?? 0;
```

**Baca `SUM`:**
> "JUMLAHKAN semua nilai kolom `stok_saat_ini` dari seluruh baris"

**Baca `?? 0`:**
> "Jika hasilnya NULL (tidak ada data), gunakan 0 sebagai gantinya"

| Operator | Nama | Arti |
|----------|------|------|
| `??` | Null Coalescing | Jika kiri NULL → pakai nilai kanan |

**Visualisasi:**
```
stok_saat_ini dari semua barang: 2 + 1 + 8 + 150 + 500 + 12 + 25 + 7 + 3 + 20 + 15 + 3 + 10 + 200
SUM = 956

$total_stok = 956
```

---

### Baris 25-29: Query 3 — COUNT dengan WHERE (Stok Kritis)

```php
$query_stok_kritis = "SELECT COUNT(id_barang) AS total FROM barang WHERE stok_saat_ini < stok_minimum";
$result_stok_kritis = mysqli_query($conn, $query_stok_kritis);
$row_stok_kritis = mysqli_fetch_assoc($result_stok_kritis);
$total_kritis = $row_stok_kritis['total'];
```

**Baca:** "HITUNG berapa barang yang stoknya KURANG DARI minimum"

**Visualisasi:**
```
Barang yang stok < minimum:
- Mouse Wireless: stok 2 < min 5 ✓
- Keyboard USB:   stok 1 < min 5 ✓
- Flashdisk 32GB: stok 3 < min 5 ✓
- Kabel HDMI 2m:  stok 3 < min 5 ✓

$total_kritis = 4
```

---

### Baris 31-37: Query 4 — LEFT JOIN (Daftar Barang Kritis)

```php
$query_daftar_kritis = "SELECT b.*, k.nama_kategori 
                        FROM barang b 
                        LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                        WHERE b.stok_saat_ini < b.stok_minimum 
                        ORDER BY b.stok_saat_ini ASC";
$result_daftar_kritis = mysqli_query($conn, $query_daftar_kritis);
```

**Baca query:**
- `SELECT b.*, k.nama_kategori` → Ambil semua kolom barang + nama kategori
- `FROM barang b` → Dari tabel barang (alias `b`)
- `LEFT JOIN kategori k` → Gabungkan dengan tabel kategori (alias `k`)
- `ON b.id_kategori = k.id_kategori` → Hubungkan lewat id_kategori
- `WHERE b.stok_saat_ini < b.stok_minimum` → Filter: hanya yang stok menipis
- `ORDER BY b.stok_saat_ini ASC` → Urutkan dari stok terendah

**Kenapa LEFT JOIN, bukan INNER JOIN?**
> LEFT JOIN menampilkan barang MESKIPUN kategorinya sudah dihapus (id_kategori = NULL). INNER JOIN akan menyembunyikan barang tersebut.

---

### Baris 39-44: Query 5 — GROUP BY + COALESCE (Stok per Kategori)

```php
$query_kategori_stok = "SELECT k.nama_kategori, COALESCE(SUM(b.stok_saat_ini), 0) AS total_kategori_stok 
                        FROM kategori k 
                        LEFT JOIN barang b ON k.id_kategori = b.id_kategori 
                        GROUP BY k.id_kategori";
$result_kategori_stok = mysqli_query($conn, $query_kategori_stok);
```

**Baca fungsi baru:**

| Fungsi SQL | Arti |
|------------|------|
| `COALESCE(nilai, 0)` | Jika `nilai` = NULL, ganti dengan 0 |
| `GROUP BY k.id_kategori` | Kelompokkan hasil per kategori |

**Visualisasi:**
```
Kategori: Elektronik    → SUM(stok) = 2+1+8+3+15 = 29
Kategori: ATK           → SUM(stok) = 150+500+12+10+200 = 872
Kategori: Printer       → SUM(stok) = 25
Kategori: Jaringan      → SUM(stok) = 7+3 = 10
Kategori: Aksesoris     → SUM(stok) = 20
Kategori: Furniture     → SUM(stok) = 0 (NULL → COALESCE → 0)
Kategori: Alat Kebersih → SUM(stok) = 0 (NULL → COALESCE → 0)
```

---

## 📖 BAGIAN 2: HTML + PHP Campuran (Baris 46-302)

### Baris 100-103: Session di Navbar

```php
<?= htmlspecialchars($_SESSION['username']); ?>
(<?= htmlspecialchars($_SESSION['role']); ?>)
```

**Baca:** "Tampilkan username dan role dari session"
> Contoh output: `admin (admin)`

---

### Baris 131-177: 3 Kartu Statistik

```php
<h2 class="display-6 fw-bold text-dark mb-0"><?= number_format($total_barang); ?></h2>
```

**Baca `number_format()`:**
> Fungsi yang memformat angka agar lebih mudah dibaca
> - `number_format(1000)` → `"1,000"`
> - `number_format(956)` → `"956"`

**3 kartu yang ditampilkan:**

| Kartu | Variabel | Contoh | Warna |
|-------|----------|--------|-------|
| Total Jenis Barang | `$total_barang` | 14 | Biru |
| Total Stok | `$total_stok` | 956 | Hijau |
| Stok Menipis | `$total_kritis` | 4 | Merah |

---

### Baris 191-231: Tabel Stok Menipis

```php
<?php if (mysqli_num_rows($result_daftar_kritis) > 0): ?>
    <!-- Tampilkan tabel -->
    <?php while ($row = mysqli_fetch_assoc($result_daftar_kritis)): ?>
        <tr>
            <td><?= htmlspecialchars($row['kode_barang']); ?></td>
            <!-- ... kolom lainnya ... -->
        </tr>
    <?php endwhile; ?>
<?php else: ?>
    <!-- Tampilkan pesan "Stok semua barang aman!" -->
<?php endif; ?>
```

**Alur:**
```
Ada data kritis? ─── Ya ──→ Loop tampilkan setiap baris di tabel
       ↓
     Tidak
       ↓
Tampilkan ikon ✅ + pesan "Stok semua barang aman!"
```

---

### Baris 248-283: Progress Bar Distribusi Kategori

```php
<?php
if ($total_stok > 0) {
    while ($cat = mysqli_fetch_assoc($result_kategori_stok)) {
        $percentage = ($cat['total_kategori_stok'] / $total_stok) * 100;
        
        $bar_color = "bg-primary";
        if ($percentage > 50) {
            $bar_color = "bg-success";
        } elseif ($percentage < 15) {
            $bar_color = "bg-warning text-dark";
        }
        ?>
        <div class="progress" style="height: 10px;">
            <div class="progress-bar <?= $bar_color; ?>" 
                 style="width: <?= $percentage; ?>%;"></div>
        </div>
    <?php
    }
}
?>
```

**Baca step by step:**

1. **Cek total stok > 0** → Cegah pembagian dengan 0
2. **Loop setiap kategori** → Ambil 1 kategori per iterasi
3. **Hitung persentase:** `(stok_kategori / total_stok) × 100`
4. **Tentukan warna:**
   - Hijau (`bg-success`) jika > 50%
   - Biru (`bg-primary`) jika 15-50%
   - Kuning (`bg-warning`) jika < 15%
5. **Tampilkan progress bar** dengan lebar sesuai persentase

**Visualisasi:**
```
ATK         ████████████████████████████░░░░░░░  91.2% (hijau)
Elektronik  ███░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░   3.0% (kuning)
Printer     ██░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░   2.6% (kuning)
Aksesoris   ██░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░   2.1% (kuning)
Jaringan    █░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░░   1.0% (kuning)
```

---

## 📊 Ringkasan Query SQL yang Digunakan

| No | Tujuan | Fungsi SQL | Tipe JOIN |
|----|--------|-----------|-----------|
| 1 | Total jenis barang | `COUNT()` | - |
| 2 | Total unit stok | `SUM()` | - |
| 3 | Jumlah stok kritis | `COUNT()` + `WHERE` | - |
| 4 | Daftar barang kritis | `SELECT *` + `WHERE` | `LEFT JOIN` |
| 5 | Distribusi per kategori | `SUM()` + `GROUP BY` + `COALESCE` | `LEFT JOIN` |

---

## ❓ Pertanyaan Pemahaman

1. **Apa beda `COUNT()` dan `SUM()`?**  
   → `COUNT` menghitung jumlah baris. `SUM` menjumlahkan nilai kolom.

2. **Kenapa pakai `COALESCE`?**  
   → Karena kategori tanpa barang akan menghasilkan `SUM = NULL`. `COALESCE` mengubahnya menjadi 0.

3. **Kenapa persentase perlu dicek `$total_stok > 0`?**  
   → Untuk mencegah error "division by zero" (pembagian dengan nol) jika belum ada data barang.

4. **Apa yang terjadi jika semua stok aman (tidak ada yang kritis)?**  
   → Tabel stok menipis tidak muncul, diganti dengan pesan "Stok semua barang aman!" dan ikon centang hijau.
