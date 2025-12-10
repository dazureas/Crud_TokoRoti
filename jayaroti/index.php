<?php
require __DIR__ . '/koneksi.php';
require __DIR__ . '/header.php';

function productImageUrl(string $dbImage): string {
  $file = basename(trim($dbImage));
  if ($file === '') return 'https://via.placeholder.com/600x400?text=No+Image';

  $disk = __DIR__ . '/image/' . $file;
  if (!is_file($disk)) {
    return 'https://via.placeholder.com/600x400?text=No+Image';
  }
  return 'image/' . rawurlencode($file);
}

$q = trim((string)($_GET['q'] ?? ''));
$page = (int)($_GET['page'] ?? 1);
if ($page < 1) $page = 1;

$perPage = 12;
$offset = ($page - 1) * $perPage;

$where = '';
$params = [];

if ($q !== '') {
  $where = "WHERE kode_produk LIKE ? OR nama LIKE ?";
  $params[] = "%{$q}%";
  $params[] = "%{$q}%";
}

$stmtCount = $pdo->prepare("SELECT COUNT(*) FROM produk $where");
$stmtCount->execute($params);
$totalRows = (int)$stmtCount->fetchColumn();
$totalPages = max(1, (int)ceil($totalRows / $perPage));
if ($page > $totalPages) $page = $totalPages;

$sql = "SELECT kode_produk, nama, image, harga, deskripsi
        FROM produk
        $where
        ORDER BY kode_produk ASC
        LIMIT $perPage OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<h2 style="font-family:'DM Serif Text',serif;margin:10px 0 6px;">Daftar Produk</h2>
<p class="muted" style="margin:0 0 14px;">
  Pilih quantity tiap produk, lalu klik “Tambah ke Keranjang”.
</p>

<div class="card2" style="margin-bottom:14px;">
  <form method="get" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin:0;">
    <input type="text" name="q" value="<?= h($q) ?>" placeholder="Cari produk (kode / nama)..." style="flex:1;min-width:220px">
    <button class="btn" type="submit">Cari</button>
    <?php if ($q !== ''): ?>
      <a class="btn btn-ghost" href="index.php">Reset</a>
    <?php endif; ?>
    <div class="muted" style="margin-left:auto">
      Total: <b><?= (int)$totalRows ?></b> produk
    </div>
  </form>
</div>

<?php if (!$products): ?>
  <div class="card2">Produk tidak ditemukan.</div>
  </div></body></html>
  <?php exit; ?>
<?php endif; ?>

<form method="post" action="proses_keranjang.php">
  <div class="grid">
    <?php foreach ($products as $row): ?>
      <?php $imgUrl = productImageUrl((string)$row['image']); ?>
      <div class="card2">
        <img class="product-img"
             src="<?= h($imgUrl) ?>"
             alt="<?= h((string)$row['nama']) ?>"
             loading="lazy">

        <div style="margin-top:10px;display:flex;justify-content:space-between;gap:10px;align-items:flex-start">
          <div>
            <div style="font-weight:800"><?= h((string)$row['nama']) ?></div>
            <div class="muted" style="font-size:12px">Kode: <?= h((string)$row['kode_produk']) ?></div>
            <div style="color:#611319;font-weight:800;margin-top:4px"><?= rupiah((int)$row['harga']) ?></div>
          </div>

          <div style="text-align:right">
            <label class="muted" style="font-size:12px;display:block;margin-bottom:6px">Qty</label>
            <input type="number"
                   name="qty[<?= h((string)$row['kode_produk']) ?>]"
                   min="0"
                   value="0"
                   style="width:90px">
          </div>
        </div>

        <?php if (!empty(trim((string)$row['deskripsi']))): ?>
          <div class="muted" style="margin-top:10px;font-size:13px;white-space:pre-wrap;line-height:1.35">
            <?= h(trim((string)$row['deskripsi'])) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>

  <div style="margin-top:16px;display:flex;gap:10px;align-items:center;flex-wrap:wrap">
    <button class="btn" type="submit">Tambah ke Keranjang</button>
    <a class="btn btn-ghost" href="keranjang.php">Lihat Keranjang</a>

    <div style="margin-left:auto;display:flex;gap:8px;align-items:center;flex-wrap:wrap">
      <?php
        $base = 'index.php' . ($q !== '' ? '?q=' . urlencode($q) . '&' : '?');
        $prev = max(1, $page - 1);
        $next = min($totalPages, $page + 1);
      ?>
      <a class="btn btn-ghost" href="<?= h($base . 'page=' . $prev) ?>">‹ Prev</a>
      <div class="muted">Halaman <b><?= (int)$page ?></b> / <b><?= (int)$totalPages ?></b></div>
      <a class="btn btn-ghost" href="<?= h($base . 'page=' . $next) ?>">Next ›</a>
    </div>
  </div>
</form>

</div></body></html>
