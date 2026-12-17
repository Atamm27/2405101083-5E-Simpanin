<?php
$judul = 'Riwayat - Simpanin';
$deskripsi = 'Riwayat pencarian dan unduhan di Simpanin untuk pengguna yang masuk.';
$halaman = 'riwayat';
$skrip = ['riwayat.js'];
require __DIR__ . '/includes/header.php';
?>

  <main id="utama">
    <section class="seksi seksi-riwayat" id="riwayat" aria-labelledby="judul-riwayat">
      <div class="wadah wadah-sempit">
        <h1 class="judul-halaman" id="judul-riwayat">Riwayat aktivitas</h1>

        <!-- Tampilan untuk pengunjung yang belum login -->
        <div class="kartu riwayat-tamu" data-hanya="tamu">
          <h2>Riwayatmu bisa tersimpan</h2>
          <p>Kamu tidak wajib login untuk memakai Simpanin. Tetapi jika masuk, pencarian dan unduhanmu akan tercatat di sini sehingga mudah dicari lagi.</p>
          <div class="aksi-baris">
            <button type="button" class="btn-utama btn-kecil" data-buka-akun="masuk">Masuk</button>
            <button type="button" class="btn-sekunder" data-buka-akun="daftar">Buat akun</button>
          </div>
        </div>

        <!-- Tampilan untuk pengguna yang sudah login -->
        <div class="riwayat-isi" id="riwayat-isi" data-hanya="masuk" hidden>
          <div class="riwayat-kepala">
            <p class="riwayat-ringkasan" id="riwayat-ringkasan"></p>
            <button type="button" class="btn-bahaya" id="btn-hapus-semua" hidden>Hapus semua</button>
          </div>

          <div class="filter-baris" id="filter-riwayat" role="group" aria-label="Saring riwayat">
            <button type="button" class="filter aktif" data-filter="semua" aria-pressed="true">Semua</button>
            <button type="button" class="filter" data-filter="unduh" aria-pressed="false">Unduhan</button>
            <button type="button" class="filter" data-filter="cari" aria-pressed="false">Pencarian</button>
          </div>

          <p class="riwayat-kosong" id="riwayat-kosong" hidden></p>
          <ul class="daftar-riwayat" id="daftar-riwayat"></ul>
        </div>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
