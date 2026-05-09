<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    setFlashMessage('error', "Méthode non autorisée.");
    header("Location: mon_compte.php");
    exit;
}

$utilisateur_id = $_SESSION['utilisateur_id'];

$ancien_mot_de_passe = $_POST['ancien_mot_de_passe'] ?? '';
$nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'] ?? '';
$confirmation_nouveau_mot_de_passe = $_POST['confirmation_nouveau_mot_de_passe'] ?? '';

if (empty($ancien_mot_de_passe) || empty($nouveau_mot_de_passe) || empty($confirmation_nouveau_mot_de_passe)) {
    setFlashMessage('error', "Tous les champs sont obligatoires.");
    header("Location: mon_compte.php");
    exit;
}

if ($nouveau_mot_de_passe !== $confirmation_nouveau_mot_de_passe) {
    setFlashMessage('error', "Les nouveaux mots de passe ne correspondent pas.");
    header("Location: mon_compte.php");
    exit;
}

if (
    strlen($nouveau_mot_de_passe) < 8 ||
    !preg_match('/[A-Z]/', $nouveau_mot_de_passe) ||
    !preg_match('/[a-z]/', $nouveau_mot_de_passe) ||
    !preg_match('/[0-9]/', $nouveau_mot_de_passe) ||
    !preg_match('/[\W_]/', $nouveau_mot_de_passe)
) {
    setFlashMessage('error', "Le nouveau mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.");
    header("Location: mon_compte.php");
    exit;
}

$sqlUser = "SELECT id, mot_de_passe FROM utilisateur WHERE id = :id LIMIT 1";
$stmtUser = $pdo->prepare($sqlUser);
$stmtUser->execute(['id' => $utilisateur_id]);
$utilisateur = $stmtUser->fetch();

if (!$utilisateur) {
    setFlashMessage('error', "Compte introuvable.");
    header("Location: mon_compte.php");
    exit;
}

if (!password_verify($ancien_mot_de_passe, $utilisateur['mot_de_passe'])) {
    setFlashMessage('error', "Ancien mot de passe incorrect.");
    header("Location: mon_compte.php");
    exit;
}

if (password_verify($nouveau_mot_de_passe, $utilisateur['mot_de_passe'])) {
    setFlashMessage('error', "Le nouveau mot de passe doit être différent de l'ancien.");
    header("Location: mon_compte.php");
    exit;
}

$nouveau_hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT);

$sqlUpdate = "UPDATE utilisateur SET mot_de_passe = :mot_de_passe WHERE id = :id";
$stmtUpdate = $pdo->prepare($sqlUpdate);
$stmtUpdate->execute([
    'mot_de_passe' => $nouveau_hash,
    'id' => $utilisateur_id
]);

setFlashMessage('success', "Votre mot de passe a été modifié avec succès.");
header("Location: mon_compte.php");
exit;
?>