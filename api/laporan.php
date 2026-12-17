<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function jawab(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    jawab(405, ['ok' => false, 'pesan' => 'Metode permintaan tidak diizinkan.']);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) jawab(400, ['ok' => false, 'pesan' => 'Data laporan tidak valid.']);

$nama = trim((string)($input['nama'] ?? ''));
$email = strtolower(trim((string)($input['email'] ?? '')));
$tautan = trim((string)($input['tautan'] ?? ''));
$alasan = trim((string)($input['alasan'] ?? ''));
$keterangan = trim((string)($input['keterangan'] ?? ''));
$setuju = ($input['setuju'] ?? false) === true;

if (mb_strlen($nama) < 3) jawab(422, ['ok' => false, 'pesan' => 'Nama minimal 3 karakter.']);
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) jawab(422, ['ok' => false, 'pesan' => 'Email tidak valid.']);
if (!filter_var($tautan, FILTER_VALIDATE_URL)) jawab(422, ['ok' => false, 'pesan' => 'Tautan konten harus berupa URL yang valid.']);
$host = strtolower((string)parse_url($tautan, PHP_URL_HOST));
$host = preg_replace('/^www\./', '', $host);
$domainDiizinkan = ['tiktok.com', 'instagram.com', 'instagr.am', 'youtube.com', 'youtu.be'];
$validPlatform = false;
foreach ($domainDiizinkan as $domain) {
    if ($host === $domain || str_ends_with($host, '.' . $domain)) { $validPlatform = true; break; }
}
if (!$validPlatform) jawab(422, ['ok' => false, 'pesan' => 'Gunakan tautan TikTok, Instagram, atau YouTube.']);
if (!in_array($alasan, ['hak-cipta', 'privasi', 'lainnya'], true)) jawab(422, ['ok' => false, 'pesan' => 'Alasan laporan tidak valid.']);
if (mb_strlen($keterangan) < 15 || mb_strlen($keterangan) > 500) jawab(422, ['ok' => false, 'pesan' => 'Keterangan harus 15–500 karakter.']);
if (!$setuju) jawab(422, ['ok' => false, 'pesan' => 'Centang pernyataan kebenaran informasi.']);

try {
    require_once __DIR__ . '/../includes/koneksi.php';

    // Hubungkan ke akun yang emailnya terdaftar. Laporan tetap bisa dikirim tanpa akun.
    $stmtUser = $koneksi->prepare('SELECT id_user FROM public.users WHERE LOWER(email) = LOWER(:email) LIMIT 1');
    $stmtUser->execute([':email' => $email]);
    $idUser = $stmtUser->fetchColumn();
    if ($idUser === false) $idUser = null;

    // Baca struktur tabel agar API menyesuaikan nama kolom yang benar-benar ada.
    $stmtKolom = $koneksi->prepare(
        "SELECT column_name, is_nullable, column_default, is_identity
         FROM information_schema.columns
         WHERE table_schema = 'public' AND table_name = 'laporan_konten'
         ORDER BY ordinal_position"
    );
    $stmtKolom->execute();
    $kolom = $stmtKolom->fetchAll(PDO::FETCH_ASSOC);
    if (!$kolom) {
        jawab(500, ['ok' => false, 'pesan' => 'Tabel public.laporan_konten tidak ditemukan di database Simpanin.']);
    }

    $nilai = [
    'id_user' => $idUser,
    'nama' => $nama,
    'nama_pelapor' => $nama,
    'email' => $email,
    'email_pelapor' => $email,
    'tautan' => $tautan,
    'url' => $tautan,
    'url_konten' => $tautan,
    'link_konten' => $tautan,
    'tautan_konten' => $tautan,
    'alasan' => $alasan,
    'jenis_laporan' => $alasan,
    'keterangan' => $keterangan,
    'deskripsi' => $keterangan,
    'waktu' => date('Y-m-d H:i:s'),
    'created_at' => date('Y-m-d H:i:s'),
    'tanggal_laporan' => date('Y-m-d H:i:s')
];

    $kolomWajib = [
    'id_user' => ['id_user'],
    'nama' => ['nama', 'nama_pelapor'],
    'email' => ['email', 'email_pelapor'],
    'tautan' => ['tautan', 'url', 'url_konten', 'link_konten', 'tautan_konten'],
    'alasan' => ['alasan', 'jenis_laporan'],
    'keterangan' => ['keterangan', 'deskripsi']
];

    $daftarNama = array_column($kolom, 'column_name');
    $kolomInsert = [];
    $placeholder = [];
    $params = [];
    foreach ($kolom as $meta) {
        $namaKolom = $meta['column_name'];
        if ($namaKolom === 'id_laporan' || $meta['is_identity'] === 'YES') continue;
        if (array_key_exists($namaKolom, $nilai)) {
            if ($namaKolom === 'id_user' && $idUser === null) continue;
            $kolomInsert[] = '"' . str_replace('"', '""', $namaKolom) . '"';
            $placeholder[] = ':' . $namaKolom;
            $params[':' . $namaKolom] = $nilai[$namaKolom];
        }
    }

    // Pastikan semua data pokok dapat ditulis ke kolom tabel.
    foreach (['nama', 'email', 'tautan', 'alasan', 'keterangan'] as $wajib) {
        $cocok = false;
        foreach ($kolomWajib[$wajib] as $kandidat) {
            if (in_array($kandidat, $daftarNama, true)) { $cocok = true; break; }
        }
        if (!$cocok) jawab(500, ['ok' => false, 'pesan' => 'Struktur tabel laporan_konten belum memiliki kolom untuk: ' . $wajib . '.']);
    }

    if (!$kolomInsert) jawab(500, ['ok' => false, 'pesan' => 'Tidak ada kolom yang dapat diisi pada tabel laporan_konten.']);

    $sql = 'INSERT INTO public.laporan_konten (' . implode(', ', $kolomInsert) . ')
            VALUES (' . implode(', ', $placeholder) . ')
            RETURNING id_laporan';
    $stmt = $koneksi->prepare($sql);
    $stmt->execute($params);
    $idLaporan = $stmt->fetchColumn();

    jawab(201, [
        'ok' => true,
        'pesan' => 'Laporan berhasil dikirim dan disimpan.',
        'id_laporan' => $idLaporan === false ? null : (int)$idLaporan,
        'terhubung_akun' => $idUser !== null
    ]);
} catch (PDOException $e) {
    error_log('Simpanin api/laporan.php: ' . $e->getMessage());
    jawab(500, ['ok' => false, 'pesan' => 'Gagal menyimpan laporan ke database. Periksa struktur kolom tabel laporan_konten di pgAdmin.']);
} catch (Throwable $e) {
    error_log('Simpanin api/laporan.php: ' . $e->getMessage());
    jawab(500, ['ok' => false, 'pesan' => 'Terjadi kesalahan saat memproses laporan.']);
}
