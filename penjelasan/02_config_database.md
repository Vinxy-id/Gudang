# 📖 Penjelasan Baris Per Baris: `config/database.php`

> **File:** `config/database.php`  
> **Fungsi:** Membuat koneksi antara PHP dan database MySQL  
> **Total Baris:** 17  
> **Tingkat Kesulitan:** ⭐ Mudah

---

## 🎯 Fungsi File Ini

File ini adalah **"jembatan"** antara kode PHP dan database MySQL. Tanpa file ini, PHP tidak bisa membaca/menulis data ke database.

---

## 📖 Penjelasan Baris Per Baris

### Baris 1: Pembuka PHP

```php
<?php
```
**Baca:** "Mulai kode PHP"

---

### Baris 2: Komentar

```php
// config/database.php
```
**Baca:** "Ini hanya catatan untuk programmer, tidak dijalankan"

---

### Baris 4-7: Variabel Konfigurasi

```php
$host = "localhost";
$username = "root";
$password = "";
$database = "db_gudang";
```

**Baca per baris:**

| Variabel | Nilai | Arti |
|----------|-------|------|
| `$host` | `"localhost"` | Alamat server MySQL (karena di komputer sendiri, pakai `localhost`) |
| `$username` | `"root"` | Nama user MySQL (default XAMPP = `root`) |
| `$password` | `""` | Password MySQL (default XAMPP = kosong) |
| `$database` | `"db_gudang"` | Nama database yang mau diakses |

**Analogi:** Seperti mengisi formulir login:
```
Server    : localhost    ← Dimana server-nya?
Username  : root         ← Siapa yang login?
Password  : (kosong)     ← Apa password-nya?
Database  : db_gudang    ← Mau masuk database mana?
```

---

### Baris 10: Membuat Koneksi

```php
$conn = mysqli_connect($host, $username, $password, $database);
```

**Baca kata per kata:**
- `$conn` → Variabel untuk menyimpan koneksi
- `=` → Diisi dengan
- `mysqli_connect()` → Fungsi bawaan PHP untuk menghubungkan ke MySQL
- `($host, $username, $password, $database)` → 4 parameter yang dibutuhkan

**Analogi:**
```
$conn = mysqli_connect("localhost", "root", "", "db_gudang");
         ↓
"Halo MySQL, saya mau connect ke localhost, 
 nama saya root, password kosong, 
 tolong bukakan database db_gudang"
         ↓
Jika berhasil: $conn = object koneksi (bisa dipakai untuk query)
Jika gagal:    $conn = false
```

**Kenapa pakai `mysqli` bukan `mysql`?**
- `mysql_connect()` → Versi lama, sudah DIHAPUS dari PHP 7+
- `mysqli_connect()` → Versi baru (**i** = improved), yang dipakai sekarang

---

### Baris 13-15: Pengecekan Koneksi

```php
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
```

**Baca baris per kata:**
- `if` → JIKA
- `!$conn` → koneksi GAGAL (bernilai false)
- `die()` → HENTIKAN seluruh program dan tampilkan pesan
- `"Koneksi database gagal: "` → Teks pesan error
- `.` → GABUNGKAN dengan
- `mysqli_connect_error()` → Fungsi yang mengembalikan detail error dari MySQL

**Alur:**
```
$conn = mysqli_connect(...)
         ↓
   Berhasil? ──→ Ya ──→ Lanjut ke kode berikutnya
         ↓
        Tidak
         ↓
   die("Koneksi database gagal: ...")
         ↓
   Program BERHENTI TOTAL
   Browser menampilkan pesan error
```

**Contoh output jika gagal:**
```
Koneksi database gagal: Access denied for user 'root'@'localhost'
```

---

### Baris 16: Penutup PHP

```php
?>
```
**Baca:** "Selesai kode PHP"

---

## 📊 Alur Penggunaan File Ini

```
File lain (misal dashboard.php):
    require_once 'config/database.php';
              ↓
    [PHP memuat file database.php]
              ↓
    [Variabel $conn sekarang tersedia]
              ↓
    mysqli_query($conn, "SELECT * FROM barang");
              ↓
    [Query berjalan menggunakan koneksi $conn]
```

---

## 🔑 Kata Kunci Penting

| Fungsi | Arti |
|--------|------|
| `mysqli_connect()` | Membuat koneksi ke MySQL |
| `mysqli_connect_error()` | Mendapatkan pesan error jika koneksi gagal |
| `die()` | Menghentikan program dan menampilkan pesan |
| `require_once` | Memuat file lain (akan dibahas di file berikutnya) |

---

## ❓ Pertanyaan Pemahaman

1. **Kenapa `$password` kosong?**  
   → Karena default instalasi XAMPP, user `root` tidak punya password. Di server produksi (real), password WAJIB diisi.

2. **Apa beda `require` dan `require_once`?**  
   → `require_once` memastikan file hanya dimuat 1 kali meskipun dipanggil berkali-kali. Ini mencegah error "koneksi duplikat".

3. **Apa yang terjadi jika XAMPP MySQL belum dinyalakan?**  
   → `$conn` akan bernilai `false`, dan program berhenti dengan pesan: "Koneksi database gagal: ..."
