<?php
/**
 * DakarExplore — Déconnexion
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

// Détruire la session
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}
session_destroy();

// Redémarrer la session pour le flash message
session_start();
setFlash('info', 'Vous avez été déconnecté. À bientôt ! 👋');
redirect('/');
