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
    // ADMIN → tous les décès
    $sql = "
        SELECT d.deces_id, d.nom_defunt, d.date_deces, d.created_at, a.nom_arrondissement AS arrondissement
        FROM deces d
        JOIN arrondissement a ON d.arrondissement_id = a.arrondissement_id
        ORDER BY d.created_at DESC";
} else {
    // UTILISATEUR → seulement son arrondissement
    $sql = "
        SELECT d.deces_id, d.nom_defunt, d.date_deces, d.created_at, a.nom_arrondissement AS arrondissement
        FROM deces d
        JOIN arrondissement a ON d.arrondissement_id = a.arrondissement_id
        WHERE d.arrondissement_id = $arr_id
        ORDER BY d.created_at DESC";
}

$result = $mysqli->query($sql);

require_once(__DIR__.'/commun/header.php');
?>

<body>
<div class="container py-5">
  <h2 class="mb-4 text-center">
    ⚰️ Liste des Décès
    <?php if ($role != 1): ?>
        (Arrondissement <?= htmlspecialchars($user['arrondissement_id']) ?>)
    <?php else: ?>
        (Tous arrondissements)
    <?php endif; ?>
  </h2>

  <table class="table table-bordered table-striped">
    <thead class="table-primary">
      <tr>
        <th>Nom du défunt</th>
        <th>Date de décès</th>
        <th>Date de création de l'acte</th>
        <th>Arrondissement</th>
        <th> 📄 Version PDF </th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['nom_defunt']) ?></td>
        <td><?= htmlspecialchars($row['date_deces']) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
        <td><?= htmlspecialchars($row['arrondissement']) ?></td>
         <td>
        <a href="pdf-deces.php?id=<?= $row['deces_id'] ?>" class="btn btn-sm btn-outline-primary " target="_blank">cliquez ici
        </a>
      </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
