<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/header.php';

// Récupérer 3 derniers événements
$stmt = $pdo->query("SELECT * FROM events ORDER BY date_event DESC LIMIT 3");
$events = $stmt->fetchAll();
?>

<div class="hero">
  <div class="hero-content">
    <?php if (!isset($_SESSION['user_id'])): ?>
      <h1>Bienvenue sur Events</h1>
      <p>Découvrez et inscrivez-vous aux meilleurs événements.</p>
    <?php elseif ($_SESSION['role'] === 'admin'): ?>
      <h1>Bienvenue Admin 👋</h1>
      <p>Gérez vos événements depuis le dashboard.</p>
    <?php else: ?>
      <h1>Bienvenue <?= htmlspecialchars($_SESSION['nom'] ?? '') ?> 👋</h1>
      <p>Voici les événements à venir.</p>
    <?php endif; ?>
  </div>
</div>

<div class="container my-5">
  <h2 class="mb-4 text-center">Événements récents</h2>

  <?php if (empty($events)): ?>
    <p class="text-center">Aucun événement disponible pour le moment.</p>
  <?php else: ?>
    <div class="row">
      <?php foreach ($events as $event): ?>
        <div class="col-md-4 mb-4">
          <div class="card h-100">
            <img src="<?= htmlspecialchars($event['image']) ?>" class="card-img-top" alt="">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($event['nom']) ?></h5>
              <p><?= htmlspecialchars($event['lieu']) ?></p>
              <p><?= htmlspecialchars($event['date_event']) ?></p>
              <a href="events.php" class="btn btn-primary btn-sm">Voir détails</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
