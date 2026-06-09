# 📖 Penjelasan Baris Per Baris: `schema.sql`

> **File:** `schema.sql` (root folder)  
> **Fungsi:** Membuat seluruh struktur database (tabel, relasi, data dummy)  
> **Total Baris:** 131

---

## 🎯 Apa Itu File SQL?

File `.sql` berisi **perintah-perintah** yang dijalankan langsung di MySQL/phpMyAdmin untuk:
1. Membuat database
2. Membuat tabel-tabel
3. Mengisi data awal (dummy/seeding)

---

## 📖 BAGIAN 1: Membuat Database (Baris 1-8)

```sql
CREATE DATABASE IF NOT EXISTS db_gudang;
USE db_gudang;
```

| Perintah | Baca | Penjelasan |
|----------|------|------------|
| `CREATE DATABASE` | "BUAT database baru" | Membuat database |
| `IF NOT EXISTS` | "JIKA belum ada" | Mencegah error kalau sudah ada |
| `db_gudang` | Nama database | Database kita namanya `db_gudang` |
| `USE db_gudang` | "GUNAKAN database ini" | Semua perintah setelah ini masuk ke `db_gudang` |

---

## 📖 BAGIAN 2: Tabel `kategori` (Baris 11-17)

```sql
CREATE TABLE kategori (
    id_kategori INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama_kategori VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Baca per kolom:**

| Kolom | Tipe Data | Constraint | Arti |
|-------|-----------|------------|------|
| `id_kategori` | `INT(11)` | `PRIMARY KEY AUTO_INCREMENT` | Nomor unik otomatis naik (1, 2, 3...) |
| `nama_kategori` | `VARCHAR(50)` | `NOT NULL` | Teks maks 50 karakter, WAJIB diisi |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | Otomatis diisi waktu saat data dibuat |

**Penjelasan constraint:**
- `PRIMARY KEY` → Kolom ini jadi **identitas unik** setiap baris, tidak boleh duplikat
- `AUTO_INCREMENT` → MySQL otomatis menambah angka (1, 2, 3...) tiap INSERT
- `NOT NULL` → Kolom ini **wajib diisi**, tidak boleh kosong
- `DEFAULT` → Jika tidak diisi saat INSERT, pakai nilai default

---

## 📖 BAGIAN 3: Tabel `barang` (Baris 20-33)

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

**Baca per kolom:**

| Kolom | Tipe | Constraint | Arti |
|-------|------|------------|------|
| `id_barang` | `INT(11)` | `PK, AI` | ID unik otomatis |
| `kode_barang` | `VARCHAR(20)` | `UNIQUE NOT NULL` | Kode harus unik & wajib diisi |
| `nama_barang` | `VARCHAR(100)` | `NOT NULL` | Nama barang wajib diisi |
| `stok_saat_ini` | `INT(11)` | `DEFAULT 0` | Stok awal = 0 jika tidak diisi |
| `stok_minimum` | `INT(11)` | `DEFAULT 5` | Batas minimum stok |
| `lokasi_rak` | `VARCHAR(10)` | _(tidak ada)_ | Opsional, boleh kosong |
| `id_kategori` | `INT(11)` | _(FK)_ | ID kategori dari tabel `kategori` |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | Waktu data dibuat |
| `updated_at` | `TIMESTAMP` | `ON UPDATE CURRENT_TIMESTAMP` | Otomatis update saat data diedit |

**Penjelasan khusus:**

```sql
UNIQUE
```
> "Nilai kolom ini TIDAK BOLEH sama dengan baris lain"  
> Contoh: Jika ada `BRG-001`, maka tidak bisa INSERT `BRG-001` lagi

```sql
ON UPDATE CURRENT_TIMESTAMP
```
> "Setiap kali baris ini di-UPDATE, kolom `updated_at` otomatis diisi waktu sekarang"

```sql
FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON DELETE SET NULL
```
> **Baca:** "Kolom `id_kategori` di tabel ini MENGACU ke kolom `id_kategori` di tabel `kategori`"  
> **ON DELETE SET NULL:** "Jika kategori dihapus, kolom `id_kategori` di barang menjadi NULL (bukan ikut terhapus)"

**Visualisasi Relasi:**
```
tabel kategori                tabel barang
+----------------+           +-------------------+
| id_kategori PK | ←─────── | id_kategori FK    |
| nama_kategori  |           | kode_barang       |
+----------------+           | nama_barang       |
                              | stok_saat_ini     |
                              +-------------------+
```

---

## 📖 BAGIAN 4: Contoh ALTER (Baris 36-40)

```sql
-- ALTER TABLE barang ADD COLUMN lokasi_rak VARCHAR(10) AFTER stok_minimum;
-- ALTER TABLE barang ADD COLUMN stok_minimum INT DEFAULT 5 AFTER stok_saat_ini;
```

**Baca:** "Ini adalah contoh ALTER yang sudah di-comment (tanda `--`), hanya sebagai **bukti materi DDL ALTER** untuk presentasi"

| Perintah | Arti |
|----------|------|
| `ALTER TABLE barang` | "UBAH struktur tabel barang" |
| `ADD COLUMN lokasi_rak` | "TAMBAHKAN kolom baru bernama lokasi_rak" |
| `AFTER stok_minimum` | "Letakkan setelah kolom stok_minimum" |

> **Catatan:** Kode ini tidak dijalankan karena kolom sudah dibuat di CREATE TABLE di atas.

---

## 📖 BAGIAN 5: Tabel `transaksi_masuk` (Baris 43-53)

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

**Baca khusus:**

```sql
ON DELETE CASCADE
```
> "JIKA barang dihapus dari tabel `barang`, MAKA semua transaksi masuk barang itu JUGA ikut terhapus otomatis"

**Perbedaan ON DELETE:**

| Opsi | Arti |
|------|------|
| `ON DELETE CASCADE` | Hapus parent → hapus child juga |
| `ON DELETE SET NULL` | Hapus parent → child jadi NULL |
| `ON DELETE RESTRICT` | Hapus parent DITOLAK jika masih ada child |

---

## 📖 BAGIAN 6: Tabel `transaksi_keluar` (Baris 56-67)

```sql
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
```

**Perbedaan dengan `transaksi_masuk`:**
- Ada kolom `tujuan` (contoh: "Lab Komputer A") → menggantikan `keterangan`
- Ada kolom `penerima` (contoh: "Dr. Budi Santoso")

---

## 📖 BAGIAN 7: Tabel `user` (Baris 70-79)

```sql
CREATE TABLE user (
    id_user INT(11) PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

**Baca khusus:**

```sql
ENUM('admin', 'staff')
```
> "Kolom `role` HANYA boleh diisi salah satu dari 2 pilihan: `'admin'` atau `'staff'`"

```sql
password VARCHAR(255)
```
> "255 karakter karena password disimpan dalam bentuk **hash** (terenkripsi), bukan teks asli"

---

## 📖 BAGIAN 8: Data Dummy / Seeding (Baris 82-131)

### Insert Kategori

```sql
INSERT INTO kategori (nama_kategori) VALUES
('Elektronik'),
('ATK'),
('Printer'),
('Jaringan'),
('Aksesoris'),
('Furniture'),
('Alat Kebersihan');
```

**Baca:** "MASUKKAN 7 kategori sekaligus ke tabel kategori"

> **Catatan:** `id_kategori` dan `created_at` tidak perlu ditulis karena sudah AUTO_INCREMENT dan DEFAULT.

### Insert User

```sql
INSERT INTO user (username, email, password, role) VALUES
('admin', 'admin@gudang.com', '$2y$10$Ih5qW...', 'admin'),
('staff_gudang', 'staff@gudang.com', '$2y$10$iNA0x...', 'staff');
```

**Baca password hash:**
- `$2y$10$` → Format hash bcrypt
- Teks panjang setelahnya → hasil enkripsi dari password asli
- `admin123` → di-hash menjadi `$2y$10$Ih5qW...`
- `staff123` → di-hash menjadi `$2y$10$iNA0x...`

> **Penting:** Password **TIDAK** disimpan sebagai teks biasa! Ini adalah praktik keamanan standar.

### Insert Barang

```sql
INSERT INTO barang (kode_barang, nama_barang, stok_saat_ini, stok_minimum, lokasi_rak, id_kategori) VALUES
('BRG-001', 'Mouse Wireless', 2, 5, 'A-12', 1),
...
```

**Contoh baca 1 baris:**
> "MASUKKAN barang dengan kode `BRG-001`, nama `Mouse Wireless`, stok awal `2`, minimum `5`, di rak `A-12`, kategori ID `1` (Elektronik)"

> **Perhatikan:** Stok 2 < Minimum 5 → barang ini akan muncul di daftar **stok menipis** di dashboard!

### Insert Transaksi

```sql
INSERT INTO transaksi_masuk (id_barang, jumlah, tanggal, keterangan) VALUES
(3, 5, '2026-01-15', 'PO #INV-001 dari PT Maju Jaya'),
...
```

> "MASUKKAN transaksi: barang ID 3 (Monitor) masuk 5 unit pada tanggal 15 Jan 2026"

---

## 📊 Diagram Relasi Antar Tabel (ERD)

```
                         ┌──────────────────────┐
                         │       user            │
                         │──────────────────────│
                         │ id_user (PK)          │
                         │ username (UNIQUE)      │
                         │ email (UNIQUE)         │
                         │ password (hash)        │
                         │ role (ENUM)            │
                         └──────────────────────┘

┌──────────────────┐         ┌──────────────────────┐
│    kategori       │         │       barang          │
│──────────────────│ 1    N  │──────────────────────│
│ id_kategori (PK) │────────→│ id_kategori (FK)      │
│ nama_kategori     │         │ id_barang (PK)        │
│ created_at        │         │ kode_barang (UNIQUE)   │
└──────────────────┘         │ nama_barang            │
                              │ stok_saat_ini          │
                              │ stok_minimum           │
                              │ lokasi_rak             │
                              └────────┬──────────────┘
                                       │ 1
                              ┌────────┴────────┐
                              │                  │
                         N    ↓             N    ↓
               ┌──────────────────┐  ┌───────────────────┐
               │ transaksi_masuk  │  │ transaksi_keluar   │
               │──────────────────│  │───────────────────│
               │ id_masuk (PK)    │  │ id_keluar (PK)     │
               │ id_barang (FK)   │  │ id_barang (FK)     │
               │ jumlah           │  │ jumlah             │
               │ tanggal          │  │ tanggal            │
               │ keterangan       │  │ tujuan             │
               └──────────────────┘  │ penerima           │
                                      └───────────────────┘
```

**Baca relasi:**
- 1 kategori → bisa punya N (banyak) barang
- 1 barang → bisa punya N transaksi masuk
- 1 barang → bisa punya N transaksi keluar

---

## ❓ Pertanyaan Pemahaman

1. **Apa beda `PRIMARY KEY` dan `UNIQUE`?**  
   → PK hanya boleh 1 per tabel dan tidak boleh NULL. UNIQUE boleh banyak dan boleh NULL.

2. **Kenapa password disimpan sebagai hash, bukan teks biasa?**  
   → Kalau database diretas, hacker tidak bisa langsung tahu password asli.

3. **Apa beda `ON DELETE CASCADE` dan `ON DELETE SET NULL`?**  
   → CASCADE: anak ikut terhapus. SET NULL: anak tetap ada tapi FK-nya jadi NULL.
