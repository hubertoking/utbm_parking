<?php
session_start();
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    setFlashMessage('error', "Accès refusé.");
    header("Location: dashboard.php");
    exit;
}

$flash = getFlashMessage();

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un parking - UTBM Parking</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div>
                <div class="brand">
                    <div class="brand-mark">U</div>
                    <div>
                        <h2>UTBM Parking</h2>
                        <p>Gestion intelligente</p>
                    </div>
                </div>

                <nav class="sidebar-nav">
                    <a href="dashboard.php">Dashboard</a>
                    <a href="liste_utilisateurs.php">Utilisateurs</a>
                    <a href="liste_parkings.php" class="active">Parkings</a>
                    <a href="liste_places.php">Places</a>
                    <a href="liste_reservations_admin.php">Réservations</a>
                    <a href="deconnexion.php">Déconnexion</a>
                </nav>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <h1>Ajouter un parking</h1>
                    <p>Bonjour <?= htmlspecialchars($prenom) ?> <?= htmlspecialchars($nom) ?></p>
                </div>
                <div class="topbar-user">
                    <span class="role-badge"><?= htmlspecialchars($role) ?></span>
                </div>
            </header>

            <?php if ($flash): ?>
                <div class="flash-message flash-<?= htmlspecialchars($flash['type']) ?>">
                    <?= htmlspecialchars($flash['message']) ?>
                </div>
            <?php endif; ?>

            <section class="panel form-panel">
                <div class="panel-header">
                    <h2>Nouveau parking</h2>
                    <a href="liste_parkings.php" class="btn-secondary">Retour à la liste</a>
                </div>

                <form action="traitement_ajout_parking.php" method="POST" class="modern-form">
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label for="nom">Nom du parking</label>
                            <input type="text" name="nom" id="nom" placeholder="Ex : Parking Belfort" required>
                        </div>

                        <div class="form-group-modern">
                            <label for="localisation">Localisation</label>
                            <input type="text" name="localisation" id="localisation" placeholder="Ex : Campus Belfort" required>
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label for="capacite">Capacité</label>
                        <input type="number" name="capacite" id="capacite" min="1" placeholder="Ex : 50" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Enregistrer</button>
                        <a href="liste_parkings.php" class="btn-secondary">Annuler</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>