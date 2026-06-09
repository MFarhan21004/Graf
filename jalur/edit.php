<?php
require __DIR__ . '/../config/db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM jalur WHERE id = ?");
$stmt->execute([$id]);
$j = $stmt->fetch();
if (!$j) die('Jalur tidak ditemukan.');
$rooms = $pdo->query("SELECT id, nama FROM ruangan ORDER BY nama")->fetchAll();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dari = (int)($_POST['dari_id'] ?? 0);
    $ke   = (int)($_POST['ke_id'] ?? 0);
    $jrk  = (int)($_POST['jarak'] ?? 0);
    if (!$dari || !$ke || $dari === $ke || $jrk <= 0) {
        $error = 'Pastikan asal ≠ tujuan dan jarak > 0.';
    } else {
        $up = $pdo->prepare("UPDATE jalur SET dari_id=?, ke_id=?, jarak=? WHERE id=?");
        $up->execute([$dari, $ke, $jrk, $id]);
        header('Location: index.php');
        exit;
    }
}
$pageTitle = 'Edit Jalur';
$basePath = '..';
require __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Edit Jalur #<?= $j['id'] ?></h2>
  <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post">
    <div class="row-3">
      <div><label>Dari Ruangan</label>
        <select name="dari_id" required>
          <?php foreach ($rooms as $r): ?>
            <option value="<?= $r['id'] ?>" <?= $r['id']==$j['dari_id']?'selected':'' ?>><?= htmlspecialchars($r['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Ke Ruangan</label>
        <select name="ke_id" required>
          <?php foreach ($rooms as $r): ?>
            <option value="<?= $r['id'] ?>" <?= $r['id']==$j['ke_id']?'selected':'' ?>><?= htmlspecialchars($r['nama']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Jarak (meter)</label><input type="number" name="jarak" min="1" value="<?= $j['jarak'] ?>" required></div>
    </div>
    <div class="actions">
      <button class="btn" type="submit">Update</button>
      <a class="btn btn-secondary" href="index.php">Batal</a>
    </div>
  </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
