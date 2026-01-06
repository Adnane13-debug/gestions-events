<?php
require_once '../includes/header.php';
requireAuth();
?>

<div class="container my-5 pt-5">
  <h2 class="mb-4 text-center">Mes Inscriptions</h2>

  <div class="row" id="myEventsContainer"></div>
</div>

<script src="assets/js/my_events.js"></script>

<?php require_once '../includes/footer.php'; ?>
