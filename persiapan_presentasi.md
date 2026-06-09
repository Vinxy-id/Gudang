# 📊 Panduan Persiapan Presentasi UAS: Sistem Informasi Pengelolaan Gudang

Dokumen ini disusun untuk membantu **Alvin** mempersiapkan presentasi Ujian Akhir Semester (UAS) mata kuliah **Basis Data / Pemrograman Web**. Panduan ini berisi alur presentasi, pemetaan materi kuliah ke dalam fitur aplikasi, serta bocoran pertanyaan dosen beserta cara menjawabnya.

---

## 1. Alur Agenda Presentasi (Estimasi 10 Menit)

Untuk memberikan impresi profesional, gunakan pembagian waktu berikut saat presentasi di depan dosen:

```mermaid
gantt
    title Alur Presentasi UAS (10 Menit)
    dateFormat  m
    axisFormat %M
    Pembukaan & Latar Belakang   :a1, 0, 1m
    Demo Fitur Aplikasi (Live)   :a2, after a1, 4m
    Bedah Query & Kode Sumber    :a3, after a2, 3m
    Tanya Jawab (Q&A) & Penutup  :a4, after a3, 2m
```

1. **Pembukaan & Latar Belakang (1 Menit)**
   * Salam pembuka, perkenalkan diri (Nama & NIM).
   * Jelaskan bahwa proyek ini adalah **Sistem Informasi Pengelolaan Gudang** berbasis **PHP Native** dan **MySQL/MariaDB**, dengan styling modern menggunakan **Bootstrap 5**.
2. **Demo Fitur Aplikasi secara Live (4 Menit)**
   * **Login**: Masuk menggunakan akun admin (`admin@gudang.com` / `admin123`).
   * **Dashboard**: Tunjukkan metrik stok, daftar barang kritis (< stok minimum), dan *progress bar* distribusi kategori.
   * **CRUD Barang**: Lakukan penambahan barang baru, edit rak/stok minimum, cari barang, lalu tunjukkan tombol hapus.
   * **Transaksi**: Input barang masuk (stok bertambah) dan barang keluar (stok berkurang). Tunjukkan validasi bahwa stok tidak bisa minus jika barang keluar melebihi stok saat ini.
   * **Laporan**: Tunjukkan halaman laporan agregat yang menampilkan query SQL mentah di bawah tabel.
3. **Bedah Kode Sumber & Query SQL (3 Menit)**
   * Tunjukkan bahwa aplikasi menggunakan **Prepared Statement** untuk keamanan dan **Database Transaction** untuk integritas stok.
4. **Tanya Jawab (Q&A) (2 Menit)**
   * Jawab pertanyaan dosen dengan percaya diri menggunakan panduan di bagian 3 dokumen ini.

---

## 2. Pemetaan Materi Kuliah ke Fitur Proyek

Berikut adalah bukti konkret implementasi materi yang telah diajarkan dosen ke dalam kode dan fitur aplikasi:

### 📑 Ringkasan Pemetaan

| Modul / Materi | Fitur di Aplikasi | File Implementasi |
| :--- | :--- | :--- |
| **Modul 2: DDL (Data Definition Language)** | Pembuatan skema DB & tabel | [schema.sql](file:///d:/A.UBHI/Semester%202/UAS/Gudang/schema.sql) |
| **Modul 2: ALTER TABLE** | Penambahan kolom rak & stok minimum | [schema.sql](file:///d:/A.UBHI/Semester%202/UAS/Gudang/schema.sql#L36-L40) |
| **Modul 3: DML (INSERT)** | Form tambah barang, transaksi masuk & keluar | [barang/proses.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/proses.php#L726-L737) & [transaksi/proses.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi/proses.php#L35-L40) |
| **Modul 3: DML (SELECT)** | Menampilkan data di dashboard, tabel barang, & laporan | [dashboard.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/dashboard.php), [barang/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/index.php), [laporan/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php) |
| **Modul 3: DML (UPDATE)** | Edit barang, penambahan & pengurangan stok otomatis | [barang/proses.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/proses.php#L741-L745) & [transaksi/proses.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi/proses.php#L43-L47) |
| **Modul 3: DML (DELETE)** | Hapus barang | [barang/proses.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/proses.php#L753-L757) |
| **Modul 4: LOWER()** | Fitur pencarian barang (*case-insensitive*) | [barang/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/index.php#L29-L33) |
| **Modul 4: CONCAT() & LPAD()** | Pembuatan kode transaksi dinamis (`TRX-M-00001`) | [transaksi/masuk.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi/masuk.php) & [transaksi/keluar.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi/keluar.php) |
| **Modul 5: Agregasi (COUNT)** | Jumlah jenis barang & kategori kosong | [dashboard.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/dashboard.php#L14) & [laporan/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L16) |
| **Modul 5: Agregasi (SUM)** | Total stok saat ini & per kategori | [dashboard.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/dashboard.php#L20) & [laporan/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L17) |
| **Modul 5: Agregasi (AVG, MAX, MIN)**| Rata-rata stok, stok terbanyak, & stok tersedikit | [laporan/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L18-L20) |
| **Modul 5: GROUP BY & HAVING** | Mengelompokkan & menyaring stok per kategori | [laporan/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L23-L24) |
| **Modul 6: INNER JOIN** | Menampilkan nama kategori pada daftar barang | [barang/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/index.php#L37-L40) & [laporan/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L21-L22) |
| **Modul 6: LEFT JOIN** | Menemukan kategori yang belum memiliki barang | [laporan/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L29-L33) |
| **Modul 6: RIGHT JOIN** | Menampilkan semua kategori dan relasi barang | [laporan/index.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L37-L40) |

---

### 🔍 Pembahasan Detil Implementasi Kode

#### A. DDL & Struktur Database (Modul 2)
Skema database didesain dengan relasi tabel yang kuat menggunakan *Foreign Key*.
*   **CREATE TABLE**: Diimplementasikan pada file [schema.sql](file:///d:/A.UBHI/Semester%202/UAS/Gudang/schema.sql) untuk membangun tabel `kategori`, `barang`, `transaksi_masuk`, `transaksi_keluar`, dan `user`.
*   **ALTER TABLE**: Digunakan untuk memodifikasi struktur tabel tanpa menghapus data. Contoh instruksi di [schema.sql:L39-40](file:///d:/A.UBHI/Semester%202/UAS/Gudang/schema.sql#L39-L40):
    ```sql
    ALTER TABLE barang ADD COLUMN lokasi_rak VARCHAR(10) AFTER stok_minimum;
    ALTER TABLE barang ADD COLUMN stok_minimum INT DEFAULT 5 AFTER stok_saat_ini;
    ```
*   **Integrity Constraint**: Penggunaan `ON DELETE SET NULL` pada tabel `barang` agar jika kategori dihapus, barang tidak hilang melainkan kategorinya diset `NULL`. Serta `ON DELETE CASCADE` pada tabel transaksi agar riwayat otomatis terhapus saat data barang terkait dihapus.

#### B. CRUD & Operasi DML (Modul 3)
Aplikasi melakukan manipulasi data secara dinamis dari interface web:
*   **SELECT**: Digunakan di hampir semua halaman utama untuk menampilkan data.
*   **INSERT**: Untuk menyimpan data barang baru di [barang/proses.php:L726-737](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/proses.php#L726-L737):
    ```sql
    INSERT INTO barang (kode_barang, nama_barang, stok_saat_ini, stok_minimum, lokasi_rak, id_kategori) VALUES (?, ?, ?, ?, ?, ?)
    ```
*   **UPDATE**: Untuk mengubah detail barang, serta penyesuaian stok otomatis saat transaksi masuk/keluar di [transaksi/proses.php:L43-47](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi/proses.php#L43-L47):
    ```sql
    UPDATE barang SET stok_saat_ini = stok_saat_ini + ? WHERE id_barang = ?
    ```
*   **DELETE**: Untuk menghapus data barang berdasarkan ID-nya di [barang/proses.php:L753-757](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/proses.php#L753-L757).

#### C. Manipulasi String SQL (Modul 4)
*   **LOWER()**: Digunakan pada fitur pencarian di [barang/index.php:L29-33](file:///d:/A.UBHI/Semester%202/UAS/Gudang/barang/index.php#L29-L33) agar pencarian kata bersifat *case-insensitive* (tidak sensitif huruf besar/kecil):
    ```sql
    WHERE LOWER(b.nama_barang) LIKE LOWER('%$search%')
    ```
*   **CONCAT() & LPAD()**: Digunakan untuk menyusun format kode transaksi secara rapi dengan padding nol (seperti `TRX-M-00001` untuk transaksi ID 1). Diimplementasikan pada query riwayat transaksi masuk dan keluar.

#### D. Fungsi Agregasi & Grouping (Modul 5)
Agregasi data dimanfaatkan secara intensif pada halaman dashboard dan analitik laporan:
*   `COUNT(id_barang)` untuk menghitung total variasi barang.
*   `SUM(stok_saat_ini)` untuk menghitung total unit stok barang di gudang.
*   `AVG()`, `MAX()`, dan `MIN()` di [laporan/index.php:L15-25](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L15-L25):
    ```sql
    SELECT k.nama_kategori, 
           COUNT(b.id_barang) as jumlah_barang, 
           SUM(b.stok_saat_ini) as total_stok, 
           AVG(b.stok_saat_ini) as rata_stok,
           MAX(b.stok_saat_ini) as stok_terbanyak,
           MIN(b.stok_saat_ini) as stok_tersedikit
    FROM barang b 
    INNER JOIN kategori k ON b.id_kategori = k.id_kategori 
    GROUP BY k.id_kategori
    HAVING jumlah_barang > 0
    ORDER BY total_stok DESC
    ```
*   **GROUP BY**: Mengelompokkan kalkulasi agregasi berdasarkan `id_kategori` agar data tersaji per kategori.
*   **HAVING**: Menyaring kategori yang dikembalikan agar hanya yang memiliki barang lebih dari 0 saja (`HAVING jumlah_barang > 0`).

#### E. Relasi & Penggabungan Tabel / JOIN (Modul 6)
*   **INNER JOIN**: Digunakan di halaman utama CRUD barang untuk menghubungkan tabel `barang` dengan `kategori` guna mengambil kolom `nama_kategori`.
*   **LEFT JOIN**: Digunakan di halaman laporan untuk menyajikan daftar kategori yang kosong (tidak memiliki barang sama sekali) dengan filter `WHERE b.id_barang IS NULL` di [laporan/index.php:L29-33](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L29-L33):
    ```sql
    SELECT k.nama_kategori, k.created_at 
    FROM kategori k 
    LEFT JOIN barang b ON k.id_kategori = b.id_kategori 
    WHERE b.id_barang IS NULL
    ```
*   **RIGHT JOIN**: Menampilkan seluruh data kategori (tabel kanan) beserta data barang yang berelasi (tabel kiri), memastikan kategori tanpa barang pun tetap muncul dengan nilai barang `NULL` di [laporan/index.php:L37-40](file:///d:/A.UBHI/Semester%202/UAS/Gudang/laporan/index.php#L37-L40).

#### F. Fitur Keamanan Tambahan & Transaksi Database (Poin Plus UAS)
Aplikasi ini tidak hanya memenuhi standar minimal tugas, tetapi juga mengimplementasikan aspek keamanan dan integritas data profesional:
1.  **Prepared Statement**: Semua query yang menerima input dari user dibersihkan menggunakan `mysqli_prepare()` dan `mysqli_stmt_bind_param()` untuk menghindari **SQL Injection**.
2.  **Password Hashing**: Mengamankan password user di database dengan fungsi enkripsi satu arah `password_hash()` tipe `PASSWORD_DEFAULT`, dan dicocokkan saat login menggunakan `password_verify()`.
3.  **Database Transaction**: Untuk menjaga integritas data pada transaksi barang masuk dan keluar di [transaksi/proses.php](file:///d:/A.UBHI/Semester%202/UAS/Gudang/transaksi/proses.php). Operasi `INSERT` log transaksi dan `UPDATE` stok dibungkus dalam blok transaction:
    *   `mysqli_begin_transaction()`: Memulai transaksi.
    *   `mysqli_commit()`: Menyimpan semua perubahan secara permanen jika semua query berhasil.
    *   `mysqli_rollback()`: Membatalkan seluruh operasi jika terjadi kesalahan di tengah jalan (menghindari stok ter-update padahal log transaksi gagal disimpan).

---

## 3. Bocoran Pertanyaan Dosen & Panduan Menjawab (Q&A Prep)

Dosen sering menguji pemahaman mahasiswa secara mendalam. Berikut adalah daftar pertanyaan yang paling sering diajukan beserta jawaban taktisnya:

> [!IMPORTANT]
> **Q1: Mengapa kamu menggunakan Prepared Statement? Apa bahayanya jika memakai query biasa?**
> *   **Jawaban**: Prepared Statement memisahkan antara instruksi SQL dengan data yang diinputkan oleh user. Jika memakai query biasa (misal langsung memasukkan variabel `$email` ke string query), aplikasi rentan terhadap serangan **SQL Injection**. Hacker bisa memanipulasi string query dengan karakter seperti `' OR '1'='1` untuk bypass sistem login atau merusak database. Dengan Prepared Statement, MySQL hanya memperlakukan input tersebut sebagai nilai string murni, bukan instruksi executable.

> [!TIP]
> **Q2: Jelaskan kegunaan Database Transaction (`begin_transaction`, `commit`, `rollback`) di kode transaksimu!**
> *   **Jawaban**: Kegunaannya adalah untuk menjaga integritas data (azas Atomicity pada ACID). Pada proses barang masuk/keluar, ada dua aksi beruntun: mencatat data transaksi (`INSERT`) dan memperbarui stok barang (`UPDATE`). Jika salah satu operasi gagal (misal server mati setelah `INSERT` tapi sebelum `UPDATE`), data stok akan menjadi tidak sinkron. Dengan Transaction, jika ada error di salah satu proses, kita jalankan `rollback` untuk membatalkan semua perubahan. Data hanya disimpan permanen jika semua proses sukses melalui perintah `commit`.

> [!NOTE]
> **Q3: Apa perbedaan mendasar antara INNER JOIN, LEFT JOIN, dan RIGHT JOIN dalam query laporanmu?**
> *   **Jawaban**: 
>     *   **INNER JOIN**: Hanya menampilkan baris data jika kunci relasi cocok di kedua tabel (`barang` dan `kategori`). Kategori yang tidak punya barang tidak akan muncul.
>     *   **LEFT JOIN**: Menampilkan *semua* baris dari tabel kiri (`kategori`) walaupun tidak ada baris yang cocok di tabel kanan (`barang`). Kita gunakan ini untuk mencari kategori kosong dengan kondisi `WHERE b.id_barang IS NULL`.
>     *   **RIGHT JOIN**: Menampilkan *semua* baris dari tabel kanan (`kategori`) dan baris yang cocok dari tabel kiri (`barang`).

> [!WARNING]
> **Q4: Bagaimana cara sistem kamu mencegah agar stok barang tidak bernilai minus saat transaksi barang keluar?**
> *   **Jawaban**: Sebelum transaksi disimpan ke database, sistem melakukan pengecekan data stok saat ini terlebih dahulu di file `transaksi/proses.php` menggunakan query `SELECT stok_saat_ini FROM barang WHERE id_barang = ?`. Nilai stok tersebut dibandingkan dengan jumlah barang keluar yang diinputkan. Jika jumlah keluar lebih besar daripada stok saat ini, proses langsung dihentikan (`exit`) dan sistem membalikkan pesan error `stok_kurang` ke halaman form tanpa menjalankan query pengurangan stok.

> [!TIP]
> **Q5: Mengapa kamu menggunakan `password_hash()` dan tidak menyimpan password dalam bentuk text biasa?**
> *   **Jawaban**: Untuk alasan keamanan data pengguna. Jika database mengalami kebocoran data, password yang tersimpan dalam bentuk hash satu arah tidak akan bisa dibaca atau diterjemahkan kembali ke karakter aslinya. Saat login, kita menggunakan `password_verify()` untuk membandingkan password yang diketik dengan hash di database tanpa perlu mengetahui isi password aslinya.

---

### 💡 Tips Sukses Saat Presentasi:
1.  **Tenang dan Rileks**: Jelaskan baris kode secara perlahan dan sistematis.
2.  **Tunjukkan Letak Query**: Dosen menyukai jika kita langsung menunjukkan query SQL di dalam file PHP kita. Gunakan tabel pemetaan di atas untuk membuka file yang tepat secara cepat.
3.  **Tekankan Demo Validasi**: Saat demo, cobalah sengaja menginput barang keluar melebihi stok. Hal ini menunjukkan bahwa logika pemrograman kita sudah matang dalam menangani skenario batas (edge case).

**Selamat belajar dan semoga presentasi UAS-nya sukses mendapatkan nilai A!** 🚀
