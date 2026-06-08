# 📦 Panduan Lengkap: Sistem Informasi Gudang (PHP Native & MySQL)

> [!NOTE]
> Dokumen ini menjelaskan **SEMUA yang ada di dalam folder proyek Gudang** secara mendalam. Cocok untuk pemula yang baru belajar PHP Native dan cara kerja database MySQL.

---

## Daftar Isi

1. [Gambaran Umum Proyek](#1-gambaran-umum-proyek)
2. [Struktur Folder & File](#2-struktur-folder--file)
3. [Apa Itu PHP Native?](#3-apa-itu-php-native)
4. [Apa Itu Database & MySQL?](#4-apa-itu-database--mysql)
5. [Penjelasan Schema Database (schema.sql)](#5-penjelasan-schema-database-schemasql)
6. [Koneksi PHP ke Database (config/database.php)](#6-koneksi-php-ke-database-configdaborasephp)
7. [Sistem Login & Session (index.php)](#7-sistem-login--session-indexphp)
8. [Logout (logout.php)](#8-logout-logoutphp)
9. [Dashboard (dashboard.php)](#9-dashboard-dashboardphp)
10. [CRUD Barang (barang/)](#10-crud-barang-barang)
11. [Transaksi Masuk & Keluar (transaksi/)](#11-transaksi-masuk--keluar-transaksi)
12. [Laporan & Analitik (laporan/)](#12-laporan--analitik-laporan)
13. [Konsep SQL yang Digunakan](#13-konsep-sql-yang-digunakan)
14. [Keamanan: Prepared Statement & Password Hashing](#14-keamanan-prepared-statement--password-hashing)
15. [Transaction (Integritas Data)](#15-transaction-integritas-data)
16. [Diagram Alur Kerja Aplikasi](#16-diagram-alur-kerja-aplikasi)
17. [Diagram Relasi Tabel (ERD)](#17-diagram-relasi-tabel-erd)
18. [Glosarium Istilah](#18-glosarium-istilah)

---

## 1. Gambaran Umum Proyek

Proyek ini adalah **Sistem Informasi Pengelolaan Gudang** berbasis web yang dibangun menggunakan:

| Teknologi | Keterangan |
|---|---|
| **PHP Native** | Bahasa pemrograman server-side (tanpa framework) |
| **MySQL** | Database relasional untuk menyimpan data |
| **MySQLi** | Extension PHP untuk berkomunikasi dengan MySQL |
| **Bootstrap 5** | Framework CSS untuk tampilan yang responsif dan modern |
| **Bootstrap Icons** | Ikon-ikon untuk mempercantik UI |

**Fitur utama:**
- 🔐 Login & Logout dengan session
- 📊 Dashboard statistik (total barang, stok, stok menipis)
- 📦 CRUD Data Barang (Create, Read, Update, Delete)
- 📥 Transaksi Barang Masuk (stok bertambah)
- 📤 Transaksi Barang Keluar (stok berkurang)
- 📈 Laporan Agregasi (menggunakan JOIN, GROUP BY, fungsi agregat)

---

## 2. Struktur Folder & File

Berikut adalah **peta lengkap** folder dan file di dalam proyek:

```
📁 Gudang/
├── 📄 index.php              ← Halaman Login (halaman pertama yang dibuka)
├── 📄 dashboard.php           ← Halaman utama setelah login (statistik)
├── 📄 logout.php              ← Proses logout (hapus session)
├── 📄 schema.sql              ← Skrip SQL untuk membuat database & tabel
├── 📄 README.md               ← Dokumentasi proyek
│
├── 📁 config/
│   └── 📄 database.php        ← Koneksi PHP ke database MySQL
│
├── 📁 barang/
│   ├── 📄 index.php           ← Halaman daftar barang + form tambah/edit
│   └── 📄 proses.php          ← Proses tambah, edit, hapus barang (back-end)
│
├── 📁 transaksi/
│   ├── 📄 masuk.php           ← Form & riwayat barang masuk
│   ├── 📄 keluar.php          ← Form & riwayat barang keluar
│   └── 📄 proses.php          ← Proses transaksi masuk/keluar (back-end)
│
└── 📁 laporan/
    └── 📄 index.php           ← Laporan agregasi (JOIN, GROUP BY, dll)
```

### Penjelasan Peran Setiap File

| File | Peran | Analogi |
|---|---|---|
| `config/database.php` | Membuka "pintu" ke database | Seperti kunci gudang |
| `index.php` | Gerbang masuk (login) | Seperti pos satpam |
| `dashboard.php` | Papan informasi utama | Seperti papan pengumuman |
| `logout.php` | Keluar dari sistem | Seperti menutup pintu gudang |
| `schema.sql` | Blueprint database | Seperti denah/blueprint gudang |
| `barang/index.php` | Melihat & mengelola data barang | Seperti ruang inventaris |
| `barang/proses.php` | Eksekusi aksi CRUD barang | Seperti petugas inventaris |
| `transaksi/masuk.php` | Mencatat barang yang datang | Seperti area penerimaan |
| `transaksi/keluar.php` | Mencatat barang yang keluar | Seperti area pengiriman |
| `transaksi/proses.php` | Eksekusi transaksi di database | Seperti operator pencatatan |
| `laporan/index.php` | Laporan & analisis data | Seperti ruang manajer |

---

## 3. Apa Itu PHP Native?

### Definisi Sederhana
**PHP** (Hypertext Preprocessor) adalah bahasa pemrograman yang berjalan di **server** (server-side). PHP Native artinya menggunakan PHP tanpa framework tambahan (seperti Laravel, CodeIgniter, dll).

### Cara Kerja PHP

```mermaid
sequenceDiagram
    participant Browser as 🌐 Browser User
    participant Server as 🖥️ Server (Apache/XAMPP)
    participant PHP as ⚙️ PHP Engine
    participant MySQL as 🗄️ Database MySQL

    Browser->>Server: 1. Request halaman (misal: dashboard.php)
    Server->>PHP: 2. Serahkan file .php ke PHP Engine
    PHP->>MySQL: 3. Jalankan query SQL (jika ada)
    MySQL-->>PHP: 4. Kembalikan data hasil query
    PHP-->>Server: 5. Generate HTML dari kode PHP
    Server-->>Browser: 6. Kirim HTML final ke browser
    Browser->>Browser: 7. Tampilkan halaman ke user
```

### Sintaks Dasar PHP

```php
<?php
// 1. Semua kode PHP dibuka dengan <?php dan ditutup dengan ?>

// 2. Variabel diawali dengan tanda $
$nama = "Alvin";
$umur = 20;

// 3. Echo / Print - untuk menampilkan output
echo "Halo, " . $nama;   // Output: Halo, Alvin

// 4. Kondisi IF
if ($umur >= 18) {
    echo "Sudah dewasa";
} else {
    echo "Masih di bawah umur";
}

// 5. Perulangan WHILE
$i = 1;
while ($i <= 5) {
    echo "Nomor: " . $i;
    $i++;
}

// 6. Array (daftar data)
$buah = ["Apel", "Jeruk", "Mangga"];
echo $buah[0]; // Output: Apel

// 7. Associative Array (seperti kamus)
$mahasiswa = [
    "nama" => "Alvin",
    "nim"  => "12345"
];
echo $mahasiswa['nama']; // Output: Alvin
?>
```

### PHP Dicampur dengan HTML

PHP bisa disisipkan di dalam HTML. Ini yang membuat PHP sangat cocok untuk membuat halaman web dinamis:

```php
<!DOCTYPE html>
<html>
<body>
    <h1>Selamat Datang, <?= $nama; ?>!</h1>
    
    <!-- Perulangan di dalam HTML -->
    <ul>
    <?php foreach ($buah as $item): ?>
        <li><?= $item; ?></li>
    <?php endforeach; ?>
    </ul>
</body>
</html>
```

> [!TIP]
> `<?= ... ?>` adalah singkatan dari `<?php echo ... ?>`. Keduanya berfungsi sama untuk menampilkan data.

---

## 4. Apa Itu Database & MySQL?

### Analogi Database

Bayangkan database seperti **lemari arsip**:
- **Database** = Lemari arsip (contoh: `db_gudang`)
- **Tabel** = Laci di dalam lemari (contoh: `barang`, `kategori`, `user`)
- **Kolom** = Label di setiap laci (contoh: `nama_barang`, `stok_saat_ini`)
- **Baris (Row)** = Satu berkas/dokumen di dalam laci (contoh: data "Mouse Wireless")

### Visualisasi Tabel `barang`

| id_barang | kode_barang | nama_barang | stok_saat_ini | lokasi_rak |
|---|---|---|---|---|
| 1 | BRG-001 | Mouse Wireless | 2 | A-12 |
| 2 | BRG-002 | Keyboard USB | 1 | A-13 |
| 3 | BRG-003 | Monitor 24" | 8 | A-14 |

### Tipe Data Umum di MySQL

| Tipe Data | Keterangan | Contoh |
|---|---|---|
| `INT` | Bilangan bulat (angka tanpa desimal) | 1, 42, 100 |
| `VARCHAR(n)` | Teks dengan panjang maksimal n karakter | "Mouse Wireless" |
| `TEXT` | Teks panjang tanpa batas yang ketat | Deskripsi panjang |
| `DATE` | Tanggal (format: YYYY-MM-DD) | 2026-01-15 |
| `TIMESTAMP` | Tanggal + waktu, otomatis terisi | 2026-01-15 08:30:00 |
| `ENUM` | Pilihan tetap (seperti dropdown) | 'admin', 'staff' |

### Konsep Penting Database

#### PRIMARY KEY (Kunci Utama)
Kolom yang nilainya **unik** dan **tidak boleh kosong** untuk setiap baris. Biasanya berupa `id`.

```sql
id_barang INT(11) PRIMARY KEY AUTO_INCREMENT
--                 ^^^^^^^^^^^  ^^^^^^^^^^^^^^
--                 Kunci utama  Otomatis naik (1, 2, 3, ...)
```

#### FOREIGN KEY (Kunci Asing)
Kolom yang **merujuk ke PRIMARY KEY** di tabel lain. Ini yang menghubungkan antar tabel.

```sql
-- Di tabel barang:
id_kategori INT(11),
FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori)
-- Artinya: kolom id_kategori di tabel barang HARUS mengacu ke id_kategori di tabel kategori
```

#### AUTO_INCREMENT
Nilai otomatis bertambah setiap ada data baru. Kita tidak perlu mengisi manual.

```
Baris pertama: id_barang = 1 (otomatis)
Baris kedua:   id_barang = 2 (otomatis)
Baris ketiga:  id_barang = 3 (otomatis)
```

---

## 5. Penjelasan Schema Database ([schema.sql](file:///d:/A.UBHI/Semester%202/UAS/Gudang/schema.sql))

File `schema.sql` adalah **blueprint** atau cetak biru dari seluruh database. Ini berisi perintah SQL untuk:
1. Membuat database
2. Membuat semua tabel
3. Mengisi data awal (seeding)

### 5.1 Membuat Database

```sql
CREATE DATABASE IF NOT EXISTS db_gudang;
USE db_gudang;
```

| Perintah | Arti |
|---|---|
| `CREATE DATABASE` | Membuat database baru |
| `IF NOT EXISTS` | Hanya buat jika belum ada (aman dari error) |
| `USE` | Memilih database yang akan digunakan |

### 5.2 Tabel `kategori` — Kategori Barang

```sql
CREATE TABLE kategori (
    id_kategori INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id_kategori` | INT, PK, AI | ID unik, otomatis naik |
| `nama_kategori` | VARCHAR(50) | Nama kategori, wajib diisi (`NOT NULL`) |
| `created_at` | TIMESTAMP | Waktu pembuatan, otomatis terisi (`DEFAULT CURRENT_TIMESTAMP`) |

### 5.3 Tabel `barang` — Data Barang Gudang

```sql
CREATE TABLE barang (
    id_barang INT(11) PRIMARY KEY AUTO_INCREMENT,
    kode_barang VARCHAR(20) UNIQUE NOT NULL,
    nama_barang VARCHAR(100) NOT NULL,
    stok_saat_ini INT(11) DEFAULT 0,
    stok_minimum INT(11) DEFAULT 5,
    lokasi_rak VARCHAR(10),
    id_kategori INT(11),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL
);
```

| Kolom | Keterangan |
|---|---|
| `kode_barang` | Kode unik barang (UNIQUE = tidak boleh sama). Contoh: BRG-001 |
| `stok_saat_ini` | Jumlah stok saat ini, default 0 |
| `stok_minimum` | Batas minimum stok sebelum dianggap "menipis", default 5 |
| `lokasi_rak` | Lokasi penyimpanan. Contoh: A-12 |
| `id_kategori` | FK ke tabel kategori |
| `updated_at` | Otomatis berubah setiap data diperbarui (`ON UPDATE CURRENT_TIMESTAMP`) |

> [!IMPORTANT]
> `ON DELETE SET NULL` artinya: jika kategori dihapus, kolom `id_kategori` di barang akan menjadi `NULL` (bukan ikut terhapus).

### 5.4 Tabel `transaksi_masuk` — Log Barang Masuk

```sql
CREATE TABLE transaksi_masuk (
    id_masuk INT(11) PRIMARY KEY AUTO_INCREMENT,
    id_barang INT(11) NOT NULL,
    jumlah INT(11) NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE
);
```

> [!IMPORTANT]
> `ON DELETE CASCADE` artinya: jika barang dihapus, semua transaksi terkait barang itu **JUGA IKUT TERHAPUS** secara otomatis.

### 5.5 Tabel `transaksi_keluar` — Log Barang Keluar

```sql
CREATE TABLE transaksi_keluar (
    id_keluar INT(11) PRIMARY KEY AUTO_INCREMENT,
    id_barang INT(11) NOT NULL,
    jumlah INT(11) NOT NULL,
    tanggal DATE NOT NULL,
    tujuan VARCHAR(100),     -- ke mana barang dikirim
    penerima VARCHAR(100),   -- siapa yang menerima
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE
);
```

### 5.6 Tabel `user` — Data Pengguna Sistem

```sql
CREATE TABLE user (
    id_user INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,      -- password dalam bentuk HASH
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

> [!CAUTION]
> Password TIDAK disimpan dalam bentuk teks biasa! Disimpan sebagai **hash** menggunakan `password_hash()`. Contoh: `admin123` → `$2y$10$Ih5qWR...`. Ini untuk keamanan, agar password tidak bisa dibaca langsung dari database.

### 5.7 Data Dummy (Seeding)

Data awal yang disisipkan agar aplikasi bisa langsung diuji:

```sql
-- Akun demo
INSERT INTO user (username, email, password, role) VALUES
('admin', 'admin@gudang.com', '$2y$10$...', 'admin'),      -- password: admin123
('staff_gudang', 'staff@gudang.com', '$2y$10$...', 'staff'); -- password: staff123

-- 7 kategori: Elektronik, ATK, Printer, Jaringan, Aksesoris, Furniture, Alat Kebersihan
-- 14 barang dengan kode BRG-001 sampai BRG-014
-- 5 transaksi masuk & 4 transaksi keluar
```

---

## 6. Koneksi PHP ke Database ([config/database.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/config/database.php))

File ini adalah **jembatan** antara PHP dan MySQL. Tanpa file ini, PHP tidak bisa mengakses database.

```php
<?php
// Konfigurasi koneksi
$host = "localhost";       // Alamat server database (localhost = di komputer sendiri)
$username = "root";        // Username MySQL (default XAMPP: root)
$password = "";            // Password MySQL (default XAMPP: kosong)
$database = "db_gudang";   // Nama database yang akan digunakan

// Membuat koneksi menggunakan MySQLi
$conn = mysqli_connect($host, $username, $password, $database);
//       ^^^^^^^^^^^^^^
//       Fungsi PHP untuk membuat koneksi ke MySQL
//       Mengembalikan objek koneksi yang disimpan di $conn

// Memeriksa apakah koneksi berhasil
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
    // die() = hentikan program dan tampilkan pesan error
}
?>
```

### Cara Kerja Koneksi

```mermaid
flowchart LR
    A["PHP memanggil<br>mysqli_connect()"] --> B{"Koneksi<br>berhasil?"}
    B -->|Ya| C["Variabel $conn<br>siap digunakan"]
    B -->|Tidak| D["die() → Program<br>berhenti + pesan error"]
    C --> E["File lain bisa pakai<br>$conn untuk query"]
```

### Kenapa Pakai `require_once`?

Di file-file lain, koneksi dipanggil dengan:

```php
require_once 'config/database.php';
```

| Perintah | Arti |
|---|---|
| `require` | Wajib ada. Jika file tidak ditemukan, program **berhenti** |
| `require_once` | Sama seperti `require`, tapi hanya dimuat **SATU KALI** (mencegah duplikasi) |
| `include` | Opsional. Jika file tidak ditemukan, program **tetap jalan** (hanya warning) |

---

## 7. Sistem Login & Session ([index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/index.php))

### Apa Itu Session?

Session adalah cara PHP **mengingat** siapa user yang sedang login. Tanpa session, setiap kali user berpindah halaman, PHP tidak tahu siapa mereka.

**Analogi:** Session seperti **gelang tanda masuk** di konser. Selama gelang masih terpasang, kamu bisa masuk ke area manapun.

### Alur Login Lengkap

```mermaid
flowchart TD
    A["User buka index.php"] --> B{"Sudah punya<br>session login?"}
    B -->|Ya| C["Redirect ke<br>dashboard.php"]
    B -->|Tidak| D["Tampilkan<br>form login"]
    D --> E["User isi email<br>& password"]
    E --> F["Klik tombol<br>Masuk ke Sistem"]
    F --> G["PHP terima data<br>via POST"]
    G --> H{"Email & password<br>diisi?"}
    H -->|Tidak| I["Tampilkan error:<br>wajib diisi"]
    H -->|Ya| J["Query database:<br>cari user by email"]
    J --> K{"Email<br>ditemukan?"}
    K -->|Tidak| L["Error: Email<br>tidak terdaftar"]
    K -->|Ya| M["Verifikasi password<br>dengan password_verify()"]
    M --> N{"Password<br>cocok?"}
    N -->|Tidak| O["Error: Password<br>salah"]
    N -->|Ya| P["Set SESSION:<br>login, username, role"]
    P --> C
```

### Penjelasan Kode Baris per Baris

#### Bagian 1: Cek Session

```php
session_start();  // ← WAJIB dipanggil di awal setiap file yang pakai session

// Jika sudah login, langsung ke dashboard (tidak perlu login lagi)
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");  // Redirect ke halaman lain
    exit;                                // Hentikan eksekusi kode di bawahnya
}
```

#### Bagian 2: Proses Form Login

```php
if (isset($_POST['login'])) {
    // $_POST berisi data dari form yang dikirim dengan method="POST"
    // mysqli_real_escape_string → membersihkan input dari karakter berbahaya
    // trim → menghapus spasi di awal dan akhir teks
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = trim($_POST['password']);
```

#### Bagian 3: Query Cari User (Prepared Statement)

```php
// Prepared Statement — cara AMAN untuk query dengan input dari user
$query = "SELECT * FROM user WHERE email = ?";
//                                          ^ tanda tanya = placeholder

$stmt = mysqli_prepare($conn, $query);        // Siapkan query
mysqli_stmt_bind_param($stmt, "s", $email);   // Isi placeholder dengan $email
//                            "s" = tipe string
mysqli_stmt_execute($stmt);                    // Jalankan query
$result = mysqli_stmt_get_result($stmt);       // Ambil hasilnya
```

#### Bagian 4: Verifikasi Password

```php
if ($row = mysqli_fetch_assoc($result)) {
    // mysqli_fetch_assoc → ambil 1 baris hasil sebagai array asosiatif
    // $row sekarang berisi: ['id_user' => 1, 'username' => 'admin', 'password' => '$2y$10$...', ...]
    
    if (password_verify($password, $row['password'])) {
        // password_verify() → mencocokkan password yang diketik user
        //                     dengan password hash yang tersimpan di database
        
        // SET SESSION — simpan info user ke session
        $_SESSION['login'] = true;
        $_SESSION['id_user'] = $row['id_user'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['role'] = $row['role'];
        
        header("Location: dashboard.php");
        exit;
    }
}
```

### Proteksi Halaman (Ada di Semua File)

Setiap halaman yang butuh login memiliki kode ini di bagian paling atas:

```php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: index.php");  // Belum login? Balik ke halaman login!
    exit;
}
```

---

## 8. Logout ([logout.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/logout.php))

File paling sederhana di proyek ini. Tugasnya: **hancurkan session** lalu kembalikan user ke halaman login.

```php
<?php
session_start();       // Mulai session (wajib sebelum memanipulasi session)

$_SESSION = [];        // Kosongkan isi array session
session_unset();       // Hapus semua variabel session
session_destroy();     // Hancurkan session dari server

header("Location: index.php");  // Redirect ke halaman login
exit;
?>
```

> [!TIP]
> Tiga langkah untuk benar-benar menghapus session: kosongkan (`$_SESSION = []`), unset (`session_unset()`), lalu hancurkan (`session_destroy()`).

---

## 9. Dashboard ([dashboard.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/dashboard.php))

Dashboard adalah halaman utama setelah login. Menampilkan **ringkasan kondisi gudang**.

### Query yang Digunakan

#### Query 1: Total Jenis Barang (`COUNT`)

```sql
SELECT COUNT(id_barang) AS total FROM barang
```

- `COUNT()` = menghitung jumlah baris
- `AS total` = memberi nama alias pada hasil agar mudah diakses

**Penjelasan PHP:**
```php
$result = mysqli_query($conn, $query);          // Jalankan query
$row = mysqli_fetch_assoc($result);             // Ambil hasilnya
$total_barang = $row['total'];                  // Akses via alias 'total'
```

#### Query 2: Total Seluruh Stok (`SUM`)

```sql
SELECT SUM(stok_saat_ini) AS total FROM barang
```

- `SUM()` = menjumlahkan semua nilai di kolom `stok_saat_ini`

**PHP:**
```php
$total_stok = $row_total_stok['total'] ?? 0;
//                                     ^^ operator null coalescing
//                                        Jika hasilnya NULL, gunakan 0 sebagai default
```

#### Query 3: Barang dengan Stok Menipis (`COUNT` + `WHERE`)

```sql
SELECT COUNT(id_barang) AS total FROM barang WHERE stok_saat_ini < stok_minimum
```

- Menghitung barang yang stoknya **di bawah batas minimum**

#### Query 4: Daftar Barang Stok Menipis (`LEFT JOIN`)

```sql
SELECT b.*, k.nama_kategori 
FROM barang b 
LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
WHERE b.stok_saat_ini < b.stok_minimum 
ORDER BY b.stok_saat_ini ASC
```

| Bagian | Arti |
|---|---|
| `b.*` | Ambil semua kolom dari tabel barang |
| `k.nama_kategori` | Ambil nama kategori dari tabel kategori |
| `LEFT JOIN` | Gabungkan tabel, tampilkan semua data barang meskipun tidak punya kategori |
| `ON` | Kondisi penggabungan (berdasarkan id_kategori) |
| `WHERE ... < ...` | Filter: hanya yang stoknya menipis |
| `ORDER BY ... ASC` | Urutkan dari stok terkecil ke terbesar |

#### Query 5: Stok per Kategori (`GROUP BY` + `SUM` + `COALESCE`)

```sql
SELECT k.nama_kategori, COALESCE(SUM(b.stok_saat_ini), 0) AS total_kategori_stok 
FROM kategori k 
LEFT JOIN barang b ON k.id_kategori = b.id_kategori 
GROUP BY k.id_kategori
```

- `GROUP BY` = kelompokkan data per kategori
- `COALESCE(nilai, 0)` = jika nilai NULL, ganti dengan 0

### Tampilan Dashboard

Dashboard menampilkan:
1. **3 Kartu Statistik** — total jenis barang, total stok, barang stok menipis
2. **Tabel Peringatan Stok Menipis** — daftar barang yang stoknya di bawah minimum
3. **Progress Bar Distribusi Kategori** — visualisasi persentase stok per kategori

---

## 10. CRUD Barang ([barang/](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang))

CRUD adalah singkatan dari **Create, Read, Update, Delete** — 4 operasi dasar pada data.

### 10.1 Halaman Daftar Barang ([barang/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/index.php))

#### Fitur Pencarian (Search)

```php
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, trim($_GET['search']));
    if ($search !== '') {
        $where_clause = " WHERE LOWER(b.nama_barang) LIKE LOWER('%$search%') 
                          OR LOWER(b.kode_barang) LIKE LOWER('%$search%') 
                          OR LOWER(b.lokasi_rak) LIKE LOWER('%$search%') ";
    }
}
```

| Konsep | Penjelasan |
|---|---|
| `$_GET['search']` | Mengambil data dari URL (contoh: `?search=mouse`) |
| `LOWER()` | Mengubah teks jadi huruf kecil (agar pencarian tidak case-sensitive) |
| `LIKE '%..%'` | Mencari teks yang **mengandung** kata tertentu |
| `OR` | Pencarian di 3 kolom sekaligus |

#### Query Tampil Data Barang (`INNER JOIN`)

```sql
SELECT b.*, k.nama_kategori 
FROM barang b 
INNER JOIN kategori k ON b.id_kategori = k.id_kategori
ORDER BY b.id_barang DESC
```

- `INNER JOIN` = Hanya tampilkan barang yang **PUNYA** kategori (keduanya harus cocok)
- `ORDER BY ... DESC` = Urutkan dari yang terbaru (id terbesar)

#### Menampilkan Data dengan Perulangan

```php
<?php while ($row = mysqli_fetch_assoc($result_barang)): ?>
    <tr>
        <td><?= htmlspecialchars($row['kode_barang']); ?></td>
        <td><?= htmlspecialchars($row['nama_barang']); ?></td>
        <td><?= htmlspecialchars($row['stok_saat_ini']); ?></td>
    </tr>
<?php endwhile; ?>
```

- `while` = ulang selama masih ada baris data
- `mysqli_fetch_assoc()` = ambil baris berikutnya. Mengembalikan `false` jika sudah habis
- `htmlspecialchars()` = mengamankan output dari serangan XSS (Cross-Site Scripting)

### 10.2 Proses CRUD ([barang/proses.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/proses.php))

File ini menangani 3 aksi: **tambah**, **edit**, dan **hapus**.

#### CREATE — Tambah Barang Baru (`INSERT`)

```php
// 1. Terima data dari form
$kode_barang = mysqli_real_escape_string($conn, strtoupper(trim($_POST['kode_barang'])));
//                                               ^^^^^^^^^^
//                                               Ubah ke huruf besar (BRG-001)

// 2. Cek apakah kode sudah dipakai (validasi keunikan)
$cek_query = "SELECT id_barang FROM barang WHERE kode_barang = ?";
$stmt_cek = mysqli_prepare($conn, $cek_query);
mysqli_stmt_bind_param($stmt_cek, "s", $kode_barang);
mysqli_stmt_execute($stmt_cek);
mysqli_stmt_store_result($stmt_cek);
$jumlah_duplikat = mysqli_stmt_num_rows($stmt_cek);  // Hitung hasil

if ($jumlah_duplikat > 0) {
    // Kode sudah dipakai! Redirect dengan pesan error
    header("Location: index.php?error=kode_duplikat");
    exit;
}

// 3. Simpan ke database
$insert_query = "INSERT INTO barang (kode_barang, nama_barang, stok_saat_ini, stok_minimum, lokasi_rak, id_kategori) 
                 VALUES (?, ?, ?, ?, ?, ?)";
//                       ^  ^  ^  ^  ^  ^  ← 6 placeholder untuk 6 nilai

$stmt_insert = mysqli_prepare($conn, $insert_query);
mysqli_stmt_bind_param($stmt_insert, "ssiisi", $kode_barang, $nama_barang, $stok_saat_ini, $stok_minimum, $lokasi_rak, $id_kategori);
//                                    ^^^^^^
//                                    s=string, i=integer → tipe data setiap parameter

mysqli_stmt_execute($stmt_insert);  // Jalankan!
header("Location: index.php?sukses=tambah");  // Redirect dengan pesan sukses
```

#### UPDATE — Edit Data Barang (`UPDATE`)

```sql
UPDATE barang 
SET kode_barang = ?, nama_barang = ?, stok_saat_ini = ?, stok_minimum = ?, lokasi_rak = ?, id_kategori = ? 
WHERE id_barang = ?
```

- `SET` = tentukan kolom mana yang diubah
- `WHERE id_barang = ?` = **WAJIB ADA!** Tanpa WHERE, SEMUA baris akan diubah

> [!CAUTION]
> Jangan pernah menjalankan `UPDATE` atau `DELETE` tanpa `WHERE`! Ini bisa mengubah/menghapus SEMUA data sekaligus.

#### DELETE — Hapus Barang (`DELETE`)

```sql
DELETE FROM barang WHERE id_barang = ?
```

- Menghapus baris dari tabel berdasarkan `id_barang`
- Karena ada `ON DELETE CASCADE` di tabel transaksi, semua transaksi terkait juga ikut terhapus

---

## 11. Transaksi Masuk & Keluar ([transaksi/](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi))

### 11.1 Barang Masuk ([transaksi/masuk.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi/masuk.php))

Halaman ini memiliki 2 bagian:
1. **Form Input** — untuk mencatat barang masuk baru
2. **Tabel Riwayat** — menampilkan semua transaksi masuk sebelumnya

#### Query Riwayat (CONCAT + LPAD)

```sql
SELECT tm.*, b.nama_barang, b.kode_barang,
       CONCAT('TRX-M-', LPAD(tm.id_masuk, 5, '0')) AS kode_transaksi 
FROM transaksi_masuk tm
INNER JOIN barang b ON tm.id_barang = b.id_barang 
ORDER BY tm.tanggal DESC, tm.id_masuk DESC
```

| Fungsi | Penjelasan | Contoh |
|---|---|---|
| `CONCAT()` | Menggabungkan beberapa teks | `CONCAT('TRX-M-', '00001')` → `TRX-M-00001` |
| `LPAD(nilai, panjang, karakter)` | Menambahkan karakter di depan hingga panjang tertentu | `LPAD(1, 5, '0')` → `00001` |
| `ORDER BY ... DESC` | Urutkan dari yang terbaru | Tanggal terbaru di atas |

### 11.2 Barang Keluar ([transaksi/keluar.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi/keluar.php))

Mirip dengan barang masuk, tapi ada kolom tambahan: **tujuan** dan **penerima**.

Kode transaksi menggunakan prefix `TRX-K-` (K = Keluar) vs `TRX-M-` (M = Masuk).

### 11.3 Proses Transaksi ([transaksi/proses.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi/proses.php))

#### Proses Barang Masuk

Dua operasi dalam satu transaksi:
1. **INSERT** log ke `transaksi_masuk`
2. **UPDATE** stok barang (tambah)

```php
// Mulai transaction
mysqli_begin_transaction($conn);

try {
    // A. Simpan log transaksi
    $query_masuk = "INSERT INTO transaksi_masuk (id_barang, jumlah, tanggal, keterangan) VALUES (?, ?, ?, ?)";
    // ... execute ...

    // B. Tambah stok
    $query_update = "UPDATE barang SET stok_saat_ini = stok_saat_ini + ? WHERE id_barang = ?";
    //                                                ^^^^^^^^^^^^^^^^ ^ ← stok lama + jumlah baru
    // ... execute ...

    mysqli_commit($conn);     // ✅ Semua berhasil → simpan perubahan
} catch (Exception $e) {
    mysqli_rollback($conn);   // ❌ Ada error → batalkan SEMUA perubahan
}
```

#### Proses Barang Keluar (dengan Validasi Stok)

Ada langkah validasi tambahan: **cek apakah stok cukup** sebelum mengeluarkan barang.

```php
// Cek stok saat ini
$query_cek = "SELECT stok_saat_ini FROM barang WHERE id_barang = ?";
// ... execute ...

$stok_saat_ini = $row_cek['stok_saat_ini'];

// Validasi: stok harus cukup!
if ($stok_saat_ini < $jumlah) {
    header("Location: keluar.php?error=stok_kurang");
    exit;  // HENTIKAN! Jangan proses lebih lanjut
}

// Jika stok cukup, baru proses:
// A. INSERT log ke transaksi_keluar
// B. UPDATE stok: stok_saat_ini = stok_saat_ini - jumlah
```

---

## 12. Laporan & Analitik ([laporan/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php))

Halaman ini mendemonstrasikan berbagai jenis query SQL tingkat lanjut.

### Query 1: Agregasi Lengkap (INNER JOIN + GROUP BY + HAVING)

```sql
SELECT k.nama_kategori, 
       COUNT(b.id_barang) as jumlah_barang,    -- Hitung jumlah barang per kategori
       SUM(b.stok_saat_ini) as total_stok,     -- Jumlahkan semua stok
       AVG(b.stok_saat_ini) as rata_stok,      -- Rata-rata stok
       MAX(b.stok_saat_ini) as stok_terbanyak, -- Stok tertinggi
       MIN(b.stok_saat_ini) as stok_tersedikit -- Stok terendah
FROM barang b 
INNER JOIN kategori k ON b.id_kategori = k.id_kategori 
GROUP BY k.id_kategori
HAVING jumlah_barang > 0
ORDER BY total_stok DESC
```

| Klausa | Fungsi |
|---|---|
| `GROUP BY` | Kelompokkan per kategori, sehingga fungsi agregat bekerja per kelompok |
| `HAVING` | Filter SETELAH pengelompokan (seperti WHERE tapi untuk GROUP BY) |
| `ORDER BY ... DESC` | Urutkan dari total stok terbanyak |

### Query 2: Kategori Tanpa Barang (LEFT JOIN + IS NULL)

```sql
SELECT k.nama_kategori, k.created_at 
FROM kategori k 
LEFT JOIN barang b ON k.id_kategori = b.id_kategori 
WHERE b.id_barang IS NULL
ORDER BY k.nama_kategori ASC
```

**Trik cerdas:** Menggunakan `LEFT JOIN` + `IS NULL` untuk menemukan kategori yang **TIDAK PUNYA** barang sama sekali.

### Query 3: Semua Kategori & Barang (RIGHT JOIN)

```sql
SELECT k.nama_kategori, b.nama_barang, b.stok_saat_ini 
FROM barang b 
RIGHT JOIN kategori k ON b.id_kategori = k.id_kategori 
ORDER BY k.nama_kategori ASC
```

- `RIGHT JOIN` = tampilkan SEMUA data dari tabel kanan (kategori), meskipun tidak ada barang yang cocok

---

## 13. Konsep SQL yang Digunakan

### 13.1 Jenis-Jenis SQL

```mermaid
mindmap
  root((SQL))
    DDL
      CREATE TABLE
      ALTER TABLE
      DROP TABLE
    DML
      SELECT
      INSERT
      UPDATE
      DELETE
    Fungsi Agregat
      COUNT
      SUM
      AVG
      MAX
      MIN
    JOIN
      INNER JOIN
      LEFT JOIN
      RIGHT JOIN
    String
      CONCAT
      LPAD
      LOWER
    Klausa
      WHERE
      ORDER BY
      GROUP BY
      HAVING
      LIKE
```

### 13.2 DDL (Data Definition Language) — Mengatur Struktur

| Perintah | Fungsi | Contoh |
|---|---|---|
| `CREATE TABLE` | Membuat tabel baru | `CREATE TABLE barang (...)` |
| `ALTER TABLE` | Mengubah struktur tabel | `ALTER TABLE barang ADD COLUMN lokasi_rak VARCHAR(10)` |
| `DROP TABLE` | Menghapus tabel beserta isinya | `DROP TABLE barang` |

### 13.3 DML (Data Manipulation Language) — Mengolah Data

| Perintah | Fungsi | Contoh di Proyek |
|---|---|---|
| `SELECT` | Membaca/mengambil data | Login, menampilkan tabel, laporan |
| `INSERT` | Menambah data baru | Tambah barang, catat transaksi |
| `UPDATE` | Mengubah data yang ada | Edit barang, update stok |
| `DELETE` | Menghapus data | Hapus barang |

### 13.4 JOIN — Menggabungkan Tabel

```mermaid
flowchart LR
    subgraph "INNER JOIN"
        direction TB
        A1["Hanya data yang<br>COCOK di kedua tabel"]
    end
    
    subgraph "LEFT JOIN"
        direction TB
        B1["SEMUA data dari<br>tabel KIRI + yang<br>cocok dari kanan"]
    end
    
    subgraph "RIGHT JOIN"
        direction TB
        C1["SEMUA data dari<br>tabel KANAN + yang<br>cocok dari kiri"]
    end
```

#### Contoh Konkret

Misalkan:
- Tabel **kategori**: Elektronik, ATK, Printer, **Furniture** (tidak punya barang)
- Tabel **barang**: Mouse (Elektronik), Kertas (ATK), Tinta (Printer)

| Jenis JOIN | Hasil |
|---|---|
| `INNER JOIN` | Mouse-Elektronik, Kertas-ATK, Tinta-Printer (3 baris) |
| `LEFT JOIN` (dari kategori) | Mouse-Elektronik, Kertas-ATK, Tinta-Printer, **Furniture-NULL** (4 baris) |
| `RIGHT JOIN` (dari barang ke kategori) | Sama seperti LEFT JOIN jika arahnya dibalik |

### 13.5 Fungsi Agregat

| Fungsi | Kegunaan | Contoh |
|---|---|---|
| `COUNT()` | Menghitung jumlah baris | `COUNT(id_barang)` → 14 |
| `SUM()` | Menjumlahkan nilai | `SUM(stok_saat_ini)` → 956 |
| `AVG()` | Menghitung rata-rata | `AVG(stok_saat_ini)` → 68.29 |
| `MAX()` | Mencari nilai terbesar | `MAX(stok_saat_ini)` → 500 |
| `MIN()` | Mencari nilai terkecil | `MIN(stok_saat_ini)` → 1 |

### 13.6 Fungsi String SQL

| Fungsi | Kegunaan | Contoh |
|---|---|---|
| `CONCAT(a, b)` | Menggabungkan teks | `CONCAT('TRX-M-', '00001')` → `TRX-M-00001` |
| `LPAD(val, len, pad)` | Padding kiri | `LPAD(1, 5, '0')` → `00001` |
| `LOWER(text)` | Ubah ke huruf kecil | `LOWER('MOUSE')` → `mouse` |

---

## 14. Keamanan: Prepared Statement & Password Hashing

### 14.1 Prepared Statement (Mencegah SQL Injection)

#### Apa itu SQL Injection?

SQL Injection adalah serangan di mana hacker menyisipkan kode SQL berbahaya melalui input form.

**Contoh serangan pada query TIDAK AMAN:**

```php
// ❌ TIDAK AMAN — Langsung memasukkan input user ke query
$query = "SELECT * FROM user WHERE email = '$email'";

// Jika hacker memasukkan email: ' OR 1=1 --
// Query jadi: SELECT * FROM user WHERE email = '' OR 1=1 --'
// Ini akan mengembalikan SEMUA user! Hacker bisa login tanpa password!
```

**Solusi: Prepared Statement**

```php
// ✅ AMAN — Menggunakan placeholder (?)
$query = "SELECT * FROM user WHERE email = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
// Input user TIDAK PERNAH menjadi bagian dari query SQL
// PHP dan MySQL menangani pemisahan secara otomatis
```

### 14.2 Password Hashing

```php
// MENYIMPAN password (saat registrasi)
$hash = password_hash("admin123", PASSWORD_DEFAULT);
// Hasil: $2y$10$Ih5qWRbwAboDhfcTZImMgOZpu0HllCcVMMo1bIXq6lU5i3q7NXDDy
// Setiap kali di-hash, hasilnya BERBEDA (karena ada salt acak)

// MEMVERIFIKASI password (saat login)
$cocok = password_verify("admin123", $hash);
// Mengembalikan true jika password cocok dengan hash
```

> [!WARNING]
> Jangan pernah menyimpan password dalam bentuk teks biasa (`plain text`) di database! Selalu gunakan `password_hash()` untuk mengenkripsi dan `password_verify()` untuk mengecek.

---

## 15. Transaction (Integritas Data)

### Apa Itu Transaction?

Transaction memastikan **sekelompok operasi database** berhasil SEMUA atau gagal SEMUA. Tidak ada yang "setengah jadi".

**Analogi:** Transfer uang dari rekening A ke B:
1. Kurangi saldo rekening A
2. Tambah saldo rekening B

Jika langkah 2 gagal tapi langkah 1 sudah jalan, uang hilang! Transaction mencegah ini.

### Kode Transaction di Proyek

```php
mysqli_begin_transaction($conn);  // 🔒 Mulai transaction

try {
    // Operasi 1: INSERT log transaksi
    // Operasi 2: UPDATE stok barang
    
    mysqli_commit($conn);         // ✅ Semua sukses → SIMPAN semua perubahan
} catch (Exception $e) {
    mysqli_rollback($conn);       // ❌ Ada error → BATALKAN semua perubahan
}
```

```mermaid
flowchart TD
    A["BEGIN TRANSACTION"] --> B["INSERT ke<br>transaksi_masuk"]
    B --> C["UPDATE stok<br>di tabel barang"]
    C --> D{"Semua<br>berhasil?"}
    D -->|Ya| E["COMMIT<br>Simpan permanen"]
    D -->|Tidak| F["ROLLBACK<br>Batalkan semua"]
    
    style E fill:#198754,color:#fff
    style F fill:#dc3545,color:#fff
```

---

## 16. Diagram Alur Kerja Aplikasi

```mermaid
flowchart TD
    START["🌐 User buka website"] --> LOGIN["📝 Halaman Login<br>(index.php)"]
    LOGIN --> AUTH{"🔐 Email &<br>Password valid?"}
    AUTH -->|Tidak| LOGIN
    AUTH -->|Ya| DASH["📊 Dashboard<br>(dashboard.php)"]
    
    DASH --> MENU{"Pilih Menu"}
    
    MENU --> BARANG["📦 Data Barang<br>(barang/index.php)"]
    MENU --> MASUK["📥 Barang Masuk<br>(transaksi/masuk.php)"]
    MENU --> KELUAR["📤 Barang Keluar<br>(transaksi/keluar.php)"]
    MENU --> LAPORAN["📈 Laporan<br>(laporan/index.php)"]
    MENU --> LOGOUT["🚪 Logout<br>(logout.php)"]
    
    BARANG --> CRUD{"Aksi CRUD"}
    CRUD --> TAMBAH["➕ Tambah<br>(INSERT)"]
    CRUD --> EDIT["✏️ Edit<br>(UPDATE)"]
    CRUD --> HAPUS["🗑️ Hapus<br>(DELETE)"]
    CRUD --> CARI["🔍 Cari<br>(SELECT + LIKE)"]
    TAMBAH & EDIT & HAPUS --> PROSES_B["⚙️ barang/proses.php"]
    PROSES_B --> BARANG
    
    MASUK --> INPUT_M["📝 Isi Form<br>Barang Masuk"]
    INPUT_M --> PROSES_TM["⚙️ transaksi/proses.php<br>(INSERT + UPDATE stok +)"]
    PROSES_TM --> MASUK
    
    KELUAR --> INPUT_K["📝 Isi Form<br>Barang Keluar"]
    INPUT_K --> CEK{"Stok<br>cukup?"}
    CEK -->|Tidak| ERROR["❌ Error:<br>Stok kurang!"]
    CEK -->|Ya| PROSES_TK["⚙️ transaksi/proses.php<br>(INSERT + UPDATE stok -)"]
    PROSES_TK --> KELUAR
    ERROR --> KELUAR
    
    LOGOUT --> LOGIN
```

---

## 17. Diagram Relasi Tabel (ERD)

```mermaid
erDiagram
    kategori {
        INT id_kategori PK "AUTO_INCREMENT"
        VARCHAR nama_kategori "NOT NULL"
        TIMESTAMP created_at "DEFAULT NOW"
    }
    
    barang {
        INT id_barang PK "AUTO_INCREMENT"
        VARCHAR kode_barang "UNIQUE, NOT NULL"
        VARCHAR nama_barang "NOT NULL"
        INT stok_saat_ini "DEFAULT 0"
        INT stok_minimum "DEFAULT 5"
        VARCHAR lokasi_rak ""
        INT id_kategori FK ""
        TIMESTAMP created_at ""
        TIMESTAMP updated_at "ON UPDATE"
    }
    
    transaksi_masuk {
        INT id_masuk PK "AUTO_INCREMENT"
        INT id_barang FK "NOT NULL"
        INT jumlah "NOT NULL"
        DATE tanggal "NOT NULL"
        TEXT keterangan ""
        TIMESTAMP created_at ""
    }
    
    transaksi_keluar {
        INT id_keluar PK "AUTO_INCREMENT"
        INT id_barang FK "NOT NULL"
        INT jumlah "NOT NULL"
        DATE tanggal "NOT NULL"
        VARCHAR tujuan ""
        VARCHAR penerima ""
        TIMESTAMP created_at ""
    }
    
    user {
        INT id_user PK "AUTO_INCREMENT"
        VARCHAR username "UNIQUE, NOT NULL"
        VARCHAR email "UNIQUE, NOT NULL"
        VARCHAR password "HASHED, NOT NULL"
        ENUM role "admin atau staff"
        TIMESTAMP created_at ""
    }
    
    kategori ||--o{ barang : "1 kategori memiliki banyak barang"
    barang ||--o{ transaksi_masuk : "1 barang bisa punya banyak transaksi masuk"
    barang ||--o{ transaksi_keluar : "1 barang bisa punya banyak transaksi keluar"
```

**Cara membaca diagram:**
- `||--o{` artinya hubungan **one-to-many** (satu ke banyak)
- 1 kategori → bisa punya banyak barang
- 1 barang → bisa punya banyak transaksi masuk
- 1 barang → bisa punya banyak transaksi keluar
- Tabel `user` berdiri sendiri (tidak terhubung ke tabel lain)

---

## 18. Glosarium Istilah

| Istilah | Penjelasan |
|---|---|
| **PHP** | Bahasa pemrograman server-side untuk membuat web dinamis |
| **MySQL** | Sistem manajemen database relasional (RDBMS) |
| **MySQLi** | Extension PHP untuk berkomunikasi dengan MySQL (i = improved) |
| **Query** | Perintah/instruksi yang dikirim ke database |
| **Session** | Mekanisme PHP untuk menyimpan data sementara per user di server |
| **Prepared Statement** | Teknik query yang memisahkan perintah SQL dari data, mencegah SQL Injection |
| **SQL Injection** | Serangan keamanan dengan menyisipkan kode SQL lewat input user |
| **Password Hashing** | Mengubah password menjadi kode terenkripsi yang tidak bisa di-balik |
| **Transaction** | Kelompok operasi database yang harus berhasil semua atau gagal semua |
| **COMMIT** | Menyimpan perubahan dari transaction secara permanen |
| **ROLLBACK** | Membatalkan semua perubahan dalam transaction |
| **CRUD** | Create, Read, Update, Delete — 4 operasi dasar pada data |
| **DDL** | Data Definition Language — perintah untuk mengatur struktur (CREATE, ALTER, DROP) |
| **DML** | Data Manipulation Language — perintah untuk mengolah data (SELECT, INSERT, UPDATE, DELETE) |
| **PRIMARY KEY** | Kolom unik yang menjadi identitas setiap baris |
| **FOREIGN KEY** | Kolom yang menghubungkan ke PRIMARY KEY di tabel lain |
| **AUTO_INCREMENT** | Nilai otomatis bertambah untuk setiap baris baru |
| **JOIN** | Menggabungkan data dari 2 atau lebih tabel |
| **INNER JOIN** | Hanya tampilkan data yang cocok di kedua tabel |
| **LEFT JOIN** | Tampilkan semua dari tabel kiri + yang cocok dari kanan |
| **RIGHT JOIN** | Tampilkan semua dari tabel kanan + yang cocok dari kiri |
| **GROUP BY** | Mengelompokkan baris yang memiliki nilai sama |
| **HAVING** | Filter setelah pengelompokan (WHERE untuk GROUP BY) |
| **ORDER BY** | Mengurutkan hasil query (ASC = naik, DESC = turun) |
| **Aggregate Functions** | Fungsi yang menghitung dari sekumpulan data (COUNT, SUM, AVG, MAX, MIN) |
| **CONCAT** | Fungsi SQL untuk menggabungkan string |
| **LPAD** | Fungsi SQL untuk menambahkan karakter di depan string |
| **LOWER** | Fungsi SQL untuk mengubah teks menjadi huruf kecil |
| **LIKE** | Operator SQL untuk pencarian pola teks (% = wildcard) |
| **COALESCE** | Fungsi SQL yang mengembalikan nilai pertama yang bukan NULL |
| **Bootstrap** | Framework CSS untuk tampilan responsif dan modern |
| **`$_POST`** | Variabel PHP yang berisi data dari form (method POST) |
| **`$_GET`** | Variabel PHP yang berisi data dari URL (method GET) |
| **`$_SESSION`** | Variabel PHP untuk menyimpan data session |
| **`header("Location: ...")`** | Perintah PHP untuk redirect/pindah halaman |
| **`htmlspecialchars()`** | Fungsi PHP untuk mencegah serangan XSS |
| **`mysqli_query()`** | Menjalankan query SQL biasa |
| **`mysqli_prepare()`** | Menyiapkan prepared statement |
| **`mysqli_fetch_assoc()`** | Mengambil 1 baris hasil query sebagai array asosiatif |
| **`mysqli_num_rows()`** | Menghitung jumlah baris hasil query |
| **Redirect** | Memindahkan user ke halaman lain secara otomatis |
| **Seeding** | Memasukkan data awal/dummy ke database untuk testing |

---

> [!TIP]
> **Tips Belajar:** Coba buka phpMyAdmin di `http://localhost/phpmyadmin`, lalu jalankan query-query di atas satu per satu untuk melihat hasilnya secara langsung. Ini akan sangat membantu memahami cara kerja SQL!
