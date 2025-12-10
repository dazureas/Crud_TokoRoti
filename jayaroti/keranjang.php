<?php
require __DIR__ . '/koneksi.php';
require __DIR__ . '/header.php';

$cart = $_SESSION['cart'] ?? [];
if (!is_array($cart)) $cart = [];

// Update qty / hapus item
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_cart') {
  $newQty = $_POST['qty'] ?? [];
  if (is_array($newQty)) {
    foreach ($newQty as $kode => $qty) {
      $kode = (string)$kode;
      $qty = (int)$qty;
      if (isset($cart[$kode])) {
        if ($qty <= 0) {
          unset($cart[$kode]);
        } else {
          $cart[$kode]['qty'] = min(999, $qty);
        }
      }
    }
    $_SESSION['cart'] = $cart;
    $_SESSION['flash'] = 'Keranjang diperbarui.';
  }
  redirect('keranjang.php');
}

// Proses checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'checkout') {
  if (empty($cart)) {
    $_SESSION['flash'] = 'Keranjang masih kosong.';
    redirect('keranjang.php');
  }

  $nama   = trim((string)($_POST['nama'] ?? ''));
  $hp     = trim((string)($_POST['hp'] ?? ''));
  $alamat = trim((string)($_POST['alamat'] ?? ''));
  $kota   = trim((string)($_POST['kota'] ?? ''));

  if ($nama === '' || $hp === '' || $alamat === '' || $kota === '') {
    $_SESSION['flash'] = 'Mohon lengkapi Nama, No HP (WA), Alamat, dan Kota.';
    redirect('keranjang.php');
  }

  // Simpan No HP ke kolom kode_customer sesuai request dosen
  $kode_customer = $hp;

  // Generate invoice (unik)
  $invoice = 'INV' . date('YmdHis') . random_int(10, 99);

  try {
    $pdo->beginTransaction();

    $ins = $pdo->prepare("
      INSERT INTO produksi
        (invoice, kode_customer, kode_produk, nama_produk, qty, harga, status, tanggal,
         provinsi, kota, alamat, kode_pos, terima, tolak, cek)
      VALUES
        (:invoice, :kode_customer, :kode_produk, :nama_produk, :qty, :harga, :status, :tanggal,
         :provinsi, :kota, :alamat, :kode_pos, :terima, :tolak, :cek)
    ");

    $today = date('Y-m-d');
    foreach ($cart as $it) {
      $ins->execute([
        ':invoice' => $invoice,
        ':kode_customer' => $kode_customer,
        ':kode_produk' => (string)$it['kode_produk'],
        ':nama_produk' => (string)$it['nama'],
        ':qty' => (int)$it['qty'],
        ':harga' => (int)$it['harga'],
        ':status' => 'Pesanan Baru',
        ':tanggal' => $today,

        // kolom tambahan (NOT NULL pada SQL dump)
        ':provinsi' => '',
        ':kota' => $kota,
        ':alamat' => $alamat,
        ':kode_pos' => '',
        ':terima' => '0',
        ':tolak' => '0',
        ':cek' => 0,
      ]);
    }

    $pdo->commit();

    // Kosongkan cart
    unset($_SESSION['cart']);

    $_SESSION['flash'] = "Checkout berhasil! Invoice: {$invoice}. Simpan No HP untuk cek status.";
    redirect('riwayat.php?hp=' . urlencode($hp));
  } catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $_SESSION['flash'] = 'Checkout gagal: ' . $e->getMessage();
    redirect('keranjang.php');
  }
}

$total = 0;
foreach ($cart as $it) {
  $total += ((int)$it['harga'] * (int)$it['qty']);
}
?>

<h2 style="font-family:'DM Serif Text',serif;margin:10px 0 14px;">Keranjang</h2>

<?php if (empty($cart)): ?>
  <div class="card2">
    Keranjang masih kosong. <a href="index.php">Kembali belanja</a>.
  </div>
</div></body></html>
<?php exit; ?>
<?php endif; ?>

<form method="post" class="card2">
  <input type="hidden" name="action" value="update_cart">
  <table>
    <thead>
      <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th style="width:120px">Qty</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($cart as $it): ?>
        <?php
          $imgPath = 'image/' . basename((string)$it['image']);
          $sub = (int)$it['harga'] * (int)$it['qty'];
        ?>
        <tr>
          <td>
            <div style="display:flex;gap:10px;align-items:center">
              <img src="<?= h($imgPath) ?>" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:10px;border:1px solid #eee"
                   onerror="this.style.display='none'">
              <div>
                <div style="font-weight:700"><?= h((string)$it['nama']) ?></div>
                <div class="muted" style="font-size:12px"><?= h((string)$it['kode_produk']) ?></div>
              </div>
            </div>
          </td>
          <td><?= rupiah((int)$it['harga']) ?></td>
          <td>
            <input type="number" name="qty[<?= h((string)$it['kode_produk']) ?>]" min="0" value="<?= (int)$it['qty'] ?>" style="width:100%">
            <div class="muted" style="font-size:12px;margin-top:6px">0 = hapus</div>
          </td>
          <td><?= rupiah($sub) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="3" style="text-align:right">Total</th>
        <th><?= rupiah($total) ?></th>
      </tr>
    </tfoot>
  </table>

  <div style="margin-top:12px;display:flex;gap:10px">
    <button class="btn" type="submit">Update Keranjang</button>
    <a class="btn btn-ghost" href="index.php">Tambah Produk</a>
  </div>
</form>

<h2 style="font-family:'DM Serif Text',serif;margin:18px 0 14px;">Checkout (Tanpa Login)</h2>

<form method="post" class="card2">
  <input type="hidden" name="action" value="checkout">

  <div class="field">
    <label>Nama</label>
    <input type="text" name="nama" required>
  </div>

  <div class="field">
    <label>No HP (WhatsApp) — disimpan ke kolom <code>kode_customer</code></label>
    <input type="text" name="hp" required placeholder="contoh: 08123456789">
  </div>

  <div class="field">
    <label>Kota</label>
    <input type="text" name="kota" required>
  </div>

  <div class="field">
    <label>Alamat Lengkap</label>
    <textarea name="alamat" rows="3" required></textarea>
  </div>

  <button class="btn" type="submit">Buat Pesanan</button>
</form>

</div></body></html>
