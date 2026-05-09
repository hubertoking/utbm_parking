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
$flash = getFlashMessage();

$sql = "SELECT reservation.id,
               reservation.date_reservation,
               reservation.heure_debut,
               reservation.heure_fin,
               reservation.statut,
               place.numero_place,
               parking.nom AS nom_parking
        FROM reservation
        JOIN place ON reservation.place_id = place.id
        JOIN parking ON place.parking_id = parking.id
        WHERE reservation.utilisateur_id = :utilisateur_id
        ORDER BY reservation.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute(['utilisateur_id' => $utilisateur_id]);
$reservations = $stmt->fetchAll();

$pageTitle = 'Mes réservations - UTBM Parking';
$pageHeading = 'Mes réservations';
$activePage = 'mes_reservations';

require_once "includes/layout_start.php";
require_once "includes/sidebar_user.php";
require_once "includes/topbar.php";
?>

<section class="panel">
    <div class="panel-header">
        <h2>Historique de mes réservations</h2>
        <a href="reservation_ajax.php" class="btn-primary">Réserver une place</a>
    </div>

    <?php if (count($reservations) > 0): ?>
        <div class="table-wrapper">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Parking</th>
                        <th>Place</th>
                        <th>Date</th>
                        <th>Heure début</th>
                        <th>Heure fin</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $reservation): ?>
                        <tr>
                            <td><?= htmlspecialchars($reservation['id']) ?></td>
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
                                <?php if (in_array($reservation['statut'], ['en_attente', 'validee'])): ?>
                                    <a class="action-link delete-link"
                                       href="annuler_reservation.php?id=<?= urlencode($reservation['id']) ?>"
                                       onclick="return confirm('Voulez-vous vraiment annuler cette réservation ?');">
                                       Annuler
                                    </a>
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
        <p>Vous n'avez aucune réservation.</p>
    <?php endif; ?>
</section>

<?php require_once "includes/layout_end.php"; ?>