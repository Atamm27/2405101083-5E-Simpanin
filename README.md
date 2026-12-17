# 2405101084-5E-Project

## Menjalankan

Proyek ini memakai PHP (halaman `.php`, bagian bersama di `includes/`).
Jalankan dari folder proyek: `php -S localhost:8000`, lalu buka http://localhost:8000
(atau taruh folder ini di `htdocs` XAMPP / `www` Laragon).

## Fitur Lapor Konten (integrasi PostgreSQL)

- Form `lapor.php` mengirim data ke `api/laporan.php`.
- Endpoint menyimpan ke `public.laporan_konten` dan mencoba menghubungkan `id_user` berdasarkan email yang ada di `public.users`.
- Laporan tetap dapat dikirim tanpa akun, sesuai keterangan pada halaman.
- Jalankan project melalui Apache XAMPP, misalnya `http://localhost/Simpanin/lapor.php`, bukan membuka file PHP langsung.
- Pastikan tabel `public.laporan_konten` memiliki kolom data pokok: nama (atau nama_pelapor), email, tautan (atau url/url_konten/link_konten/tautan_konten), alasan (atau jenis_laporan), dan keterangan (atau deskripsi). `id_laporan` sebaiknya identity/serial. `id_user` boleh nullable untuk laporan tanpa login.
