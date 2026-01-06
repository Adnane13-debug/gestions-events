<?php require_once '../includes/header.php'; ?>

<div class="container mt-5 pt-5">
  <h2>Connexion</h2>

  <div id="errorBox" class="alert alert-danger d-none"></div>

  <form id="loginForm" class="mt-3">
    <div class="mb-3">
      <label>Nom d’utilisateur</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Mot de passe</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Se connecter</button>
  </form>
</div>

<script src="assets/js/auth.js"></script>
<?php require_once '../includes/footer.php'; ?>
