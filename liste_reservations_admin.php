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

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];
$flash = getFlashMessage();

$statut = $_GET['statut'] ?? '';
$sort = $_GET['sort'] ?? 'id_desc';

$statutsAutorises = ['en_attente', 'validee', 'refusee', 'annulee', 'terminee'];

$sortOptions = [
    'id_desc' => 'reservation.id DESC',
    'id_asc' => 'reservation.id ASC',
    'date_desc' => 'reservation.date_reservation DESC, reservation.heure_debut DESC',
    'date_asc' => 'reservation.date_reservation ASC, reservation.heure_debut ASC',
    'statut_asc' => 'reservation.statut ASC',
    'statut_desc' => 'reservation.statut DESC'
];

$orderBy = $sortOptions[$sort] ?? 'reservation.id DESC';

$sql = "SELECT reservation.id,
               reservation.date_reservation,
               reservation.heure_debut,
               reservation.heure_fin,
               reservation.statut,
               utilisateur.nom,
               utilisateur.prenom,
               utilisateur.email,
               place.numero_place,
               parking.nom AS nom_parking
        FROM reservation
        JOIN utilisateur ON reservation.utilisateur_id = utilisateur.id
        JOIN place ON reservation.place_id = place.id
        JOIN parking ON place.parking_id = parking.id";

$params = [];

if (!empty($statut) && in_array($statut, $statutsAutorises)) {
    $sql .= " WHERE reservation.statut = :statut";
    $params['statut'] = $statut;
}

$sql .= " ORDER BY $orderBy";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$reservations = $stmt->fetchAll();

$pageTitle = 'Gestion des réservations - UTBM Parking';
$pageHeading = 'Gestion des réservations';
$activePage = 'reservations';

require_once "includes/layout_start.php";
require_once "includes/sidebar_admin.php";
require_once "includes/topbar.php";
?>

<section class="panel">
    <div class="panel-header">
        <h2>Liste des réservations</h2>
    </div>

    <form method="GET" action="liste_reservations_admin.php" class="modern-form filter-form">
        <div class="form-grid">
            <div class="form-group-modern">
                <label for="statut">Filtrer par statut</label>
                <select name="statut" id="statut">
                    <option value="">-- Tous les statuts --</option>
                    <option value="en_attente" <?= ($statut === 'en_attente') ? 'selected' : '' ?>>En attente</option>
                    <option value="validee" <?= ($statut === 'validee') ? 'selected' : '' ?>>Validée</option>
                    <option value="refusee" <?= ($statut === 'refusee') ? 'selected' : '' ?>>Refusée</option>
                    <option value="annulee" <?= ($statut === 'annulee') ? 'selected' : '' ?>>Annulée</option>
                    <option value="terminee" <?= ($statut === 'terminee') ? 'selected' : '' ?>>Terminée</option>
                </select>
            </div>

            <div class="form-group-modern">
                <label for="sort">Trier par</label>
                <select name="sort" id="sort">
                    <option value="id_desc" <?= ($sort === 'id_desc') ? 'selected' : '' ?>>Plus récentes d'abord</option>
                    <option value="id_asc" <?= ($sort === 'id_asc') ? 'selected' : '' ?>>Plus anciennes d'abord</option>
                    <option value="date_desc" <?= ($sort === 'date_desc') ? 'selected' : '' ?>>Date décroissante</option>
                    <option value="date_asc" <?= ($sort === 'date_asc') ? 'selected' : '' ?>>Date croissante</option>
                    <option value="statut_asc" <?= ($sort === 'statut_asc') ? 'selected' : '' ?>>Statut A → Z</option>
                    <option value="statut_desc" <?= ($sort === 'statut_desc') ? 'selected' : '' ?>>Statut Z → A</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Appliquer</button>
            <a href="liste_reservations_admin.php" class="btn-secondary">Réinitialiser</a>
        </div>
    </form>

    <?php if (count($reservations) > 0): ?>
        <div class="table-wrapper">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Parking</th>
                        <th>Place</th>
                        <th>Date</th>
                        <th>Heure début</th>
                        <th>Heure fin</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?= htmlspecialchars($reservation['id']) ?></td>
                            <td><?= htmlspecialchars($reservation['prenom']) ?> <?= htmlspecialchars($reservation['nom']) ?></td>
                            <td><?= htmlspecialchars($reservation['email']) ?></td>
                            <td><?= htmlspecialchars($reservation['nom_parking']) ?></td>
                            <td><?= htmlspecialchars($reservation['numero_place']) ?></td>
                            <td><?= htmlspecialchars($reservation['date_reservation']) ?></td>
                            <td><?= htmlspecialchars($reservation['heure_debut']) ?></td>
                            <td><?= htmlspecialchars($reservation['heure_fin']) ?></td>
                            <td>
                                <span class="status-badge status-<?= htmlspecialchars($reservation['statut']) ?>">
                                    <?= htmlspecialchars($reservation['statut']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($reservation['statut'] === 'en_attente'): ?>
                                    <div class="table-actions">
                                        <a class="action-link edit-link" href="valider_reservation.php?id=<?= urlencode($reservation['id']) ?>">Valider</a>
                                        <a class="action-link delete-link"
                                           href="refuser_reservation.php?id=<?= urlencode($reservation['id']) ?>"
                                           onclick="return confirm('Voulez-vous vraiment refuser cette réservation ?');">
                                           Refuser
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span class="muted-text">Aucune action</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>Aucune réservation trouvée.</p>
    <?php endif; ?>
</section>

<?php require_once "includes/layout_end.php"; ?>