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
    header("Location: ajouter_parking.php");
    exit;
}

$nom = trim($_POST["nom"] ?? "");
$localisation = trim($_POST["localisation"] ?? "");
$capacite = trim($_POST["capacite"] ?? "");

if (empty($nom) || empty($localisation) || empty($capacite)) {
    setFlashMessage('error', "Tous les champs sont obligatoires.");
    header("Location: ajouter_parking.php");
    exit;
}

if (!is_numeric($capacite) || (int)$capacite <= 0) {
    setFlashMessage('error', "La capacité doit être un nombre positif.");
    header("Location: ajouter_parking.php");
    exit;
}

$sql = "INSERT INTO parking (nom, localisation, capacite) VALUES (:nom, :localisation, :capacite)";
$stmt = $pdo->prepare($sql);

$stmt->execute([
    'nom' => $nom,
    'localisation' => $localisation,
    'capacite' => (int)$capacite
]);

setFlashMessage('success', "Le parking a bien été ajouté.");
header("Location: liste_parkings.php");
exit;
?>