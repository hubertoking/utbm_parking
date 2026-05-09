<?php
session_start();
require_once "includes/flash.php";

if (isset($_SESSION['utilisateur_id'])) {
    header("Location: dashboard.php");
    exit;
}

$flash = getFlashMessage();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - UTBM Parking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card">
            <div class="auth-brand">
                <div class="auth-logo-box">
                    <img src="assets/images/logo-utbm.png" alt="Logo UTBM" class="auth-logo">
                </div>
                <div>
                    <h1>UTBM Parking</h1>
                    <p>Connexion à votre espace</p>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="flash-message flash-<?= htmlspecialchars($flash['type']) ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form action="traitement_connexion.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input type="email" name="email" id="email" placeholder="exemple@utbm.fr" required>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="Votre mot de passe" required>
                </div>

                <button type="submit" class="auth-button">Se connecter</button>
            </form>

            <div class="auth-footer">
                <p>Vous n'avez pas encore de compte ?</p>
                <a href="inscription.php">Créer un compte</a>
            </div>
        </div>
    </div>
</body>
</html>