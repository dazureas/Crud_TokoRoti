<?php
require __DIR__ . '/../koneksi.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim((string)($_POST['username'] ?? ''));
  $password = (string)($_POST['password'] ?? '');

  $stmt = $pdo->prepare("SELECT id, username, password FROM admin WHERE username = ? LIMIT 1");
  $stmt->execute([$username]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$row) {
    $error = 'Username tidak ditemukan.';
  } else {
    // Debug kuat: kalau password_verify false, tampilkan hash yang kebaca (biar ketahuan DB salah)
    $hashDb = (string)$row['password'];

    if (password_verify($password, $hashDb)) {
      $_SESSION['admin_logged_in'] = true;
      $_SESSION['admin_id'] = (int)$row['id'];
      $_SESSION['admin_username'] = (string)$row['username'];
      header('Location: index.php');
      exit;
    } else {
      $error = "Password salah. (Hash di DB terbaca: {$hashDb})";
    }
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login</title>
  <style>
    body{font-family:system-ui;margin:0;background:#f6f6f6}
    .wrap{max-width:420px;margin:8vh auto;background:#fff;padding:18px;border-radius:14px}
    .field{display:flex;flex-direction:column;gap:6px;margin:10px 0}
    input{padding:10px 12px;border:1px solid #ddd;border-radius:10px}
    button{padding:10px 12px;border:0;border-radius:10px;background:#611319;color:#fde3a0;font-weight:800;cursor:pointer;width:100%}
    .err{background:#ffe6e6;color:#b00020;padding:10px 12px;border-radius:10px;margin:10px 0;word-break:break-all}
  </style>
</head>
<body>
  <div class="wrap">
    <h2>Admin Login</h2>
    <?php if ($error): ?><div class="err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <form method="post">
      <div class="field">
        <label>Username</label>
        <input name="username" required>
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <button type="submit">Masuk</button>
    </form>
  </div>
</body>
</html>
