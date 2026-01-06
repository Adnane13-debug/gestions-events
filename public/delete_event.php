<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: dashboard.php");
    exit;
}

// Check if event exists
$check = $pdo->prepare("SELECT id FROM events WHERE id = ?");
$check->execute([$id]);

if ($check->rowCount() === 0) {
    header("Location: dashboard.php?error=event_not_found");
    exit;
}

// Delete event
$delete = $pdo->prepare("DELETE FROM events WHERE id = ?");
$delete->execute([$id]);

header("Location: dashboard.php?msg=event_deleted");
exit;
