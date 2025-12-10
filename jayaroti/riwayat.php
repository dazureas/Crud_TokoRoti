<?php
require __DIR__ . '/koneksi.php';
require __DIR__ . '/header.php';

$hp = trim((string)($_GET['hp'] ?? $_POST['hp'] ?? ''));
$rows = [];
$grouped = [];

if ($hp !== '') {
  // Ambil pesanan berdasarkan kode_customer (yang kita isi No HP)
  $stmt = $pdo->prepare("
    SELECT invoice, kode_customer, status, tanggal, kota, alamat,
           nama_produk, qty, harga
    FROM produksi
    WHERE kode_customer = ?
    ORDER BY tanggal DESC, id_order DESC
  ");
  $stmt->execute([$hp]);
  $rows = $stmt->fetchAll();

  // Group per invoice
  foreach ($rows as $r) {
    $inv = (string)$r['invoice'];
    if (!isset($grouped[$inv])) {
      $grouped[$inv] = [
        'invoice' => $inv,
        'tanggal' => (string)$r['tanggal'],
        'status' => (string)$r['status'],
        'kota' => (string)$r['kota'],
        'alamat' => (string)$r['alamat'],
        'items' => [],
        'total' => 0,
      ];
    }
    $sub = (int)$r['harga'] * (int)$r['qty'];
    $grouped[$inv]['items'][] = [
      'nama_produk' => (string)$r['nama_produk'],
      'qty' => (int)$r['qty'],
      'harga' => (int)$r['harga'],
      'subtotal' => $sub,
    ];
    $grouped[$inv]['total'] += $sub;

    // status: ambil yang terakhir terbaca (cukup untuk tugas dosen)
    $grouped[$inv]['status'] = (string)$r['status'];
  }
}
?>

<h2 style="font-family:'DM Serif Text',serif;margin:10px 0 14px;">Cek Riwayat Pesanan</h2>

<form method="get" class="card2">
  <div class="field">
    <label>Masukkan No HP (WA)</label>
    <input type="text" name="hp" value="<?= h($hp) ?>" placeholder="contoh: 08123456789" required>
  </div>
  <button class="btn" type="submit">Cari</button>
</form>

<?php if ($hp !== ''): ?>
  <h3 style="margin:16px 0 10px">Hasil untuk: <span style="color:#611319"><?= h($hp) ?></span></h3>

  <?php if (!$grouped): ?>
    <div class="card2">Belum ada pesanan ditemukan untuk No HP ini.</div>
  <?php else: ?>
    <?php foreach ($grouped as $inv => $data): ?>
      <div class="card2" style="margin:12px 0">
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap">
          <div>
            <div style="font-weight:800">Invoice: <?= h($data['invoice']) ?></div>
            <div class="muted">Tanggal: <?= h($data['tanggal']) ?></div>
          </div>
          <div>
            <div style="font-weight:800;color:#611319">Status: <?= h($data['status']) ?></div>
            <div class="muted"><?= h($data['kota']) ?> — <?= h($data['alamat']) ?></div>
          </div>
        </div>

        <div style="margin-top:10px">
          <table>
            <thead>
              <tr>
                <th>Produk</th>
                <th style="width:80px">Qty</th>
                <th style="width:140px">Harga</th>
                <th style="width:140px">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($data['items'] as $it): ?>
                <tr>
                  <td><?= h($it['nama_produk']) ?></td>
                  <td><?= (int)$it['qty'] ?></td>
                  <td><?= rupiah((int)$it['harga']) ?></td>
                  <td><?= rupiah((int)$it['subtotal']) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <th colspan="3" style="text-align:right">Total</th>
                <th><?= rupiah((int)$data['total']) ?></th>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
<?php endif; ?>

</div></body></html>
