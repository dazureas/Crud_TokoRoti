<?php
// header.php (User)
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $it) {
    $cartCount += (int)($it['qty'] ?? 0);
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Jaya Bakery</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=DM+Serif+Text&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <style>
    .container{max-width:1200px;margin:0 auto;padding:16px;}
    .nav-simple{display:flex;gap:14px;align-items:center;justify-content:space-between;padding:14px 16px;background:#611319;color:#fde3a0;}
    .nav-simple a{color:#fde3a0;text-decoration:none;font-weight:600}
    .nav-simple a:hover{color:#fff}
    .badge{display:inline-block;min-width:22px;padding:2px 8px;border-radius:999px;background:#fde3a0;color:#611319;font-weight:700;font-size:12px}
    .flash{margin:12px 0;padding:10px 12px;border-radius:10px;background:#fde3a0;color:#611319}
    .btn{display:inline-block;padding:10px 14px;border-radius:10px;border:0;background:#611319;color:#fde3a0;cursor:pointer;text-decoration:none}
    .btn:hover{opacity:.92}
    .btn-ghost{background:transparent;color:#611319;border:1px solid #611319}
    .card2{border:1px solid #eee;border-radius:16px;padding:14px;background:#fff;box-shadow:0 6px 18px rgba(0,0,0,.06)}
    .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
    @media(max-width:900px){.grid{grid-template-columns:repeat(2,1fr)}}
    @media(max-width:520px){.grid{grid-template-columns:1fr}}
    .product-img{width:100%;height:180px;object-fit:cover;border-radius:12px;border:1px solid #f0f0f0;background:#fafafa}
    .row{display:flex;gap:10px;flex-wrap:wrap}
    .field{display:flex;flex-direction:column;gap:6px;margin:8px 0}
    input,textarea,select{padding:10px 12px;border-radius:10px;border:1px solid #ddd;outline:none}
    input:focus,textarea:focus{border-color:#611319}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left;vertical-align:top}
    .muted{color:#666}
  </style>
</head>
<body>
  <div class="nav-simple">
    <div style="display:flex;gap:12px;align-items:center">
      <strong style="font-family:'DM Serif Text',serif;font-size:20px;">Jaya Bakery</strong>
      <a href="index.php">Produk</a>
      <a href="riwayat.php">Cek Riwayat</a>
    </div>
    <div style="display:flex;gap:10px;align-items:center">
      <a href="keranjang.php">Keranjang <span class="badge"><?= (int)$cartCount ?></span></a>
      <a href="admin/login.php" class="btn btn-ghost" style="border-color:#fde3a0;color:#fde3a0">Admin</a>
    </div>
  </div>
  <div class="container">
    <?php if (!empty($_SESSION['flash'])): ?>
      <div class="flash"><?= h((string)$_SESSION['flash']) ?></div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
