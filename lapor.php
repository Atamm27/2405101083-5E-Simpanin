<?php
$judul = 'Lapor Konten - Simpanin';
$deskripsi = 'Laporkan konten yang melanggar hak cipta atau privasi di Simpanin.';
$halaman = 'lapor';
$skrip = ['lapor.js'];
require __DIR__ . '/includes/header.php';
?>

  <main id="utama">
    <section class="seksi" id="lapor" aria-labelledby="judul-lapor">
      <div class="wadah wadah-sempit">
        <h1 class="judul-halaman" id="judul-lapor">Lapor konten</h1>
        <p class="pengantar">Pemilik hak cipta yang ingin konten mereka tidak dapat disimpan lewat Simpanin bisa mengirim permintaan di sini. Tidak perlu login.</p>

        <form class="kartu form-lapor" id="form-lapor" novalidate>
          <div class="field">
            <label for="lap-nama">Nama</label>
            <input type="text" id="lap-nama" name="nama" autocomplete="name">
            <p class="field-error" id="err-lap-nama" hidden></p>
          </div>

          <div class="field">
            <label for="lap-email">Email</label>
            <input type="email" id="lap-email" name="email" autocomplete="email">
            <p class="field-error" id="err-lap-email" hidden></p>
          </div>

          <p class="info-otomatis" id="lap-otomatis" hidden>Nama dan email diisi otomatis dari akunmu.</p>

          <div class="field">
            <label for="lap-tautan">Tautan konten yang dilaporkan</label>
            <input type="text" id="lap-tautan" name="tautan" inputmode="url" placeholder="https://">
            <p class="field-error" id="err-lap-tautan" hidden></p>
          </div>

          <div class="field">
            <label for="lap-alasan">Alasan laporan</label>
            <select id="lap-alasan" name="alasan">
              <option value="">Pilih alasan</option>
              <option value="hak-cipta">Pelanggaran hak cipta</option>
              <option value="privasi">Pelanggaran privasi</option>
              <option value="lainnya">Lainnya</option>
            </select>
            <p class="field-error" id="err-lap-alasan" hidden></p>
          </div>

          <div class="field">
            <label for="lap-ket">Keterangan</label>
            <textarea id="lap-ket" name="keterangan" rows="4" maxlength="500"></textarea>
            <p class="field-bantu"><span id="hitung-ket">0</span>/500 karakter</p>
            <p class="field-error" id="err-lap-ket" hidden></p>
          </div>

          <div class="field field-cek">
            <input type="checkbox" id="lap-setuju" name="setuju">
            <label for="lap-setuju">Saya menyatakan informasi di atas benar.</label>
            <p class="field-error" id="err-lap-setuju" hidden></p>
          </div>

          <button type="submit" class="btn-utama">Kirim laporan</button>
          <p class="sukses" id="lap-sukses" role="status" hidden></p>
        </form>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
