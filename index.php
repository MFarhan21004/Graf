<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/includes/dijkstra.php';

$rooms = $pdo->query("SELECT id, nama, pos_x, pos_y FROM ruangan ORDER BY id")->fetchAll();
$edges = $pdo->query("SELECT id, dari_id, ke_id, jarak FROM jalur")->fetchAll();

$startId = isset($_POST['start']) ? (int)$_POST['start'] : 0;
$endId   = isset($_POST['end'])   ? (int)$_POST['end']   : 0;
$result = null;
if ($startId && $endId) {
    if ($startId === $endId) {
        $result = ['found' => false, 'error' => 'Titik awal dan tujuan tidak boleh sama.'];
    } else {
        $result = cariRute($pdo, $startId, $endId);
    }
}

$pageTitle = 'Cari Rute';
$basePath = '.';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
  <h2>Input Titik Awal & Tujuan</h2>
  <form method="post">
    <div class="row">
      <div>
        <label>Titik Awal</label>
        <select name="start" required>
          <option value="">-- Pilih ruangan asal --</option>
          <?php foreach ($rooms as $r): ?>
            <option value="<?= $r['id'] ?>" <?= $startId == $r['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($r['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Titik Tujuan</label>
        <select name="end" required>
          <option value="">-- Pilih ruangan tujuan --</option>
          <?php foreach ($rooms as $r): ?>
            <option value="<?= $r['id'] ?>" <?= $endId == $r['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($r['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="actions">
      <button class="btn" type="submit">Cari Rute Terpendek</button>
    </div>
  </form>

  <?php if ($result): ?>
    <div class="result">
      <?php if (!empty($result['error'])): ?>
        <div class="error"><?= htmlspecialchars($result['error']) ?></div>
      <?php elseif ($result['found']): ?>
        <div>Rute Terpendek:</div>
        <div class="path">
          <?php foreach ($result['path'] as $i => $nama): ?>
            <span class="node"><?= htmlspecialchars($nama) ?></span>
            <?php if ($i < count($result['path']) - 1): ?>
              <span class="arrow">→</span>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <div class="distance">Total Jarak: <b><?= $result['distance'] ?> meter</b></div>
      <?php else: ?>
        <div class="error">Rute tidak ditemukan antara kedua ruangan tersebut.</div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<div class="card">
  <h2>Visualisasi Graf</h2>
  <div id="graph" class="graph-box"></div>
</div>

<script src="assets/js/graph.js"></script>
<script>
  const graphData = <?= json_encode(['rooms' => $rooms, 'edges' => $edges]) ?>;
  const pathIds = <?= json_encode($result['ids'] ?? []) ?>;
  renderGraph('graph', graphData, pathIds);
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
