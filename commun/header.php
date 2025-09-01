


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>test</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a83e84fc23.js" crossorigin="anonymous"></script>
</head>
<body>


<header>


<nav class="navbar navbar-expand-lg navbar-dark bg-light mb-5">
  <div class="container fw-bolder">
    <a class="navbar-brand text-primary" href="index.php">Mairie de Cotonou</a>
    <div class="collapse navbar-collapse ">
      <ul class="navbar-nav ms-auto ">

        <li class="nav-item pe-3"><a class="nav-link text-white bg-primary rounded" href="index.php">Accueil</a></li>

        <?php if (isset($_SESSION['user_connected'])) { ?>
    <li class="nav-item pe-3"><a class="nav-link text-white bg-primary rounded" href="profil.php">Profil</a></li>

<li class="nav-item pe-3">
              <?php if ($_SESSION['user_connected']['role_id']==1): ?>
      <!-- Bouton spécial admin -->
      <a href="inscription.php" class="nav-link text-white bg-primary rounded">
         Ajouter un utilisateur
      </a>
    <?php endif; ?>
</li>

    <li class="nav-item "><a class="nav-link text-white bg-danger rounded" href="deconnexion.php">Déconnexion</a></li>
<?php } else { ?>
    <li class="nav-item"><a class="nav-link text-white bg-success rounded" href="connexion.php">Connexion</a></li>
<?php } ?>


      </ul>
    </div>
  </div>
</nav>

</header>
    