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

$sql = "SELECT id FROM place WHERE id = :id LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$place = $stmt->fetch();

if (!$place) {
    die("Place introuvable.");
}

$sqlDelete = "DELETE FROM place WHERE id = :id";
$stmtDelete = $pdo->prepare($sqlDelete);
$stmtDelete->execute(['id' => $id]);

header("Location: liste_places.php");
exit;