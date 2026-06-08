# Sistem Informasi Pengelolaan Gudang (Inventory Warehouse Management System)

Proyek ini adalah Aplikasi Web Pengelolaan Gudang untuk memenuhi tugas UAS mata kuliah Basis Data / Pemrograman Web. Aplikasi ini dibuat menggunakan PHP Native (tanpa framework), MySQL/MariaDB dengan ekstensi MySQLi, dan styling menggunakan Bootstrap 5.

## 📋 Fitur Utama
1. **Login/Logout Session**: Autentikasi user (Admin/Staff) untuk menjaga state keamanan halaman.
2. **Dashboard**: Menampilkan metrik utama (Total Barang, Total Stok, Stok Menipis) beserta daftar barang yang kritis (< stok minimum) dan visualisasi progress bar stok per kategori.
3. **CRUD Barang**: Manajemen data barang (nama, kode, stok awal, stok minimum, kategori, rak) dengan validasi kode unik dan pencarian case-insensitive.
4. **Transaksi Barang Masuk**: Pencatatan barang masuk yang secara otomatis menambahkan stok barang terkait.
5. **Transaksi Barang Keluar**: Pencatatan barang keluar dengan pengecekan ketersediaan stok terlebih dahulu untuk mencegah stok minus.
6. **Laporan & Join**: Halaman laporan agregasi stok per kategori dan kategori kosong (tanpa barang) lengkap dengan penampilan query SQL-nya.

---

## 📁 Struktur Folder Proyek
```
gudang/
├── index.php              # Halaman login
├── dashboard.php          # Dashboard utama
├── logout.php             # Logout session
├── config/
│   └── database.php       # Koneksi MySQL
├── barang/
│   ├── index.php          # CRUD barang
│   └── proses.php         # Proses tambah/edit/hapus barang
├── transaksi/
│   ├── masuk.php          # Form & history barang masuk
│   ├── keluar.php         # Form & history barang keluar
│   └── proses.php         # Proses update stok
├── laporan/
│   └── index.php          # Laporan dengan JOIN & aggregate
└── schema.sql             # SQL Schema & Seeders
```

---

## 🗄️ Database Schema (`db_gudang`)
Gunakan query di bawah ini untuk membuat database dan mengimpor data pengujian ke MySQL/phpMyAdmin:

```sql
-- 1. Membuat database
CREATE DATABASE IF NOT EXISTS db_gudang;
USE db_gudang;

-- 2. Membuat tabel kategori (Modul 2: DDL - CREATE)
CREATE TABLE kategori (
    id_kategori INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Membuat tabel barang (Modul 2: DDL - CREATE)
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

-- 4. Tabel transaksi barang masuk
CREATE TABLE transaksi_masuk (
    id_masuk INT(11) PRIMARY KEY AUTO_INCREMENT,
    id_barang INT(11) NOT NULL,
    jumlah INT(11) NOT NULL,
    tanggal DATE NOT NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE
);

-- 5. Tabel transaksi barang keluar
CREATE TABLE transaksi_keluar (
    id_keluar INT(11) PRIMARY KEY AUTO_INCREMENT,
    id_barang INT(11) NOT NULL,
    jumlah INT(11) NOT NULL,
    tanggal DATE NOT NULL,
    tujuan VARCHAR(100),
    penerima VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE
);

-- 6. Tabel user (untuk login sederhana)
CREATE TABLE user (
    id_user INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. Data Dummy (seeding) untuk testing
-- Insert kategori
INSERT INTO kategori (nama_kategori) VALUES
('Elektronik'),
('ATK'),
('Printer'),
('Jaringan'),
('Aksesoris'),
('Furniture'),
('Alat Kebersihan');

-- Insert user (password: admin123 / staff123 - di-hash dengan password_hash)
INSERT INTO user (username, email, password, role) VALUES
('admin', 'admin@gudang.com', '$2y$10$Ih5qWRbwAboDhfcTZImMgOZpu0HllCcVMMo1bIXq6lU5i3q7NXDDy', 'admin'),
('staff_gudang', 'staff@gudang.com', '$2y$10$iNA0xWIYEzX46ISD6IC/HOdChHcah47p1BdGYUeCvhkPFuJYnIKyG', 'staff');

-- Insert barang
INSERT INTO barang (kode_barang, nama_barang, stok_saat_ini, stok_minimum, lokasi_rak, id_kategori) VALUES
('BRG-001', 'Mouse Wireless', 2, 5, 'A-12', 1),
('BRG-002', 'Keyboard USB', 1, 5, 'A-13', 1),
('BRG-003', 'Monitor 24"', 8, 3, 'A-14', 1),
('BRG-004', 'Kertas A4 70gr', 150, 10, 'B-01', 2),
('BRG-005', 'Kertas A3 80gr', 500, 20, 'B-02', 2),
('BRG-006', 'Spidol Whiteboard', 12, 5, 'B-03', 2),
('BRG-007', 'Tinta Epson 003', 25, 3, 'C-01', 3),
('BRG-008', 'Kabel LAN 3m', 7, 5, 'D-01', 4),
('BRG-009', 'Flashdisk 32GB', 3, 5, 'A-15', 1),
('BRG-010', 'Mouse Pad', 20, 5, 'E-01', 5),
('BRG-011', 'SSD NVMe 1TB', 15, 3, 'A-16', 1),
('BRG-012', 'Kabel HDMI 2m', 3, 5, 'D-02', 4),
('BRG-013', 'Stapler', 10, 5, 'B-04', 2),
('BRG-014', 'Amplop Coklat', 200, 20, 'B-05', 2);

-- Insert transaksi barang masuk
INSERT INTO transaksi_masuk (id_barang, jumlah, tanggal, keterangan) VALUES
(3, 5, '2026-01-15', 'PO #INV-001 dari PT Maju Jaya'),
(4, 100, '2026-01-13', 'Restok bulanan dari supplier ATK'),
(1, 20, '2026-01-10', 'Pembelian awal'),
(7, 10, '2026-01-08', 'Order dari Epson Indonesia'),
(2, 15, '2026-01-05', 'Restok keyboard');

-- Insert transaksi barang keluar
INSERT INTO transaksi_keluar (id_barang, jumlah, tanggal, tujuan, penerima) VALUES
(2, 5, '2026-01-14', 'Lab Komputer A', 'Dr. Budi Santoso'),
(8, 2, '2026-01-12', 'Ruang Dosen', 'Prof. Siti Aminah'),
(1, 3, '2026-01-11', 'Kantor TU', 'Ibu Ratna'),
(6, 2, '2026-01-09', 'Ruang Rapat', 'Bapak Hendra');
```

---

## 🔑 Kredensial Login Testing

| Role | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@gudang.com` | `admin123` |
| **Staff** | `staff@gudang.com` | `staff123` |

---

## ✅ Checklist Implementasi Materi Basis Data & Web

| Modul | Materi | Lokasi Implementasi | Status |
| :--- | :--- | :--- | :--- |
| **Modul 2** | CREATE | Tabel `kategori`, `barang`, `transaksi_masuk`, `transaksi_keluar`, `user` di `schema.sql` | [x] |
| **Modul 2** | ALTER | Komentar/Instruksi ALTER lokasi_rak dan stok_minimum | [x] |
| **Modul 3** | INSERT | Form Tambah Barang, Form Barang Masuk, Form Barang Keluar | [ ] |
| **Modul 3** | SELECT | Halaman Dashboard, CRUD Barang, Riwayat Transaksi, Laporan | [ ] |
| **Modul 3** | UPDATE | Form Edit Barang, Update stok otomatis saat transaksi masuk/keluar | [ ] |
| **Modul 3** | DELETE | Hapus Barang dengan konfirmasi | [ ] |
| **Modul 4** | LOWER() | Fitur pencarian barang case-insensitive | [ ] |
| **Modul 4** | CONCAT() | Generate kode transaksi atau detail transaksi | [ ] |
| **Modul 5** | COUNT() | Statistik Total Jenis Barang, Jumlah Kategori Tanpa Barang | [ ] |
| **Modul 5** | SUM() | Statistik Total Stok di Dashboard & Laporan Stok Kategori | [ ] |
| **Modul 5** | AVG() | Rata-rata stok per kategori di Laporan | [ ] |
| **Modul 5** | MAX() / MIN() | Penentuan stok minimum & pencarian stok ekstrim jika dibutuhkan | [ ] |
| **Modul 5** | GROUP BY | Agregasi data barang per kategori di Laporan | [ ] |
| **Modul 6** | INNER JOIN | Relasi barang dengan kategori di data barang & laporan | [ ] |
| **Modul 6** | LEFT JOIN | Menampilkan kategori yang belum memiliki barang sama sekali | [ ] |
