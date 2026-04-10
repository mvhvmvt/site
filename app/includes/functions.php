<?php
/**
 * DakarExplore — Fonctions utilitaires
 */

/**
 * Vérifie si l'utilisateur est connecté
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Récupère les infos de l'utilisateur connecté
 */
function currentUser(): ?array
{
    if (!isLoggedIn())
        return null;
    return [
        'id' => $_SESSION['user_id'],
        'nom' => $_SESSION['user_nom'],
        'email' => $_SESSION['user_email']
    ];
}

/**
 * Redirection
 */
function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

/**
 * Nettoie les entrées utilisateur pour affichage HTML
 */
function sanitize(string $str): string
{
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

/**
 * Formate un prix en FCFA
 */
function formatPrice(int $prix): string
{
    return number_format($prix, 0, ',', ' ') . ' FCFA';
}

/**
 * Gestion des messages flash
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Affiche le message flash HTML
 */
function displayFlash(): string
{
    $flash = getFlash();
    if (!$flash)
        return '';
    $type = sanitize($flash['type']);
    $message = sanitize($flash['message']);
    return "<div class=\"flash flash-{$type}\">{$message}</div>";
}

/**
 * Génère un token CSRF
 */
function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Valide un token CSRF
 */
function validateCsrfToken(string $token): bool
{
    if (isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token)) {
        unset($_SESSION['csrf_token']);
        return true;
    }
    return false;
}

/**
 * Génère le HTML d'un champ CSRF caché
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . generateCsrfToken() . '">';
}

/**
 * Calcule la moyenne des notes d'avis
 */
function getAverageRating(PDO $pdo, string $type, int $elementId): array
{
    $stmt = $pdo->prepare("SELECT AVG(note) as moyenne, COUNT(*) as total FROM avis WHERE type = ? AND element_id = ?");
    $stmt->execute([$type, $elementId]);
    $result = $stmt->fetch();
    return [
        'moyenne' => $result['moyenne'] ? round($result['moyenne'], 1) : 0,
        'total' => (int) $result['total']
    ];
}

/**
 * Génère les étoiles HTML
 */
function renderStars(float $note, bool $interactive = false): string
{
    $html = '<div class="stars' . ($interactive ? ' stars-interactive' : '') . '">';
    for ($i = 1; $i <= 5; $i++) {
        $class = $i <= round($note) ? 'star filled' : 'star';
        if ($interactive) {
            $html .= '<span class="' . $class . '" data-value="' . $i . '">★</span>';
        } else {
            $html .= '<span class="' . $class . '">★</span>';
        }
    }
    $html .= '</div>';
    return $html;
}

/**
 * Vérifie si un élément est en favori
 */
function isFavorite(PDO $pdo, int $userId, string $type, int $elementId): bool
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM favoris WHERE utilisateur_id = ? AND type = ? AND element_id = ?");
    $stmt->execute([$userId, $type, $elementId]);
    return $stmt->fetchColumn() > 0;
}

/**
 * Génère le bouton favori HTML
 */
function renderFavoriteButton(PDO $pdo, string $type, int $elementId): string
{
    if (!isLoggedIn()) {
        return '<button class="btn-favorite" onclick="window.location.href=\'/auth/connexion.php\'" title="Connectez-vous pour ajouter aux favoris"><span class="heart">♡</span></button>';
    }
    $isFav = isFavorite($pdo, $_SESSION['user_id'], $type, $elementId);
    $class = $isFav ? 'btn-favorite active' : 'btn-favorite';
    $heart = $isFav ? '♥' : '♡';
    return '<button class="' . $class . '" data-type="' . $type . '" data-id="' . $elementId . '" title="Ajouter aux favoris"><span class="heart">' . $heart . '</span></button>';
}

/**
 * Calcule la pagination
 */
function getPagination(int $totalItems, int $perPage, int $currentPage): array
{
    $totalPages = (int) ceil($totalItems / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;

    return [
        'total_pages' => $totalPages,
        'current_page' => $currentPage,
        'offset' => $offset,
        'per_page' => $perPage,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages
    ];
}

/**
 * Génère le HTML de la pagination
 */
function renderPagination(array $pagination, string $baseUrl): string
{
    if ($pagination['total_pages'] <= 1)
        return '';

    $html = '<div class="pagination">';

    if ($pagination['has_prev']) {
        $html .= '<a href="' . $baseUrl . 'page=' . ($pagination['current_page'] - 1) . '" class="pagination-btn">← Précédent</a>';
    }

    for ($i = 1; $i <= $pagination['total_pages']; $i++) {
        $active = $i === $pagination['current_page'] ? ' active' : '';
        $html .= '<a href="' . $baseUrl . 'page=' . $i . '" class="pagination-num' . $active . '">' . $i . '</a>';
    }

    if ($pagination['has_next']) {
        $html .= '<a href="' . $baseUrl . 'page=' . ($pagination['current_page'] + 1) . '" class="pagination-btn">Suivant →</a>';
    }

    $html .= '</div>';
    return $html;
}
