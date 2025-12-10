<?php
require __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect('index.php');
}

$qtyInput = $_POST['qty'] ?? [];
if (!is_array($qtyInput)) {
  $_SESSION['flash'] = 'Input quantity tidak valid.';
  redirect('index.php');
}

// Filter hanya qty > 0 dan numeric
$itemsToAdd = [];
foreach ($qtyInput as $kode => $qty) {
  $kode = trim((string)$kode);
  $qty = (int)$qty;
  if ($kode !== '' && $qty > 0) {
    $itemsToAdd[$kode] = $qty;
  }
}

if (!$itemsToAdd) {
  $_SESSION['flash'] = 'Tidak ada produk yang dipilih (qty masih 0).';
  redirect('index.php');
}

// Ambil data produk sesuai kode yang dipilih
$placeholders = implode(',', array_fill(0, count($itemsToAdd), '?'));
$sql = "SELECT kode_produk, nama, image, harga FROM produk WHERE kode_produk IN ($placeholders)";
$stmt = $pdo->prepare($sql);
$stmt->execute(array_keys($itemsToAdd));
$products = $stmt->fetchAll();

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

// Masukkan ke cart session
foreach ($products as $p) {
  $kode = (string)$p['kode_produk'];
  $addQty = (int)$itemsToAdd[$kode];

  if (!isset($_SESSION['cart'][$kode])) {
    $_SESSION['cart'][$kode] = [
      'kode_produk' => $kode,
      'nama' => (string)$p['nama'],
      'image' => basename((string)$p['image']),
      'harga' => (int)$p['harga'],
      'qty' => 0,
    ];
  }

  $_SESSION['cart'][$kode]['qty'] += $addQty;

  // Batasi qty agar tidak “ngaco”
  if ($_SESSION['cart'][$kode]['qty'] > 999) {
    $_SESSION['cart'][$kode]['qty'] = 999;
  }
}

$_SESSION['flash'] = 'Produk berhasil ditambahkan ke keranjang.';
redirect('keranjang.php');
