<?php
require_once 'db.php';
session_start();
require_once 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $lieu = trim($_POST['lieu'] ?? '');
    $date = $_POST['date'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $image = trim($_POST['image'] ?? '');

    if (!$nom || !$lieu || !$date || !$description || !$image) {
        $message = "Tous les champs sont obligatoires.";
    } else {
        $stmt = $pdo->prepare(
            "INSERT INTO events (nom, lieu, date_event, description, image)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->execute([$nom, $lieu, $date, $description, $image]);

        header("Location: dashboard.php");
        exit;
    }
}
?>

<div class="container mt-5 pt-5">
  <h2>Ajouter un événement</h2>

  <?php if ($message): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label>Nom</label>
      <input type="text" name="nom" class="form-control" required
             value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Lieu</label>
      <input type="text" name="lieu" class="form-control" required
             value="<?= htmlspecialchars($_POST['lieu'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Date</label>
      <input type="date" name="date" class="form-control" required
             value="<?= htmlspecialchars($_POST['date'] ?? '') ?>">
    </div>

    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
    </div>

    <div class="mb-3">
      <label>Image (URL)</label>
      <input type="text" name="image" class="form-control" required
             value="<?= htmlspecialchars($_POST['image'] ?? '') ?>">
    </div>

    <button type="submit" class="btn btn-success">Ajouter</button>
  </form>
</div>

<?php require_once 'footer.php'; ?>
