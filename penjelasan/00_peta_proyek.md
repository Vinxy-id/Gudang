# 🗺️ Peta Proyek — Sistem Informasi Gudang

Dokumen ini adalah **daftar isi** dari seluruh file penjelasan syntax per baris.

---

## 📂 Struktur Folder Proyek

```
Gudang/
├── index.php              ← Halaman Login
├── dashboard.php          ← Dashboard utama (statistik)
├── logout.php             ← Proses logout
├── schema.sql             ← Struktur database + data dummy
│
├── config/
│   └── database.php       ← Koneksi ke MySQL
│
├── barang/
│   ├── index.php          ← CRUD Manajemen Barang
│   └── proses.php         ← Proses Tambah/Edit/Hapus Barang
│
├── transaksi/
│   ├── masuk.php          ← Form & riwayat barang masuk
│   ├── keluar.php         ← Form & riwayat barang keluar
│   └── proses.php         ← Proses transaksi masuk/keluar
│
├── laporan/
│   └── index.php          ← Laporan agregasi & JOIN
│
└── penjelasan/            ← 📖 ANDA DI SINI
    ├── 00_peta_proyek.md           ← File ini
    ├── 01_schema_sql.md            ← Penjelasan schema.sql
    ├── 02_config_database.md       ← Penjelasan config/database.php
    ├── 03_index_login.md           ← Penjelasan index.php (login)
    ├── 04_logout.md                ← Penjelasan logout.php
    ├── 05_dashboard.md             ← Penjelasan dashboard.php
    ├── 06_barang_index.md          ← Penjelasan barang/index.php
    ├── 07_barang_proses.md         ← Penjelasan barang/proses.php
    ├── 08_transaksi_masuk.md       ← Penjelasan transaksi/masuk.php
    ├── 09_transaksi_keluar.md      ← Penjelasan transaksi/keluar.php
    ├── 10_transaksi_proses.md      ← Penjelasan transaksi/proses.php
    └── 11_laporan.md               ← Penjelasan laporan/index.php
```

---

## 🔄 Alur Navigasi Aplikasi

```
[User buka browser]
       ↓
   index.php (Login)
       ↓ (berhasil login)
   dashboard.php (Beranda)
       ↓
  ┌────┼────────────┬───────────────┐
  ↓    ↓            ↓               ↓
barang/ transaksi/  transaksi/    laporan/
index   masuk       keluar        index
  ↓       ↓           ↓
proses  proses       proses
(CRUD)  (INSERT+     (INSERT+
        UPDATE stok)  UPDATE stok)
```

---

## 📖 Urutan Baca yang Disarankan

| No | File | Mengapa Baca Ini Dulu? |
|----|------|------------------------|
| 1  | `schema.sql` | Memahami struktur tabel database yang jadi fondasi |
| 2  | `config/database.php` | Cara PHP terhubung ke database |
| 3  | `index.php` (login) | Pintu masuk aplikasi, session, prepared statement |
| 4  | `logout.php` | File paling simpel, cocok untuk pemanasan |
| 5  | `dashboard.php` | Belajar query agregasi (COUNT, SUM) + JOIN |
| 6  | `barang/index.php` | CRUD lengkap, modal, search, ternary operator |
| 7  | `barang/proses.php` | Proses INSERT, UPDATE, DELETE dengan prepared statement |
| 8  | `transaksi/masuk.php` | Form + riwayat, CONCAT, LPAD |
| 9  | `transaksi/keluar.php` | Mirip masuk tapi ada validasi stok |
| 10 | `transaksi/proses.php` | Transaction (BEGIN, COMMIT, ROLLBACK) |
| 11 | `laporan/index.php` | INNER JOIN, LEFT JOIN, RIGHT JOIN, GROUP BY, HAVING |

---

## 🎯 Metode Baca yang Digunakan

Setiap file menggunakan **Metode 3 Lapisan**:

```
Lapisan 1: PHP Logic (bagian atas, sebelum HTML)
    ↓       → Otak halaman, dijalankan server DULU
Lapisan 2: HTML + PHP Campuran (di dalam body)
    ↓       → Tampilan yang dikirim ke browser
Lapisan 3: JavaScript (bagian bawah)
            → Interaksi di sisi browser
```

---

> **Tip:** Buka file penjelasan bersamaan dengan file PHP aslinya agar bisa langsung mencocokkan baris yang dijelaskan!
