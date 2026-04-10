<?php
/**
 * DakarExplore — Page de connexion
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    redirect('/');
}

$pageTitle = 'Connexion';
include __DIR__ . '/../includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <h2>Se connecter</h2>
        <p class="auth-subtitle">Bienvenue sur DakarExplore</p>

        <form action="/auth/traitement_auth.php" method="POST" id="connexionForm">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="connexion">

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" name="email" id="email" placeholder="amadou@exemple.com" required>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="Votre mot de passe" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">Se connecter</button>
        </form>

        <div class="auth-link">
            Pas encore de compte ? <a href="/auth/inscription.php">S'inscrire</a>
        </div>

        <div
            style="margin-top:20px;padding:16px;background:var(--gray-50);border-radius:var(--radius);font-size:0.85rem;color:var(--text-secondary);">
            <strong>Compte de test :</strong><br>
            Email : amadou@test.com<br>
            Mot de passe : password123
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>