<?php require_once __DIR__ . '/auth.php'; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion d'Événements</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <i class="fa-solid fa-calendar-days me-2"></i>Events
    </a>

    <button class="navbar-toggler text-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"><i class="fa fa-bars"></i></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">
        <li class="nav-item"><a class="nav-link" href="index.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="events.php">Événements</a></li>

        <?php if (isUser()): ?>
          <li class="nav-item"><a class="nav-link" href="my_events.php">Mes Inscriptions</a></li>
        <?php endif; ?>

        <?php if (isAdmin()): ?>
          <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard Admin</a></li>
        <?php endif; ?>

        <?php if (!isset($_SESSION['user_id'])): ?>
          <a href="login.php" class="btn btn-outline-primary me-2">Connexion</a>
          <a href="register.php" class="btn btn-primary">Inscription</a>
        <?php else: ?>
          <a href="profile.php" class="nav-link">Mon Profil</a>
          <a href="logout.php" class="btn btn-danger btn-sm">Déconnexion</a>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
