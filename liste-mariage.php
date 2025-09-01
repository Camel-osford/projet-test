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
$role = $user['role_id']; // 1 = admin
$arr_id = $user['arrondissement_id'];

if ($role == 1) {
    // ADMIN → tous les mariages
    $sql = "
        SELECT m.mariage_id, m.nom_epoux, m.nom_epouse, m.date_mariage, m.created_at, a.nom_arrondissement AS arrondissement
        FROM mariage m
        JOIN arrondissement a ON m.arrondissement_id = a.arrondissement_id
        ORDER BY m.created_at DESC";
} else {
    // UTILISATEUR → seulement son arrondissement
    $sql = "
        SELECT m.mariage_id, m.nom_epoux, m.nom_epouse, m.date_mariage, m.created_at, a.nom_arrondissement AS arrondissement
        FROM mariage m
        JOIN arrondissement a ON m.arrondissement_id = a.arrondissement_id
        WHERE m.arrondissement_id = $arr_id
        ORDER BY m.created_at DESC";
}

$result = $mysqli->query($sql);

require_once(__DIR__.'/commun/header.php');
?>

<body>
<div class="container py-5">
  <h2 class="mb-4 text-center">
    💍 Liste des Mariages
    <?php if ($role != 1): ?>
        (Arrondissement <?= htmlspecialchars($user['arrondissement_id']) ?>)
    <?php else: ?>
        (Tous arrondissements)
    <?php endif; ?>
  </h2>

  <table class="table table-bordered table-striped">
    <thead class="table-primary">
      <tr>
        <th>Nom de l'époux</th>
        <th>Nom de l'épouse</th>
        <th>Date de mariage</th>
        <th>Date de création de l'acte</th>
        <th>Arrondissement</th>
        <th> 📄 Version PDF </th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['nom_epoux']) ?></td>
        <td><?= htmlspecialchars($row['nom_epouse']) ?></td>
        <td><?= htmlspecialchars($row['date_mariage']) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
        <td><?= htmlspecialchars($row['arrondissement']) ?></td>
         <td>
        <a href="pdf-mariage.php?id=<?= $row['mariage_id'] ?>" class="btn btn-sm btn-outline-primary " target="_blank">cliquez ici
        </a>
      </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
