<?php
require __DIR__ . '/../koneksi.php';

if (empty($_SESSION['admin_logged_in'])) {
  redirect('login.php');
}

// Update status per invoice
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
  $invoice = trim((string)($_POST['invoice'] ?? ''));
  $status  = trim((string)($_POST['status'] ?? ''));

  if ($invoice !== '' && $status !== '') {
    $stmt = $pdo->prepare("UPDATE produksi SET status = ? WHERE invoice = ?");
    $stmt->execute([$status, $invoice]);
    $_SESSION['flash'] = "Status invoice {$invoice} berhasil diubah menjadi '{$status}'.";
  }
  redirect('pesanan.php');
}

// Ambil pesanan, group per invoice
$rows = $pdo->query("
  SELECT invoice,
         kode_customer,
         MAX(tanggal) AS tanggal,
         MAX(status) AS status,
         MAX(kota) AS kota,
         MAX(alamat) AS alamat,
         SUM(qty * harga) AS total
  FROM produksi
  GROUP BY invoice, kode_customer
  ORDER BY MAX(tanggal) DESC, invoice DESC
")->fetchAll();

// Untuk detail items per invoice (ditampilkan saat klik)
$detailInvoice = isset($_GET['invoice']) ? trim((string)$_GET['invoice']) : '';
$detailItems = [];
if ($detailInvoice !== '') {
  $st = $pdo->prepare("SELECT kode_produk, nama_produk, qty, harga, status, tanggal, kota, alamat, kode_customer
                       FROM produksi WHERE invoice = ? ORDER BY id_order ASC");
  $st->execute([$detailInvoice]);
  $detailItems = $st->fetchAll();
}

$allowedStatuses = [
  'Pesanan Baru',
  'Diproses',
  'Dikirim',
  'Selesai',
  'Dibatalkan'
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin - Pesanan</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;margin:0;background:#f6f6f6}
    .top{background:#611319;color:#fde3a0;padding:14px 16px;display:flex;justify-content:space-between;align-items:center}
    .top a{color:#fde3a0;text-decoration:none;font-weight:700}
    .wrap{max-width:1200px;margin:0 auto;padding:16px}
    .flash{background:#fde3a0;color:#611319;padding:10px 12px;border-radius:12px;margin:10px 0}
    .card{background:#fff;border-radius:16px;padding:14px;box-shadow:0 10px 30px rgba(0,0,0,.06);margin:12px 0}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left;vertical-align:top}
    .btn{display:inline-block;padding:9px 12px;border-radius:10px;background:#611319;color:#fde3a0;text-decoration:none;border:0;cursor:pointer}
    .btn:hover{opacity:.92}
    select{padding:8px 10px;border-radius:10px;border:1px solid #ddd}
    .muted{color:#666}
  </style>
</head>
<body>
  <div class="top">
    <div><strong>Kelola Pesanan</strong></div>
    <div style="display:flex;gap:10px;align-items:center">
      <a class="btn" href="index.php">← Produk</a>
      <a class="btn" href="../index.php">Website</a>
    </div>
  </div>

  <div class="wrap">
    <?php if (!empty($_SESSION['flash'])): ?>
      <div class="flash"><?= h((string)$_SESSION['flash']) ?></div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <div class="card">
      <h2 style="margin:0 0 10px">Daftar Pesanan (per Invoice)</h2>
      <div style="overflow:auto">
        <table>
          <thead>
            <tr>
              <th>Invoice</th>
              <th>No HP (kode_customer)</th>
              <th>Tanggal</th>
              <th>Alamat</th>
              <th>Total</th>
              <th>Status</th>
              <th style="width:320px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $r): ?>
              <tr>
                <td><a href="?invoice=<?= h((string)$r['invoice']) ?>"><?= h((string)$r['invoice']) ?></a></td>
                <td><?= h((string)$r['kode_customer']) ?></td>
                <td><?= h((string)$r['tanggal']) ?></td>
                <td>
                  <div style="font-weight:700"><?= h((string)$r['kota']) ?></div>
                  <div class="muted"><?= h((string)$r['alamat']) ?></div>
                </td>
                <td><?= rupiah((int)$r['total']) ?></td>
                <td style="font-weight:800;color:#611319"><?= h((string)$r['status']) ?></td>
                <td>
                  <form method="post" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="invoice" value="<?= h((string)$r['invoice']) ?>">
                    <select name="status" required>
                      <?php foreach ($allowedStatuses as $s): ?>
                        <option value="<?= h($s) ?>" <?= ((string)$r['status'] === $s ? 'selected' : '') ?>>
                          <?= h($s) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button class="btn" type="submit">Ubah</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
              <tr><td colspan="7" class="muted">Belum ada pesanan.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php if ($detailInvoice !== ''): ?>
      <div class="card">
        <h3 style="margin:0 0 10px">Detail Invoice: <?= h($detailInvoice) ?></h3>
        <?php if (!$detailItems): ?>
          <div class="muted">Tidak ada item untuk invoice ini.</div>
        <?php else: ?>
          <?php
            $meta = $detailItems[0];
            $sum = 0;
          ?>
          <div class="muted" style="margin-bottom:10px">
            No HP: <strong><?= h((string)$meta['kode_customer']) ?></strong> |
            Tanggal: <strong><?= h((string)$meta['tanggal']) ?></strong> |
            Status: <strong><?= h((string)$meta['status']) ?></strong><br>
            <?= h((string)$meta['kota']) ?> — <?= h((string)$meta['alamat']) ?>
          </div>
          <table>
            <thead>
              <tr>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th style="width:80px">Qty</th>
                <th style="width:140px">Harga</th>
                <th style="width:140px">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($detailItems as $it): ?>
                <?php $sub = (int)$it['qty'] * (int)$it['harga']; $sum += $sub; ?>
                <tr>
                  <td><?= h((string)$it['kode_produk']) ?></td>
                  <td><?= h((string)$it['nama_produk']) ?></td>
                  <td><?= (int)$it['qty'] ?></td>
                  <td><?= rupiah((int)$it['harga']) ?></td>
                  <td><?= rupiah($sub) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <th colspan="4" style="text-align:right">Total</th>
                <th><?= rupiah($sum) ?></th>
              </tr>
            </tfoot>
          </table>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
