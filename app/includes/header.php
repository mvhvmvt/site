<?php
/**
 * DakarExplore — Header / Navbar
 */
if (!isset($pdo)) {
    require_once __DIR__ . '/../config.php';
    require_once __DIR__ . '/functions.php';
}

$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$currentDir = basename(dirname($_SERVER['PHP_SELF']));
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="DakarExplore — Trouvez les meilleurs appartements, restaurants et activités à Dakar, Sénégal.">
    <title><?= isset($pageTitle) ? sanitize($pageTitle) . ' — DakarExplore' : 'DakarExplore — Dakar à portée de clic' ?>
    </title>
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="icon"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌍</text></svg>">
</head>

<body>

    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="/" class="navbar-brand">
                <span class="logo-icon">🌍</span>
                DakarExplore
            </a>

            <div class="navbar-nav" id="navMenu">
                <a href="/"
                    class="<?= ($currentPage === 'index' && $currentDir === 'app') ? 'active' : '' ?>">Accueil</a>
                <a href="/appartements/" class="<?= $currentDir === 'appartements' ? 'active' : '' ?>">Appartements</a>
                <a href="/restaurants/" class="<?= $currentDir === 'restaurants' ? 'active' : '' ?>">Restaurants</a>
                <a href="/activites/" class="<?= $currentDir === 'activites' ? 'active' : '' ?>">Activités</a>
                <?php if (isLoggedIn()): ?>
                    <a href="/favoris/" class="<?= $currentDir === 'favoris' ? 'active' : '' ?>">♥ Favoris</a>
                <?php endif; ?>

                <!-- Mobile auth links -->
                <div class="mobile-auth" style="display:none;">
                    <?php if (isLoggedIn()): ?>
                        <a href="/auth/deconnexion.php" class="btn btn-secondary btn-block">Déconnexion</a>
                    <?php else: ?>
                        <a href="/auth/connexion.php" class="btn btn-primary btn-block">Connexion</a>
                        <a href="/auth/inscription.php" class="btn btn-secondary btn-block">Inscription</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="navbar-auth">
                <?php if (isLoggedIn()): ?>
                    <div class="navbar-user">
                        <span class="user-avatar"><?= strtoupper(substr($_SESSION['user_nom'], 0, 1)) ?></span>
                        <?= sanitize($_SESSION['user_nom']) ?>
                    </div>
                    <a href="/auth/deconnexion.php" class="btn btn-secondary"
                        style="padding:8px 16px;font-size:0.85rem;">Déconnexion</a>
                <?php else: ?>
                    <a href="/auth/connexion.php" class="btn-login">Connexion</a>
                <?php endif; ?>
            </div>

            <button class="navbar-toggle" id="navToggle" aria-label="Menu">☰</button>
        </div>
    </nav>

    <?= displayFlash() ?>