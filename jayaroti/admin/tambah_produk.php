<?php
require __DIR__ . '/../koneksi.php';

if (empty($_SESSION['admin_logged_in'])) {
  redirect('login.php');
}

$error = '';

function nextKodeProduk(PDO $pdo): string {
  // format: P0001 dst (ambil max yang ada)
  $max = $pdo->query("SELECT MAX(kode_produk) FROM produk")->fetchColumn();
  if (!$max) return 'P0001';

  // Ambil angka dari Pxxxx
  $num = (int)preg_replace('/\D+/', '', (string)$max);
  $num++;
  return 'P' . str_pad((string)$num, 4, '0', STR_PAD_LEFT);
}

$kodeProduk = nextKodeProduk($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kodeProduk = trim((string)($_POST['kode_produk'] ?? $kodeProduk));
  $nama = trim((string)($_POST['nama'] ?? ''));
  $harga = (int)($_POST['harga'] ?? 0);
  $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));

  if ($kodeProduk === '' || $nama === '' || $harga <= 0) {
    $error = 'Kode, Nama, dan Harga wajib valid.';
  } elseif (empty($_FILES['image']['name'])) {
    $error = 'Gambar wajib diupload.';
  } else {
    if (!is_dir(__DIR__ . '/../image')) {
      @mkdir(__DIR__ . '/../image', 0775, true);
    }

    $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','webp','gif'];
    if (!in_array($ext, $allowed, true)) {
      $error = 'Format gambar tidak didukung. (jpg/jpeg/png/webp/gif)';
    } else {
      $imageName = bin2hex(random_bytes(8)) . '.' . $ext;
      $dest = __DIR__ . '/../image/' . $imageName;

      if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
        $error = 'Upload gambar gagal.';
      } else {
        try {
          $stmt = $pdo->prepare("INSERT INTO produk (kode_produk, nama, image, deskripsi, harga) VALUES (?, ?, ?, ?, ?)");
          $stmt->execute([$kodeProduk, $nama, $imageName, $deskripsi, $harga]);
          $_SESSION['flash'] = 'Produk berhasil ditambahkan.';
          redirect('index.php');
        } catch (Throwable $e) {
          // rollback file upload jika insert gagal
          if (is_file($dest)) @unlink($dest);
          $error = 'Gagal simpan produk: ' . $e->getMessage();
        }
      }
    }
  }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin - Tambah Produk</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;margin:0;background:#f6f6f6}
    .top{background:#611319;color:#fde3a0;padding:14px 16px;display:flex;justify-content:space-between;align-items:center}
    .top a{color:#fde3a0;text-decoration:none;font-weight:700}
    .wrap{max-width:760px;margin:0 auto;padding:16px}
    .card{background:#fff;border-radius:16px;padding:14px;box-shadow:0 10px 30px rgba(0,0,0,.06);margin:12px 0}
    .err{background:#ffe6e6;color:#b00020;padding:10px 12px;border-radius:12px;margin:10px 0}
    .field{display:flex;flex-direction:column;gap:6px;margin:10px 0}
    input,textarea{padding:10px 12px;border-radius:10px;border:1px solid #ddd}
    .btn{display:inline-block;padding:10px 14px;border-radius:10px;background:#611319;color:#fde3a0;text-decoration:none;border:0;cursor:pointer;font-weight:700}
    .btn-ghost{background:transparent;color:#611319;border:1px solid #611319}
    .grid2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
    @media(max-width:700px){.grid2{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="top">
    <div><strong>Tambah Produk</strong></div>
    <div style="display:flex;gap:10px">
      <a class="btn btn-ghost" href="index.php" style="border-color:#fde3a0;color:#fde3a0">← Kembali</a>
      <a class="btn btn-ghost" href="pesanan.php" style="border-color:#fde3a0;color:#fde3a0">Pesanan</a>
    </div>
  </div>

  <div class="wrap">
    <div class="card">
      <?php if ($error): ?>
        <div class="err"><?= h($error) ?></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="grid2">
          <div class="field">
            <label>Kode Produk</label>
            <input type="text" name="kode_produk" value="<?= h($kodeProduk) ?>" required>
          </div>
          <div class="field">
            <label>Harga</label>
            <input type="number" name="harga" min="1" required>
          </div>
        </div>

        <div class="field">
          <label>Nama Produk</label>
          <input type="text" name="nama" required>
        </div>

        <div class="field">
          <label>Deskripsi</label>
          <textarea name="deskripsi" rows="4"></textarea>
        </div>

        <div class="field">
          <label>Gambar (upload ke folder <code>image/</code>)</label>
          <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,.gif" required>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:12px">
          <button class="btn" type="submit">Simpan</button>
          <a class="btn btn-ghost" href="index.php">Batal</a>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
