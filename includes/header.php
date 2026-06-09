<?php
if (!isset($pageTitle)) $pageTitle = 'Pencarian Rute Terpendek';
$base = isset($basePath) ? $basePath : '.';

// Deteksi halaman aktif untuk highlight tab
$currentScript = $_SERVER['SCRIPT_NAME'] ?? '';
$isHome     = (str_ends_with($currentScript, '/index.php') && !str_contains($currentScript, '/ruangan/') && !str_contains($currentScript, '/jalur/'));
$isRuangan  = str_contains($currentScript, '/ruangan/');
$isJalur    = str_contains($currentScript, '/jalur/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?> — Dijkstra</title>
<link rel="stylesheet" href="<?= $base ?>/assets/css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container">
    <h1>🗺️ Pencarian Rute Terpendek Antar Ruangan Sekolah</h1>
    <p class="subtitle">Algoritma Dijkstra • PHP Native + MySQL</p>
    <nav class="tabs">
      <a href="<?= $base ?>/index.php" class="<?= $isHome    ? 'active' : '' ?>">🔍 Cari Rute</a>
      <a href="<?= $base ?>/ruangan/index.php" class="<?= $isRuangan ? 'active' : '' ?>">🏫 Ruangan</a>
      <a href="<?= $base ?>/jalur/index.php"   class="<?= $isJalur   ? 'active' : '' ?>">🔗 Jalur</a>
    </nav>
  </div>
</header>
<main class="container">
