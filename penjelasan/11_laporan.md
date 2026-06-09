# 📖 Penjelasan Baris Per Baris: `laporan/index.php`

> **File:** `laporan/index.php`  
> **Fungsi:** Halaman laporan analitik statistik barang per kategori menggunakan JOIN dan Fungsi Agregasi SQL (Bahan Presentasi UAS)  
> **Total Baris:** 367  
> **Tingkat Kesulitan:** ⭐⭐⭐⭐⭐ Tinggi (Fokus Teori Relasi & Agregasi)

---

## 🎯 Fungsi Halaman Ini

Halaman ini sangat penting bagi mahasiswa untuk mempresentasikan hasil UAS Basis Data. Halaman ini mendemonstrasikan pemahaman mendalam tentang:
1. **INNER JOIN** untuk mengambil data berelasi kuat.
2. **LEFT JOIN** dengan filter **IS NULL** untuk mendeteksi data kategori kosong.
3. **RIGHT JOIN** untuk menjamin data kategori tetap tampil walaupun tidak memiliki relasi produk di tabel barang.
4. **Fungsi Agregasi** (`COUNT`, `SUM`, `AVG`, `MAX`, `MIN`).
5. Klausa pengelompokan dan penyaringan hasil berkelompok (`GROUP BY` dan `HAVING`).

---

## 📖 BAGIAN 1: PHP LOGIC & QUERY SQL UTAMA (Baris 13-41)

Bagian atas berkas ini mempersiapkan 3 query utama yang mewakili materi basis data tingkat lanjut.

### 1.1 Query 1: Agregasi Lengkap dengan INNER JOIN & GROUP BY (Baris 13-25)

```php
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
```

**Penjelasan Fungsi SQL per Kata:**

| Perintah/Fungsi | Arti | Analogi / Kasus |
|---|---|---|
| `INNER JOIN` | Gabungkan data tabel barang (`b`) dan kategori (`k`) yang **memiliki relasi ID yang sama**. | Hanya menampilkan kategori yang memiliki barang di dalamnya. |
| `GROUP BY k.id_kategori` | **Kelompokkan** data barang per kategori. | Agar fungsi agregasi (`SUM`, `AVG`, dll) dihitung per kategori (misal: total stok kategori ATK sendiri, kategori Elektronik sendiri). |
| `COUNT(b.id_barang)` | Hitung **jumlah jenis barang** pada kelompok tersebut. | Menghasilkan: Ada 5 jenis barang dalam kategori ATK. |
| `SUM(b.stok_saat_ini)` | Jumlahkan **seluruh unit stok** barang di kategori tersebut. | Menghasilkan: Total stok kategori ATK adalah 872 unit. |
| `AVG(b.stok_saat_ini)` | Hitung **nilai rata-rata stok** barang per kategori. | Menghasilkan: Rata-rata stok barang ATK adalah 174.40 unit. |
| `MAX(b.stok_saat_ini)` | Ambil **nilai stok terbesar** di kategori tersebut. | Menghasilkan: Stok terbanyak barang ATK adalah 500 unit. |
| `MIN(b.stok_saat_ini)` | Ambil **nilai stok terkecil** di kategori tersebut. | Menghasilkan: Stok tersedikit barang ATK adalah 10 unit. |
| `HAVING jumlah_barang > 0` | **Filter data setelah dikelompokkan** (`GROUP BY`). | Hanya tampilkan kategori yang jumlah barangnya lebih dari 0. |
| `ORDER BY total_stok DESC` | Urutkan hasil dari total stok **terbanyak ke terkecil**. | Kategori dengan stok paling banyak ditaruh paling atas. |

---

### 1.2 Query 2: Mendeteksi Kategori Kosong dengan LEFT JOIN & IS NULL (Baris 27-33)

```php
$sql_laporan_kosong = "SELECT k.nama_kategori, k.created_at 
                       FROM kategori k 
                       LEFT JOIN barang b ON k.id_kategori = b.id_kategori 
                       WHERE b.id_barang IS NULL
                       ORDER BY k.nama_kategori ASC";
```

**Penjelasan Teknik:**
- **`LEFT JOIN`:** Menampilkan **seluruh** kategori di tabel kiri (`kategori`), meskipun kategori tersebut tidak memiliki pasangan/barang di tabel kanan (`barang`).
- **`WHERE b.id_barang IS NULL`:** Memfilter baris gabungan di mana ID barang bernilai kosong (`NULL`). Ini adalah trik SQL cerdas untuk mencari kategori yang **belum memiliki barang sama sekali** (kategori kosong).
- **`ORDER BY ... ASC`:** Mengurutkan nama kategori kosong dari A ke Z.

---

### 1.3 Query 3: Menjamin Semua Kategori Tampil dengan RIGHT JOIN (Baris 35-40)

```php
$sql_laporan_right = "SELECT k.nama_kategori, b.nama_barang, b.stok_saat_ini 
                      FROM barang b 
                      RIGHT JOIN kategori k ON b.id_kategori = k.id_kategori 
                      ORDER BY k.nama_kategori ASC, b.nama_barang ASC";
```

**Penjelasan Teknik:**
- **`RIGHT JOIN`:** Menampilkan **seluruh** data dari tabel kanan (`kategori`) walaupun di tabel kiri (`barang`) datanya tidak ada (NULL).
- **Fungsi:** Berguna untuk melihat data pemetaan lengkap: Kategori apa saja yang ada beserta barang di dalamnya. Kategori yang kosong tetap akan muncul di tabel dengan nama barang bertuliskan `NULL` (tidak ada barang).

---

## 📖 BAGIAN 2: VISUALISASI DATA LAPORAN (Baris 143-314)

PHP di dalam HTML melompati setiap baris hasil query untuk dirender ke dalam tabel Bootstrap.

### Contoh Penanganan Data Null di Tabel RIGHT JOIN (Baris 295-298)

```php
<td>
    <?= $row['nama_barang'] ? htmlspecialchars($row['nama_barang']) : '<span class="text-danger small fst-italic">Tidak ada barang</span>'; ?>
</td>
<td>
    <?= $row['stok_saat_ini'] !== null ? htmlspecialchars($row['stok_saat_ini']) : '-'; ?>
</td>
```

**Baca Logika:**
1. JIKA `nama_barang` tidak kosong/ada, tampilkan nama barang tersebut secara aman menggunakan `htmlspecialchars()`. Jika kosong (`NULL`), cetak tulisan miring berwarna merah: **"Tidak ada barang"**.
2. JIKA `stok_saat_ini` tidak bernilai `null`, tampilkan angka stoknya. Jika bernilai null, tampilkan karakter strip (`-`).

---

## 📖 BAGIAN 3: PREVIEW KODE UNTUK UAS (Baris 316-352)

Untuk mempermudah dokumentasi presentasi UAS mahasiswa, halaman ini menampilkan langsung query SQL mentah yang digunakan:

```php
<pre class="bg-light text-dark border p-3 rounded font-monospace"><?= htmlspecialchars($sql_laporan_stok); ?></pre>
```

**Baca:** "Gunakan tag HTML `<pre>` (Preformatted Text) untuk menjaga spasi dan baris kode SQL, lalu tampilkan isi variabel string query SQL mentah setelah diamankan dengan `htmlspecialchars()`."

---

## 🔑 Kata Kunci Penting untuk Presentasi UAS

| Istilah SQL | Deskripsi Singkat untuk Penguji UAS |
|---|---|
| **`INNER JOIN`** | Hanya menampilkan data yang berpasangan di kedua tabel (kategori dan barang). |
| **`LEFT JOIN`** | Menampilkan semua data dari tabel kiri (kategori) beserta pasangannya di tabel kanan jika ada. |
| **`RIGHT JOIN`** | Menampilkan semua data dari tabel kanan (kategori) beserta pasangannya di tabel kiri jika ada. |
| **`GROUP BY`** | Mengelompokkan data berdasarkan nilai kolom tertentu untuk digunakan bersama fungsi agregat. |
| **`HAVING`** | Melakukan penyaringan kondisi pada hasil kelompok `GROUP BY` (tidak bisa menggunakan WHERE biasa untuk fungsi agregasi). |
| **`IS NULL`** | Operator SQL untuk mencari data yang nilainya kosong/tidak terisi. |
| **`COUNT, SUM, AVG`** | Fungsi agregasi untuk Menghitung Baris, Menjumlahkan Nilai, dan Mencari Rata-Rata. |
| **`MAX, MIN`** | Fungsi agregasi untuk Mencari Nilai Terbesar dan Nilai Terkecil dalam kelompok data. |
