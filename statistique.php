<?php
require_once "traitement-statistique.php"; 
include "fonction.php"; // connexion BD

if (!isset($_SESSION['user_connected'])) {
    // Pas connecté → rediriger vers la page de connexion
    header("Location: connexion.php");
    exit;
}

require_once(__DIR__.'/commun/header.php');

$user = $_SESSION['user_connected'];
$role = $user['role_id']; // 1 = admin global
?>

<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-1 text-center mb-3">📊 Statistiques État Civil</h2>

<?php if($role != 1): // utilisateur d'arrondissement ?>
    <h4 class="text-center text-muted mb-4">
        Arrondissement n° <?= htmlspecialchars($arr_id) ?>
</h4>
<?php else: ?>
    <p class="text-center text-muted mb-4">
        Statistiques globales pour tous les arrondissements
    </p>
<?php endif; ?>

    <!-- ================== TOTALS CARDS ================== -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-primary text-center">
                <div class="card-body">
                    <h5 class="card-title text-primary fw-bold">Total général</h5>
                    <p class="display-6"><?= $total ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-success text-center">
                <div class="card-body">
                    <h5 class="card-title text-success fw-bold">Naissances</h5>
                    <p class="display-6"><?= $naissance ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-warning text-center">
                <div class="card-body">
                    <h5 class="card-title text-warning fw-bold">Mariages</h5>
                    <p class="display-6"><?= $mariage ?></p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-danger text-center">
                <div class="card-body">
                    <h5 class="card-title text-danger fw-bold">Décès</h5>
                    <p class="display-6"><?= $deces ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- ================== TOTAL PAR UTILISATEUR ================== -->
    <h4 class="mb-3">Total par utilisateur</h4>
    <table class="table table-striped table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Utilisateur</th>
                <th>Total actes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($total_par_utilisateur as $nom => $totalUser): ?>
                <tr>
                    <td><?= htmlspecialchars($nom) ?></td>
                    <td><?= $totalUser ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- ================== TOTAL PAR PERIODE (MOIS) ================== -->
    <h4 class="mb-3 mt-4">Total du mois courant</h4>
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-success text-center">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Naissances</h5>
                    <p class="display-6"><?= $naissance_mois ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-warning text-center">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Mariages</h5>
                    <p class="display-6"><?= $mariage_mois ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-danger text-center">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Décès</h5>
                    <p class="display-6"><?= $deces_mois ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- ================== TOTAL PAR ARRONDISSEMENT ================== -->
    <?php if($role == 1): // seulement admin global ?>
        <h4 class="mb-3 mt-4">Total par arrondissement</h4>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Arrondissement</th>
                    <th>Total actes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($total_par_arrondissement as $arr => $totalArr): ?>
                    <tr>
                        <td>Arrondissement <?= $arr ?></td>
                        <td><?= $totalArr ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>
</body>
</html>
