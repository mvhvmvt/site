<?php
/**
 * DakarExplore — Configuration de la base de données
 * Connexion PDO sécurisée à MySQL
 */

// Paramètres de connexion
define('DB_HOST', 'localhost');
define('DB_NAME', 'dakarexplore');
define('DB_USER', 'root');
define('DB_PASS', 'passer');
define('DB_CHARSET', 'utf8mb4');

// URL de base du site
define('BASE_URL', '/');

// Connexion PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    die('<div style="padding:40px;text-align:center;font-family:sans-serif;">
        <h1>Erreur de connexion à la base de données</h1>
        <p>Vérifiez vos paramètres dans <code>config.php</code></p>
        <p style="color:#999;">' . htmlspecialchars($e->getMessage()) . '</p>
    </div>');
}

// Démarrer la session si pas déjà active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
