<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');
requireAuth();

$user_id  = (int) $_SESSION['user_id'];
$event_id = isset($_POST['event_id']) ? (int) $_POST['event_id'] : 0;

if ($event_id <= 0) {
    echo json_encode(["success" => false, "message" => "Événement invalide"]);
    exit;
}

// Vérifier existence événement
$checkEvent = $pdo->prepare("SELECT id FROM events WHERE id = ?");
$checkEvent->execute([$event_id]);

if ($checkEvent->rowCount() === 0) {
    echo json_encode(["success" => false, "message" => "Événement inexistant"]);
    exit;
}

// Vérifier inscription existante
$checkInscription = $pdo->prepare(
    "SELECT id FROM inscriptions WHERE user_id = ? AND event_id = ?"
);
$checkInscription->execute([$user_id, $event_id]);

if ($checkInscription->rowCount() > 0) {
    echo json_encode(["success" => false, "message" => "Déjà inscrit"]);
    exit;
}

// Inscription
$insert = $pdo->prepare(
    "INSERT INTO inscriptions (user_id, event_id) VALUES (?, ?)"
);
$insert->execute([$user_id, $event_id]);

echo json_encode([
    "success" => true,
    "message" => "Inscription réussie"
]);
