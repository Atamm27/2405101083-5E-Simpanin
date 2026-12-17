<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function kirimJson(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    kirimJson(405, ['ok' => false, 'pesan' => 'Metode permintaan tidak diizinkan.']);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    kirimJson(400, ['ok' => false, 'pesan' => 'Data pendaftaran tidak valid.']);
}

$nama = trim((string)($input['nama'] ?? ''));
$email = strtolower(trim((string)($input['email'] ?? '')));
$sandi = (string)($input['sandi'] ?? '');

if (mb_strlen($nama) < 3) {
    kirimJson(422, ['ok' => false, 'pesan' => 'Nama minimal 3 karakter.']);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    kirimJson(422, ['ok' => false, 'pesan' => 'Alamat email tidak valid.']);
}
if (strlen($sandi) < 8 || !preg_match('/[A-Za-z]/', $sandi) || !preg_match('/\d/', $sandi)) {
    kirimJson(422, ['ok' => false, 'pesan' => 'Kata sandi minimal 8 karakter dan harus mengandung huruf serta angka.']);
}

try {
    require_once __DIR__ . '/../includes/koneksi.php';

    // password_hash membuat salt kriptografis sendiri. Kolom salt lama tetap diisi
    // string kosong karena skema tabel users saat ini mensyaratkannya NOT NULL.
    $hash = password_hash($sandi, PASSWORD_DEFAULT);

    $sql = 'INSERT INTO public.users (nama, email, password_hash, salt, created_at)
            VALUES (:nama, :email, :password_hash, :salt, NOW())
            RETURNING id_user, nama, email, created_at';
    $stmt = $koneksi->prepare($sql);
    $stmt->execute([
        ':nama' => $nama,
        ':email' => $email,
        ':password_hash' => $hash,
        ':salt' => ''
    ]);

    $pengguna = $stmt->fetch(PDO::FETCH_ASSOC);
    kirimJson(201, ['ok' => true, 'pesan' => 'Akun berhasil dibuat.', 'pengguna' => $pengguna]);

} catch (PDOException $e) {
    // PostgreSQL unique_violation: email sudah terdaftar.
    if ($e->getCode() === '23505') {
        kirimJson(409, ['ok' => false, 'pesan' => 'Email ini sudah terdaftar. Silakan gunakan email lain.']);
    }

    error_log('Simpanin daftar.php: ' . $e->getMessage());
    kirimJson(500, ['ok' => false, 'pesan' => 'Terjadi kesalahan saat menyimpan akun ke database. Periksa koneksi dan struktur tabel users.']);
}
