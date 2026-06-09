<?php
require __DIR__ . '/../config/db.php';
$rooms = $pdo->query("SELECT * FROM ruangan ORDER BY id")->fetchAll();
$pageTitle = 'Data Ruangan';
$basePath = '..';
require __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Data Ruangan</h2>
  <div class="actions"><a class="btn" href="create.php">+ Tambah Ruangan</a></div>
  <table>
    <thead><tr><th>ID</th><th>Nama</th><th>Posisi X</th><th>Posisi Y</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach ($rooms as $r): ?>
        <tr>
          <td><?= $r['id'] ?></td>
          <td><?= htmlspecialchars($r['nama']) ?></td>
          <td><?= $r['pos_x'] ?></td>
          <td><?= $r['pos_y'] ?></td>
          <td>
            <a class="btn btn-sm btn-secondary" href="edit.php?id=<?= $r['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="delete.php?id=<?= $r['id'] ?>" onclick="return confirm('Hapus ruangan ini? Semua jalur terkait juga akan terhapus.')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rooms): ?>
        <tr><td colspan="5" style="text-align:center;color:#94a3b8">Belum ada ruangan.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
