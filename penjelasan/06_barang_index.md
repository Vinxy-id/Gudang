# 📖 Penjelasan Baris Per Baris: `barang/index.php`

> **File:** `barang/index.php`  
> **Fungsi:** Halaman manajemen data barang (Daftar Barang, Form Tambah, dan Form Edit)  
> **Total Baris:** 382  
> **Tingkat Kesulitan:** ⭐⭐⭐⭐ Menengah-Atas

---

## 🎯 Fungsi File Ini

1. Menampilkan daftar barang lengkap dengan nama kategori dari hasil penggabungan tabel (`INNER JOIN`).
2. Menyediakan fitur pencarian barang berdasarkan nama, kode, atau lokasi rak secara *case-insensitive* menggunakan fungsi string `LOWER()` dan `LIKE`.
3. Menyediakan form tambah barang baru (melalui Bootstrap Modal).
4. Menyediakan form edit data barang yang akan terbuka otomatis jika ada parameter `edit` pada URL.
5. Memberikan indikasi warna visual jika stok barang saat ini berada di bawah batas minimum stok.

---

## 📖 BAGIAN 1: PHP LOGIC (Baris 1-53)

Halaman ini diawali dengan logika PHP untuk mempersiapkan data sebelum halaman HTML dirender.

### Baris 1-9: Proteksi Halaman & Session

```php
<?php
// barang/index.php
session_start();

// Proteksi halaman
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}
```

**Baca:** "Mulai session. Jika user belum login (session `login` tidak ada), segera pindahkan user ke halaman login di root folder (`../index.php`), lalu hentikan program."
> **Catatan Jalur (Path):** Karena file ini berada di dalam subfolder `barang/`, kita menggunakan `../index.php` untuk naik satu tingkat ke folder utama (root).

---

### Baris 11: Koneksi Database

```php
require_once '../config/database.php';
```

**Baca:** "Gunakan `require_once` untuk memuat file koneksi database dari folder config. Jika file tidak ditemukan, program akan langsung berhenti."

---

### Baris 13-19: Query Kategori untuk Dropdown Form

```php
// Ambil Kategori untuk Dropdown Form
$query_kategori = "SELECT * FROM kategori ORDER BY nama_kategori ASC";
$result_kategori = mysqli_query($conn, $query_kategori);
$list_kategori = [];
while ($row = mysqli_fetch_assoc($result_kategori)) {
    $list_kategori[] = $row;
}
```

**Baca step-by-step:**
1. **Query SQL:** `SELECT * FROM kategori ORDER BY nama_kategori ASC`  
   "Ambil semua kolom dari tabel kategori, urutkan nama kategori dari A ke Z (Ascending)."
2. **Eksekusi:** `mysqli_query()` menjalankan query tersebut.
3. **Looping:** Mengambil satu per satu baris hasil dengan `mysqli_fetch_assoc()` dan menyimpannya ke dalam array `$list_kategori`.
4. **Tujuan:** Data ini nanti akan digunakan untuk mengisi pilihan (*options*) kategori pada form tambah dan edit barang.

---

### Baris 21-33: Fitur Pencarian Dinamis (LOWER & LIKE)

```php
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
```

**Penjelasan Logika:**

| Baris | Kode | Arti |
|---|---|---|
| 25 | `isset($_GET['search'])` | Cek apakah user sedang mencari kata kunci (dikirim lewat URL parameter `?search=xxx`). |
| 26 | `mysqli_real_escape_string()` | Bersihkan input pencarian agar aman dari SQL Injection. |
| 29-31 | `LOWER(kolom) LIKE LOWER('%$search%')` | Ubah kolom dan kata pencarian menjadi huruf kecil agar pencarian bersifat *case-insensitive* (tidak membedakan huruf besar/kecil). |

**Contoh Kasus:**  
Jika user mengetik `"mouse"`, sistem akan mencari kata tersebut pada kolom:
- Nama Barang (misal: "Mouse Logitech")
- Kode Barang (misal: "BRG-001")
- Lokasi Rak (misal: "Rak A")

---

### Baris 35-41: Query Utama Data Barang (INNER JOIN)

```php
// Ambil semua barang dengan JOIN ke kategori (Modul 3: DML - SELECT & Modul 6: JOIN - INNER JOIN)
$query_barang = "SELECT b.*, k.nama_kategori 
                 FROM barang b 
                 INNER JOIN kategori k ON b.id_kategori = k.id_kategori" 
                 . $where_clause . 
                 " ORDER BY b.id_barang DESC";
$result_barang = mysqli_query($conn, $query_barang);
```

**Baca Query SQL:**
- `SELECT b.*, k.nama_kategori` → Ambil seluruh data dari tabel barang (alias `b`) dan ambil nama kategori dari tabel kategori (alias `k`).
- `FROM barang b INNER JOIN kategori k ON b.id_kategori = k.id_kategori` → Gabungkan tabel barang dan kategori berdasarkan kecocokan kolom `id_kategori`.
- `$where_clause` → Jika user melakukan pencarian, sisipkan kondisi WHERE di sini.
- `ORDER BY b.id_barang DESC` → Tampilkan barang yang baru ditambahkan terlebih dahulu (diurutkan berdasarkan ID terbesar ke terkecil).

---

### Baris 43-52: Mengambil Data Barang yang Diedit

```php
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
```

**Baca:** "Jika di URL terdapat parameter `?edit=ID`, ambil ID tersebut (ubah paksa ke tipe data integer `(int)` untuk keamanan). Cari data barang tersebut di database, lalu simpan ke variabel `$edit_data`."
> **Tujuan:** Data ini akan digunakan untuk mengisi form edit barang secara otomatis (*autofill*).

---

## 📖 BAGIAN 2: NOTIFIKASI & ALERTI (Baris 122-145)

PHP di dalam HTML digunakan untuk menampilkan pesan sukses atau error berdasarkan parameter di URL.

### Baris 123-133: Notifikasi Sukses

```php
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
```

**Baca:** "JIKA parameter URL `sukses` terdeteksi, MAKA tampilkan box hijau. Jika nilainya `tambah`, tampilkan teks sukses tambah, dan seterusnya."

---

## 📖 BAGIAN 3: TABEL DAFTAR BARANG (Baris 174-238)

Menampilkan data barang dalam bentuk tabel interaktif.

### Baris 191-207: Deteksi Stok Menipis & Iterasi Data

```php
<?php 
$no = 1;
if (mysqli_num_rows($result_barang) > 0):
    while ($row = mysqli_fetch_assoc($result_barang)): 
        $is_low = $row['stok_saat_ini'] < $row['stok_minimum'];
?>
```

**Baca Logika:**
- `$is_low = ...` → Bandingkan stok saat ini dengan stok minimum. Jika stok saat ini kurang dari stok minimum, `$is_low` bernilai `true`.
- Variabel `$is_low` ini digunakan untuk menentukan warna badge stok:
```php
<span class="badge <?= $is_low ? 'bg-danger' : 'bg-success' ?> px-2.5 py-1.5 text-white">
    <?= htmlspecialchars($row['stok_saat_ini']); ?>
</span>
```
- Jika stok kritis/kurang (`$is_low` = true), badge berwarna merah (`bg-danger`).
- Jika stok aman, badge berwarna hijau (`bg-success`).

---

### Baris 214-222: Tombol Aksi Edit & Hapus

```php
<a href="index.php?edit=<?= $row['id_barang']; ?><?= $search ? '&search='.urlencode($search) : ''; ?>" class="btn btn-warning" title="Edit Barang">
    <i class="bi bi-pencil-square"></i> Edit
</a>
<a href="proses.php?aksi=hapus&id=<?= $row['id_barang']; ?>" class="btn btn-danger" title="Hapus Barang" onclick="return confirm('Apakah Anda yakin ingin menghapus barang <?= htmlspecialchars($row['nama_barang']); ?>?...')">
    <i class="bi bi-trash"></i> Hapus
</a>
```

**Penjelasan Penting:**
1. **Tombol Edit:** Saat ditekan, halaman akan memuat ulang dirinya sendiri dengan parameter `?edit=ID_BARANG`. Kita juga menyertakan parameter `search` agar filter pencarian user tidak hilang setelah berpindah status.
2. **Tombol Hapus:** Mengarahkan ke file `proses.php` dengan parameter `?aksi=hapus&id=ID_BARANG`. Menggunakan event `onclick="return confirm(...)"` untuk memunculkan konfirmasi dialog di browser agar mencegah ketidaksengajaan terhapusnya data.

---

## 📖 BAGIAN 4: BOOTSTRAP MODALS (Baris 242-356)

Modal adalah jendela pop-up di Bootstrap untuk menambah atau mengedit data tanpa perlu berpindah halaman.

### 4.1 Modal Tambah Barang (Baris 243-295)
Form ini mengirimkan data dengan metode **POST** ke file `proses.php?aksi=tambah`.
- Memiliki dropdown kategori (`<select>`) yang diisi menggunakan loop dari array `$list_kategori`.

```php
<?php foreach ($list_kategori as $kat): ?>
    <option value="<?= $kat['id_kategori']; ?>"><?= htmlspecialchars($kat['nama_kategori']); ?></option>
<?php endforeach; ?>
```

---

### 4.2 Modal Edit Barang (Baris 298-356)
Modal ini dibungkus dengan kondisi PHP:

```php
<?php if ($edit_data): ?>
    <!-- HTML Modal Edit -->
<?php endif; ?>
```

- Modal ini **hanya akan dirender ke dalam HTML** jika ada data barang yang akan diedit (`$edit_data` tidak bernilai null).
- Semua nilai input diisi otomatis menggunakan atribut `value="<?= htmlspecialchars($edit_data['nama_kolom']); ?>"` dari data yang diambil di bagian PHP logic atas.

---

## 📖 BAGIAN 5: JAVASCRIPT AUTO-SHOW MODAL EDIT (Baris 368-379)

Karena Bootstrap Modal secara default dalam keadaan tersembunyi, kita menggunakan Javascript untuk mendeteksi jika user menekan tombol edit dan membuka modal secara otomatis.

```php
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
```

**Baca:** "Jika variabel `$edit_data` terisi (user mengklik tombol edit), maka ketika halaman selesai dimuat (`DOMContentLoaded`), panggil modal edit menggunakan Javascript dan tampilkan (`myModal.show()`)."

---

## 🔑 Kata Kunci Penting

| Variabel/Fungsi | Arti |
|---|---|
| `INNER JOIN` | Perintah SQL untuk menggabungkan tabel `barang` dengan tabel `kategori`. |
| `LOWER()` | Fungsi SQL untuk menyamakan semua string ke huruf kecil. |
| `LIKE '%...%'` | Pencarian kata yang mengandung kata kunci (Wildcard). |
| `(int)` | Casting tipe data ke integer untuk mengamankan data bertipe ID. |
| `urlencode()` | Memformat string agar aman dikirimkan melalui URL parameter. |
| `bootstrap.Modal()` | Mengontrol status modal Bootstrap menggunakan Javascript. |
