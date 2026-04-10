<?php
/**
 * DakarExplore — Liste des restaurants
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Restaurants à Dakar';

// Filtres
$localisation = $_GET['localisation'] ?? '';
$typeCuisine = $_GET['type_cuisine'] ?? '';
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

$where = [];
$params = [];

if ($localisation) {
    $where[] = "r.localisation = ?";
    $params[] = $localisation;
}
if ($typeCuisine) {
    $where[] = "r.type_cuisine = ?";
    $params[] = $typeCuisine;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM restaurants r $whereClause");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

$pagination = getPagination($total, $perPage, $page);

$sql = "SELECT r.*, COALESCE(AVG(av.note), 0) as moyenne, COUNT(av.id) as nb_avis
    FROM restaurants r LEFT JOIN avis av ON av.type = 'restaurant' AND av.element_id = r.id
    $whereClause
    GROUP BY r.id ORDER BY r.created_at DESC
    LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$restaurants = $stmt->fetchAll();

$localisations = $pdo->query("SELECT DISTINCT localisation FROM restaurants ORDER BY localisation")->fetchAll(PDO::FETCH_COLUMN);
$typesCuisine = $pdo->query("SELECT DISTINCT type_cuisine FROM restaurants ORDER BY type_cuisine")->fetchAll(PDO::FETCH_COLUMN);

$baseParams = $_GET;
unset($baseParams['page']);
$baseUrl = '?' . http_build_query($baseParams) . ($baseParams ? '&' : '');

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>🍽️ Restaurants à Dakar</h1>
        <p>Découvrez les meilleures saveurs de la capitale sénégalaise</p>
    </div>
</div>

<div class="container" style="padding-bottom:80px;">
    <form class="filters-bar" method="GET">
        <div class="filter-group">
            <label for="localisation">Quartier :</label>
            <select name="localisation" id="localisation">
                <option value="">Tous</option>
                <?php foreach ($localisations as $loc): ?>
                    <option value="<?= sanitize($loc) ?>" <?= $localisation === $loc ? 'selected' : '' ?>><?= sanitize($loc) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <label for="type_cuisine">Cuisine :</label>
            <select name="type_cuisine" id="type_cuisine">
                <option value="">Toutes</option>
                <?php foreach ($typesCuisine as $type): ?>
                    <option value="<?= sanitize($type) ?>" <?= $typeCuisine === $type ? 'selected' : '' ?>>
                        <?= sanitize($type) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="filter-btn">Filtrer</button>
        <?php if ($localisation || $typeCuisine): ?>
            <a href="/restaurants/" class="btn btn-secondary" style="padding:8px 16px;font-size:0.85rem;">✕
                Réinitialiser</a>
        <?php endif; ?>
    </form>

    <?php if (empty($restaurants)): ?>
        <div class="favorites-empty">
            <div class="empty-icon">🍽️</div>
            <h3>Aucun restaurant trouvé</h3>
            <p>Essayez de modifier vos filtres de recherche</p>
            <a href="/restaurants/" class="btn btn-primary">Voir tous les restaurants</a>
        </div>
    <?php else: ?>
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
                                    <span style="color:var(--text-secondary);font-size:0.8rem;">(<?= $item['nb_avis'] ?>)</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </a>
            <?php endforeach; ?>
        </div>
        <?= renderPagination($pagination, $baseUrl) ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>