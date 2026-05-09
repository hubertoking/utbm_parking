<?php
session_start();
require_once "config/database.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

$utilisateur_id = $_SESSION['utilisateur_id'];
$id = $_GET['id'] ?? '';

if (empty($id) || !is_numeric($id)) {
    die("ID invalide.");
}

$sql = "SELECT id, place_id, statut, utilisateur_id, date_reservation, heure_debut
        FROM reservation
        WHERE id = :id
        LIMIT 1";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$reservation = $stmt->fetch();

if (!$reservation) {
    die("Réservation introuvable.");
}

if ($reservation['utilisateur_id'] != $utilisateur_id) {
    die("Accès refusé. Vous ne pouvez annuler que vos propres réservations.");
}

if (!in_array($reservation['statut'], ['en_attente', 'validee'])) {
    die("Cette réservation ne peut pas être annulée.");
}

// Empêcher l'annulation d'une réservation déjà commencée ou passée
$debutReservation = new DateTime($reservation['date_reservation'] . ' ' . $reservation['heure_debut']);
$maintenant = new DateTime();

if ($debutReservation <= $maintenant) {
    die("Vous ne pouvez plus annuler une réservation déjà commencée ou passée.");
}

$sqlUpdate = "UPDATE reservation SET statut = 'annulee' WHERE id = :id";
$stmtUpdate = $pdo->prepare($sqlUpdate);
$stmtUpdate->execute(['id' => $id]);

$sqlPlace = "UPDATE place SET etat_place = 'libre' WHERE id = :place_id";
$stmtPlace = $pdo->prepare($sqlPlace);
$stmtPlace->execute(['place_id' => $reservation['place_id']]);

header("Location: mes_reservations.php");
exit;
?>