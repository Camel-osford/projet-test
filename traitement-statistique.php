<?php
session_start();
include "fonction.php";

$mysqli = getConnection();

$user = $_SESSION['user_connected'];
$role = $user['role_id'];
$arr_id = $user['arrondissement_id'] ?? null; // null si admin global

// ================= TOTAL PAR TYPE =================
if ($role == 1) {
    // Admin global : tout
    $naissance = $mysqli->query("SELECT COUNT(*) AS total FROM naissance")->fetch_assoc()['total'];
    $mariage   = $mysqli->query("SELECT COUNT(*) AS total FROM mariage")->fetch_assoc()['total'];
    $deces     = $mysqli->query("SELECT COUNT(*) AS total FROM deces")->fetch_assoc()['total'];
} else {
    // Utilisateur d'arrondissement : filtre par son arrondissement
    $naissance = $mysqli->query("SELECT COUNT(*) AS total FROM naissance WHERE arrondissement_id = $arr_id")->fetch_assoc()['total'];
    $mariage   = $mysqli->query("SELECT COUNT(*) AS total FROM mariage WHERE arrondissement_id = $arr_id")->fetch_assoc()['total'];
    $deces     = $mysqli->query("SELECT COUNT(*) AS total FROM deces WHERE arrondissement_id = $arr_id")->fetch_assoc()['total'];
}

// ================= TOTAL GENERAL =================
$total = $naissance + $mariage + $deces;

// ================= TOTAL PAR UTILISATEUR =================
$total_par_utilisateur = [];

if ($role == 1) {
    // 👉 ADMIN : statistiques de tous les arrondissements
    $result = $mysqli->query("
        SELECT u.nom, COUNT(actes.utilisateur_id) as total 
        FROM utilisateur u
        LEFT JOIN (
            SELECT utilisateur_id, arrondissement_id FROM naissance
            UNION ALL
            SELECT utilisateur_id, arrondissement_id FROM mariage
            UNION ALL
            SELECT utilisateur_id, arrondissement_id FROM deces
        ) actes ON u.utilisateur_id = actes.utilisateur_id
        GROUP BY u.nom
    ");
} else {
    // 👉 NON-ADMIN : statistiques limitées à son arrondissement
    $arrondissement_id = $user['arrondissement_id']; // récupéré depuis la session ou la BDD
    $result = $mysqli->query("
        SELECT u.nom, COUNT(actes.utilisateur_id) as total 
        FROM utilisateur u
        LEFT JOIN (
            SELECT utilisateur_id, arrondissement_id FROM naissance
            UNION ALL
            SELECT utilisateur_id, arrondissement_id FROM mariage
            UNION ALL
            SELECT utilisateur_id, arrondissement_id FROM deces
        ) actes ON u.utilisateur_id = actes.utilisateur_id
        WHERE u.arrondissement_id = $arrondissement_id
        GROUP BY u.nom
    ");
}

while($row = $result->fetch_assoc()){
    $total_par_utilisateur[$row['nom']] = $row['total'];
}



// ================= TOTAL PAR PERIODE =================
// Exemple : total du mois courant
$mois = date('m');
$annee = date('Y');

if ($role == 1) {
    $naissance_mois = $mysqli->query("
        SELECT COUNT(*) as total 
        FROM naissance 
        WHERE MONTH(created_at) = $mois AND YEAR(created_at) = $annee
    ")->fetch_assoc()['total'];

    $mariage_mois = $mysqli->query("
        SELECT COUNT(*) as total 
        FROM mariage 
        WHERE MONTH(created_at) = $mois AND YEAR(created_at) = $annee
    ")->fetch_assoc()['total'];

    $deces_mois = $mysqli->query("
        SELECT COUNT(*) as total 
        FROM deces 
        WHERE MONTH(created_at) = $mois AND YEAR(created_at) = $annee
    ")->fetch_assoc()['total'];
} else {
    $naissance_mois = $mysqli->query("
        SELECT COUNT(*) as total 
        FROM naissance 
        WHERE arrondissement_id = $arr_id
          AND MONTH(created_at) = $mois 
          AND YEAR(created_at) = $annee
    ")->fetch_assoc()['total'];

    $mariage_mois = $mysqli->query("
        SELECT COUNT(*) as total 
        FROM mariage 
        WHERE arrondissement_id = $arr_id
          AND MONTH(created_at) = $mois 
          AND YEAR(created_at) = $annee
    ")->fetch_assoc()['total'];

    $deces_mois = $mysqli->query("
        SELECT COUNT(*) as total 
        FROM deces 
        WHERE arrondissement_id = $arr_id
          AND MONTH(created_at) = $mois 
          AND YEAR(created_at) = $annee
    ")->fetch_assoc()['total'];
}

$total_mois = $naissance_mois + $mariage_mois + $deces_mois;

// ================= TOTAL PAR ARRONDISSEMENT =================
$total_par_arrondissement = [];
if ($role == 1) {
    $result = $mysqli->query("
        SELECT arrondissement_id, COUNT(*) as total
        FROM (
            SELECT arrondissement_id FROM naissance
            UNION ALL
            SELECT arrondissement_id FROM mariage
            UNION ALL
            SELECT arrondissement_id FROM deces
        ) actes
        GROUP BY arrondissement_id
    ");
    while($row = $result->fetch_assoc()){
        $total_par_arrondissement[$row['arrondissement_id']] = $row['total'];
    }
} else {
    $total_par_arrondissement[$arr_id] = $total;
}
?>

