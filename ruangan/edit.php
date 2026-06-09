<?php
require __DIR__ . '/../config/db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM ruangan WHERE id = ?");
$stmt->execute([$id]);
$room = $stmt->fetch();
if (!$room) { die('Ruangan tidak ditemukan.'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $x = (int)($_POST['pos_x'] ?? 100);
    $y = (int)($_POST['pos_y'] ?? 100);
    if ($nama === '') {
        $error = 'Nama ruangan wajib diisi.';
    } else {
        $up = $pdo->prepare("UPDATE ruangan SET nama=?, pos_x=?, pos_y=? WHERE id=?");
        $up->execute([$nama, $x, $y, $id]);
        header('Location: index.php');
        exit;
    }
}
$pageTitle = 'Edit Ruangan';
$basePath = '..';
require __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Edit Ruangan #<?= $room['id'] ?></h2>
  <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <div style="margin-bottom:12px"><label>Nama Ruangan</label>
      <input type="text" name="nama" value="<?= htmlspecialchars($room['nama']) ?>" required></div>
    <div class="row">
      <div><label>Posisi X</label><input type="number" name="pos_x" value="<?= $room['pos_x'] ?>"></div>
      <div><label>Posisi Y</label><input type="number" name="pos_y" value="<?= $room['pos_y'] ?>"></div>
    </div>
    <div class="actions">
      <button class="btn" type="submit">Update</button>
      <a class="btn btn-secondary" href="index.php">Batal</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
