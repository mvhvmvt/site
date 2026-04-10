<?php
/**
 * DakarExplore — Page d'inscription
 */
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

if (isLoggedIn()) {
    redirect('/');
}

$pageTitle = 'Inscription';
include __DIR__ . '/../includes/header.php';
?>

<div class="auth-page">
    <div class="auth-card">
        <h2>Créer un compte</h2>
        <p class="auth-subtitle">Rejoignez DakarExplore et explorez la capitale</p>

        <form action="/auth/traitement_auth.php" method="POST" id="inscriptionForm">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="inscription">

            <div class="form-group">
                <label for="nom">Nom complet</label>
                <input type="text" name="nom" id="nom" placeholder="Amadou Diallo" required minlength="2"
                    maxlength="100">
            </div>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" name="email" id="email" placeholder="amadou@exemple.com" required>
            </div>

            <div class="form-group">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="Minimum 6 caractères" required
                    minlength="6">
            </div>

            <div class="form-group">
                <label for="mot_de_passe_confirm">Confirmer le mot de passe</label>
                <input type="password" name="mot_de_passe_confirm" id="mot_de_passe_confirm"
                    placeholder="Retapez votre mot de passe" required minlength="6">
            </div>

            <button type="submit" class="btn btn-primary btn-block btn-lg">S'inscrire</button>
        </form>

        <div class="auth-link">
            Déjà un compte ? <a href="/auth/connexion.php">Se connecter</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>