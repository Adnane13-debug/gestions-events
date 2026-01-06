<?php
// api/events.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');
requireAuth();

$action = $_GET['action'] ?? '';

if ($action === 'my') {
    $user_id = $_SESSION['user_id'];

    $sql = "
        SELECT e.*
        FROM events e
        JOIN inscriptions i ON e.id = i.event_id
        WHERE i.user_id = ?
        ORDER BY e.date_event DESC
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id]);

    echo json_encode($stmt->fetchAll());
    exit;
}

require_once '../includes/db.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

requireAuth();

$search = trim($_GET['search'] ?? '');

$sql = "SELECT * FROM events WHERE nom LIKE :search ORDER BY date_event DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    'search' => "%$search%"
]);

echo json_encode($stmt->fetchAll());
