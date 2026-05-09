<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

if ($_SESSION['role'] !== 'admin') {
    setFlashMessage('error', "Accès refusé. Cette page est réservée à l'administrateur.");
    header("Location: dashboard.php");
    exit;
}

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];
$flash = getFlashMessage();

$sort = $_GET['sort'] ?? 'id_desc';

$sortOptions = [
    'id_desc' => 'place.id DESC',
    'id_asc' => 'place.id ASC',
    'numero_asc' => 'place.numero_place ASC',
    'numero_desc' => 'place.numero_place DESC',
    'type_asc' => 'place.type_place ASC',
    'type_desc' => 'place.type_place DESC',
    'etat_asc' => 'place.etat_place ASC',
    'etat_desc' => 'place.etat_place DESC'
];

$orderBy = $sortOptions[$sort] ?? 'place.id DESC';

$sql = "SELECT place.id, place.numero_place, place.type_place, place.etat_place, parking.nom AS nom_parking
        FROM place
        JOIN parking ON place.parking_id = parking.id
        ORDER BY $orderBy";

$stmt = $pdo->query($sql);
$places = $stmt->fetchAll();

$pageTitle = 'Liste des places - UTBM Parking';
$pageHeading = 'Liste des places';
$activePage = 'places';

require_once "includes/layout_start.php";
require_once "includes/sidebar_admin.php";
require_once "includes/topbar.php";
?>

<section class="panel">
    <div class="panel-header">
        <h2>Gestion des places</h2>
        <a href="ajouter_place.php" class="btn-primary">+ Ajouter une place</a>
    </div>

    <form method="GET" action="liste_places.php" class="modern-form filter-form">
        <div class="form-grid">
            <div class="form-group-modern">
                <label for="sort">Trier par</label>
                <select name="sort" id="sort">
                    <option value="id_desc" <?= $sort === 'id_desc' ? 'selected' : '' ?>>Plus récentes d'abord</option>
                    <option value="id_asc" <?= $sort === 'id_asc' ? 'selected' : '' ?>>Plus anciennes d'abord</option>
                    <option value="numero_asc" <?= $sort === 'numero_asc' ? 'selected' : '' ?>>Numéro A → Z</option>
                    <option value="numero_desc" <?= $sort === 'numero_desc' ? 'selected' : '' ?>>Numéro Z → A</option>
                    <option value="type_asc" <?= $sort === 'type_asc' ? 'selected' : '' ?>>Type A → Z</option>
                    <option value="type_desc" <?= $sort === 'type_desc' ? 'selected' : '' ?>>Type Z → A</option>
                    <option value="etat_asc" <?= $sort === 'etat_asc' ? 'selected' : '' ?>>État A → Z</option>
                    <option value="etat_desc" <?= $sort === 'etat_desc' ? 'selected' : '' ?>>État Z → A</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Appliquer le tri</button>
            <a href="liste_places.php" class="btn-secondary">Réinitialiser</a>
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
                        <th>Actions</th>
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
                                <div class="table-actions">
                                    <a class="action-link edit-link" href="modifier_place.php?id=<?= urlencode($place['id']) ?>">Modifier</a>
                                    <a class="action-link delete-link"
                                       href="supprimer_place.php?id=<?= urlencode($place['id']) ?>"
                                       onclick="return confirm('Voulez-vous vraiment supprimer cette place ?');">
                                       Supprimer
                                    </a>
                                </div>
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

<?php require_once "includes/layout_end.php"; ?>