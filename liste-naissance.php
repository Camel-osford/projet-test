<?php
session_start();
include "fonction.php"; 
$mysqli = getConnection();

// Vérification connexion
if (!isset($_SESSION['user_connected'])) {
    header("Location: connexion.php");
    exit;
}

$user = $_SESSION['user_connected'];
$role = $user['role_id']; // 1 = admin, 0 = utilisateur
$arr_id = $user['arrondissement_id'];

if ($role == 1) {
    // ADMIN → toutes les naissances
    $sql = "
        SELECT n.nom_enf AS nom_enf, n.created_at, n.date_naissance, n.naissance_id, a.nom_arrondissement AS arrondissement
        FROM naissance n
        JOIN arrondissement a ON n.arrondissement_id = a.arrondissement_id
        ORDER BY n.created_at DESC";
} else {
    // UTILISATEUR → seulement son arrondissement
    $sql = "
        SELECT n.naissance_id, n.nom_enf AS nom_enf, n.created_at, n.date_naissance, a.nom_arrondissement AS arrondissement
        FROM naissance n
        JOIN arrondissement a ON n.arrondissement_id = a.arrondissement_id
        WHERE n.arrondissement_id = $arr_id
        ORDER BY n.created_at DESC";
}


$result = $mysqli->query($sql);

require_once(__DIR__.'/commun/header.php');
?>

<body>
<div class="container py-5">
  <h2 class="mb-4 text-center">
    👶 Liste des Naissances 
    <?php if ($role != 1): ?>
        (Arrondissement <?= htmlspecialchars($user['arrondissement_id']) ?>)
    <?php else: ?>
        (Tous arrondissements)
    <?php endif; ?>
  </h2>

  <table class="table table-bordered table-striped">
    <thead class="table-primary">
      <tr>
        <th>Nom de l'enfant</th>
        <th>Date de naissance</th>
        <th>Date de création de l'acte</th>
        <th>Arrondissement </th>
        <th> 📄Version PDF </th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['nom_enf']) ?></td>
        <td><?= htmlspecialchars($row['date_naissance']) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
        <td><?= htmlspecialchars($row['arrondissement']) ?></td>
         <td>
        <a href="pdf-naissance.php?id=<?= $row['naissance_id'] ?>" class="btn btn-sm btn-outline-primary" target="_blank">cliquez ici
        </a>
      </td>
    <?php endwhile; ?>   
      </tr>
    </tbody>
  </table>
</div>
</body>
