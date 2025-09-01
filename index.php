<?php  
session_start();
include (__DIR__ . '/commun/header.php');

if (!isset($_SESSION['user_connected'])) {
  header("Location: connexion.php");
  exit;
}

$user = $_SESSION['user_connected'];
$role = $user['role_id']; // 1 = admin, 2 = superviseur, 3 = analytics

if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success col-6 offset-3">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}
?>

<div class="container mt-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold">Tableau de Bord - État Civil</h2>
    <p class="text-muted">Bienvenue, vous pouvez gérer les actes ici</p>
  </div>

  <!-- Section Actes -->
  <?php if ($role == 1 || $role == 2): ?>
  <div class="row g-4">
    <!-- Acte de naissance -->
    <div class="col-md-4">
      <div class="card shadow-sm h-100 text-center border-primary">
        <div class="card-body">
          <h5 class="card-title text-primary fw-bold">Actes de Naissance</h5>
          <p class="card-text">Enregistrer un nouvel acte ou consulter la liste.</p>
          <a href="act-naissance.php" class="btn btn-primary w-100 mb-2">➕ Ajouter</a>
          <a href="liste-naissance.php" class="btn btn-outline-primary w-100">📄 Voir la liste</a>
        </div>
      </div>
    </div>

    <!-- Acte de mariage -->
    <div class="col-md-4">
      <div class="card shadow-sm h-100 text-center border-success">
        <div class="card-body">
          <h5 class="card-title text-success fw-bold">Actes de Mariage</h5>
          <p class="card-text">Enregistrer un nouvel acte ou consulter la liste.</p>
          <a href="act-mariage.php" class="btn btn-success w-100 mb-2">➕ Ajouter</a>
          <a href="liste-mariage.php" class="btn btn-outline-success w-100">📄 Voir la liste</a>
        </div>
      </div>
    </div>

    <!-- Acte de décès -->
    <div class="col-md-4">
      <div class="card shadow-sm h-100 text-center border-danger">
        <div class="card-body">
          <h5 class="card-title text-danger fw-bold">Actes de Décès</h5>
          <p class="card-text">Enregistrer un nouvel acte ou consulter la liste.</p>
          <a href="act-deces.php" class="btn btn-danger w-100 mb-2">➕ Ajouter</a>
          <a href="liste-deces.php" class="btn btn-outline-danger w-100">📄 Voir la liste</a>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<div class="container mt-5">
  <div class="text-center mb-4">
    <?php if ($role == 1 || $role == 3): ?> 
      <!-- Admin et Analytics voient les stats -->
      <a href="statistique.php" class="btn btn-lg btn-warning px-4 mb-3">
        📊 Accéder aux Statistiques
      </a>
    <?php endif; ?>


  </div>
</div>
