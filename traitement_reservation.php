<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    setFlashMessage('error', "Méthode non autorisée.");
    header("Location: reservation_ajax.php");
    exit;
}

$utilisateur_id = $_SESSION['utilisateur_id'];
$role = $_SESSION['role'];

$place_id = $_POST['place_id'] ?? '';
$parking_id = $_POST['parking_id'] ?? '';
$date_reservation = $_POST['date_reservation'] ?? '';
$heure_debut = $_POST['heure_debut'] ?? '';
$heure_fin = $_POST['heure_fin'] ?? '';

if (empty($place_id) || empty($parking_id) || empty($date_reservation) || empty($heure_debut) || empty($heure_fin)) {
    setFlashMessage('error', "Tous les champs sont obligatoires.");
    header("Location: reservation_ajax.php");
    exit;
}

if (!is_numeric($place_id) || !is_numeric($parking_id)) {
    setFlashMessage('error', "Sélection invalide.");
    header("Location: reservation_ajax.php");
    exit;
}

$date_obj = DateTime::createFromFormat('Y-m-d', $date_reservation);
$today = new DateTime('today');

if (!$date_obj || $date_obj->format('Y-m-d') !== $date_reservation) {
    setFlashMessage('error', "Date invalide.");
    header("Location: reservation_ajax.php");
    exit;
}

if ($date_obj < $today) {
    setFlashMessage('error', "Vous ne pouvez pas réserver une date passée.");
    header("Location: reservation_ajax.php");
    exit;
}

if ($heure_fin <= $heure_debut) {
    setFlashMessage('error', "L'heure de fin doit être supérieure à l'heure de début.");
    header("Location: reservation_ajax.php");
    exit;
}

$now = new DateTime();
if ($date_reservation === $today->format('Y-m-d')) {
    if (($heure_debut . ':00') <= $now->format('H:i:s')) {
        setFlashMessage('error', "Pour aujourd'hui, l'heure de début doit être dans le futur.");
        header("Location: reservation_ajax.php");
        exit;
    }
}

$sqlPlace = "SELECT id, parking_id, etat_place, type_place FROM place WHERE id = :id LIMIT 1";
$stmtPlace = $pdo->prepare($sqlPlace);
$stmtPlace->execute(['id' => $place_id]);
$place = $stmtPlace->fetch();

if (!$place) {
    setFlashMessage('error', "Place introuvable.");
    header("Location: reservation_ajax.php");
    exit;
}

if ((int)$place['parking_id'] !== (int)$parking_id) {
    setFlashMessage('error', "La place ne correspond pas au parking choisi.");
    header("Location: reservation_ajax.php");
    exit;
}

if ($place['etat_place'] === 'indisponible') {
    setFlashMessage('error', "Cette place est indisponible.");
    header("Location: reservation_ajax.php");
    exit;
}

if ($place['type_place'] === 'personnel' && !in_array($role, ['personnel', 'enseignant', 'admin'])) {
    setFlashMessage('error', "Cette place est réservée au personnel.");
    header("Location: reservation_ajax.php");
    exit;
}

if ($place['type_place'] === 'visiteur' && !in_array($role, ['visiteur', 'admin'])) {
    setFlashMessage('error', "Cette place est réservée aux visiteurs.");
    header("Location: reservation_ajax.php");
    exit;
}

$sqlCheckPlace = "SELECT id
                  FROM reservation
                  WHERE place_id = :place_id
                  AND date_reservation = :date_reservation
                  AND statut IN ('en_attente', 'validee')
                  AND ((:heure_debut < heure_fin) AND (:heure_fin > heure_debut))";
$stmtCheckPlace = $pdo->prepare($sqlCheckPlace);
$stmtCheckPlace->execute([
    'place_id' => $place_id,
    'date_reservation' => $date_reservation,
    'heure_debut' => $heure_debut,
    'heure_fin' => $heure_fin
]);

if ($stmtCheckPlace->fetch()) {
    setFlashMessage('error', "Ce créneau est déjà indisponible pour cette place.");
    header("Location: reservation_ajax.php");
    exit;
}

$sqlCheckUser = "SELECT id
                 FROM reservation
                 WHERE utilisateur_id = :utilisateur_id
                 AND date_reservation = :date_reservation
                 AND statut IN ('en_attente', 'validee')
                 AND ((:heure_debut < heure_fin) AND (:heure_fin > heure_debut))";
$stmtCheckUser = $pdo->prepare($sqlCheckUser);
$stmtCheckUser->execute([
    'utilisateur_id' => $utilisateur_id,
    'date_reservation' => $date_reservation,
    'heure_debut' => $heure_debut,
    'heure_fin' => $heure_fin
]);

if ($stmtCheckUser->fetch()) {
    setFlashMessage('error', "Vous avez déjà une autre réservation sur ce créneau horaire.");
    header("Location: reservation_ajax.php");
    exit;
}

$sqlInsert = "INSERT INTO reservation (utilisateur_id, place_id, date_reservation, heure_debut, heure_fin, statut)
              VALUES (:utilisateur_id, :place_id, :date_reservation, :heure_debut, :heure_fin, 'en_attente')";
$stmtInsert = $pdo->prepare($sqlInsert);
$stmtInsert->execute([
    'utilisateur_id' => $utilisateur_id,
    'place_id' => $place_id,
    'date_reservation' => $date_reservation,
    'heure_debut' => $heure_debut,
    'heure_fin' => $heure_fin
]);

setFlashMessage('success', "Réservation enregistrée avec succès.");
header("Location: mes_reservations.php");
exit;
?>