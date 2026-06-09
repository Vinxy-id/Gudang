# 📖 Penjelasan Baris Per Baris: `barang/proses.php`

> **File:** `barang/proses.php`  
> **Fungsi:** Memproses aksi CRUD barang (Tambah, Edit, Hapus) di balik layar (Back-end)  
> **Total Baris:** 149  
> **Tingkat Kesulitan:** ⭐⭐⭐ Menengah

---

## 🎯 Fungsi File Ini

File ini bertindak sebagai **controller** atau pengolah data. File ini tidak menampilkan tampilan (HTML) apa pun kepada user. Tugasnya murni menerima data, memvalidasi data, melakukan query database (`INSERT`, `UPDATE`, atau `DELETE`), lalu mengembalikan (redirect) user ke halaman utama daftar barang dengan membawa pesan sukses atau gagal.

---

## 📖 BAGIAN 1: PEMBUKA & PROTEKSI (Baris 1-14)

```php
<?php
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
```

**Baca:** "Mulai session, pastikan user sudah login. Muat file koneksi database. Ambil parameter URL `aksi` (contoh: `?aksi=tambah`). Jika tidak ada, isi dengan string kosong `''` menggunakan operator null coalescing (`??`)."

---

## 📖 BAGIAN 2: PROSES TAMBAH BARANG (Baris 16-64)

Bagian ini berjalan jika ada pengiriman form tambah (metode **POST**) dengan parameter `aksi = tambah`.

### Baris 19-24: Mengambil & Menyanitasi Input

```php
$kode_barang = mysqli_real_escape_string($conn, strtoupper(trim($_POST['kode_barang'])));
$nama_barang = mysqli_real_escape_string($conn, trim($_POST['nama_barang']));
$stok_saat_ini = (int)$_POST['stok_saat_ini'];
$stok_minimum = (int)$_POST['stok_minimum'];
$id_kategori = (int)$_POST['id_kategori'];
$lokasi_rak = mysqli_real_escape_string($conn, trim($_POST['lokasi_rak']));
```

**Penjelasan Fungsi Sanitasi:**
- `strtoupper()` → Mengubah input teks kode barang menjadi huruf besar semua (contoh: `brg-101` jadi `BRG-101`).
- `trim()` → Menghapus spasi yang tidak sengaja terketik di awal atau akhir teks.
- `mysqli_real_escape_string()` → Melindungi string dari karakter aneh yang berpotensi merusak query database.
- `(int)` → Mengubah paksa tipe data input menjadi angka bulat (integer).

---

### Baris 27-30: Validasi Input Wajib

```php
if (empty($kode_barang) || empty($nama_barang) || empty($id_kategori)) {
    header("Location: index.php?error=input_tidak_lengkap");
    exit;
}
```

**Baca:** "Jika kode barang, nama barang, atau kategori dalam keadaan kosong, batalkan proses, kembalikan user ke `index.php` dengan pesan error `input_tidak_lengkap`, lalu hentikan program."

---

### Baris 33-44: Validasi Kode Barang Unik (Prepared Statement)

```php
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
```

**Alur Logika:**
1. Sistem mencari baris barang di database yang memiliki `kode_barang` yang sama dengan input user.
2. `mysqli_stmt_num_rows()` menghitung berapa baris yang ditemukan.
3. JIKA ditemukan baris duplikat (`$jumlah_duplikat > 0`), batalkan proses tambah dan kembalikan user dengan error `kode_duplikat`.

---

### Baris 47-63: Insert Data Baru ke Database (DML - INSERT)

```php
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
}
```

**Baca:** "Siapkan query INSERT dengan 6 tanda tanya sebagai placeholder. Masukkan parameter bertipe `"ssiisi"` (string, string, integer, integer, string, integer). Jalankan query. Jika berhasil, redirect dengan pesan sukses `tambah`. Jika gagal, redirect dengan pesan error `db_gagal`."

---

## 📖 BAGIAN 3: PROSES EDIT DATA BARANG (Baris 67-115)

Bagian ini berjalan jika ada pengiriman form edit (metode **POST**) dengan parameter `aksi = edit`.

### Perbedaan Utama dengan Proses Tambah:

1. **Memerlukan `id_barang`:**
   ```php
   $id_barang = (int)$_POST['id_barang'];
   ```
   ID ini digunakan di klausa `WHERE` agar sistem tahu barang spesifik mana yang akan diperbarui datanya.

2. **Validasi Kode Duplikat yang Fleksibel:**
   ```sql
   SELECT id_barang FROM barang WHERE kode_barang = ? AND id_barang != ?
   ```
   **Kenapa ada `AND id_barang != ?`?**  
   > Supaya user bisa mengedit barang tanpa dianggap kode duplikat oleh kodenya sendiri. Jadi, pencarian duplikat hanya mencari barang **selain** barang yang sedang diedit saat ini.

3. **Query UPDATE (DML - UPDATE):**
   ```sql
   UPDATE barang SET kode_barang = ?, nama_barang = ?, stok_saat_ini = ?, stok_minimum = ?, lokasi_rak = ?, id_kategori = ? 
   WHERE id_barang = ?
   ```

---

## 📖 BAGIAN 4: PROSES HAPUS BARANG (Baris 118-143)

Proses ini berjalan melalui tautan tautan biasa (metode **GET**) saat user menekan tombol Hapus.

```php
if ($aksi == 'hapus') {
    $id_barang = (int)$_GET['id'];
    ...
    $delete_query = "DELETE FROM barang WHERE id_barang = ?";
    $stmt_delete = mysqli_prepare($conn, $delete_query);
    
    if ($stmt_delete) {
        mysqli_stmt_bind_param($stmt_delete, "i", $id_barang);
        
        if (mysqli_stmt_execute($stmt_delete)) {
            header("Location: index.php?sukses=hapus");
        } else {
            ...
```

**Baca:** "Ambil ID barang dari URL (`$_GET['id']`). Jalankan query SQL `DELETE FROM barang WHERE id_barang = ?` secara aman menggunakan Prepared Statement. Jika query sukses menghapus data, kembalikan user ke `index.php` dengan pesan sukses `hapus`."
> **Hubungan ke Database:** Karena relasi kunci asing (*Foreign Key*) pada tabel transaksi dikonfigurasi dengan `ON DELETE CASCADE`, ketika data barang ini dihapus, semua riwayat transaksi masuk dan transaksi keluar terkait barang ini **akan otomatis ikut terhapus secara bersih** dari database.

---

## 🔑 Kata Kunci Penting

| Perintah/Variabel | Arti |
|---|---|
| `$_POST` | Variabel untuk menerima data yang dikirim lewat Form. |
| `$_GET` | Variabel untuk menerima parameter dari alamat URL. |
| `strtoupper()` | Mengubah seluruh string menjadi huruf besar. |
| `header("Location: ...")` | Memindahkan browser user secara otomatis ke halaman lain (Redirect). |
| `(int)` | Mengubah tipe data secara paksa menjadi integer (Casting). |
| `ON DELETE CASCADE` | Aturan database untuk menghapus data relasi secara otomatis. |
