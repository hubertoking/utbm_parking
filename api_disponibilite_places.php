<?php
session_start();
require_once "config/database.php";

header('Content-Type: application/json');

if (!isset($_SESSION['utilisateur_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Utilisateur non connecté.'
    ]);
    exit;
}

$parking_id = $_GET['parking_id'] ?? '';
$date_reservation = $_GET['date_reservation'] ?? '';
$heure_debut = $_GET['heure_debut'] ?? '';
$heure_fin = $_GET['heure_fin'] ?? '';

if (empty($parking_id) || empty($date_reservation) || empty($heure_debut) || empty($heure_fin)) {
    echo json_encode([
        'success' => false,
        'message' => 'Tous les paramètres sont obligatoires.'
    ]);
    exit;
}

if (!is_numeric($parking_id)) {
    echo json_encode([
        'success' => false,
        'message' => 'Parking invalide.'
    ]);
    exit;
}

$date_obj = DateTime::createFromFormat('Y-m-d', $date_reservation);
$today = new DateTime('today');

if (!$date_obj || $date_obj->format('Y-m-d') !== $date_reservation) {
    echo json_encode([
        'success' => false,
        'message' => 'Date invalide.'
    ]);
    exit;
}

if ($date_obj < $today) {
    echo json_encode([
        'success' => false,
        'message' => 'La date ne peut pas être dans le passé.'
    ]);
    exit;
}

if ($heure_fin <= $heure_debut) {
    echo json_encode([
        'success' => false,
        'message' => "L'heure de fin doit être supérieure à l'heure de début."
    ]);
    exit;
}

$sqlParking = "SELECT id, nom FROM parking WHERE id = :id LIMIT 1";
$stmtParking = $pdo->prepare($sqlParking);
$stmtParking->execute(['id' => $parking_id]);
$parking = $stmtParking->fetch();

if (!$parking) {
    echo json_encode([
        'success' => false,
        'message' => 'Parking introuvable.'
    ]);
    exit;
}

$sql = "SELECT 
            p.id,
            p.numero_place,
            p.type_place,
            p.etat_place,
            CASE
                WHEN p.etat_place = 'indisponible' THEN 0
                WHEN EXISTS (
                    SELECT 1
                    FROM reservation r
                    WHERE r.place_id = p.id
                      AND r.date_reservation = :date_reservation
                      AND r.statut IN ('en_attente', 'validee')
                      AND ((:heure_debut < r.heure_fin) AND (:heure_fin > r.heure_debut))
                ) THEN 0
                ELSE 1
            END AS disponible
        FROM place p
        WHERE p.parking_id = :parking_id
        ORDER BY p.numero_place ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    'parking_id' => $parking_id,
    'date_reservation' => $date_reservation,
    'heure_debut' => $heure_debut,
    'heure_fin' => $heure_fin
]);

$places = $stmt->fetchAll();

echo json_encode([
    'success' => true,
    'parking' => $parking['nom'],
    'places' => $places
]);
exit;
?>