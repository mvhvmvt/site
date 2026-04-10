<?php
/**
 * DakarExplore — Page d'accueil
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

// Récupérer les données pour les sections
$appartements = $pdo->query("SELECT a.*, COALESCE(AVG(av.note), 0) as moyenne, COUNT(av.id) as nb_avis
    FROM appartements a LEFT JOIN avis av ON av.type = 'appartement' AND av.element_id = a.id
    GROUP BY a.id ORDER BY a.created_at DESC LIMIT 3")->fetchAll();

$restaurants = $pdo->query("SELECT r.*, COALESCE(AVG(av.note), 0) as moyenne, COUNT(av.id) as nb_avis
    FROM restaurants r LEFT JOIN avis av ON av.type = 'restaurant' AND av.element_id = r.id
    GROUP BY r.id ORDER BY r.created_at DESC LIMIT 3")->fetchAll();

$activites = $pdo->query("SELECT ac.*, COALESCE(AVG(av.note), 0) as moyenne, COUNT(av.id) as nb_avis
    FROM activites ac LEFT JOIN avis av ON av.type = 'activite' AND av.element_id = ac.id
    GROUP BY ac.id ORDER BY ac.created_at DESC LIMIT 3")->fetchAll();

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg"
        style="background-image: url('https://images.unsplash.com/photo-1611348586804-61bf6c080437?w=1600&h=900&fit=crop');">
    </div>
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1 class="hero-title">Explorez <span>Dakar</span></h1>
        <p class="hero-subtitle">Appartements, restaurants et activités — la capitale sénégalaise à portée de clic</p>

        <div style="position:relative;">
            <form class="search-bar" id="searchForm" action="#" onsubmit="return false;">
                <input type="text" id="searchInput" placeholder="Rechercher un quartier, un lieu..." autocomplete="off">
                <button type="submit">🔍 Rechercher</button>
            </form>
            <div class="search-results-dropdown" id="searchDropdown"></div>
        </div>
    </div>
</section>

<!-- Appartements Section -->
<section class="section">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>Appartements populaires</h2>
            <a href="/appartements/" class="btn-see-all">Voir tout →</a>
        </div>
        <div class="cards-grid">
            <?php foreach ($appartements as $item): ?>
                <a href="/appartements/detail.php?id=<?= $item['id'] ?>" class="card-link">
                    <article class="card animate-on-scroll">
                        <div class="card-image">
                            <img src="<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['titre']) ?>" loading="lazy">
                            <span class="card-badge">📍 <?= sanitize($item['localisation']) ?></span>
                            <?= renderFavoriteButton($pdo, 'appartement', $item['id']) ?>
                        </div>
                        <div class="card-content">
                            <div class="card-title"><?= sanitize($item['titre']) ?></div>
                            <p class="card-description"><?= sanitize($item['description']) ?></p>
                            <div class="card-footer">
                                <div class="card-price"><?= formatPrice($item['prix']) ?> <span>/ mois</span></div>
                                <div class="card-rating">
                                    <span style="color:var(--yellow);">★</span>
                                    <?= round($item['moyenne'], 1) ?>
                                    <span
                                        style="color:var(--text-secondary);font-size:0.8rem;">(<?= $item['nb_avis'] ?>)</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Restaurants Section -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2>Restaurants à découvrir</h2>
            <a href="/restaurants/" class="btn-see-all">Voir tout →</a>
        </div>
        <div class="cards-grid">
            <?php foreach ($restaurants as $item): ?>
                <a href="/restaurants/detail.php?id=<?= $item['id'] ?>" class="card-link">
                    <article class="card animate-on-scroll">
                        <div class="card-image">
                            <img src="<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['nom']) ?>" loading="lazy">
                            <span class="card-badge">📍 <?= sanitize($item['localisation']) ?></span>
                            <?= renderFavoriteButton($pdo, 'restaurant', $item['id']) ?>
                        </div>
                        <div class="card-content">
                            <span class="card-cuisine"><?= sanitize($item['type_cuisine']) ?></span>
                            <div class="card-title"><?= sanitize($item['nom']) ?></div>
                            <p class="card-description"><?= sanitize($item['description']) ?></p>
                            <div class="card-footer">
                                <div class="card-location">📍 <?= sanitize($item['localisation']) ?></div>
                                <div class="card-rating">
                                    <span style="color:var(--yellow);">★</span>
                                    <?= round($item['moyenne'], 1) ?>
                                    <span
                                        style="color:var(--text-secondary);font-size:0.8rem;">(<?= $item['nb_avis'] ?>)</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Activités Section -->
<section class="section">
    <div class="container">
        <div class="section-header animate-on-scroll">
            <h2> Activités à ne pas manquer</h2>
            <a href="/activites/" class="btn-see-all">Voir tout →</a>
        </div>
        <div class="cards-grid">
            <?php foreach ($activites as $item): ?>
                <a href="/activites/detail.php?id=<?= $item['id'] ?>" class="card-link">
                    <article class="card animate-on-scroll">
                        <div class="card-image">
                            <img src="<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['nom']) ?>" loading="lazy">
                            <span class="card-badge">📍 <?= sanitize($item['localisation']) ?></span>
                            <?= renderFavoriteButton($pdo, 'activite', $item['id']) ?>
                        </div>
                        <div class="card-content">
                            <div class="card-title"><?= sanitize($item['nom']) ?></div>
                            <p class="card-description"><?= sanitize($item['description']) ?></p>
                            <div class="card-footer">
                                <div class="card-price"><?= formatPrice($item['prix']) ?></div>
                                <div class="card-rating">
                                    <span style="color:var(--yellow);">★</span>
                                    <?= round($item['moyenne'], 1) ?>
                                    <span
                                        style="color:var(--text-secondary);font-size:0.8rem;">(<?= $item['nb_avis'] ?>)</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>