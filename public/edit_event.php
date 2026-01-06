<?php
require_once 'db.php';
session_start();
require_once 'header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    echo "<div class='container mt-5 pt-5'>
            <div class='alert alert-danger'>Événement introuvable.</div>
          </div>";
    require_once 'footer.php';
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
        $update = $pdo->prepare(
            "UPDATE events
             SET nom = ?, lieu = ?, date_event = ?, description = ?, image = ?
             WHERE id = ?"
        );
        $update->execute([$nom, $lieu, $date, $description, $image, $id]);

        header("Location: dashboard.php");
        exit;
    }
}
?>

<div class="container mt-5 pt-5">
  <h2>Modifier l’événement</h2>

  <?php if ($message): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="POST">
    <div class="mb-3">
      <label>Nom</label>
      <input type="text" name="nom" class="form-control"
             value="<?= htmlspecialchars($_POST['nom'] ?? $event['nom']) ?>" required>
    </div>

    <div class="mb-3">
      <label>Lieu</label>
      <input type="text" name="lieu" class="form-control"
             value="<?= htmlspecialchars($_POST['lieu'] ?? $event['lieu']) ?>" required>
    </div>

    <div class="mb-3">
      <label>Date</label>
      <input type="date" name="date" class="form-control"
             value="<?= htmlspecialchars($_POST['date'] ?? $event['date_event']) ?>" required>
    </div>

    <div class="mb-3">
      <label>Description</label>
      <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($_POST['description'] ?? $event['description']) ?></textarea>
    </div>

    <div class="mb-3">
      <label>Image (URL)</label>
      <input type="text" name="image" class="form-control"
             value="<?= htmlspecialchars($_POST['image'] ?? $event['image']) ?>" required>
    </div>

    <button type="submit" class="btn btn-warning">
      Enregistrer les modifications
    </button>
  </form>
</div>

<?php require_once 'footer.php'; ?>
