<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];

// Récupérer les parkings pour le filtre
$sqlParkings = "SELECT id, nom FROM parking ORDER BY nom ASC";
$stmtParkings = $pdo->query($sqlParkings);
$parkings = $stmtParkings->fetchAll();

// Récupérer le filtre sélectionné
$parking_id = $_GET['parking_id'] ?? '';

// Requête de base
$sql = "SELECT place.id, place.numero_place, place.type_place, place.etat_place, parking.nom AS nom_parking
        FROM place
        JOIN parking ON place.parking_id = parking.id";

$params = [];

if (!empty($parking_id) && is_numeric($parking_id)) {
    $sql .= " WHERE parking.id = :parking_id";
    $params['parking_id'] = $parking_id;
}

$sql .= " ORDER BY parking.nom ASC, place.numero_place ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$places = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réserver une place - UTBM Parking</title>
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
                    <a href="liste_places_utilisateur.php" class="active">Réserver</a>
                    <a href="mes_reservations.php">Mes réservations</a>
                    <a href="deconnexion.php">Déconnexion</a>
                </nav>
            </div>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div>
                    <h1>Réserver une place</h1>
                    <p>Bonjour <?= htmlspecialchars($prenom) ?> <?= htmlspecialchars($nom) ?></p>
                </div>
                <div class="topbar-user">
                    <span class="role-badge"><?= htmlspecialchars($role) ?></span>
                </div>
            </header>

            <section class="panel">
                <div class="panel-header">
                    <h2>Places disponibles</h2>
                </div>

                <form method="GET" action="liste_places_utilisateur.php" class="modern-form filter-form">
                    <div class="form-grid">
                        <div class="form-group-modern">
                            <label for="parking_id">Filtrer par parking</label>
                            <select name="parking_id" id="parking_id">
                                <option value="">-- Tous les parkings --</option>
                                <?php foreach ($parkings as $parking): ?>
                                    <option value="<?= htmlspecialchars($parking['id']) ?>"
                                        <?= ($parking_id == $parking['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($parking['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Filtrer</button>
                        <a href="liste_places_utilisateur.php" class="btn-secondary">Réinitialiser</a>
                    </div>
                </form>

                <?php if (count($places) > 0): ?>
                    <div class="table-wrapper">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Numéro</th>
                                    <th>Type</th>
                                    <th>État</th>
                                    <th>Parking</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($places as $place): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($place['id']) ?></td>
                                        <td><?= htmlspecialchars($place['numero_place']) ?></td>
                                        <td><?= htmlspecialchars($place['type_place']) ?></td>
                                        <td>
                                            <span class="status-badge state-<?= htmlspecialchars($place['etat_place']) ?>">
                                                <?= htmlspecialchars($place['etat_place']) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($place['nom_parking']) ?></td>
                                        <td>
                                            <?php if ($place['etat_place'] === 'libre'): ?>
                                                <a class="btn-primary btn-small" href="reserver_place.php?id=<?= urlencode($place['id']) ?>">
                                                    Réserver
                                                </a>
                                            <?php else: ?>
                                                <span class="muted-text">Indisponible</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>Aucune place trouvée.</p>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>