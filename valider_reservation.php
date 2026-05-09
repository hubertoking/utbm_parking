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

$id = $_GET['id'] ?? '';

if (empty($id) || !is_numeric($id)) {
    die("ID invalide.");
}

$sql = "SELECT id, place_id, statut, date_reservation, heure_debut
        FROM reservation
        WHERE id = :id
        LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$reservation = $stmt->fetch();

if (!$reservation) {
    die("Réservation introuvable.");
}

if ($reservation['statut'] !== 'en_attente') {
    die("Seules les réservations en attente peuvent être validées.");
}

// Interdire la validation d'une réservation passée
$debutReservation = new DateTime($reservation['date_reservation'] . ' ' . $reservation['heure_debut']);
$maintenant = new DateTime();

if ($debutReservation <= $maintenant) {
    die("Impossible de valider une réservation déjà commencée ou passée.");
}

$sqlUpdate = "UPDATE reservation SET statut = 'validee' WHERE id = :id";
$stmtUpdate = $pdo->prepare($sqlUpdate);
$stmtUpdate->execute(['id' => $id]);

$sqlPlace = "UPDATE place SET etat_place = 'reservee' WHERE id = :place_id";
$stmtPlace = $pdo->prepare($sqlPlace);
$stmtPlace->execute(['place_id' => $reservation['place_id']]);

header("Location: liste_reservations_admin.php");
exit;
?>