<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

if (!in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    setFlashMessage('error', "Accès refusé.");
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'] ?? '';
$role_connecte = $_SESSION['role'];
$utilisateur_connecte_id = $_SESSION['utilisateur_id'];

if (empty($id) || !is_numeric($id)) {
    setFlashMessage('error', "ID invalide.");
    header("Location: liste_utilisateurs.php");
    exit;
}

if ((int)$id === (int)$utilisateur_connecte_id) {
    setFlashMessage('error', "Vous ne pouvez pas supprimer votre propre compte depuis cette page.");
    header("Location: liste_utilisateurs.php");
    exit;
}

$sqlUser = "SELECT id, role FROM utilisateur WHERE id = :id LIMIT 1";
$stmtUser = $pdo->prepare($sqlUser);
$stmtUser->execute(['id' => $id]);
$utilisateur = $stmtUser->fetch();

if (!$utilisateur) {
    setFlashMessage('error', "Utilisateur introuvable.");
    header("Location: liste_utilisateurs.php");
    exit;
}

if ($role_connecte === 'admin' && in_array($utilisateur['role'], ['admin', 'super_admin'])) {
    setFlashMessage('error', "Un admin ne peut pas supprimer un admin ou un super admin.");
    header("Location: liste_utilisateurs.php");
    exit;
}

if ($role_connecte === 'super_admin' && $utilisateur['role'] === 'super_admin') {
    setFlashMessage('error', "Un super admin ne peut pas supprimer un autre super admin depuis cette page.");
    header("Location: liste_utilisateurs.php");
    exit;
}

$pdo->beginTransaction();

try {
    $sqlDeleteReservations = "DELETE FROM reservation WHERE utilisateur_id = :utilisateur_id";
    $stmtDeleteReservations = $pdo->prepare($sqlDeleteReservations);
    $stmtDeleteReservations->execute(['utilisateur_id' => $id]);

    $sqlDeleteUser = "DELETE FROM utilisateur WHERE id = :id";
    $stmtDeleteUser = $pdo->prepare($sqlDeleteUser);
    $stmtDeleteUser->execute(['id' => $id]);

    $pdo->commit();

    setFlashMessage('success', "Utilisateur supprimé avec succès.");
    header("Location: liste_utilisateurs.php");
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    setFlashMessage('error', "Erreur lors de la suppression de l'utilisateur.");
    header("Location: liste_utilisateurs.php");
    exit;
}
?>