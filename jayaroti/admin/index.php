<?php
require __DIR__ . '/../koneksi.php';

if (empty($_SESSION['admin_logged_in'])) {
  redirect('login.php');
}

// Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
  unset($_SESSION['admin_logged_in'], $_SESSION['admin_username']);
  redirect('login.php');
}

// Hapus produk
if (isset($_GET['delete'])) {
  $kode = trim((string)$_GET['delete']);
  if ($kode !== '') {
    // ambil file gambar untuk dihapus (optional)
    $st = $pdo->prepare("SELECT image FROM produk WHERE kode_produk = ?");
    $st->execute([$kode]);
    $img = $st->fetchColumn();
    $imgBase = $img ? basename((string)$img) : '';
    $pdo->prepare("DELETE FROM produk WHERE kode_produk = ?")->execute([$kode]);

    if ($imgBase !== '') {
      $path = __DIR__ . '/../image/' . $imgBase;
      if (is_file($path)) @unlink($path);
    }
    $_SESSION['flash'] = "Produk {$kode} berhasil dihapus.";
  }
  redirect('index.php');
}

// Edit produk (di halaman ini agar tidak perlu file tambahan)
$editKode = isset($_GET['edit']) ? trim((string)$_GET['edit']) : '';
$editRow = null;

if ($editKode !== '') {
  $st = $pdo->prepare("SELECT * FROM produk WHERE kode_produk = ?");
  $st->execute([$editKode]);
  $editRow = $st->fetch();
  if (!$editRow) {
    $_SESSION['flash'] = "Produk {$editKode} tidak ditemukan.";
    redirect('index.php');
  }
}

// Proses update edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_produk') {
  $kode = trim((string)($_POST['kode_produk'] ?? ''));
  $nama = trim((string)($_POST['nama'] ?? ''));
  $harga = (int)($_POST['harga'] ?? 0);
  $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));

  if ($kode === '' || $nama === '' || $harga <= 0) {
    $_SESSION['flash'] = 'Kode, Nama, dan Harga wajib valid.';
    redirect('index.php?edit=' . urlencode($kode));
  }

  // handle upload (optional)
  $newImageName = null;
  if (!empty($_FILES['image']['name'])) {
    if (!is_dir(__DIR__ . '/../image')) {
      @mkdir(__DIR__ . '/../image', 0775, true);
    }

    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp','gif'];
    if (!in_array($ext, $allowed, true)) {
      $_SESSION['flash'] = 'Format gambar tidak didukung. (jpg/jpeg/png/webp/gif)';
      redirect('index.php?edit=' . urlencode($kode));
    }

    $newImageName = bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = __DIR__ . '/../image/' . $newImageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
      $_SESSION['flash'] = 'Upload gambar gagal.';
      redirect('index.php?edit=' . urlencode($kode));
    }
  }

  // update db
  if ($newImageName !== null) {
    // hapus gambar lama
    $st = $pdo->prepare("SELECT image FROM produk WHERE kode_produk=?");
    $st->execute([$kode]);
    $old = $st->fetchColumn();
    $oldBase = $old ? basename((string)$old) : '';
    if ($oldBase !== '') {
      $oldPath = __DIR__ . '/../image/' . $oldBase;
      if (is_file($oldPath)) @unlink($oldPath);
    }

    $pdo->prepare("UPDATE produk SET nama=?, harga=?, deskripsi=?, image=? WHERE kode_produk=?")
        ->execute([$nama, $harga, $deskripsi, $newImageName, $kode]);
  } else {
    $pdo->prepare("UPDATE produk SET nama=?, harga=?, deskripsi=? WHERE kode_produk=?")
        ->execute([$nama, $harga, $deskripsi, $kode]);
  }

  $_SESSION['flash'] = "Produk {$kode} berhasil diperbarui.";
  redirect('index.php');
}

// Ambil semua produk
$products = $pdo->query("SELECT kode_produk, nama, image, harga, deskripsi FROM produk ORDER BY kode_produk ASC")->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin - Produk</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;margin:0;background:#f6f6f6}
    .top{background:#611319;color:#fde3a0;padding:14px 16px;display:flex;justify-content:space-between;align-items:center}
    .top a{color:#fde3a0;text-decoration:none;font-weight:700}
    .wrap{max-width:1100px;margin:0 auto;padding:16px}
    .flash{background:#fde3a0;color:#611319;padding:10px 12px;border-radius:12px;margin:10px 0}
    .card{background:#fff;border-radius:16px;padding:14px;box-shadow:0 10px 30px rgba(0,0,0,.06);margin:12px 0}
    table{width:100%;border-collapse:collapse}
    th,td{padding:10px;border-bottom:1px solid #eee;text-align:left;vertical-align:top}
    .btn{display:inline-block;padding:9px 12px;border-radius:10px;background:#611319;color:#fde3a0;text-decoration:none;border:0;cursor:pointer}
    .btn:hover{opacity:.92}
    .btn-ghost{background:transparent;color:#611319;border:1px solid #611319}
    .btn-danger{background:#b00020}
    input,textarea{padding:10px 12px;border-radius:10px;border:1px solid #ddd;width:100%}
    .grid2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    @media(max-width:700px){.grid2{grid-template-columns:1fr}}
    img.thumb{width:56px;height:56px;object-fit:cover;border-radius:10px;border:1px solid #eee;background:#fafafa}
  </style>
</head>
<body>
  <div class="top">
    <div><strong>Admin Jaya Bakery</strong> <span style="opacity:.8">(@<?= h((string)($_SESSION['admin_username'] ?? 'admin')) ?>)</span></div>
    <div style="display:flex;gap:10px;align-items:center">
      <a class="btn btn-ghost" href="pesanan.php" style="border-color:#fde3a0;color:#fde3a0">Kelola Pesanan</a>
      <a class="btn btn-ghost" href="../index.php" style="border-color:#fde3a0;color:#fde3a0">Lihat Website</a>
      <a class="btn btn-danger" href="?action=logout">Logout</a>
    </div>
  </div>

  <div class="wrap">
    <?php if (!empty($_SESSION['flash'])): ?>
      <div class="flash"><?= h((string)$_SESSION['flash']) ?></div>
      <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <div class="card">
      <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
        <h2 style="margin:0">Dashboard Produk</h2>
        <a class="btn" href="tambah_produk.php">+ Tambah Produk</a>
      </div>
      <div style="overflow:auto;margin-top:10px">
        <table>
          <thead>
            <tr>
              <th>Gambar</th>
              <th>Kode</th>
              <th>Nama</th>
              <th>Harga</th>
              <th style="width:220px">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($products as $p): ?>
              <?php $img = basename((string)$p['image']); ?>
              <tr>
                <td>
                  <img class="thumb" src="../image/<?= h($img) ?>" alt="" onerror="this.style.display='none'">
                </td>
                <td><?= h((string)$p['kode_produk']) ?></td>
                <td><?= h((string)$p['nama']) ?></td>
                <td><?= rupiah((int)$p['harga']) ?></td>
                <td>
                  <a class="btn btn-ghost" href="?edit=<?= h((string)$p['kode_produk']) ?>">Edit</a>
                  <a class="btn btn-danger"
                     href="?delete=<?= h((string)$p['kode_produk']) ?>"
                     onclick="return confirm('Hapus produk <?= h((string)$p['kode_produk']) ?>?')">Hapus</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <?php if ($editRow): ?>
      <div class="card">
        <h3 style="margin-top:0">Edit Produk: <?= h((string)$editRow['kode_produk']) ?></h3>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="update_produk">
          <div class="grid2">
            <div>
              <label>Kode Produk (tidak bisa diubah)</label>
              <input type="text" name="kode_produk" value="<?= h((string)$editRow['kode_produk']) ?>" readonly>
            </div>
            <div>
              <label>Nama</label>
              <input type="text" name="nama" value="<?= h((string)$editRow['nama']) ?>" required>
            </div>
            <div>
              <label>Harga</label>
              <input type="number" name="harga" min="1" value="<?= (int)$editRow['harga'] ?>" required>
            </div>
            <div>
              <label>Gambar (kosongkan jika tidak ganti)</label>
              <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif">
              <div style="margin-top:8px;opacity:.8;font-size:12px">
                Saat ini: <?= h(basename((string)$editRow['image'])) ?>
              </div>
            </div>
          </div>

          <div style="margin-top:10px">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="4"><?= h((string)$editRow['deskripsi']) ?></textarea>
          </div>

          <div style="margin-top:12px;display:flex;gap:10px;flex-wrap:wrap">
            <button class="btn" type="submit">Simpan Perubahan</button>
            <a class="btn btn-ghost" href="index.php">Batal</a>
          </div>
        </form>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
