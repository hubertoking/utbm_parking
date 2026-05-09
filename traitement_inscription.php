<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    setFlashMessage('error', "Méthode non autorisée.");
    header("Location: inscription.php");
    exit;
}

$nom = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$email = trim($_POST["email"] ?? "");
$mot_de_passe = $_POST["mot_de_passe"] ?? "";
$role = $_POST["role"] ?? "";

if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe) || empty($role)) {
    setFlashMessage('error', "Tous les champs sont obligatoires.");
    header("Location: inscription.php");
    exit;
}

$rolesAutorises = ['etudiant', 'enseignant', 'personnel', 'visiteur'];

if (!in_array($role, $rolesAutorises)) {
    setFlashMessage('error', "Rôle invalide.");
    header("Location: inscription.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlashMessage('error', "Adresse email invalide.");
    header("Location: inscription.php");
    exit;
}

if (in_array($role, ['etudiant', 'enseignant']) && !preg_match('/@utbm\.fr$/', $email)) {
    setFlashMessage('error', "Les étudiants et les enseignants doivent utiliser une adresse email se terminant par @utbm.fr");
    header("Location: inscription.php");
    exit;
}

if (
    strlen($mot_de_passe) < 8 ||
    !preg_match('/[A-Z]/', $mot_de_passe) ||
    !preg_match('/[a-z]/', $mot_de_passe) ||
    !preg_match('/[0-9]/', $mot_de_passe) ||
    !preg_match('/[\W_]/', $mot_de_passe)
) {
    setFlashMessage('error', "Le mot de passe doit contenir au moins 8 caractères, une majuscule, une minuscule, un chiffre et un caractère spécial.");
    header("Location: inscription.php");
    exit;
}

$sqlCheck = "SELECT id FROM utilisateur WHERE email = :email LIMIT 1";
$stmtCheck = $pdo->prepare($sqlCheck);
$stmtCheck->execute(['email' => $email]);

if ($stmtCheck->fetch()) {
    setFlashMessage('error', "Cette adresse email est déjà utilisée.");
    header("Location: inscription.php");
    exit;
}

$mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

$sqlInsert = "INSERT INTO utilisateur (nom, prenom, email, mot_de_passe, role)
              VALUES (:nom, :prenom, :email, :mot_de_passe, :role)";
$stmtInsert = $pdo->prepare($sqlInsert);

$stmtInsert->execute([
    'nom' => $nom,
    'prenom' => $prenom,
    'email' => $email,
    'mot_de_passe' => $mot_de_passe_hash,
    'role' => $role
]);

setFlashMessage('success', "Compte créé avec succès. Vous pouvez maintenant vous connecter.");
header("Location: connexion.php");
exit;
?>