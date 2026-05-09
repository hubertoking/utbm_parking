<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    setFlashMessage('error', "Méthode non autorisée.");
    header("Location: connexion.php");
    exit;
}

$email = trim($_POST["email"] ?? "");
$mot_de_passe = $_POST["mot_de_passe"] ?? "";

if (empty($email) || empty($mot_de_passe)) {
    setFlashMessage('error', "Tous les champs sont obligatoires.");
    header("Location: connexion.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlashMessage('error', "Adresse email invalide.");
    header("Location: connexion.php");
    exit;
}

$sql = "SELECT id, nom, prenom, email, mot_de_passe, role FROM utilisateur WHERE email = :email LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute(['email' => $email]);

$utilisateur = $stmt->fetch();

if (!$utilisateur || !password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
    setFlashMessage('error', "Email ou mot de passe incorrect.");
    header("Location: connexion.php");
    exit;
}

$_SESSION['utilisateur_id'] = $utilisateur['id'];
$_SESSION['nom'] = $utilisateur['nom'];
$_SESSION['prenom'] = $utilisateur['prenom'];
$_SESSION['email'] = $utilisateur['email'];
$_SESSION['role'] = $utilisateur['role'];

setFlashMessage('success', "Connexion réussie. Bienvenue " . $utilisateur['prenom'] . " !");
header("Location: dashboard.php");
exit;
?>