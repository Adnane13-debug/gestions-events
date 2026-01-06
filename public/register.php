<?php
require_once __DIR__ . '/../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_complet = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (nom_complet, email, password, role) VALUES (?, ?, ?, 'user')");
    $stmt->execute([$nom_complet, $email, $password]);

    header('Location: login.php');
    exit;
}
?>

<form method="post" class="container my-5">
  <h2>Inscription</h2>
  <input type="text" name="nom" class="form-control mb-2" placeholder="Nom" required>
  <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
  <input type="password" name="password" class="form-control mb-2" placeholder="Mot de passe" required>
  <button class="btn btn-success">Créer un compte</button>
</form>
