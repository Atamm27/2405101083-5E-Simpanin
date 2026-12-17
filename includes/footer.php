<?php /* Footer dan skrip bersama. $skrip = daftar file JS khusus halaman. */ ?>
  <footer class="footer">
    <div class="wadah">
      <p class="footer-nama">Simpanin</p>
      <p>Simpanin tidak berafiliasi dengan TikTok, Instagram, atau YouTube. Nama dan merek tersebut milik pemiliknya masing-masing.</p>
      <p>Gunakan hanya untuk konten milikmu atau yang sudah mendapat izin pembuatnya. Pengguna bertanggung jawab atas penggunaannya.</p>
      <p class="footer-kecil">&copy; <?= date('Y') ?> Simpanin. Dibuat oleh Gustam NS. Hak cipta dilindungi.</p>
    </div>
  </footer>

  <script src="script.js?v=riwayat-fix-20261206" defer></script>
<?php foreach (($skrip ?? []) as $berkas): ?>
  <script src="<?= htmlspecialchars($berkas, ENT_QUOTES, 'UTF-8') ?>?v=riwayat-fix-20261206" defer></script>
<?php endforeach; ?>
</body>
</html>
