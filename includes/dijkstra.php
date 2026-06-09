<?php
/**
 * Algoritma Dijkstra untuk mencari rute terpendek antar ruangan.
 *
 * @param PDO $pdo
 * @param int $startId
 * @param int $endId
 * @return array{found:bool, path:string[], ids:int[], distance:int}
 */
function cariRute(PDO $pdo, int $startId, int $endId): array {
    $rooms = $pdo->query("SELECT id, nama FROM ruangan")->fetchAll();
    $edges = $pdo->query("SELECT dari_id, ke_id, jarak FROM jalur")->fetchAll();

    $nama = [];
    $dist = [];
    $prev = [];
    $unvisited = [];

    foreach ($rooms as $r) {
        $id = (int)$r['id'];
        $nama[$id] = $r['nama'];
        $dist[$id] = PHP_INT_MAX;
        $prev[$id] = null;
        $unvisited[$id] = true;
    }

    if (!isset($dist[$startId]) || !isset($dist[$endId])) {
        return ['found' => false, 'path' => [], 'ids' => [], 'distance' => 0];
    }

    // Adjacency list (graf tidak berarah)
    $adj = [];
    foreach ($edges as $e) {
        $a = (int)$e['dari_id'];
        $b = (int)$e['ke_id'];
        $w = (int)$e['jarak'];
        $adj[$a][] = ['to' => $b, 'w' => $w];
        $adj[$b][] = ['to' => $a, 'w' => $w];
    }

    $dist[$startId] = 0;

    while (!empty($unvisited)) {
        // Ambil simpul belum dikunjungi dengan jarak terkecil
        $u = null;
        $min = PHP_INT_MAX;
        foreach ($unvisited as $id => $_) {
            if ($dist[$id] < $min) {
                $min = $dist[$id];
                $u = $id;
            }
        }
        if ($u === null) break;
        unset($unvisited[$u]);
        if ($u === $endId) break;

        if (!isset($adj[$u])) continue;
        foreach ($adj[$u] as $nb) {
            $v = $nb['to'];
            if (!isset($unvisited[$v])) continue;
            $alt = $dist[$u] + $nb['w'];
            if ($alt < $dist[$v]) {
                $dist[$v] = $alt;
                $prev[$v] = $u;
            }
        }
    }

    if ($dist[$endId] === PHP_INT_MAX) {
        return ['found' => false, 'path' => [], 'ids' => [], 'distance' => 0];
    }

    $ids = [];
    $cur = $endId;
    while ($cur !== null) {
        array_unshift($ids, $cur);
        $cur = $prev[$cur];
    }
    $path = array_map(fn($id) => $nama[$id], $ids);

    return [
        'found'    => true,
        'path'     => $path,
        'ids'      => $ids,
        'distance' => $dist[$endId],
    ];
}
