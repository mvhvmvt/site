<?php
/**
 * DakarExplore — Traitement des avis
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/');
}

if (!isLoggedIn()) {
    setFlash('error', 'Vous devez être connecté pour laisser un avis.');
    redirect('/auth/connexion.php');
}

if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Session expirée. Veuillez réessayer.');
    redirect($_POST['redirect'] ?? '/');
}

$type = $_POST['type'] ?? '';
$elementId = (int) ($_POST['element_id'] ?? 0);
$note = (int) ($_POST['note'] ?? 0);
$commentaire = trim($_POST['commentaire'] ?? '');
$redirectUrl = $_POST['redirect'] ?? '/';

// Validations
$validTypes = ['appartement', 'restaurant', 'activite'];
if (!in_array($type, $validTypes)) {
    setFlash('error', 'Type invalide.');
    redirect($redirectUrl);
}

if ($elementId <= 0) {
    setFlash('error', 'Élément invalide.');
    redirect($redirectUrl);
}

if ($note < 1 || $note > 5) {
    setFlash('error', 'La note doit être entre 1 et 5.');
    redirect($redirectUrl);
}

if (empty($commentaire) || strlen($commentaire) < 5) {
    setFlash('error', 'Le commentaire doit contenir au moins 5 caractères.');
    redirect($redirectUrl);
}

if (strlen($commentaire) > 1000) {
    setFlash('error', 'Le commentaire est trop long (max 1000 caractères).');
    redirect($redirectUrl);
}

// Insérer l'avis
$stmt = $pdo->prepare("INSERT INTO avis (utilisateur_id, type, element_id, note, commentaire) VALUES (?, ?, ?, ?, ?)");
$stmt->execute([$_SESSION['user_id'], $type, $elementId, $note, $commentaire]);

setFlash('success', 'Merci pour votre avis ! ⭐');
redirect($redirectUrl);
