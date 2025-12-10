<?php
// koneksi.php - MAMP (MacOS)
declare(strict_types=1);

$DB_HOST = 'localhost';
$DB_NAME = 'roti';
$DB_USER = 'root';
$DB_PASS = 'root';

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
  http_response_code(500);
  exit('Koneksi DB gagal: ' . htmlspecialchars($e->getMessage()));
}

if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

function h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

function rupiah(int|float $n): string {
  return 'Rp ' . number_format((float)$n, 0, ',', '.');
}

function redirect(string $to): never {
  header("Location: {$to}");
  exit;
}
