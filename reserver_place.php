<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];
$flash = getFlashMessage();

$id = $_GET['id'] ?? '';
$parking_id = $_GET['parking_id'] ?? '';
$date_reservation = $_GET['date_reservation'] ?? '';
$heure_debut = $_GET['heure_debut'] ?? '';
$heure_fin = $_GET['heure_fin'] ?? '';

if (empty($id) || !is_numeric($id) || empty($parking_id) || !is_numeric($parking_id)) {
    setFlashMessage('error', "Sélection invalide.");
    header("Location: reservation_ajax.php");
    exit;
}

$sql = "SELECT place.id, place.numero_place, place.type_place, place.etat_place, place.parking_id, parking.nom AS nom_parking
        FROM place
        JOIN parking ON place.parking_id = parking.id
        WHERE place.id = :id
        LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$place = $stmt->fetch();

if (!$place) {
    setFlashMessage('error', "Place introuvable.");
    header("Location: reservation_ajax.php");
    exit;
}

if ((int)$place['parking_id'] !== (int)$parking_id) {
    setFlashMessage('error', "La place sélectionnée ne correspond pas au parking choisi.");
    header("Location: reservation_ajax.php");
    exit;
}

if ($place['etat_place'] === 'indisponible') {
    setFlashMessage('error', "Cette place est indisponible.");
    header("Location: reservation_ajax.php");
    exit;
}

$pageTitle = 'Confirmer une réservation - UTBM Parking';
$pageHeading = 'Confirmer une réservation';
$activePage = 'reserver';

require_once "includes/layout_start.php";
require_once "includes/sidebar_user.php";
require_once "includes/topbar.php";
?>

<section class="panel form-panel">
    <div class="panel-header">
        <h2>Détails de la place</h2>
        <a href="reservation_ajax.php" class="btn-secondary">Retour à la recherche</a>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <span class="info-label">Parking</span>
            <strong><?= htmlspecialchars($place['nom_parking']) ?></strong>
        </div>

        <div class="info-card">
            <span class="info-label">Place</span>
            <strong><?= htmlspecialchars($place['numero_place']) ?></strong>
        </div>

        <div class="info-card">
            <span class="info-label">Type</span>
            <strong><?= htmlspecialchars($place['type_place']) ?></strong>
        </div>

        <div class="info-card">
            <span class="info-label">État</span>
            <strong><?= htmlspecialchars($place['etat_place']) ?></strong>
        </div>
    </div>

    <form action="traitement_reservation.php" method="POST" class="modern-form reservation-form">
        <input type="hidden" name="place_id" value="<?= htmlspecialchars($place['id']) ?>">
        <input type="hidden" name="parking_id" value="<?= htmlspecialchars($parking_id) ?>">

        <div class="form-grid">
            <div class="form-group-modern">
                <label for="date_reservation">Date de réservation</label>
                <input type="date" name="date_reservation" id="date_reservation" min="<?= date('Y-m-d') ?>" value="<?= htmlspecialchars($date_reservation) ?>" required>
            </div>

            <div class="form-group-modern">
                <label for="heure_debut">Heure de début</label>
                <input type="time" name="heure_debut" id="heure_debut" value="<?= htmlspecialchars($heure_debut) ?>" required>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group-modern">
                <label for="heure_fin">Heure de fin</label>
                <input type="time" name="heure_fin" id="heure_fin" value="<?= htmlspecialchars($heure_fin) ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Confirmer la réservation</button>
            <a href="reservation_ajax.php" class="btn-secondary">Annuler</a>
        </div>
    </form>
</section>

<?php require_once "includes/layout_end.php"; ?>