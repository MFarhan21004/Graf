<?php
require __DIR__ . '/../config/db.php';
$jalur = $pdo->query("
  SELECT j.*, r1.nama AS dari_nama, r2.nama AS ke_nama
  FROM jalur j
  JOIN ruangan r1 ON r1.id = j.dari_id
  JOIN ruangan r2 ON r2.id = j.ke_id
  ORDER BY j.id
")->fetchAll();
$pageTitle = 'Data Jalur';
$basePath = '..';
require __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Data Jalur Antar Ruangan</h2>
  <div class="actions"><a class="btn" href="create.php">+ Tambah Jalur</a></div>
  <table>
    <thead><tr><th>ID</th><th>Dari</th><th>Ke</th><th>Jarak (m)</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php foreach ($jalur as $j): ?>
        <tr>
          <td><?= $j['id'] ?></td>
          <td><?= htmlspecialchars($j['dari_nama']) ?></td>
          <td><?= htmlspecialchars($j['ke_nama']) ?></td>
          <td><?= $j['jarak'] ?></td>
          <td>
            <a class="btn btn-sm btn-secondary" href="edit.php?id=<?= $j['id'] ?>">Edit</a>
            <a class="btn btn-sm btn-danger" href="delete.php?id=<?= $j['id'] ?>" onclick="return confirm('Hapus jalur ini?')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$jalur): ?>
        <tr><td colspan="5" style="text-align:center;color:#94a3b8">Belum ada jalur.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
