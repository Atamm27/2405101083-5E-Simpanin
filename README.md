# Pengumpulan UAS Pemrograman Web Dasar

## Identitas Mahasiswa

- Nama: Gustam Nasyid Sutiansah
- NIM: 2405101083
- Kelas: 5E
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027 (Ganjil)

## Deskripsi Aplikasi

**Simpanin** adalah website untuk menyimpan (mengunduh) video dari TikTok, Instagram, dan YouTube. Pengguna cukup menempelkan tautan video, menekan tombol **Cari Video**, lalu memilih format unduhan (MP4 dengan berbagai resolusi atau MP3 audio saja). Tidak perlu instal aplikasi tambahan.

Login bersifat **opsional**. Pengguna tamu tetap bisa memakai Simpanin dengan kualitas maksimal 480p. Pengguna yang sudah login bisa membuka kualitas 720p hingga 1080p dan aktivitas pencarian serta unduhannya tercatat di halaman **Riwayat** (disimpan di PostgreSQL). Ada juga halaman **Lapor Konten** bagi pemilik hak cipta yang ingin melaporkan konten, dan laporan ini bisa dikirim tanpa login.

> Catatan: data hasil pencarian video (judul, pembuat, durasi, daftar format) masih berupa **data contoh (demo)**, belum mengambil informasi dari video asli.

## Teknologi yang Digunakan

- Frontend: HTML5, CSS3, JavaScript (vanilla, memakai Fetch API)
- Backend: PHP Native (PDO)
- Database: PostgreSQL
- Tools: XAMPP (Apache + PHP), pgAdmin, Git dan GitHub, browser Google Chrome

## Fitur yang Diimplementasikan

1. **Cari video** dari tautan TikTok, Instagram, atau YouTube, dengan validasi tautan dan pesan error yang jelas.
2. **Pilihan format unduhan** (MP4 beberapa resolusi dan MP3), dengan batas kualitas 480p untuk tamu dan 720p hingga 1080p untuk pengguna yang login.
3. **Daftar akun** (`api/daftar.php`) dengan validasi nama, email, dan kata sandi (minimal 8 karakter, huruf dan angka). Kata sandi disimpan sebagai hash memakai `password_hash()`, dan email dijamin unik.
4. **Masuk dan keluar** akun (opsional), dengan menu profil di navigasi ("Halo, ...").
5. **Riwayat aktivitas** (`riwayat.php` dan `api/riwayat.php`): mencatat pencarian dan unduhan, bisa disaring (Semua, Unduhan, Pencarian), "Gunakan lagi", hapus satu item, dan hapus semua.
6. **Lapor Konten** (`lapor.php` dan `api/laporan.php`): form laporan hak cipta, privasi, atau lainnya. Nama dan email terisi otomatis jika sudah login, dan laporan tetap bisa dikirim tanpa akun.
7. **Halaman Data Pengguna** (`data_user.php`) untuk menampilkan daftar akun yang tersimpan di database.
8. Halaman informasi di beranda: Tentang, Cara Pakai, Fitur, dan FAQ, serta tampilan responsif.

## Struktur Folder

```
Simpanin/
├── api/
│   ├── daftar.php          # endpoint pendaftaran akun
│   ├── laporan.php         # endpoint simpan laporan konten
│   └── riwayat.php         # endpoint riwayat (ambil, tambah, hapus)
├── database/
│   └── db_simpanin.sql     # backup database PostgreSQL
├── includes/
│   ├── koneksi.php         # koneksi PDO ke PostgreSQL
│   ├── header.php          # kepala halaman dan navigasi
│   └── footer.php          # kaki halaman
├── screenshot/             # screenshot hasil implementasi
│   ├── 1.png
│   ├── 2.png
│   ├── 3.png
│   └── 4.png
├── beranda.php             # halaman utama
├── beranda.js              # logika pencarian video dan pilihan format
├── riwayat.php             # halaman riwayat
├── riwayat.js
├── lapor.php               # halaman lapor konten
├── lapor.js
├── data_user.php           # daftar pengguna dari database
├── script.js               # skrip bersama (akun, penyimpanan, UI)
├── style.css               # gaya tampilan
├── index.php               # mengarahkan ke beranda.php
├── cek_postgres.php        # cek ekstensi PostgreSQL di PHP
├── test_koneksi.php        # tes koneksi database
└── README.md
```

## Cara Instalasi dan Menjalankan Aplikasi

1. Clone repository GitHub.
   ```bash
   git clone https://github.com/Atamm27/2405101084-5E-Simpanin.git
   ```
2. Pindahkan folder aplikasi ke direktori web server, misalnya `C:\xampp\htdocs\Simpanin`
   (atau `www` jika memakai Laragon). Alternatif tanpa XAMPP: jalankan `php -S localhost:8000` dari folder project.
3. Jalankan web server (Apache) dan database server (PostgreSQL). Pastikan ekstensi `pdo_pgsql` dan `pgsql` aktif di `php.ini`
   (hapus tanda `;` pada baris `extension=pdo_pgsql` dan `extension=pgsql`, lalu restart Apache).
   Cek lewat `http://localhost/Simpanin/cek_postgres.php`.
4. Buat database bernama `simpanin` di PostgreSQL (lewat pgAdmin atau `createdb -U postgres simpanin`).
5. Import file `database/db_simpanin.sql`. File ini berformat *custom dump* PostgreSQL, jadi gunakan fitur **Restore** di pgAdmin
   (klik kanan database `simpanin`, pilih Restore, lalu pilih file tersebut) atau perintah:
   ```bash
   pg_restore -U postgres -d simpanin database/db_simpanin.sql
   ```
6. Sesuaikan konfigurasi koneksi database di `includes/koneksi.php` (`host`, `port`, `dbname`, `username`, `password`).
   Bawaan: host `localhost`, port `5432`, dbname `simpanin`, user `postgres`.
7. Jalankan aplikasi melalui browser di `http://localhost/Simpanin/beranda.php`
   (jangan membuka file PHP langsung dari folder). Cek koneksi di `http://localhost/Simpanin/test_koneksi.php`.

## Database

- DBMS: PostgreSQL
- Versi Database: 18.7
- Nama Database: `simpanin`
- File Database: `database/db_simpanin.sql`
- Tabel:
  - `users`: data akun (`id_user`, `nama`, `email`, `password_hash`, `salt`, `created_at`). Email unik (tanpa membedakan huruf besar/kecil).
  - `riwayat`: aktivitas pengguna (`jenis_aktivitas`: cari/unduh, `platform`: tiktok/instagram/youtube, judul, tautan, format, ukuran, waktu). Terhubung ke `users` (hapus akun menghapus riwayatnya).
  - `laporan_konten`: laporan konten (nama, email, tautan, `alasan`: hak-cipta/privasi/lainnya, keterangan, `status`: menunggu/diproses/selesai). `id_user` boleh kosong untuk laporan tanpa login.

## Screenshot Hasil Implementasi

Seluruh screenshot hasil implementasi aplikasi tersedia di folder `screenshot/`.

| Beranda dan menu akun | Hasil pencarian video |
|---|---|
| ![Beranda](screenshot/1.png) | ![Hasil pencarian](screenshot/2.png) |

| Riwayat aktivitas | Lapor konten |
|---|---|
| ![Riwayat](screenshot/3.png) | ![Lapor konten](screenshot/4.png) |

## Referensi

- Dokumentasi PHP (PDO): https://www.php.net/manual/en/book.pdo.php
- Dokumentasi PHP `password_hash`: https://www.php.net/manual/en/function.password-hash.php
- Dokumentasi PostgreSQL (`pg_restore`): https://www.postgresql.org/docs/current/app-pgrestore.html
- MDN Web Docs (HTML, CSS, JavaScript, Fetch API): https://developer.mozilla.org/
