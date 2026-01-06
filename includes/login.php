<?php
require_once __DIR__ . '/../includes/db.php';
session_start();

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$password = $data['password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user) {
    echo json_encode([
        'success' => false,
        'message' => 'Utilisateur introuvable'
    ]);
    exit;
}


if (!password_verify($password, $user['mot_de_passe'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Mot de passe incorrect'
    ]);
    exit;
}


$_SESSION['user_id'] = $user['id'];
$_SESSION['username'] = $user['username'];
$_SESSION['nom'] = $user['nom_complet'];
$_SESSION['role'] = $user['role'];

echo json_encode([
    'success' => true,
    'role' => $user['role']
]);
