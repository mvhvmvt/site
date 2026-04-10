<?php
/**
 * DakarExplore — API de recherche dynamique
 * Renvoie des résultats JSON pour la recherche AJAX
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

$query = trim($_GET['q'] ?? '');

if (strlen($query) < 2) {
    echo json_encode(['results' => []]);
    exit;
}

$searchTerm = "%$query%";
$results = [];

// Rechercher dans les appartements
$stmt = $pdo->prepare("SELECT id, titre as nom, localisation, image, prix, 'appartement' as type FROM appartements WHERE titre LIKE ? OR localisation LIKE ? OR description LIKE ? LIMIT 3");
$stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
$appartements = $stmt->fetchAll();
foreach ($appartements as &$a) {
    $a['url'] = '/appartements/detail.php?id=' . $a['id'];
    $a['subtitle'] = '📍 ' . $a['localisation'] . ' — ' . number_format($a['prix'], 0, ',', ' ') . ' FCFA/mois';
}
if ($appartements)
    $results['appartements'] = $appartements;

// Rechercher dans les restaurants
$stmt = $pdo->prepare("SELECT id, nom, localisation, image, type_cuisine, 'restaurant' as type FROM restaurants WHERE nom LIKE ? OR localisation LIKE ? OR type_cuisine LIKE ? OR description LIKE ? LIMIT 3");
$stmt->execute([$searchTerm, $searchTerm, $searchTerm, $searchTerm]);
$restaurants = $stmt->fetchAll();
foreach ($restaurants as &$r) {
    $r['subtitle'] = '📍 ' . $r['localisation'] . ' — ' . $r['type_cuisine'];
}
if ($restaurants) {
    foreach ($restaurants as &$r) {
        $r['url'] = '/restaurants/detail.php?id=' . $r['id'];
    }
    $results['restaurants'] = $restaurants;
}

// Rechercher dans les activités
$stmt = $pdo->prepare("SELECT id, nom, localisation, image, prix, 'activite' as type FROM activites WHERE nom LIKE ? OR localisation LIKE ? OR description LIKE ? LIMIT 3");
$stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
$activites = $stmt->fetchAll();
foreach ($activites as &$ac) {
    $ac['url'] = '/activites/detail.php?id=' . $ac['id'];
    $ac['subtitle'] = '📍 ' . $ac['localisation'] . ' — ' . number_format($ac['prix'], 0, ',', ' ') . ' FCFA';
}
if ($activites)
    $results['activites'] = $activites;

echo json_encode(['results' => $results]);
