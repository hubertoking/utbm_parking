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

$isAdminArea = in_array($role, ['admin', 'super_admin']);
$isSuperAdmin = ($role === 'super_admin');

if ($isAdminArea) {
    $sqlUsers = "SELECT COUNT(*) AS total FROM utilisateur";
    $stmtUsers = $pdo->query($sqlUsers);
    $totalUsers = (int)$stmtUsers->fetch()['total'];

    $sqlAdmins = "SELECT COUNT(*) AS total FROM utilisateur WHERE role IN ('admin', 'super_admin')";
    $stmtAdmins = $pdo->query($sqlAdmins);
    $totalAdmins = (int)$stmtAdmins->fetch()['total'];

    $sqlSuperAdmins = "SELECT COUNT(*) AS total FROM utilisateur WHERE role = 'super_admin'";
    $stmtSuperAdmins = $pdo->query($sqlSuperAdmins);
    $totalSuperAdmins = (int)$stmtSuperAdmins->fetch()['total'];

    $sqlParkings = "SELECT COUNT(*) AS total FROM parking";
    $stmtParkings = $pdo->query($sqlParkings);
    $totalParkings = (int)$stmtParkings->fetch()['total'];

    $sqlPlaces = "SELECT COUNT(*) AS total FROM place";
    $stmtPlaces = $pdo->query($sqlPlaces);
    $totalPlaces = (int)$stmtPlaces->fetch()['total'];

    $sqlPlacesLibres = "SELECT COUNT(*) AS total FROM place WHERE etat_place = 'libre'";
    $stmtPlacesLibres = $pdo->query($sqlPlacesLibres);
    $totalPlacesLibres = (int)$stmtPlacesLibres->fetch()['total'];

    $sqlPlacesOccupees = "SELECT COUNT(*) AS total FROM place WHERE etat_place = 'occupee'";
    $stmtPlacesOccupees = $pdo->query($sqlPlacesOccupees);
    $totalPlacesOccupees = (int)$stmtPlacesOccupees->fetch()['total'];

    $sqlPlacesReservees = "SELECT COUNT(*) AS total FROM place WHERE etat_place = 'reservee'";
    $stmtPlacesReservees = $pdo->query($sqlPlacesReservees);
    $totalPlacesReservees = (int)$stmtPlacesReservees->fetch()['total'];

    $sqlPlacesIndisponibles = "SELECT COUNT(*) AS total FROM place WHERE etat_place = 'indisponible'";
    $stmtPlacesIndisponibles = $pdo->query($sqlPlacesIndisponibles);
    $totalPlacesIndisponibles = (int)$stmtPlacesIndisponibles->fetch()['total'];

    $sqlResTotal = "SELECT COUNT(*) AS total FROM reservation";
    $stmtResTotal = $pdo->query($sqlResTotal);
    $totalReservations = (int)$stmtResTotal->fetch()['total'];

    $sqlResAttente = "SELECT COUNT(*) AS total FROM reservation WHERE statut = 'en_attente'";
    $stmtResAttente = $pdo->query($sqlResAttente);
    $totalResAttente = (int)$stmtResAttente->fetch()['total'];

    $sqlResValidees = "SELECT COUNT(*) AS total FROM reservation WHERE statut = 'validee'";
    $stmtResValidees = $pdo->query($sqlResValidees);
    $totalResValidees = (int)$stmtResValidees->fetch()['total'];

    $sqlResRefusees = "SELECT COUNT(*) AS total FROM reservation WHERE statut = 'refusee'";
    $stmtResRefusees = $pdo->query($sqlResRefusees);
    $totalResRefusees = (int)$stmtResRefusees->fetch()['total'];

    $sqlResAnnulees = "SELECT COUNT(*) AS total FROM reservation WHERE statut = 'annulee'";
    $stmtResAnnulees = $pdo->query($sqlResAnnulees);
    $totalResAnnulees = (int)$stmtResAnnulees->fetch()['total'];

    $tauxValidation = $totalReservations > 0 ? round(($totalResValidees / $totalReservations) * 100, 1) : 0;

    $sqlRecentes = "SELECT reservation.id,
                           utilisateur.nom,
                           utilisateur.prenom,
                           utilisateur.role AS role_utilisateur,
                           parking.nom AS nom_parking,
                           place.numero_place,
                           reservation.date_reservation,
                           reservation.heure_debut,
                           reservation.heure_fin,
                           reservation.statut
                    FROM reservation
                    JOIN utilisateur ON reservation.utilisateur_id = utilisateur.id
                    JOIN place ON reservation.place_id = place.id
                    JOIN parking ON place.parking_id = parking.id
                    ORDER BY reservation.id DESC
                    LIMIT 6";
    $stmtRecentes = $pdo->query($sqlRecentes);
    $reservationsRecentes = $stmtRecentes->fetchAll();

    $sqlUsersByRole = "SELECT role, COUNT(*) AS total
                       FROM utilisateur
                       GROUP BY role
                       ORDER BY total DESC, role ASC";
    $stmtUsersByRole = $pdo->query($sqlUsersByRole);
    $usersByRoleData = $stmtUsersByRole->fetchAll();

    $roleLabels = [];
    $roleTotals = [];
    foreach ($usersByRoleData as $row) {
        $roleLabels[] = $row['role'];
        $roleTotals[] = (int)$row['total'];
    }

    $sqlReservationsByParking = "SELECT parking.nom AS nom_parking, COUNT(*) AS total
                                 FROM reservation
                                 JOIN place ON reservation.place_id = place.id
                                 JOIN parking ON place.parking_id = parking.id
                                 GROUP BY parking.id, parking.nom
                                 ORDER BY total DESC, parking.nom ASC";
    $stmtReservationsByParking = $pdo->query($sqlReservationsByParking);
    $reservationsByParkingData = $stmtReservationsByParking->fetchAll();

    $parkingLabels = [];
    $parkingTotals = [];
    foreach ($reservationsByParkingData as $row) {
        $parkingLabels[] = $row['nom_parking'];
        $parkingTotals[] = (int)$row['total'];
    }
} else {
    $sqlMesReservations = "SELECT COUNT(*) AS total FROM reservation WHERE utilisateur_id = :utilisateur_id";
    $stmtMesReservations = $pdo->prepare($sqlMesReservations);
    $stmtMesReservations->execute(['utilisateur_id' => $utilisateur_id]);
    $mesReservations = (int)$stmtMesReservations->fetch()['total'];

    $sqlMesAttente = "SELECT COUNT(*) AS total FROM reservation WHERE utilisateur_id = :utilisateur_id AND statut = 'en_attente'";
    $stmtMesAttente = $pdo->prepare($sqlMesAttente);
    $stmtMesAttente->execute(['utilisateur_id' => $utilisateur_id]);
    $mesAttente = (int)$stmtMesAttente->fetch()['total'];

    $sqlMesValidees = "SELECT COUNT(*) AS total FROM reservation WHERE utilisateur_id = :utilisateur_id AND statut = 'validee'";
    $stmtMesValidees = $pdo->prepare($sqlMesValidees);
    $stmtMesValidees->execute(['utilisateur_id' => $utilisateur_id]);
    $mesValidees = (int)$stmtMesValidees->fetch()['total'];

    $sqlMesAnnulees = "SELECT COUNT(*) AS total FROM reservation WHERE utilisateur_id = :utilisateur_id AND statut = 'annulee'";
    $stmtMesAnnulees = $pdo->prepare($sqlMesAnnulees);
    $stmtMesAnnulees->execute(['utilisateur_id' => $utilisateur_id]);
    $mesAnnulees = (int)$stmtMesAnnulees->fetch()['total'];

    $sqlMesRefusees = "SELECT COUNT(*) AS total FROM reservation WHERE utilisateur_id = :utilisateur_id AND statut = 'refusee'";
    $stmtMesRefusees = $pdo->prepare($sqlMesRefusees);
    $stmtMesRefusees->execute(['utilisateur_id' => $utilisateur_id]);
    $mesRefusees = (int)$stmtMesRefusees->fetch()['total'];

    $sqlMesParkings = "SELECT parking.nom AS nom_parking, COUNT(*) AS total
                       FROM reservation
                       JOIN place ON reservation.place_id = place.id
                       JOIN parking ON place.parking_id = parking.id
                       WHERE reservation.utilisateur_id = :utilisateur_id
                       GROUP BY parking.id, parking.nom
                       ORDER BY total DESC, parking.nom ASC";
    $stmtMesParkings = $pdo->prepare($sqlMesParkings);
    $stmtMesParkings->execute(['utilisateur_id' => $utilisateur_id]);
    $mesParkingsData = $stmtMesParkings->fetchAll();

    $userParkingLabels = [];
    $userParkingTotals = [];
    foreach ($mesParkingsData as $row) {
        $userParkingLabels[] = $row['nom_parking'];
        $userParkingTotals[] = (int)$row['total'];
    }
}

$pageTitle = 'Dashboard - UTBM Parking';
$pageHeading = 'Tableau de bord';
$activePage = 'dashboard';

require_once "includes/layout_start.php";

if ($isAdminArea) {
    require_once "includes/sidebar_admin.php";
} else {
    require_once "includes/sidebar_user.php";
}

require_once "includes/topbar.php";
?>

<?php if ($isAdminArea): ?>

    <?php if ($isSuperAdmin): ?>
        <section class="panel" style="margin-bottom: 24px;">
            <div class="panel-header">
                <h2>Administration générale</h2>
            </div>
            <p>Accès complet à la gestion des utilisateurs, admins et réservations.</p>
        </section>
    <?php endif; ?>

    <section class="stats-grid">
        <div class="stat-card accent-red">
            <div class="stat-label">Utilisateurs</div>
            <div class="stat-value"><?= htmlspecialchars($totalUsers) ?></div>
        </div>

        <div class="stat-card accent-dark">
            <div class="stat-label">Admins</div>
            <div class="stat-value"><?= htmlspecialchars($totalAdmins) ?></div>
        </div>

        <div class="stat-card accent-red">
            <div class="stat-label">Parkings</div>
            <div class="stat-value"><?= htmlspecialchars($totalParkings) ?></div>
        </div>

        <div class="stat-card accent-dark">
            <div class="stat-label">Places libres</div>
            <div class="stat-value"><?= htmlspecialchars($totalPlacesLibres) ?></div>
        </div>

        <div class="stat-card accent-red">
            <div class="stat-label">Réservations</div>
            <div class="stat-value"><?= htmlspecialchars($totalReservations) ?></div>
        </div>

        <div class="stat-card accent-dark">
            <div class="stat-label">Taux validation</div>
            <div class="stat-value"><?= htmlspecialchars($tauxValidation) ?>%</div>
        </div>
    </section>

    <section class="charts-grid">
        <div class="panel">
            <div class="panel-header">
                <h2>État des places</h2>
            </div>
            <div class="chart-box">
                <canvas id="placesChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h2>Statut des réservations</h2>
            </div>
            <div class="chart-box">
                <canvas id="reservationsChart"></canvas>
            </div>
        </div>
    </section>

    <?php if ($isSuperAdmin): ?>
        <section class="charts-grid">
            <div class="panel">
                <div class="panel-header">
                    <h2>Répartition des utilisateurs</h2>
                </div>
                <div class="chart-box">
                    <canvas id="rolesChart"></canvas>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <h2>Réservations par parking</h2>
                </div>
                <div class="chart-box">
                    <canvas id="parkingReservationsChart"></canvas>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="content-grid">
        <div class="panel panel-large">
            <div class="panel-header">
                <h2>Réservations récentes</h2>
                <a href="liste_reservations_admin.php">Voir tout</a>
            </div>

            <?php if (count($reservationsRecentes) > 0): ?>
                <div class="table-wrapper">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Utilisateur</th>
                                <th>Rôle</th>
                                <th>Parking</th>
                                <th>Place</th>
                                <th>Date</th>
                                <th>Horaire</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservationsRecentes as $reservation): ?>
                                <tr>
                                    <td><?= htmlspecialchars($reservation['prenom']) ?> <?= htmlspecialchars($reservation['nom']) ?></td>
                                    <td><?= htmlspecialchars($reservation['role_utilisateur']) ?></td>
                                    <td><?= htmlspecialchars($reservation['nom_parking']) ?></td>
                                    <td><?= htmlspecialchars($reservation['numero_place']) ?></td>
                                    <td><?= htmlspecialchars($reservation['date_reservation']) ?></td>
                                    <td><?= htmlspecialchars($reservation['heure_debut']) ?> - <?= htmlspecialchars($reservation['heure_fin']) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= htmlspecialchars($reservation['statut']) ?>">
                                            <?= htmlspecialchars($reservation['statut']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>Aucune réservation trouvée.</p>
            <?php endif; ?>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h2>Accès rapide</h2>
            </div>
            <div class="quick-links">
                <a class="quick-link" href="liste_utilisateurs.php">Gérer les utilisateurs</a>
                <a class="quick-link" href="ajouter_utilisateur.php">Créer un utilisateur</a>
                <a class="quick-link" href="liste_parkings.php">Gérer les parkings</a>
                <a class="quick-link" href="liste_places.php">Gérer les places</a>
                <a class="quick-link" href="liste_reservations_admin.php">Gérer les réservations</a>
            </div>
        </div>
    </section>

<?php else: ?>
    <section class="stats-grid">
        <div class="stat-card accent-red">
            <div class="stat-label">Mes réservations</div>
            <div class="stat-value"><?= htmlspecialchars($mesReservations) ?></div>
        </div>

        <div class="stat-card accent-dark">
            <div class="stat-label">En attente</div>
            <div class="stat-value"><?= htmlspecialchars($mesAttente) ?></div>
        </div>

        <div class="stat-card accent-red">
            <div class="stat-label">Validées</div>
            <div class="stat-value"><?= htmlspecialchars($mesValidees) ?></div>
        </div>

        <div class="stat-card accent-dark">
            <div class="stat-label">Annulées</div>
            <div class="stat-value"><?= htmlspecialchars($mesAnnulees) ?></div>
        </div>
    </section>

    <section class="charts-grid">
        <div class="panel">
            <div class="panel-header">
                <h2>Mes réservations par statut</h2>
            </div>
            <div class="chart-box">
                <canvas id="userStatusChart"></canvas>
            </div>
        </div>

        <div class="panel">
            <div class="panel-header">
                <h2>Mes réservations par parking</h2>
            </div>
            <div class="chart-box">
                <canvas id="userParkingChart"></canvas>
            </div>
        </div>
    </section>

    <section class="content-grid single-column">
        <div class="panel">
            <div class="panel-header">
                <h2>Actions rapides</h2>
            </div>
            <div class="quick-links">
                <a class="quick-link" href="reservation_ajax.php">Réserver une place</a>
                <a class="quick-link" href="mes_reservations.php">Mes réservations</a>
                <a class="quick-link" href="mon_compte.php">Mon compte</a>
            </div>
        </div>
    </section>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php if ($isAdminArea): ?>
<script>
    new Chart(document.getElementById('placesChart'), {
        type: 'doughnut',
        data: {
            labels: ['Libres', 'Occupées', 'Réservées', 'Indisponibles'],
            datasets: [{
                data: [
                    <?= (int)$totalPlacesLibres ?>,
                    <?= (int)$totalPlacesOccupees ?>,
                    <?= (int)$totalPlacesReservees ?>,
                    <?= (int)$totalPlacesIndisponibles ?>
                ],
                backgroundColor: ['#16a34a', '#1f2937', '#e30613', '#9ca3af'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    new Chart(document.getElementById('reservationsChart'), {
        type: 'bar',
        data: {
            labels: ['En attente', 'Validées', 'Refusées', 'Annulées'],
            datasets: [{
                label: 'Réservations',
                data: [
                    <?= (int)$totalResAttente ?>,
                    <?= (int)$totalResValidees ?>,
                    <?= (int)$totalResRefusees ?>,
                    <?= (int)$totalResAnnulees ?>
                ],
                backgroundColor: ['#f59e0b', '#16a34a', '#dc2626', '#6b7280'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    <?php if ($isSuperAdmin): ?>
    new Chart(document.getElementById('rolesChart'), {
        type: 'polarArea',
        data: {
            labels: <?= json_encode($roleLabels) ?>,
            datasets: [{
                data: <?= json_encode($roleTotals) ?>,
                backgroundColor: ['#111827', '#e30613', '#1d4ed8', '#7c3aed', '#16a34a', '#f59e0b']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    new Chart(document.getElementById('parkingReservationsChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($parkingLabels) ?>,
            datasets: [{
                label: 'Réservations',
                data: <?= json_encode($parkingTotals) ?>,
                fill: false,
                tension: 0.35,
                borderColor: '#e30613',
                backgroundColor: '#e30613',
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
    <?php endif; ?>
</script>
<?php else: ?>
<script>
    new Chart(document.getElementById('userStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['En attente', 'Validées', 'Refusées', 'Annulées'],
            datasets: [{
                data: [
                    <?= (int)$mesAttente ?>,
                    <?= (int)$mesValidees ?>,
                    <?= (int)$mesRefusees ?>,
                    <?= (int)$mesAnnulees ?>
                ],
                backgroundColor: ['#f59e0b', '#16a34a', '#dc2626', '#6b7280'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });

    new Chart(document.getElementById('userParkingChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($userParkingLabels) ?>,
            datasets: [{
                label: 'Réservations',
                data: <?= json_encode($userParkingTotals) ?>,
                backgroundColor: ['#e30613', '#111827', '#16a34a', '#f59e0b', '#6b7280', '#1d4ed8'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });
</script>
<?php endif; ?>

<?php require_once "includes/layout_end.php"; ?>