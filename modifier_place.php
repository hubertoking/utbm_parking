<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    die("Accès refusé.");
}

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];

$id = $_GET['id'] ?? '';

if (empty($id) || !is_numeric($id)) {
    die("ID invalide.");
}

$sql = "SELECT id, numero_place, type_place, etat_place, parking_id FROM place WHERE id = :id LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$place = $stmt->fetch();

if (!$place) {
    die("Place introuvable.");
}

$sqlParkings = "SELECT id, nom FROM parking ORDER BY nom ASC";
$stmtParkings = $pdo->query($sqlParkings);
$parkings = $stmtParkings->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une place - UTBM Parking</title>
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
                    <a href="liste_parkings.php">Parkings</a>
                    <a href="liste_places.php" class="active">Places</a>
                    <a href="liste_reservations_admin.php">Réservations</a>
                    <a href="deconnexion.php">Déconnexion</a>
                </nav>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <h1>Modifier une place</h1>
                    <p>Bonjour <?= htmlspecialchars($prenom) ?> <?= htmlspecialchars($nom) ?></p>
                </div>
                <div class="topbar-user">
                    <span class="role-badge"><?= htmlspecialchars($role) ?></span>
                </div>
            </header>

            <section class="panel form-panel">
                <div class="panel-header">
                    <h2>Modification de la place</h2>
                    <a href="liste_places.php" class="btn-secondary">Retour à la liste</a>
                </div>

                <form action="traitement_modification_place.php" method="POST" class="modern-form">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($place['id']) ?>">

                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label for="numero_place">Numéro de place</label>
                            <input type="text" name="numero_place" id="numero_place" value="<?= htmlspecialchars($place['numero_place']) ?>" required>
                        </div>

                        <div class="form-group-modern">
                            <label for="parking_id">Parking</label>
                            <select name="parking_id" id="parking_id" required>
                                <?php foreach ($parkings as $parking): ?>
                                    <option value="<?= htmlspecialchars($parking['id']) ?>"
                                        <?= $place['parking_id'] == $parking['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($parking['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label for="type_place">Type de place</label>
                            <select name="type_place" id="type_place" required>
                                <option value="standard" <?= $place['type_place'] === 'standard' ? 'selected' : '' ?>>Standard</option>
                                <option value="personnel" <?= $place['type_place'] === 'personnel' ? 'selected' : '' ?>>Personnel</option>
                                <option value="visiteur" <?= $place['type_place'] === 'visiteur' ? 'selected' : '' ?>>Visiteur</option>
                                <option value="pmr" <?= $place['type_place'] === 'pmr' ? 'selected' : '' ?>>PMR</option>
                                <option value="moto" <?= $place['type_place'] === 'moto' ? 'selected' : '' ?>>Moto</option>
                                <option value="electrique" <?= $place['type_place'] === 'electrique' ? 'selected' : '' ?>>Électrique</option>
                            </select>
                        </div>

                        <div class="form-group-modern">
                            <label for="etat_place">État</label>
                            <select name="etat_place" id="etat_place" required>
                                <option value="libre" <?= $place['etat_place'] === 'libre' ? 'selected' : '' ?>>Libre</option>
                                <option value="occupee" <?= $place['etat_place'] === 'occupee' ? 'selected' : '' ?>>Occupée</option>
                                <option value="reservee" <?= $place['etat_place'] === 'reservee' ? 'selected' : '' ?>>Réservée</option>
                                <option value="indisponible" <?= $place['etat_place'] === 'indisponible' ? 'selected' : '' ?>>Indisponible</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Enregistrer les modifications</button>
                        <a href="liste_places.php" class="btn-secondary">Annuler</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
</body>
</html>