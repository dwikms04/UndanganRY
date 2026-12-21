<?php
// RSVP API untuk undangan (MySQL / phpMyAdmin)
// Simpan file ini satu folder dengan index.html

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// ====== SESUAIKAN KONFIGURASI INI ======
$DB_HOST = 'localhost';
$DB_NAME = 'undangan_ratih_yogi';
$DB_USER = 'root';      // default XAMPP/Laragon
$DB_PASS = '';          // default XAMPP/Laragon biasanya kosong
// =======================================

function respond($code, $payload) {
  http_response_code($code);
  echo json_encode($payload, JSON_UNESCAPED_UNICODE);
  exit;
}

try {
  $pdo = new PDO(
    "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
    $DB_USER,
    $DB_PASS,
    [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]
  );
} catch (Throwable $e) {
  respond(500, ['ok' => false, 'error' => 'Koneksi database gagal.']);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
  $stmt = $pdo->query("SELECT id, name, status, message, created_at FROM rsvp ORDER BY created_at DESC, id DESC");
  $rows = $stmt->fetchAll();
  respond(200, ['ok' => true, 'data' => $rows]);
}

if ($method === 'POST') {
  $raw = file_get_contents('php://input');
  $input = json_decode($raw, true);
  if (!is_array($input)) {
    $input = $_POST;
  }

  $name = trim((string)($input['name'] ?? ''));
  $status = trim((string)($input['status'] ?? 'hadir'));
  $message = trim((string)($input['message'] ?? ''));

  // bersihkan karakter kontrol
  $name = preg_replace('/[<>$=%]/u', '', $name);
  $message = preg_replace('/[<>$=%]/u', '', $message);

  if ($name === '') {
    respond(422, ['ok' => false, 'error' => 'Nama wajib diisi.']);
  }
  if (!in_array($status, ['hadir', 'tidak', 'ragu'], true)) {
    $status = 'hadir';
  }

  // batasi panjang
  if (function_exists('mb_substr')) {
    $name = mb_substr($name, 0, 100);
    $message = mb_substr($message, 0, 300);
  } else {
    $name = substr($name, 0, 100);
    $message = substr($message, 0, 300);
  }

  $stmt = $pdo->prepare("INSERT INTO rsvp (name, status, message) VALUES (:name, :status, :message)");
  $stmt->execute([
    ':name' => $name,
    ':status' => $status,
    ':message' => ($message === '' ? null : $message),
  ]);

  respond(201, ['ok' => true, 'id' => (int)$pdo->lastInsertId()]);
}

respond(405, ['ok' => false, 'error' => 'Method tidak diizinkan.']);
