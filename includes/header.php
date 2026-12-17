<?php
/**
 * Kepala halaman bersama (head + navigasi).
 * Variabel yang harus diisi sebelum include:
 *   $judul      judul tab browser
 *   $deskripsi  meta description
 *   $halaman    'beranda' | 'lapor' | 'riwayat' (untuk menandai menu aktif)
 */
$judul = $judul ?? 'Simpanin';
$deskripsi = $deskripsi ?? '';
$halaman = $halaman ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($judul, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($deskripsi, ENT_QUOTES, 'UTF-8') ?>">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <a class="lewati" href="#utama">Lewati ke konten utama</a>

  <header class="topbar">
    <div class="wadah topbar-isi">
      <a class="logo" href="beranda.php" aria-label="Simpanin, ke halaman sapaan">
        <svg class="logo-ikon" viewBox="0 0 32 32" aria-hidden="true">
          <rect width="32" height="32" rx="9" fill="currentColor"/>
          <path d="M16 7v12m0 0-5-5m5 5 5-5M9 24h14" fill="none" stroke="#fff" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <span class="logo-teks">Simpanin</span>
      </a>

      <button class="btn-menu" id="btn-menu" type="button" aria-expanded="false" aria-controls="menu-nav">
        <span class="sr-only">Buka menu</span>
        <span class="garis"></span><span class="garis"></span><span class="garis"></span>
      </button>

      <nav class="menu" id="menu-nav" aria-label="Navigasi utama">
        <a href="beranda.php"<?= $halaman === 'beranda' ? ' aria-current="page"' : '' ?>>Beranda</a>
        <a href="beranda.php#cara-pakai">Cara Pakai</a>
        <a href="beranda.php#fitur">Fitur</a>
        <a href="beranda.php#faq">FAQ</a>

        <!-- Menu akun: ikon profil kosong (belum login) atau "Halo, GN" (sudah login) -->
        <div class="akun" id="akun">
          <button type="button" class="btn-profil" id="btn-profil" aria-haspopup="true" aria-expanded="false" aria-controls="menu-akun" aria-label="Menu akun" title="Menu akun">
            <span class="avatar-kosong" data-hanya="tamu" aria-hidden="true">
              <svg viewBox="0 0 24 24"><circle cx="12" cy="9" r="4" fill="currentColor"/><path d="M4 21c0-4.2 3.6-7 8-7s8 2.8 8 7z" fill="currentColor"/></svg>
            </span>
            <span class="profil-teks" data-hanya="masuk" hidden>Halo, <strong id="nama-akun"></strong></span>
            <svg class="panah" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>

          <ul class="menu-akun" id="menu-akun" hidden>
            <li class="menu-akun-kepala" data-hanya="masuk" hidden>
              <strong id="akun-nama-penuh"></strong>
              <span id="akun-email"></span>
            </li>
            <li data-hanya="masuk" hidden><a href="riwayat.php"<?= $halaman === 'riwayat' ? ' aria-current="page"' : '' ?>>Riwayat</a></li>
            <li><a href="lapor.php"<?= $halaman === 'lapor' ? ' aria-current="page"' : '' ?>>Lapor Konten</a></li>
            <li class="pemisah" data-hanya="tamu" role="separator"></li>
            <li data-hanya="tamu"><button type="button" data-buka-akun="masuk">Masuk</button></li>
            <li data-hanya="tamu"><button type="button" data-buka-akun="daftar">Daftar</button></li>
            <li class="pemisah" data-hanya="masuk" role="separator" hidden></li>
            <li data-hanya="masuk" hidden><button type="button" id="btn-keluar">Keluar</button></li>
          </ul>
        </div>
      </nav>
    </div>
  </header>
