<?php
/**
 * DakarExplore — Traitement des favoris (AJAX)
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Non connecté']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$type = $data['type'] ?? '';
$elementId = (int) ($data['element_id'] ?? 0);

$validTypes = ['appartement', 'restaurant', 'activite'];
if (!in_array($type, $validTypes) || $elementId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$userId = $_SESSION['user_id'];

// Vérifier si le favori existe déjà
$stmt = $pdo->prepare("SELECT id FROM favoris WHERE utilisateur_id = ? AND type = ? AND element_id = ?");
$stmt->execute([$userId, $type, $elementId]);
$existing = $stmt->fetch();

if ($existing) {
    // Supprimer le favori
    $stmt = $pdo->prepare("DELETE FROM favoris WHERE id = ?");
    $stmt->execute([$existing['id']]);
    echo json_encode(['success' => true, 'action' => 'removed', 'message' => 'Favori supprimé']);
} else {
    // Ajouter le favori
    $stmt = $pdo->prepare("INSERT INTO favoris (utilisateur_id, type, element_id) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $type, $elementId]);
    echo json_encode(['success' => true, 'action' => 'added', 'message' => 'Ajouté aux favoris']);
}
