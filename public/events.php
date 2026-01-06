<?php
require_once '../includes/header.php';
requireAuth();
?>

<div class="container my-5 pt-5">
  <h2 class="mb-4 text-center">Liste des Événements</h2>

  <input
    type="text"
    id="searchInput"
    class="form-control mb-4"
    placeholder="Rechercher un événement..."
  >

  <div class="row" id="eventsContainer"></div>
</div>

<script src="assets/js/events.js"></script>

<?php require_once '../includes/footer.php'; ?>
