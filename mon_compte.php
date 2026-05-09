<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

$utilisateur_id = $_SESSION['utilisateur_id'];
$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];
$email = $_SESSION['email'];
$flash = getFlashMessage();

$pageTitle = 'Mon compte - UTBM Parking';
$pageHeading = 'Mon compte';
$activePage = 'mon_compte';

require_once "includes/layout_start.php";

if (in_array($role, ['admin', 'super_admin'])) {
    require_once "includes/sidebar_admin.php";
} else {
    require_once "includes/sidebar_user.php";
}

require_once "includes/topbar.php";
?>

<section class="panel form-panel">
    <div class="panel-header">
        <h2>Informations du compte</h2>
    </div>

    <form action="traitement_modification_compte.php" method="POST" class="modern-form">
        <div class="form-grid">
            <div class="form-group-modern">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($nom) ?>" required>
            </div>

            <div class="form-group-modern">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group-modern">
                <label for="email">Adresse email</label>
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="form-group-modern">
                <label for="mot_de_passe_actuel">Mot de passe actuel</label>
                <input type="password" name="mot_de_passe_actuel" id="mot_de_passe_actuel" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Enregistrer les modifications</button>
        </div>
    </form>
</section>

<section class="panel form-panel" style="margin-top: 24px;">
    <div class="panel-header">
        <h2>Changer le mot de passe</h2>
    </div>

    <form action="traitement_changement_mot_de_passe.php" method="POST" class="modern-form" id="passwordForm">
        <div class="form-group-modern">
            <label for="ancien_mot_de_passe">Ancien mot de passe</label>
            <input type="password" name="ancien_mot_de_passe" id="ancien_mot_de_passe" required>
        </div>

        <div class="form-grid">
            <div class="form-group-modern">
                <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
                <input type="password" name="nouveau_mot_de_passe" id="nouveau_mot_de_passe" required>
            </div>

            <div class="form-group-modern">
                <label for="confirmation_nouveau_mot_de_passe">Confirmation</label>
                <input type="password" name="confirmation_nouveau_mot_de_passe" id="confirmation_nouveau_mot_de_passe" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Changer le mot de passe</button>
        </div>
    </form>
</section>

<?php if (!in_array($role, ['admin', 'super_admin'])): ?>
<section class="panel form-panel" style="margin-top: 24px;">
    <div class="panel-header">
        <h2>Supprimer mon compte</h2>
    </div>

    <p style="margin-bottom: 18px; color: #6b7280;">
        Cette action est définitive. Votre compte et toutes vos réservations seront supprimés.
    </p>

    <form action="traitement_suppression_compte.php" method="POST" class="modern-form" id="deleteAccountForm">
        <div class="form-group-modern">
            <label for="mot_de_passe_suppression">Entrez votre mot de passe pour confirmer</label>
            <input type="password" name="mot_de_passe" id="mot_de_passe_suppression" required>
        </div>

        <div class="form-group-modern">
            <label for="confirmation">Tapez SUPPRIMER pour confirmer</label>
            <input type="text" name="confirmation" id="confirmation" placeholder="SUPPRIMER" required>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Supprimer mon compte</button>
        </div>
    </form>
</section>
<?php else: ?>
<section class="panel form-panel" style="margin-top: 24px;">
    <div class="panel-header">
        <h2>Suppression du compte</h2>
    </div>

    <p style="color: #6b7280;">
        Pour des raisons de sécurité, un compte administrateur ne peut pas se supprimer lui-même depuis cette interface.
    </p>
</section>
<?php endif; ?>

<script>
    const passwordForm = document.getElementById('passwordForm');
    const newPassword = document.getElementById('nouveau_mot_de_passe');
    const confirmNewPassword = document.getElementById('confirmation_nouveau_mot_de_passe');

    passwordForm.addEventListener('submit', function (e) {
        if (newPassword.value !== confirmNewPassword.value) {
            e.preventDefault();
            alert('Les nouveaux mots de passe ne correspondent pas.');
        }
    });

    const deleteForm = document.getElementById('deleteAccountForm');

    if (deleteForm) {
        deleteForm.addEventListener('submit', function (e) {
            const confirmation = document.getElementById('confirmation').value.trim();

            if (confirmation !== 'SUPPRIMER') {
                e.preventDefault();
                alert('Vous devez taper SUPPRIMER pour confirmer.');
                return;
            }

            const ok = confirm('Voulez-vous vraiment supprimer définitivement votre compte ?');
            if (!ok) {
                e.preventDefault();
            }
        });
    }
</script>

<?php require_once "includes/layout_end.php"; ?>