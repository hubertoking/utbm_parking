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
    <title>Inscription - UTBM Parking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/auth.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-page">
        <div class="auth-card auth-card-large">
            <div class="auth-brand">
                <div class="auth-logo-box">
                    <img src="assets/images/logo-utbm.png" alt="Logo UTBM" class="auth-logo">
                </div>
                <div>
                    <h1>UTBM Parking</h1>
                    <p>Créer un nouveau compte</p>
                </div>
            </div>

            <?php if ($flash): ?>
                <div class="flash-message flash-<?= htmlspecialchars($flash['type']) ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <form action="traitement_inscription.php" method="POST" class="auth-form" id="inscriptionForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nom">Nom</label>
                        <input type="text" name="nom" id="nom" placeholder="Votre nom" required>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom</label>
                        <input type="text" name="prenom" id="prenom" placeholder="Votre prénom" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input type="email" name="email" id="email" placeholder="exemple@utbm.fr" required>
                </div>

                <div class="form-group">
                    <label for="mot_de_passe">Mot de passe</label>
                    <input type="password" name="mot_de_passe" id="mot_de_passe" placeholder="Votre mot de passe" required>
                    <small class="form-help">
                        Minimum 8 caractères avec au moins 1 majuscule, 1 minuscule, 1 chiffre et 1 caractère spécial.
                    </small>
                </div>

                <div class="form-group">
                    <label for="confirmation_mot_de_passe">Confirmer le mot de passe</label>
                    <input type="password" id="confirmation_mot_de_passe" placeholder="Confirmez votre mot de passe" required>
                    <small id="passwordError" class="form-error"></small>
                </div>

                <div class="form-group">
                    <label for="role">Rôle</label>
                    <select name="role" id="role" required>
                        <option value="">-- Choisir un rôle --</option>
                        <option value="etudiant">Étudiant</option>
                        <option value="enseignant">Enseignant</option>
                        <option value="personnel">Personnel</option>
                        <option value="visiteur">Visiteur</option>
                    </select>
                    <small class="form-help">
                        Les rôles étudiant et enseignant doivent utiliser une adresse se terminant par @utbm.fr
                    </small>
                </div>

                <button type="submit" class="auth-button">Créer mon compte</button>
            </form>

            <div class="auth-footer">
                <p>Vous avez déjà un compte ?</p>
                <a href="connexion.php">Se connecter</a>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('inscriptionForm');
        const password = document.getElementById('mot_de_passe');
        const confirmPassword = document.getElementById('confirmation_mot_de_passe');
        const passwordError = document.getElementById('passwordError');

        form.addEventListener('submit', function (e) {
            passwordError.textContent = '';

            if (password.value !== confirmPassword.value) {
                e.preventDefault();
                passwordError.textContent = 'Les mots de passe ne correspondent pas.';
                confirmPassword.focus();
            }
        });

        confirmPassword.addEventListener('input', function () {
            if (confirmPassword.value === '') {
                passwordError.textContent = '';
                return;
            }

            if (password.value !== confirmPassword.value) {
                passwordError.textContent = 'Les mots de passe ne correspondent pas.';
            } else {
                passwordError.textContent = '';
            }
        });
    </script>
</body>
</html>