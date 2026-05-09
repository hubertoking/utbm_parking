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

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    setFlashMessage('error', "Méthode non autorisée.");
    header("Location: liste_parkings.php");
    exit;
}

$id = $_POST["id"] ?? "";
$nom = trim($_POST["nom"] ?? "");
$localisation = trim($_POST["localisation"] ?? "");
$capacite = trim($_POST["capacite"] ?? "");

if (empty($id) || !is_numeric($id)) {
    setFlashMessage('error', "ID invalide.");
    header("Location: liste_parkings.php");
    exit;
}

if (empty($nom) || empty($localisation) || empty($capacite)) {
    setFlashMessage('error', "Tous les champs sont obligatoires.");
    header("Location: modifier_parking.php?id=" . urlencode($id));
    exit;
}

if (!is_numeric($capacite) || (int)$capacite <= 0) {
    setFlashMessage('error', "La capacité doit être un nombre positif.");
    header("Location: modifier_parking.php?id=" . urlencode($id));
    exit;
}

$sqlCheck = "SELECT id FROM parking WHERE id = :id LIMIT 1";
$stmtCheck = $pdo->prepare($sqlCheck);
$stmtCheck->execute(['id' => $id]);

if (!$stmtCheck->fetch()) {
    setFlashMessage('error', "Parking introuvable.");
    header("Location: liste_parkings.php");
    exit;
}

$sql = "UPDATE parking
        SET nom = :nom, localisation = :localisation, capacite = :capacite
        WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'id' => (int)$id,
    'nom' => $nom,
    'localisation' => $localisation,
    'capacite' => (int)$capacite
]);

setFlashMessage('success', "Le parking a bien été modifié.");
header("Location: liste_parkings.php");
exit;
?>