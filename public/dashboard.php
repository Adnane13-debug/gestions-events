<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM events ORDER BY date_event DESC");
$evenements = $stmt->fetchAll();
?>

<div class="container mt-5 pt-5">
  <h2 class="mb-4">Dashboard Admin</h2>
  <a href="add_event.php" class="btn btn-success mb-3">Ajouter un événement</a>

  <?php if (empty($evenements)): ?>
    <div class="alert alert-info">Aucun événement disponible.</div>
  <?php else: ?>

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>Nom</th>
        <th>Lieu</th>
        <th>Date</th>
        <th>Description</th>
        <th>Image</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($evenements as $event): ?>
      <tr>
        <td><?= htmlspecialchars($event['nom']) ?></td>
        <td><?= htmlspecialchars($event['lieu']) ?></td>
        <td><?= htmlspecialchars($event['date_event']) ?></td>
        <td><?= nl2br(htmlspecialchars($event['description'])) ?></td>
        <td>
          <img src="<?= htmlspecialchars($event['image']) ?>" width="100" alt="event">
        </td>
        <td>
          <a href="edit_event.php?id=<?= $event['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
          <a href="delete_event.php?id=<?= $event['id'] ?>"
             class="btn btn-danger btn-sm"
             onclick="return confirm('Supprimer cet événement ?');">
             Supprimer
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php';?>
