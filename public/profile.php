<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>

<div class="container my-5">
  <h2>Mon Profil</h2>

  <ul class="list-group mb-4">
    <li class="list-group-item"><strong>Nom:</strong> <?= htmlspecialchars($_SESSION['nom']) ?></li>
    <li class="list-group-item"><strong>Rôle:</strong> <?= htmlspecialchars($_SESSION['role']) ?></li>
  </ul>

  <h4>Changer le mot de passe</h4>
  <form method="post" action="update_password.php">
    <input type="password" name="new_password" class="form-control mb-2" placeholder="Nouveau mot de passe" required>
    <button class="btn btn-warning">Mettre à jour</button>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
