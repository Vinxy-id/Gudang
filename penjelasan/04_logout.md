# 📖 Penjelasan Baris Per Baris: `logout.php`

> **File:** `logout.php` (root folder)  
> **Fungsi:** Menghapus session dan mengeluarkan user dari sistem  
> **Total Baris:** 14  
> **Tingkat Kesulitan:** ⭐ Sangat Mudah

---

## 🎯 Fungsi File Ini

File ini dipanggil ketika user mengklik tombol **"Logout"**. Tugasnya:
1. Menghapus semua data session
2. Menghancurkan session
3. Mengarahkan user kembali ke halaman login

---

## 📖 Penjelasan Baris Per Baris

### Baris 1-2: Pembuka

```php
<?php
// logout.php
```
**Baca:** "Mulai kode PHP, ini file logout.php"

---

### Baris 3: Session Start

```php
session_start();
```
**Baca:** "Mulai session agar bisa mengakses dan memanipulasi data session"

> **Kenapa perlu `session_start()` di logout?**  
> Karena kita harus **membuka** session terlebih dahulu sebelum bisa **menghapusnya**. Seperti harus membuka brankas dulu baru bisa mengosongkan isinya.

---

### Baris 6: Mengosongkan Array Session

```php
$_SESSION = [];
```
**Baca:** "Isi variabel `$_SESSION` dengan array kosong"

**Sebelum:**
```php
$_SESSION = [
    'login' => true,
    'id_user' => 1,
    'username' => 'admin',
    'email' => 'admin@gudang.com',
    'role' => 'admin'
];
```

**Sesudah:**
```php
$_SESSION = [];  // kosong!
```

---

### Baris 7: Menghapus Semua Variabel Session

```php
session_unset();
```
**Baca:** "Hapus semua variabel yang tersimpan di session"

> **Apa bedanya dengan baris 6?**  
> `$_SESSION = []` hanya mengosongkan array di memori PHP saat ini. `session_unset()` juga membersihkan data session di sisi server. Keduanya digunakan bersama untuk **memastikan** session benar-benar bersih.

---

### Baris 8: Menghancurkan Session

```php
session_destroy();
```
**Baca:** "Hancurkan session sepenuhnya dari server"

**Analogi 3 langkah logout:**
```
Langkah 1: $_SESSION = []     → Keluarkan semua barang dari loker
Langkah 2: session_unset()    → Bersihkan lokernya
Langkah 3: session_destroy()  → Hancurkan lokernya, kembalikan kunci
```

---

### Baris 11: Redirect ke Halaman Login

```php
header("Location: index.php");
```
**Baca:** "Perintahkan browser untuk pindah ke `index.php` (halaman login)"

---

### Baris 12: Stop Program

```php
exit;
```
**Baca:** "Hentikan eksekusi kode PHP, jangan jalankan apapun lagi setelah ini"

---

### Baris 13: Penutup PHP

```php
?>
```
**Baca:** "Selesai kode PHP"

---

## 📊 Alur Eksekusi Lengkap

```
User klik tombol "Logout"
         ↓
Browser mengirim request ke logout.php
         ↓
[PHP] session_start()        → Buka session
         ↓
[PHP] $_SESSION = []         → Kosongkan data session
         ↓
[PHP] session_unset()        → Hapus variabel session
         ↓
[PHP] session_destroy()      → Hancurkan session di server
         ↓
[PHP] header("Location: index.php")  → Arahkan ke halaman login
         ↓
[PHP] exit                   → Berhenti
         ↓
[Browser] Pindah ke index.php
         ↓
[index.php] Cek session → session sudah tidak ada → Tampilkan form login
```

---

## 🔑 Kata Kunci Penting

| Fungsi | Arti |
|--------|------|
| `session_start()` | Membuka/memulai session |
| `session_unset()` | Menghapus semua variabel session |
| `session_destroy()` | Menghancurkan session dari server |
| `header("Location: ...")` | Perintah redirect (pindah halaman) |
| `exit` | Menghentikan eksekusi PHP |

---

## ❓ Pertanyaan Pemahaman

1. **Kenapa ada 3 langkah hapus session, tidak cukup 1 saja?**  
   → Untuk memastikan tidak ada sisa data. Masing-masing membersihkan lapisan yang berbeda.

2. **Apa yang terjadi jika `exit` tidak ditulis?**  
   → Kode setelah `header()` bisa masih dijalankan sebelum redirect terjadi. Ini bisa menyebabkan masalah keamanan.

3. **Kenapa tidak ada HTML di file ini?**  
   → Karena file ini **hanya memproses** (hapus session + redirect), tidak menampilkan apapun ke user.
