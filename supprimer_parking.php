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

$id = $_GET['id'] ?? '';

if (empty($id) || !is_numeric($id)) {
    setFlashMessage('error', "ID invalide.");
    header("Location: liste_parkings.php");
    exit;
}

$sql = "SELECT id FROM parking WHERE id = :id LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$parking = $stmt->fetch();

if (!$parking) {
    setFlashMessage('error', "Parking introuvable.");
    header("Location: liste_parkings.php");
    exit;
}

$sqlDelete = "DELETE FROM parking WHERE id = :id";
$stmtDelete = $pdo->prepare($sqlDelete);
$stmtDelete->execute(['id' => $id]);

setFlashMessage('success', "Le parking a bien été supprimé.");
header("Location: liste_parkings.php");
exit;
?>