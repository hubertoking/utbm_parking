<?php
session_start();

if (!isset($_SESSION['utilisateur_id'])) {
    die("Accès refusé. Vous devez être connecté.");
}

echo "<h1>Profil utilisateur</h1>";
echo "<p>ID : " . htmlspecialchars($_SESSION['utilisateur_id']) . "</p>";
echo "<p>Nom : " . htmlspecialchars($_SESSION['nom']) . "</p>";
echo "<p>Prénom : " . htmlspecialchars($_SESSION['prenom']) . "</p>";
echo "<p>Email : " . htmlspecialchars($_SESSION['email']) . "</p>";
echo "<p>Rôle : " . htmlspecialchars($_SESSION['role']) . "</p>";
echo '<p><a href="deconnexion.php">Se déconnecter</a></p>';
?>