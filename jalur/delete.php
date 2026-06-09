<?php
require __DIR__ . '/../config/db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM jalur WHERE id = ?");
    $stmt->execute([$id]);
}
header('Location: index.php');
exit;
