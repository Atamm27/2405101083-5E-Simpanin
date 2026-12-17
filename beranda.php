<?php
$judul = 'Simpanin - Unduh Video TikTok, Instagram, dan YouTube';
$deskripsi = 'Simpanin membantu menyimpan video dari TikTok, Instagram, dan YouTube. Tempel tautan, pilih format, selesai.';
$halaman = 'beranda';
$skrip = ['beranda.js'];
require __DIR__ . '/includes/header.php';
?>

  <main id="utama">
    <section class="hero" id="beranda">
      <div class="wadah hero-isi">
        <h1>Simpan video favoritmu, <span class="sorot">tinggal tempel tautan.</span></h1>
        <p class="hero-deskripsi">Mendukung TikTok, Instagram, dan YouTube. Tanpa instal aplikasi.</p>

        <form class="form-unduh" id="form-unduh" novalidate>
          <label class="sr-only" for="input-tautan">Tautan video</label>
          <div class="kolom-input" id="kolom-input">
            <input type="text" id="input-tautan" name="tautan" inputmode="url" autocomplete="off"
                   placeholder="Tempel tautan video di sini" aria-describedby="pesan-error status">
            <button type="button" class="btn-hapus" id="btn-hapus" aria-label="Hapus tautan" hidden>&times;</button>
            <button type="button" class="btn-tempel" id="btn-tempel">Tempel</button>
          </div>
          <button type="submit" class="btn-utama" id="btn-unduh">
            <span class="btn-label">Cari Video</span>
            <span class="spinner" aria-hidden="true"></span>
          </button>
        </form>

        <p class="pesan-error" id="pesan-error" role="alert" hidden></p>
        <p class="status" id="status" role="status" aria-live="polite"></p>

        <ul class="platform" aria-label="Platform yang didukung">
          <li><span class="titik titik-tiktok"></span>TikTok</li>
          <li><span class="titik titik-instagram"></span>Instagram</li>
          <li><span class="titik titik-youtube"></span>YouTube</li>
        </ul>

        <p class="petunjuk-akun" data-hanya="tamu">
          Login bersifat opsional. <button type="button" class="tautan-tombol" data-buka-akun="masuk">Masuk</button> atau
          <button type="button" class="tautan-tombol" data-buka-akun="daftar">daftar</button> jika ingin menyimpan riwayat aktivitasmu.
        </p>
      </div>
    </section>

    <!-- HASIL -->
    <section class="hasil" id="hasil" aria-labelledby="judul-hasil" hidden>
      <div class="wadah">
        <div class="kartu hasil-kartu">
          <div class="thumb" id="thumb" aria-hidden="true">
            <span class="thumb-platform" id="hasil-platform">Platform</span>
            <svg viewBox="0 0 24 24" class="thumb-play"><path d="M8 5v14l11-7z" fill="currentColor"/></svg>
            <span class="thumb-durasi" id="hasil-durasi">0:00</span>
          </div>

          <div class="hasil-info">
            <h2 id="judul-hasil">Video ditemukan</h2>
            <p class="hasil-judul" id="hasil-judul"></p>
            <p class="hasil-meta">Pembuat: <span id="hasil-pembuat"></span></p>
            <p class="hasil-tautan" id="hasil-tautan"></p>
            <p class="catatan">Data di atas adalah contoh (demo). Pada tahap UAS, informasi diambil dari video yang sebenarnya.</p>
            <p class="petunjuk-riwayat" data-hanya="tamu">
              Ingin pencarian dan unduhanmu tersimpan?
              <button type="button" class="tautan-tombol" data-buka-akun="masuk">Masuk (opsional)</button>
            </p>
            <p class="petunjuk-riwayat petunjuk-ok" data-hanya="masuk" hidden>Pencarian ini tercatat di <a href="riwayat.php">riwayatmu</a>.</p>
          </div>

          <div class="hasil-opsi">
            <h3>Pilih format</h3>
            <p class="petunjuk-kualitas" data-hanya="tamu">Tanpa login, kualitas unduhan maksimal 480p. <button type="button" class="tautan-tombol" data-buka-akun="masuk">Masuk</button> untuk membuka 720p hingga 1080p.</p>
            <ul class="daftar-opsi" id="daftar-opsi"></ul>
            <button type="button" class="btn-sekunder" id="btn-ulang">Cari video lain</button>
          </div>
        </div>
      </div>
    </section>

    <!-- TENTANG SIMPANIN -->
    <section class="seksi tentang" id="tentang" aria-labelledby="judul-tentang">
      <div class="wadah wadah-sempit">
        <h2 id="judul-tentang">Tentang Simpanin</h2>
        <p class="tentang-teks">
          Simpanin adalah website untuk menyimpan video dari media sosial dengan cara yang sederhana. Banyak video bagus tidak punya tombol simpan, atau hasilnya memuat watermark. Simpanin dibuat agar prosesnya cepat, jelas, dan bisa dipakai langsung dari HP maupun komputer.
        </p>

        <ul class="tentang-daftar">
          <li class="kartu">
            <h3>Tanpa instal</h3>
            <p>Buka di browser lalu langsung pakai. Login hanya untuk yang ingin riwayat aktivitasnya tersimpan.</p>
          </li>
          <li class="kartu">
            <h3>Tiga platform</h3>
            <p>Mendukung TikTok, Instagram, dan YouTube, dikenali otomatis dari tautan.</p>
          </li>
          <li class="kartu">
            <h3>Pilihan jelas</h3>
            <p>Resolusi, ukuran file, dan opsi audio MP3 ditampilkan sebelum menyimpan.</p>
          </li>
        </ul>

        <p class="catatan tentang-catatan">
          Gunakan hanya untuk konten milikmu atau yang sudah diizinkan pembuatnya. Simpanin tidak berafiliasi dengan TikTok, Instagram, atau YouTube.
        </p>

        <p class="pindah-tampilan">
          <a class="tautan-riwayat" href="riwayat.php">Lihat riwayat aktivitas <span aria-hidden="true">&rarr;</span></a>
        </p>
      </div>
    </section>

    <!-- CARA PAKAI -->
    <section class="seksi" id="cara-pakai" aria-labelledby="judul-cara">
      <div class="wadah">
        <h2 id="judul-cara">Cara pakai</h2>
        <ol class="langkah">
          <li class="kartu">
            <span class="nomor">1</span>
            <h3>Salin tautan</h3>
            <p>Buka video di TikTok, Instagram, atau YouTube, lalu pilih Bagikan &rarr; Salin tautan.</p>
          </li>
          <li class="kartu">
            <span class="nomor">2</span>
            <h3>Tempel di Simpanin</h3>
            <p>Tempel tautan pada kolom di atas lalu tekan Cari Video. Platform dikenali otomatis.</p>
          </li>
          <li class="kartu">
            <span class="nomor">3</span>
            <h3>Pilih dan simpan</h3>
            <p>Pilih format dan kualitas yang kamu mau, lalu simpan ke perangkatmu.</p>
          </li>
        </ol>
      </div>
    </section>

    <!-- FITUR -->
    <section class="seksi seksi-warna" id="fitur" aria-labelledby="judul-fitur">
      <div class="wadah">
        <h2 id="judul-fitur">Kenapa Simpanin</h2>
        <div class="grid-fitur">
          <article class="kartu fitur">
            <h3>Tanpa instal</h3>
            <p>Cukup buka di browser HP atau komputer.</p>
          </article>
          <article class="kartu fitur">
            <h3>Pilihan format jelas</h3>
            <p>Resolusi, ukuran file, dan ada tidaknya audio ditampilkan sebelum menyimpan.</p>
          </article>
          <article class="kartu fitur">
            <h3>Opsi audio MP3</h3>
            <p>Hanya butuh suaranya? Pilih MP3 langsung dari hasil pencarian.</p>
          </article>
          <article class="kartu fitur">
            <h3>Pesan kesalahan yang jelas</h3>
            <p>Kalau tautan bermasalah, kamu tahu penyebabnya dan apa yang harus dilakukan.</p>
          </article>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="seksi" id="faq" aria-labelledby="judul-faq">
      <div class="wadah wadah-sempit">
        <h2 id="judul-faq">Pertanyaan umum</h2>
        <details class="faq">
          <summary>Apakah Simpanin gratis?</summary>
          <p>Ya, fitur utama gratis dan tidak memerlukan akun.</p>
        </details>
        <details class="faq">
          <summary>Apakah saya harus login?</summary>
          <p>Tidak wajib. Tanpa akun kamu tetap bisa mencari dan mengunduh video dengan kualitas hingga 480p. Login diperlukan untuk kualitas 720p hingga 1080p dan untuk menyimpan riwayat pencarian dan unduhan.</p>
        </details>
        <details class="faq">
          <summary>Platform apa saja yang didukung?</summary>
          <p>TikTok, Instagram, dan YouTube. Platform lain mungkin ditambahkan nanti.</p>
        </details>
        <details class="faq">
          <summary>Kenapa tautan saya ditolak?</summary>
          <p>Tautan harus berasal dari TikTok, Instagram, atau YouTube dan mengarah ke sebuah video, bukan ke beranda atau profil. Video dari akun privat tidak dapat diproses.</p>
        </details>
        <details class="faq">
          <summary>Apakah boleh menyimpan video siapa saja?</summary>
          <p>Video dilindungi hak cipta. Gunakan Simpanin hanya untuk konten milikmu sendiri atau yang pembuatnya sudah mengizinkan. Syarat platform asal juga berlaku, dan pengguna bertanggung jawab atas penggunaannya.</p>
        </details>
        <details class="faq">
          <summary>Apakah tombol unduh sudah berfungsi?</summary>
          <p>Belum. Ini versi tahap UTS: tampilan, validasi tautan, dan alurnya sudah berjalan dengan data contoh. Proses unduhan sungguhan menyusul di tahap berikutnya.</p>
        </details>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
