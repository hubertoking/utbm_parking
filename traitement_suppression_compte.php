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
$mot_de_passe = $_POST['mot_de_passe'] ?? '';
$confirmation = trim($_POST['confirmation'] ?? '');

if (in_array($role, ['admin', 'super_admin'])) {
    setFlashMessage('error', "Un compte administrateur ne peut pas se supprimer lui-même ici.");
    header("Location: mon_compte.php");
    exit;
}

if (empty($mot_de_passe) || empty($confirmation)) {
    setFlashMessage('error', "Tous les champs sont obligatoires.");
    header("Location: mon_compte.php");
    exit;
}

if ($confirmation !== 'SUPPRIMER') {
    setFlashMessage('error', "Confirmation invalide.");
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

if (!password_verify($mot_de_passe, $utilisateur['mot_de_passe'])) {
    setFlashMessage('error', "Mot de passe incorrect.");
    header("Location: mon_compte.php");
    exit;
}

$pdo->beginTransaction();

try {
    $sqlDeleteReservations = "DELETE FROM reservation WHERE utilisateur_id = :utilisateur_id";
    $stmtDeleteReservations = $pdo->prepare($sqlDeleteReservations);
    $stmtDeleteReservations->execute(['utilisateur_id' => $utilisateur_id]);

    $sqlDeleteUser = "DELETE FROM utilisateur WHERE id = :id";
    $stmtDeleteUser = $pdo->prepare($sqlDeleteUser);
    $stmtDeleteUser->execute(['id' => $utilisateur_id]);

    $pdo->commit();

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
    session_start();
    setFlashMessage('success', "Votre compte a été supprimé avec succès.");
    header("Location: connexion.php");
    exit;
} catch (Exception $e) {
    $pdo->rollBack();
    setFlashMessage('error', "Une erreur est survenue lors de la suppression du compte.");
    header("Location: mon_compte.php");
    exit;
}
?>