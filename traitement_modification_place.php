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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Méthode non autorisée.");
}

$id = $_POST["id"] ?? "";
$numero_place = trim($_POST["numero_place"] ?? "");
$type_place = $_POST["type_place"] ?? "";
$etat_place = $_POST["etat_place"] ?? "";
$parking_id = $_POST["parking_id"] ?? "";

$typesAutorises = ['standard', 'personnel', 'visiteur', 'pmr', 'moto', 'electrique'];
$etatsAutorises = ['libre', 'occupee', 'reservee', 'indisponible'];

if (empty($id) || !is_numeric($id)) {
    die("ID invalide.");
}

if (empty($numero_place) || empty($type_place) || empty($etat_place) || empty($parking_id)) {
    die("Tous les champs sont obligatoires.");
}

if (!in_array($type_place, $typesAutorises)) {
    die("Type de place invalide.");
}

if (!in_array($etat_place, $etatsAutorises)) {
    die("État de place invalide.");
}

if (!is_numeric($parking_id)) {
    die("Parking invalide.");
}

$sqlCheckPlace = "SELECT id FROM place WHERE id = :id LIMIT 1";
$stmtCheckPlace = $pdo->prepare($sqlCheckPlace);
$stmtCheckPlace->execute(['id' => $id]);

if (!$stmtCheckPlace->fetch()) {
    die("Place introuvable.");
}

$sqlParking = "SELECT id FROM parking WHERE id = :id LIMIT 1";
$stmtParking = $pdo->prepare($sqlParking);
$stmtParking->execute(['id' => $parking_id]);

if (!$stmtParking->fetch()) {
    die("Le parking sélectionné est introuvable.");
}

$sqlDuplicate = "SELECT id FROM place
                 WHERE numero_place = :numero_place
                 AND parking_id = :parking_id
                 AND id != :id";
$stmtDuplicate = $pdo->prepare($sqlDuplicate);
$stmtDuplicate->execute([
    'numero_place' => $numero_place,
    'parking_id' => $parking_id,
    'id' => $id
]);

if ($stmtDuplicate->fetch()) {
    die("Une autre place avec ce numéro existe déjà dans ce parking.");
}

$sql = "UPDATE place
        SET numero_place = :numero_place,
            type_place = :type_place,
            etat_place = :etat_place,
            parking_id = :parking_id
        WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'id' => (int)$id,
    'numero_place' => $numero_place,
    'type_place' => $type_place,
    'etat_place' => $etat_place,
    'parking_id' => (int)$parking_id
]);

header("Location: liste_places.php");
exit;