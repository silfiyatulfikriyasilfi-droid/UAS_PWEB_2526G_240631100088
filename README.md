# SIPMAWA – Sistem Informasi Pendataan Mahasiswa

> UAS Pemrograman Web – Semester Genap 2025/2026

---

## Identitas

| | |
|---|---|
| **Nama** | [Nama Mahasiswa] |
| **NIM** | [NIM Anda] |
| **Judul** | SIPMAWA – Sistem Informasi Pendataan Mahasiswa |

---

## Deskripsi Singkat

SIPMAWA adalah aplikasi web sederhana untuk mengelola data mahasiswa. Aplikasi ini memungkinkan pengguna untuk menambah, melihat, mengedit, dan menghapus data mahasiswa (CRUD), dilengkapi fitur pencarian dan filter berdasarkan jurusan serta status.

---

## Fitur

- ✅ Dashboard statistik (Total, Aktif, Cuti, Lulus, DO)
- ✅ Tambah data mahasiswa
- ✅ Daftar mahasiswa dengan pencarian & filter
- ✅ Edit data mahasiswa
- ✅ Hapus data mahasiswa
- ✅ Validasi form (server-side)
- ✅ Notifikasi aksi (berhasil/gagal)

---

## Screenshot Aplikasi

> _(Tambahkan screenshot setelah aplikasi berjalan)_

---

## Struktur Database

**Database:** `sistem_mahasiswa`

**Tabel:** `mahasiswa`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT AUTO_INCREMENT | Primary Key |
| nim | VARCHAR(20) | NIM unik |
| nama | VARCHAR(100) | Nama lengkap |
| jurusan | VARCHAR(100) | Program studi |
| semester | INT | Semester aktif (1–14) |
| email | VARCHAR(100) | Email mahasiswa |
| no_hp | VARCHAR(20) | Nomor handphone |
| status | ENUM | Aktif / Cuti / Lulus / DO |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diperbarui |

---

## Struktur File

```
UAS-PWEB-NIM/
├── index.php        # Beranda / Dashboard
├── tambah.php       # Form tambah mahasiswa
├── daftar.php       # Daftar semua mahasiswa
├── edit.php         # Form edit mahasiswa
├── hapus.php        # Proses hapus mahasiswa
├── koneksi.php      # Koneksi database + fungsi
├── database.sql     # File SQL database
├── css/
│   └── style.css    # Stylesheet eksternal
├── assets/
│   ├── header.php   # Template header (include)
│   └── footer.php   # Template footer (include)
└── README.md
```

---

## Cara Menjalankan Aplikasi

### Kebutuhan
- XAMPP / Laragon / WAMP (PHP 7.4+, MySQL 5.7+)
- Web Browser

### Langkah-langkah

1. **Clone / Unduh** repository ini ke folder `htdocs` (XAMPP):
   ```
   C:\xampp\htdocs\sistem-mahasiswa\
   ```

2. **Import database:**
   - Buka `http://localhost/phpmyadmin`
   - Klik **Import** → pilih file `database.sql` → klik **Go**

3. **Sesuaikan koneksi** di `koneksi.php` jika perlu:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');       // isi password MySQL Anda
   define('DB_NAME', 'sistem_mahasiswa');
   ```

4. **Akses aplikasi:**
   ```
   http://localhost/sistem-mahasiswa/
   ```

---

## Pernyataan GenAI

> Proyek ini dikembangkan dengan bantuan Claude AI (Anthropic) sebagai asisten coding.

---

## Teknologi

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-4479A1?style=flat&logo=mysql)
![HTML5](https://img.shields.io/badge/HTML-5-E34F26?style=flat&logo=html5)
![CSS3](https://img.shields.io/badge/CSS-3-1572B6?style=flat&logo=css3)
