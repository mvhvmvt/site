<?php
/**
 * DakarExplore — Détail d'un appartement
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) {
    redirect('/appartements/');
}

// Récupérer l'appartement
$stmt = $pdo->prepare("SELECT * FROM appartements WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();

if (!$item) {
    setFlash('error', 'Appartement introuvable.');
    redirect('/appartements/');
}

$pageTitle = $item['titre'];
$rating = getAverageRating($pdo, 'appartement', $id);

// Récupérer les avis
$stmtAvis = $pdo->prepare("SELECT a.*, u.nom as auteur FROM avis a JOIN utilisateurs u ON a.utilisateur_id = u.id WHERE a.type = 'appartement' AND a.element_id = ? ORDER BY a.created_at DESC");
$stmtAvis->execute([$id]);
$avis = $stmtAvis->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="detail-hero">
    <img src="<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['titre']) ?>">
</div>

<div class="detail-content">
    <div class="detail-card">
        <div class="detail-header">
            <div>
                <h1 class="detail-title"><?= sanitize($item['titre']) ?></h1>
                <div class="detail-meta" style="margin-top:12px;">
                    <span class="detail-meta-item">📍 <?= sanitize($item['localisation']) ?></span>
                    <span class="detail-meta-item">
                        <span style="color:var(--yellow);">★</span>
                        <?= $rating['moyenne'] ?>/5 (<?= $rating['total'] ?> avis)
                    </span>
                </div>
            </div>
            <div style="text-align:right;">
                <div class="detail-price"><?= formatPrice($item['prix']) ?> <span>/ mois</span></div>
                <?= renderFavoriteButton($pdo, 'appartement', $id) ?>
            </div>
        </div>

        <div class="detail-description">
            <h3 style="margin-bottom:12px;">Description</h3>
            <p><?= nl2br(sanitize($item['description'])) ?></p>
        </div>
    </div>

    <!-- Avis -->
    <div class="detail-card">
        <div class="reviews-section">
            <h3> Avis (<?= count($avis) ?>)</h3>

            <?php if (empty($avis)): ?>
                <p style="color:var(--text-secondary);margin-top:16px;">Aucun avis pour le moment. Soyez le premier à donner
                    votre avis !</p>
            <?php else: ?>
                <?php foreach ($avis as $review): ?>
                    <div class="review-card">
                        <div class="review-header">
                            <div class="review-avatar"><?= strtoupper(substr($review['auteur'], 0, 1)) ?></div>
                            <div>
                                <div class="review-author"><?= sanitize($review['auteur']) ?></div>
                                <div class="review-date"><?= date('d/m/Y', strtotime($review['created_at'])) ?></div>
                            </div>
                            <div style="margin-left:auto;">
                                <?= renderStars($review['note']) ?>
                            </div>
                        </div>
                        <p class="review-text"><?= nl2br(sanitize($review['commentaire'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

            <!-- Formulaire d'avis -->
            <?php if (isLoggedIn()): ?>
                <form class="review-form" action="/avis/traitement_avis.php" method="POST">
                    <?= csrfField() ?>
                    <input type="hidden" name="type" value="appartement">
                    <input type="hidden" name="element_id" value="<?= $id ?>">
                    <input type="hidden" name="redirect" value="/appartements/detail.php?id=<?= $id ?>">

                    <h4>Laisser un avis</h4>

                    <div class="form-group">
                        <label>Note</label>
                        <div class="star-rating-input" id="starRating">
                            <span class="star" data-value="1">★</span>
                            <span class="star" data-value="2">★</span>
                            <span class="star" data-value="3">★</span>
                            <span class="star" data-value="4">★</span>
                            <span class="star" data-value="5">★</span>
                        </div>
                        <input type="hidden" name="note" id="noteInput" value="5" required>
                    </div>

                    <div class="form-group">
                        <label for="commentaire">Commentaire</label>
                        <textarea name="commentaire" id="commentaire" placeholder="Partagez votre expérience..."
                            required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Publier mon avis</button>
                </form>
            <?php else: ?>
                <div class="review-form" style="text-align:center;">
                    <p>Connectez-vous pour laisser un avis</p>
                    <a href="/auth/connexion.php" class="btn btn-primary mt-2">Se connecter</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div style="text-align:center;margin:32px 0 80px;">
        <a href="/appartements/" class="btn btn-secondary">← Retour aux appartements</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>