<?php
/**
 * DakarExplore — Traitement de l'authentification
 * Gère l'inscription et la connexion
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/');
}

// Vérifier le token CSRF
if (!validateCsrfToken($_POST['csrf_token'] ?? '')) {
    setFlash('error', 'Session expirée. Veuillez réessayer.');
    redirect($_SERVER['HTTP_REFERER'] ?? '/');
}

$action = $_POST['action'] ?? '';

// =====================================
// INSCRIPTION
// =====================================
if ($action === 'inscription') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $motDePasseConfirm = $_POST['mot_de_passe_confirm'] ?? '';

    // Validations
    if (empty($nom) || empty($email) || empty($motDePasse)) {
        setFlash('error', 'Tous les champs sont obligatoires.');
        redirect('/auth/inscription.php');
    }

    if (strlen($nom) < 2 || strlen($nom) > 100) {
        setFlash('error', 'Le nom doit contenir entre 2 et 100 caractères.');
        redirect('/auth/inscription.php');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        setFlash('error', 'Adresse email invalide.');
        redirect('/auth/inscription.php');
    }

    if (strlen($motDePasse) < 6) {
        setFlash('error', 'Le mot de passe doit contenir au moins 6 caractères.');
        redirect('/auth/inscription.php');
    }

    if ($motDePasse !== $motDePasseConfirm) {
        setFlash('error', 'Les mots de passe ne correspondent pas.');
        redirect('/auth/inscription.php');
    }

    // Vérifier si l'email existe déjà
    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        setFlash('error', 'Un compte existe déjà avec cette adresse email.');
        redirect('/auth/inscription.php');
    }

    // Créer le compte
    $hash = password_hash($motDePasse, PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $email, $hash]);

    // Connexion automatique
    $userId = $pdo->lastInsertId();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_nom'] = $nom;
    $_SESSION['user_email'] = $email;

    setFlash('success', 'Bienvenue sur DakarExplore, ' . $nom . ' ! 🎉');
    redirect('/');
}

// =====================================
// CONNEXION
// =====================================
if ($action === 'connexion') {
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if (empty($email) || empty($motDePasse)) {
        setFlash('error', 'Tous les champs sont obligatoires.');
        redirect('/auth/connexion.php');
    }

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($motDePasse, $user['mot_de_passe'])) {
        setFlash('error', 'Email ou mot de passe incorrect.');
        redirect('/auth/connexion.php');
    }

    // Créer la session
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nom'] = $user['nom'];
    $_SESSION['user_email'] = $user['email'];

    setFlash('success', 'Content de vous revoir, ' . $user['nom'] . ' ! 👋');
    redirect('/');
}

redirect('/');
