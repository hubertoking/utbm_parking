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
$role = $_SESSION['role'];

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$email = trim($_POST['email'] ?? '');
$mot_de_passe_actuel = $_POST['mot_de_passe_actuel'] ?? '';

if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe_actuel)) {
    setFlashMessage('error', "Tous les champs sont obligatoires.");
    header("Location: mon_compte.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlashMessage('error', "Adresse email invalide.");
    header("Location: mon_compte.php");
    exit;
}

if (in_array($role, ['etudiant', 'enseignant']) && !preg_match('/@utbm\.fr$/', $email)) {
    setFlashMessage('error', "Les étudiants et les enseignants doivent utiliser une adresse email se terminant par @utbm.fr");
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

if (!password_verify($mot_de_passe_actuel, $utilisateur['mot_de_passe'])) {
    setFlashMessage('error', "Mot de passe actuel incorrect.");
    header("Location: mon_compte.php");
    exit;
}

$sqlCheckEmail = "SELECT id FROM utilisateur WHERE email = :email AND id != :id LIMIT 1";
$stmtCheckEmail = $pdo->prepare($sqlCheckEmail);
$stmtCheckEmail->execute([
    'email' => $email,
    'id' => $utilisateur_id
]);

if ($stmtCheckEmail->fetch()) {
    setFlashMessage('error', "Cette adresse email est déjà utilisée.");
    header("Location: mon_compte.php");
    exit;
}

$sqlUpdate = "UPDATE utilisateur
              SET nom = :nom, prenom = :prenom, email = :email
              WHERE id = :id";
$stmtUpdate = $pdo->prepare($sqlUpdate);
$stmtUpdate->execute([
    'nom' => $nom,
    'prenom' => $prenom,
    'email' => $email,
    'id' => $utilisateur_id
]);

$_SESSION['nom'] = $nom;
$_SESSION['prenom'] = $prenom;
$_SESSION['email'] = $email;

setFlashMessage('success', "Vos informations ont été mises à jour.");
header("Location: mon_compte.php");
exit;
?>