<?php
require __DIR__ . '/koneksi.php';

$username = 'admin';
$plain = 'admin123';
$hash = password_hash($plain, PASSWORD_DEFAULT);

// reset admin
$pdo->exec("DELETE FROM admin");
$pdo->prepare("INSERT INTO admin (username, password) VALUES (?, ?)")
    ->execute([$username, $hash]);

echo "OK. Admin dibuat.\n";
echo "username: {$username}\n";
echo "password: {$plain}\n";
echo "hash: {$hash}\n";
