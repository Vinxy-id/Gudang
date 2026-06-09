# 📖 Penjelasan Baris Per Baris: `index.php` (Login)

> **File:** `index.php` (root folder)  
> **Fungsi:** Halaman login — pintu masuk aplikasi  
> **Total Baris:** 133  
> **Tingkat Kesulitan:** ⭐⭐⭐ Menengah

---

## 🎯 Fungsi File Ini

1. Menampilkan form login (email + password)
2. Memproses login (cek ke database)
3. Menyimpan data user ke session jika login berhasil
4. Menampilkan pesan error jika gagal

---

## 📖 BAGIAN 1: PHP LOGIC (Baris 1-55)

### Baris 1-3: Pembuka & Session

```php
<?php
// index.php
session_start();
```
**Baca:** "Mulai PHP, mulai session"

---

### Baris 5-9: Cek Sudah Login?

```php
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit;
}
```

**Baca:** "JIKA user sudah login (session login ADA), MAKA langsung pindahkan ke dashboard, BERHENTI"

**Kenapa perlu ini?**  
> Agar user yang sudah login tidak perlu login lagi. Langsung diarahkan ke dashboard.

**Alur:**
```
User buka index.php
      ↓
Sudah login? ─── Ya ──→ Redirect ke dashboard.php
      ↓
    Tidak
      ↓
Tampilkan form login
```

---

### Baris 11: Load Database

```php
require_once 'config/database.php';
```
**Baca:** "AMBIL file database.php agar variabel `$conn` tersedia"

---

### Baris 13: Inisialisasi Error

```php
$error = '';
```
**Baca:** "Buat variabel `$error` dengan nilai kosong. Nanti diisi jika ada kesalahan"

---

### Baris 15-17: Cek Apakah Form Disubmit

```php
if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
```

**Baca baris per baris:**

| Baris | Kode | Arti |
|-------|------|------|
| 15 | `isset($_POST['login'])` | JIKA tombol login ditekan (form disubmit via POST) |
| 16 | `mysqli_real_escape_string()` | AMANKAN input email dari karakter berbahaya |
| 16 | `trim()` | HAPUS spasi di awal dan akhir |
| 16 | `$_POST['email']` | AMBIL nilai input email dari form |
| 17 | `$password = trim($_POST['password'])` | AMBIL password (tidak di-escape karena akan di-hash verify) |

**Kenapa password tidak di-`mysqli_real_escape_string`?**  
> Karena password TIDAK langsung dimasukkan ke query SQL. Password akan di-verify menggunakan `password_verify()`, bukan dicari di database dengan WHERE.

---

### Baris 19-21: Validasi Input Kosong

```php
if (empty($email) || empty($password)) {
    $error = "Email dan password wajib diisi!";
} else {
```

**Baca:** "JIKA email kosong ATAU password kosong, MAKA set pesan error"

| Operator | Arti |
|----------|------|
| `empty()` | Cek apakah variabel kosong/null/0/"" |
| `\|\|` | ATAU (OR) — cukup salah satu true |

---

### Baris 22-29: Prepared Statement (⭐ PENTING!)

```php
$query = "SELECT * FROM user WHERE email = ?";
$stmt = mysqli_prepare($conn, $query);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
```

**Baca step by step:**

| Step | Kode | Arti |
|------|------|------|
| 1 | `$query = "...WHERE email = ?"` | Tulis query dengan tanda `?` sebagai placeholder |
| 2 | `mysqli_prepare($conn, $query)` | SIAPKAN query (belum dijalankan) |
| 3 | `mysqli_stmt_bind_param($stmt, "s", $email)` | PASANGKAN nilai `$email` ke tanda `?` |
| 4 | `mysqli_stmt_execute($stmt)` | JALANKAN query |
| 5 | `mysqli_stmt_get_result($stmt)` | AMBIL hasilnya |

**Apa itu `"s"` di `bind_param`?**

| Huruf | Tipe Data | Contoh |
|-------|-----------|--------|
| `s` | String (teks) | `"admin@gudang.com"` |
| `i` | Integer (angka bulat) | `42` |
| `d` | Double (angka desimal) | `3.14` |
| `b` | Blob (data biner) | File gambar |

**Kenapa pakai Prepared Statement, bukan query biasa?**

```php
// ❌ TIDAK AMAN (SQL Injection):
$query = "SELECT * FROM user WHERE email = '$email'";
// Jika $email = "' OR 1=1 --", query menjadi:
// SELECT * FROM user WHERE email = '' OR 1=1 --'
// → Mengambil SEMUA data user! Bahaya!

// ✅ AMAN (Prepared Statement):
$query = "SELECT * FROM user WHERE email = ?";
// Tanda ? akan di-escape otomatis oleh MySQL
// Tidak peduli input user apa, tetap aman
```

---

### Baris 31-45: Verifikasi Password

```php
if ($row = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $row['password'])) {
        // Set session
        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $row['role'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Password salah!";
    }
} else {
    $error = "Email tidak terdaftar!";
}
```

**Alur lengkap:**

```
Step 1: Cek apakah email ditemukan di database
        ↓
     Ditemukan? ─── Tidak ──→ $error = "Email tidak terdaftar!"
        ↓
       Ya
        ↓
Step 2: Bandingkan password input dengan hash di database
        password_verify("admin123", "$2y$10$Ih5qW...")
        ↓
     Cocok? ─── Tidak ──→ $error = "Password salah!"
        ↓
       Ya
        ↓
Step 3: Simpan data user ke SESSION
        $_SESSION['login'] = true
        $_SESSION['username'] = 'admin'
        ... dll
        ↓
Step 4: Redirect ke dashboard.php
```

**Tentang `password_verify()`:**

```php
password_verify($password_input, $hash_dari_database);
```

| Parameter | Isi | Contoh |
|-----------|-----|--------|
| Parameter 1 | Password yang diketik user | `"admin123"` |
| Parameter 2 | Hash yang tersimpan di database | `"$2y$10$Ih5qW..."` |
| Return | `true` jika cocok, `false` jika tidak | `true` |

> Fungsi ini TIDAK mendekripsi hash, melainkan meng-hash password input lalu membandingkan hasilnya.

---

### Baris 49: Tutup Statement

```php
mysqli_stmt_close($stmt);
```
**Baca:** "Tutup statement yang sudah selesai digunakan untuk membebaskan memori"

---

## 📖 BAGIAN 2: HTML (Baris 56-133)

### Baris 56-65: Head HTML

```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Informasi Gudang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
```

**Baca:** "Template HTML standar dengan Bootstrap CDN untuk tampilan"

---

### Baris 80-85: Alert Error (PHP di dalam HTML)

```php
<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Gagal!</strong> <?= htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
```

**Baca:** "JIKA variabel `$error` TIDAK kosong, MAKA tampilkan kotak alert merah dengan pesan error"

**Kapan `$error` terisi?**
- `"Email dan password wajib diisi!"` → Jika form kosong
- `"Email tidak terdaftar!"` → Jika email tidak ada di database
- `"Password salah!"` → Jika password tidak cocok

---

### Baris 88-102: Form Login

```html
<form action="" method="POST" novalidate>
    <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <input type="email" class="form-control form-control-lg" 
               id="email" name="email" 
               placeholder="contoh: admin@gudang.com" required>
    </div>

    <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control form-control-lg" 
               id="password" name="password" 
               placeholder="••••••••" required>
    </div>

    <button type="submit" name="login" class="btn btn-primary btn-lg w-100 fw-semibold mb-3">
        Masuk ke Sistem
    </button>
</form>
```

**Penjelasan atribut form:**

| Atribut | Nilai | Arti |
|---------|-------|------|
| `action=""` | Kosong | Form dikirim ke file ini sendiri (index.php) |
| `method="POST"` | POST | Data dikirim secara tersembunyi (tidak muncul di URL) |
| `novalidate` | - | Matikan validasi bawaan browser (validasi dilakukan di PHP) |
| `name="login"` | pada button | Saat tombol ditekan, `$_POST['login']` akan ada |
| `name="email"` | pada input | Nilainya bisa diambil dengan `$_POST['email']` |
| `name="password"` | pada input | Nilainya bisa diambil dengan `$_POST['password']` |

**Beda `id` dan `name`:**

| Atribut | Fungsi |
|---------|--------|
| `id` | Untuk CSS dan JavaScript (menunjuk elemen di halaman) |
| `name` | Untuk PHP (key di `$_POST` atau `$_GET`) |

---

## 📊 Alur Eksekusi Lengkap

```
[Pertama kali buka]
User buka index.php
     ↓
session_start()
     ↓
Sudah login? → Tidak → Tampilkan form login
     ↓
User isi email + password, klik "Masuk ke Sistem"
     ↓

[Form disubmit - POST]
index.php dipanggil lagi (action="")
     ↓
session_start()
     ↓
Sudah login? → Tidak → Lanjut
     ↓
isset($_POST['login']) → Ya
     ↓
Validasi: email & password kosong? → Tidak → Lanjut
     ↓
Prepared Statement: SELECT * FROM user WHERE email = ?
     ↓
Email ditemukan? → Ya
     ↓
password_verify() cocok? → Ya
     ↓
Set $_SESSION['login'] = true, dll
     ↓
header("Location: dashboard.php")
     ↓
[Browser] Pindah ke dashboard.php ✅
```

---

## 🔑 Kata Kunci Penting

| Fungsi | Arti |
|--------|------|
| `$_POST` | Data yang dikirim dari form dengan method POST |
| `mysqli_prepare()` | Menyiapkan prepared statement (anti SQL injection) |
| `mysqli_stmt_bind_param()` | Mengikat parameter ke placeholder `?` |
| `password_verify()` | Memverifikasi password input dengan hash di database |
| `$_SESSION` | Data yang tersimpan di server selama user aktif |
| `header("Location: ...")` | Redirect ke halaman lain |
| `htmlspecialchars()` | Mengamankan output dari XSS |

---

## ❓ Pertanyaan Pemahaman

1. **Kenapa `action=""` kosong?**  
   → Form mengirim data ke halaman yang sama (index.php). PHP di atas HTML akan memprosesnya.

2. **Kenapa password di database berupa hash panjang?**  
   → Untuk keamanan. Jika database diretas, hacker tidak bisa tahu password asli.

3. **Apa beda `$_POST` dan `$_GET`?**  
   → `$_POST` mengirim data secara tersembunyi (body request). `$_GET` mengirim via URL (terlihat di address bar).

4. **Apa itu XSS yang dicegah `htmlspecialchars()`?**  
   → Cross-Site Scripting. Jika user memasukkan `<script>alert('hack')</script>` sebagai input, `htmlspecialchars()` mengubahnya menjadi teks biasa sehingga tidak dijalankan browser.
