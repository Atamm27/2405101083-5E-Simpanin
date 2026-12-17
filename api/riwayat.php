<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function jawab(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    require_once __DIR__ . '/../includes/koneksi.php';
} catch (Throwable $e) {
    error_log('Simpanin riwayat koneksi: ' . $e->getMessage());
    jawab(500, ['ok' => false, 'pesan' => 'Tidak dapat terhubung ke database.']);
}

function cariPengguna(PDO $koneksi, string $email): int {
    $stmt = $koneksi->prepare('SELECT id_user FROM public.users WHERE LOWER(email) = LOWER(:email) LIMIT 1');
    $stmt->execute([':email' => $email]);
    $id = $stmt->fetchColumn();
    return $id === false ? 0 : (int)$id;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $email = strtolower(trim((string)($_GET['email'] ?? '')));
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jawab(400, ['ok' => false, 'pesan' => 'Email pengguna tidak valid.']);
    }

    $idUser = cariPengguna($koneksi, $email);
    if (!$idUser) jawab(404, ['ok' => false, 'pesan' => 'Akun pengguna tidak ditemukan.']);

    $stmt = $koneksi->prepare(
        'SELECT id_riwayat, jenis_aktivitas AS jenis, platform, judul, tautan,
                format, ukuran, waktu
         FROM public.riwayat
         WHERE id_user = :id_user
         ORDER BY waktu DESC, id_riwayat DESC'
    );
    $stmt->execute([':id_user' => $idUser]);
    jawab(200, ['ok' => true, 'riwayat' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, POST');
    jawab(405, ['ok' => false, 'pesan' => 'Metode permintaan tidak diizinkan.']);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) jawab(400, ['ok' => false, 'pesan' => 'Data permintaan tidak valid.']);

$aksi = (string)($input['aksi'] ?? '');
$email = strtolower(trim((string)($input['email'] ?? '')));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jawab(400, ['ok' => false, 'pesan' => 'Email pengguna tidak valid.']);
}
$idUser = cariPengguna($koneksi, $email);
if (!$idUser) jawab(404, ['ok' => false, 'pesan' => 'Akun pengguna tidak ditemukan.']);

try {
    if ($aksi === 'simpan') {
        $jenis = (string)($input['jenis_aktivitas'] ?? '');
        if (!in_array($jenis, ['cari', 'unduh'], true)) {
            jawab(422, ['ok' => false, 'pesan' => 'Jenis aktivitas tidak dikenal.']);
        }

        $platformInput = strtolower(trim((string)($input['platform'] ?? '')));
        // Simpan nilai huruf kecil karena CHECK constraint PostgreSQL
        // pada kolom platform hanya menerima: tiktok, instagram, youtube.
        $platformMap = [
            'tiktok' => 'tiktok',
            'instagram' => 'instagram',
            'youtube' => 'youtube'
        ];
        
        if (!isset($platformMap[$platformInput])) {
    jawab(422, [
        'ok' => false,
        'pesan' => 'Platform tidak dikenal.'
    ]);
}

$platform = $platformMap[$platformInput];

        $judul = trim((string)($input['judul'] ?? ''));
        $tautan = trim((string)($input['tautan'] ?? ''));
        $format = isset($input['format']) ? trim((string)$input['format']) : null;
        $ukuran = isset($input['ukuran']) ? trim((string)$input['ukuran']) : null;

    if ($tautan === '') {
    jawab(422, [
        'ok' => false,
        'pesan' => 'Tautan video tidak boleh kosong.'
    ]);
}

        $stmt = $koneksi->prepare(
            'INSERT INTO public.riwayat
             (id_user, jenis_aktivitas, platform, judul, tautan, format, ukuran, waktu)
             VALUES (:id_user, :jenis, :platform, :judul, :tautan, :format, :ukuran, NOW())
             RETURNING id_riwayat'
        );
        $stmt->execute([
            ':id_user' => $idUser,
            ':jenis' => $jenis,
            ':platform' => $platform,
            ':judul' => $judul !== '' ? $judul : null,
            ':tautan' => $tautan !== '' ? $tautan : null,
            ':format' => $format !== '' ? $format : null,
            ':ukuran' => $ukuran !== '' ? $ukuran : null
        ]);
        jawab(201, ['ok' => true, 'id_riwayat' => (int)$stmt->fetchColumn()]);
    }

    if ($aksi === 'hapus') {
        $idRiwayat = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$idRiwayat) jawab(422, ['ok' => false, 'pesan' => 'ID riwayat tidak valid.']);
        $stmt = $koneksi->prepare('DELETE FROM public.riwayat WHERE id_riwayat = :id AND id_user = :id_user');
        $stmt->execute([':id' => $idRiwayat, ':id_user' => $idUser]);
        jawab(200, ['ok' => true, 'terhapus' => $stmt->rowCount()]);
    }

    if ($aksi === 'hapus_semua') {
        $stmt = $koneksi->prepare('DELETE FROM public.riwayat WHERE id_user = :id_user');
        $stmt->execute([':id_user' => $idUser]);
        jawab(200, ['ok' => true, 'terhapus' => $stmt->rowCount()]);
    }

    jawab(400, ['ok' => false, 'pesan' => 'Aksi tidak dikenal.']);
} catch (PDOException $e) {
    error_log('Simpanin api/riwayat.php: ' . $e->getMessage());
    jawab(500, ['ok' => false, 'pesan' => 'Gagal memproses riwayat. Periksa batasan kolom dan struktur tabel riwayat.']);
}
