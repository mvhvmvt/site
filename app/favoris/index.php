<?php
/**
 * DakarExplore — Page des favoris
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

if (!isLoggedIn()) {
    setFlash('info', 'Connectez-vous pour voir vos favoris.');
    redirect('/auth/connexion.php');
}

$pageTitle = 'Mes favoris';
$userId = $_SESSION['user_id'];

// Récupérer les favoris
$favAppartements = $pdo->prepare("SELECT a.*, f.id as fav_id FROM favoris f JOIN appartements a ON f.element_id = a.id WHERE f.utilisateur_id = ? AND f.type = 'appartement' ORDER BY f.created_at DESC");
$favAppartements->execute([$userId]);
$appartements = $favAppartements->fetchAll();

$favRestaurants = $pdo->prepare("SELECT r.*, f.id as fav_id FROM favoris f JOIN restaurants r ON f.element_id = r.id WHERE f.utilisateur_id = ? AND f.type = 'restaurant' ORDER BY f.created_at DESC");
$favRestaurants->execute([$userId]);
$restaurants = $favRestaurants->fetchAll();

$favActivites = $pdo->prepare("SELECT ac.*, f.id as fav_id FROM favoris f JOIN activites ac ON f.element_id = ac.id WHERE f.utilisateur_id = ? AND f.type = 'activite' ORDER BY f.created_at DESC");
$favActivites->execute([$userId]);
$activites = $favActivites->fetchAll();

$totalFavoris = count($appartements) + count($restaurants) + count($activites);

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>♥ Mes favoris</h1>
        <p><?= $totalFavoris ?> élément<?= $totalFavoris > 1 ? 's' : '' ?> sauvegardé<?= $totalFavoris > 1 ? 's' : '' ?>
        </p>
    </div>
</div>

<div class="container" style="padding-bottom:80px;">
    <?php if ($totalFavoris === 0): ?>
        <div class="favorites-empty">
            <div class="empty-icon">♡</div>
            <h3>Aucun favori pour le moment</h3>
            <p>Explorez Dakar et ajoutez vos coups de cœur !</p>
            <a href="/" class="btn btn-primary">Explorer</a>
        </div>
    <?php else: ?>

        <?php if (!empty($appartements)): ?>
            <div class="section" style="padding-top:0;">
                <div class="section-header">
                    <h2> Appartements (<?= count($appartements) ?>)</h2>
                </div>
                <div class="cards-grid">
                    <?php foreach ($appartements as $item): ?>
                        <a href="/appartements/detail.php?id=<?= $item['id'] ?>" class="card-link">
                            <article class="card">
                                <div class="card-image">
                                    <img src="<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['titre']) ?>" loading="lazy">
                                    <span class="card-badge">📍 <?= sanitize($item['localisation']) ?></span>
                                    <?= renderFavoriteButton($pdo, 'appartement', $item['id']) ?>
                                </div>
                                <div class="card-content">
                                    <div class="card-title"><?= sanitize($item['titre']) ?></div>
                                    <div class="card-footer">
                                        <div class="card-price"><?= formatPrice($item['prix']) ?> <span>/ mois</span></div>
                                    </div>
                                </div>
                            </article>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($restaurants)): ?>
            <div class="section" style="padding-top:0;">
                <div class="section-header">
                    <h2>Restaurants (<?= count($restaurants) ?>)</h2>
                </div>
                <div class="cards-grid">
                    <?php foreach ($restaurants as $item): ?>
                        <a href="/restaurants/detail.php?id=<?= $item['id'] ?>" class="card-link">
                            <article class="card">
                                <div class="card-image">
                                    <img src="<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['nom']) ?>" loading="lazy">
                                    <span class="card-badge">📍 <?= sanitize($item['localisation']) ?></span>
                                    <?= renderFavoriteButton($pdo, 'restaurant', $item['id']) ?>
                                </div>
                                <div class="card-content">
                                    <span class="card-cuisine"><?= sanitize($item['type_cuisine']) ?></span>
                                    <div class="card-title"><?= sanitize($item['nom']) ?></div>
                                </div>
                            </article>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (!empty($activites)): ?>
            <div class="section" style="padding-top:0;">
                <div class="section-header">
                    <h2> Activités (<?= count($activites) ?>)</h2>
                </div>
                <div class="cards-grid">
                    <?php foreach ($activites as $item): ?>
                        <a href="/activites/detail.php?id=<?= $item['id'] ?>" class="card-link">
                            <article class="card">
                                <div class="card-image">
                                    <img src="<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['nom']) ?>" loading="lazy">
                                    <span class="card-badge">📍 <?= sanitize($item['localisation']) ?></span>
                                    <?= renderFavoriteButton($pdo, 'activite', $item['id']) ?>
                                </div>
                                <div class="card-content">
                                    <div class="card-title"><?= sanitize($item['nom']) ?></div>
                                    <div class="card-footer">
                                        <div class="card-price"><?= formatPrice($item['prix']) ?></div>
                                    </div>
                                </div>
                            </article>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>