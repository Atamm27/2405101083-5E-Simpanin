<?php
require_once __DIR__ . '/includes/koneksi.php';

try {
    $rows = $koneksi->query(
        'SELECT id_user, nama, email, created_at
         FROM public.users
         ORDER BY id_user DESC'
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Gagal mengambil data pengguna. Periksa koneksi dan tabel users.');
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Pengguna - Simpanin</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .data-user { max-width:1050px; margin:40px auto; padding:0 20px; }
    .data-user-kepala { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:20px; flex-wrap:wrap; }
    .data-user-tabel { width:100%; border-collapse:collapse; background:#fff; }
    .data-user-tabel th,.data-user-tabel td { padding:12px 14px; border:1px solid #e5e7eb; text-align:left; }
    .data-user-tabel th { background:#f3f4f6; }
    .data-user-bungkus { overflow-x:auto; border-radius:10px; }
    .data-user-kosong { padding:18px; background:#fff; border:1px solid #e5e7eb; border-radius:10px; }
  </style>
</head>
<body>
  <main class="data-user">
    <div class="data-user-kepala">
      <div>
        <h1>Data Pengguna Simpanin</h1>
        <p>Daftar akun yang tersimpan di database PostgreSQL.</p>
      </div>
      <a href="beranda.php">Kembali ke Beranda</a>
    </div>
    <?php if (count($rows) === 0): ?>
      <p class="data-user-kosong">Belum ada data pengguna yang tersimpan.</p>
    <?php else: ?>
      <div class="data-user-bungkus">
        <table class="data-user-tabel">
          <thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Tanggal Dibuat</th></tr></thead>
          <tbody>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><?= e($row['id_user']) ?></td>
              <td><?= e($row['nama']) ?></td>
              <td><?= e($row['email']) ?></td>
              <td><?= e($row['created_at'] ? date('d-m-Y H:i', strtotime($row['created_at'])) : '-') ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </main>
</body>
</html>
