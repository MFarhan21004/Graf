<?php
require __DIR__ . '/../config/db.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $x = (int)($_POST['pos_x'] ?? 100);
    $y = (int)($_POST['pos_y'] ?? 100);
    if ($nama === '') {
        $error = 'Nama ruangan wajib diisi.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO ruangan (nama, pos_x, pos_y) VALUES (?, ?, ?)");
        $stmt->execute([$nama, $x, $y]);
        header('Location: index.php');
        exit;
    }
}
$pageTitle = 'Tambah Ruangan';
$basePath = '..';
require __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Tambah Ruangan</h2>
  <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <div style="margin-bottom:12px"><label>Nama Ruangan</label><input type="text" name="nama" required></div>
    <div class="row">
      <div><label>Posisi X (untuk visualisasi)</label><input type="number" name="pos_x" value="200"></div>
      <div><label>Posisi Y (untuk visualisasi)</label><input type="number" name="pos_y" value="200"></div>
    </div>
    <div class="actions">
      <button class="btn" type="submit">Simpan</button>
      <a class="btn btn-secondary" href="index.php">Batal</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
