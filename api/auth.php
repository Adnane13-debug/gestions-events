<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if ($user && password_verify($password, $user['mot_de_passe'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nom'] = $user['nom_complet'];
    $_SESSION['role'] = $user['role'];

    echo json_encode([
        "success" => true,
        "role" => $user['role']
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Nom d’utilisateur ou mot de passe incorrect."
    ]);
}
