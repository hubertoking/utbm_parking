<?php
session_start();
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

if (!in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    setFlashMessage('error', "Accès refusé.");
    header("Location: dashboard.php");
    exit;
}

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];
$flash = getFlashMessage();

$rolesDisponibles = ['etudiant', 'enseignant', 'personnel', 'visiteur'];

if ($role === 'super_admin') {
    array_unshift($rolesDisponibles, 'admin');
}

$pageTitle = 'Ajouter un utilisateur - UTBM Parking';
$pageHeading = 'Ajouter un utilisateur';
$activePage = 'utilisateurs';

require_once "includes/layout_start.php";
require_once "includes/sidebar_admin.php";
require_once "includes/topbar.php";
?>

<section class="panel form-panel">
    <div class="panel-header">
        <h2>Nouveau compte utilisateur</h2>
        <a href="liste_utilisateurs.php" class="btn-secondary">Retour à la liste</a>
    </div>

    <form action="traitement_ajout_utilisateur.php" method="POST" class="modern-form">
        <div class="form-grid">
            <div class="form-group-modern">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" required>
            </div>

            <div class="form-group-modern">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" required>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group-modern">
                <label for="email">Adresse email</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div class="form-group-modern">
                <label for="role">Rôle</label>
                <select name="role" id="role" required>
                    <option value="">-- Choisir un rôle --</option>
                    <?php foreach ($rolesDisponibles as $roleOption): ?>
                        <option value="<?= htmlspecialchars($roleOption) ?>"><?= htmlspecialchars($roleOption) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group-modern">
                <label for="mot_de_passe">Mot de passe</label>
                <input type="password" name="mot_de_passe" id="mot_de_passe" required>
            </div>

            <div class="form-group-modern">
                <label for="confirmation_mot_de_passe">Confirmation du mot de passe</label>
                <input type="password" name="confirmation_mot_de_passe" id="confirmation_mot_de_passe" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Créer l'utilisateur</button>
            <a href="liste_utilisateurs.php" class="btn-secondary">Annuler</a>
        </div>
    </form>
</section>

<script>
    const addUserForm = document.querySelector('form');
    const passwordInput = document.getElementById('mot_de_passe');
    const confirmPasswordInput = document.getElementById('confirmation_mot_de_passe');

    addUserForm.addEventListener('submit', function (e) {
        if (passwordInput.value !== confirmPasswordInput.value) {
            e.preventDefault();
            alert('Les mots de passe ne correspondent pas.');
        }
    });
</script>

<?php require_once "includes/layout_end.php"; ?>