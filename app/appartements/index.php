<?php
/**
 * DakarExplore — Liste des appartements
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Appartements à Dakar';

// Filtres
$localisation = $_GET['localisation'] ?? '';
$prixMin = (int) ($_GET['prix_min'] ?? 0);
$prixMax = (int) ($_GET['prix_max'] ?? 0);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 6;

// Construire la requête
$where = [];
$params = [];

if ($localisation) {
    $where[] = "a.localisation = ?";
    $params[] = $localisation;
}
if ($prixMin > 0) {
    $where[] = "a.prix >= ?";
    $params[] = $prixMin;
}
if ($prixMax > 0) {
    $where[] = "a.prix <= ?";
    $params[] = $prixMax;
}

$whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Compter le total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM appartements a $whereClause");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();

$pagination = getPagination($total, $perPage, $page);

// Récupérer les appartements
$sql = "SELECT a.*, COALESCE(AVG(av.note), 0) as moyenne, COUNT(av.id) as nb_avis
    FROM appartements a LEFT JOIN avis av ON av.type = 'appartement' AND av.element_id = a.id
    $whereClause
    GROUP BY a.id ORDER BY a.created_at DESC
    LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appartements = $stmt->fetchAll();

// Récupérer les localisations pour le filtre
$localisations = $pdo->query("SELECT DISTINCT localisation FROM appartements ORDER BY localisation")->fetchAll(PDO::FETCH_COLUMN);

// Construire l'URL de base pour la pagination
$baseParams = $_GET;
unset($baseParams['page']);
$baseUrl = '?' . http_build_query($baseParams) . ($baseParams ? '&' : '');

include __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Appartements à Dakar</h1>
        <p>Trouvez l'appartement idéal dans la capitale sénégalaise</p>
    </div>
</div>

<div class="container" style="padding-bottom:80px;">
    <!-- Filtres -->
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
            <label for="prix_min">Prix min :</label>
            <input type="number" name="prix_min" id="prix_min" placeholder="0" value="<?= $prixMin ?: '' ?>"
                style="width:120px;">
        </div>
        <div class="filter-group">
            <label for="prix_max">Prix max :</label>
            <input type="number" name="prix_max" id="prix_max" placeholder="∞" value="<?= $prixMax ?: '' ?>"
                style="width:120px;">
        </div>
        <button type="submit" class="filter-btn">Filtrer</button>
        <?php if ($localisation || $prixMin || $prixMax): ?>
            <a href="/appartements/" class="btn btn-secondary" style="padding:8px 16px;font-size:0.85rem;">✕
                Réinitialiser</a>
        <?php endif; ?>
    </form>

    <!-- Résultats -->
    <?php if (empty($appartements)): ?>
        <div class="favorites-empty">
            <div class="empty-icon">🏠</div>
            <h3>Aucun appartement trouvé</h3>
            <p>Essayez de modifier vos filtres de recherche</p>
            <a href="/appartements/" class="btn btn-primary">Voir tous les appartements</a>
        </div>
    <?php else: ?>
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