<?php
require_once __DIR__ . '/../includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];

    if ($newPassword !== $confirmPassword) {
        $message = "❌ Les mots de passe ne correspondent pas.";
    } elseif (strlen($newPassword) < 6) {
        $message = "❌ Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "UPDATE users SET mot_de_passe = ? WHERE id = ?"
        );
        $stmt->execute([$hashedPassword, $_SESSION['user_id']]);

        $message = "✅ Mot de passe mis à jour avec succès.";
    }
}
?>

<?php include __DIR__ . '/../includes/header.php'; ?>

<div class="container mt-5 pt-5" style="max-width: 500px;">
  <h2>Changer le mot de passe</h2>

  <?php if ($message): ?>
    <div class="alert alert-info"><?= $message ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label>Nouveau mot de passe</label>
      <input type="password" name="new_password" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Confirmer le mot de passe</label>
      <input type="password" name="confirm_password" class="form-control" required>
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
