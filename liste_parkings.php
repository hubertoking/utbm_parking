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

$flash = getFlashMessage();

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];

$sort = $_GET['sort'] ?? 'id_desc';

$sortOptions = [
    'id_desc' => 'id DESC',
    'id_asc' => 'id ASC',
    'nom_asc' => 'nom ASC',
    'nom_desc' => 'nom DESC',
    'capacite_asc' => 'capacite ASC',
    'capacite_desc' => 'capacite DESC'
];

$orderBy = $sortOptions[$sort] ?? 'id DESC';

$sql = "SELECT id, nom, localisation, capacite, date_creation
        FROM parking
        ORDER BY $orderBy";

$stmt = $pdo->query($sql);
$parkings = $stmt->fetchAll();

$pageTitle = 'Liste des parkings - UTBM Parking';
$pageHeading = 'Liste des parkings';
$activePage = 'parkings';

require_once "includes/layout_start.php";
require_once "includes/sidebar_admin.php";
require_once "includes/topbar.php";
?>

<section class="panel">
    <div class="panel-header">
        <h2>Gestion des parkings</h2>
        <a href="ajouter_parking.php" class="btn-primary">+ Ajouter un parking</a>
    </div>

    <form method="GET" action="liste_parkings.php" class="modern-form filter-form">
        <div class="form-grid">
            <div class="form-group-modern">
                <label for="sort">Trier par</label>
                <select name="sort" id="sort">
                    <option value="id_desc" <?= $sort === 'id_desc' ? 'selected' : '' ?>>Plus récents d'abord</option>
                    <option value="id_asc" <?= $sort === 'id_asc' ? 'selected' : '' ?>>Plus anciens d'abord</option>
                    <option value="nom_asc" <?= $sort === 'nom_asc' ? 'selected' : '' ?>>Nom A → Z</option>
                    <option value="nom_desc" <?= $sort === 'nom_desc' ? 'selected' : '' ?>>Nom Z → A</option>
                    <option value="capacite_asc" <?= $sort === 'capacite_asc' ? 'selected' : '' ?>>Capacité croissante</option>
                    <option value="capacite_desc" <?= $sort === 'capacite_desc' ? 'selected' : '' ?>>Capacité décroissante</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Appliquer le tri</button>
            <a href="liste_parkings.php" class="btn-secondary">Réinitialiser</a>
        </div>
    </form>

    <?php if (count($parkings) > 0): ?>
        <div class="table-wrapper">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Localisation</th>
                        <th>Capacité</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($parkings as $parking): ?>
                        <tr>
                            <td><?= htmlspecialchars($parking['id']) ?></td>
                            <td><?= htmlspecialchars($parking['nom']) ?></td>
                            <td><?= htmlspecialchars($parking['localisation']) ?></td>
                            <td><?= htmlspecialchars($parking['capacite']) ?></td>
                            <td><?= htmlspecialchars($parking['date_creation']) ?></td>
                            <td>
                                <div class="table-actions">
                                    <a class="action-link edit-link" href="modifier_parking.php?id=<?= urlencode($parking['id']) ?>">Modifier</a>
                                    <a class="action-link delete-link"
                                       href="supprimer_parking.php?id=<?= urlencode($parking['id']) ?>"
                                       onclick="return confirm('Voulez-vous vraiment supprimer ce parking ?');">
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
        <p>Aucun parking trouvé.</p>
    <?php endif; ?>
</section>

<?php require_once "includes/layout_end.php"; ?>