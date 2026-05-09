<?php
session_start();
require_once "config/database.php";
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

$id = $_GET['id'] ?? '';

if (empty($id) || !is_numeric($id)) {
    setFlashMessage('error', "ID invalide.");
    header("Location: liste_parkings.php");
    exit;
}

$sql = "SELECT id, nom, localisation, capacite FROM parking WHERE id = :id LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$parking = $stmt->fetch();

if (!$parking) {
    setFlashMessage('error', "Parking introuvable.");
    header("Location: liste_parkings.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un parking - UTBM Parking</title>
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
                    <h1>Modifier un parking</h1>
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
                    <h2>Modification du parking</h2>
                    <a href="liste_parkings.php" class="btn-secondary">Retour à la liste</a>
                </div>

                <form action="traitement_modification_parking.php" method="POST" class="modern-form">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($parking['id']) ?>">

                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label for="nom">Nom du parking</label>
                            <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($parking['nom']) ?>" required>
                        </div>

                        <div class="form-group-modern">
                            <label for="localisation">Localisation</label>
                            <input type="text" name="localisation" id="localisation" value="<?= htmlspecialchars($parking['localisation']) ?>" required>
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label for="capacite">Capacité</label>
                        <input type="number" name="capacite" id="capacite" min="1" value="<?= htmlspecialchars($parking['capacite']) ?>" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Enregistrer les modifications</button>
                        <a href="liste_parkings.php" class="btn-secondary">Annuler</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>