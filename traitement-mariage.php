<?php session_start(); ?>

<?php
include "fonction.php"; // connexion BD
 

    // Récupérer les données envoyées par le formulaire
    $nomMari = $_POST['nom_epx'];
    $nomFemme = $_POST['nom_epse'];
    $dateMariage = $_POST['date_mariage'];
    $lieuMariage = $_POST['lieu_mariage'];
    $ageMari = $_POST['age_epx'];
    $ageFemme = $_POST['age_epse'] ;
    $professionMari = $_POST['profession_epx'];
    $professionFemme = $_POST['profession_epse'] ;
    $utilisateur_id = $_POST['utilisateur_id'];
    $officier_id = $_POST['officier_id'] ;
    $temoin_epoux = $_POST['temoin_epx'];
    $temoin_epouse = $_POST['temoin_epse'] ;
    $age_epoux = $_POST['age_epx'] ;
    $age_epouse = $_POST['age_epse'];
    $arrondissement = $_POST['arrondissement'] ?? $_SESSION['arrondissement']; 
    // si admin a choisi un arrondissement ou sinon celui de l'utilisateur


    // Vérifier que tous les champs obligatoires sont remplis
    if (!$nomMari || !$nomFemme || !$dateMariage || !$lieuMariage || !$ageMari || !$ageFemme || !$professionMari || !$professionFemme || !$arrondissement  || !$utilisateur_id || !$officier_id) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
        header("Location: act-mariage.php");
        exit;
    }

// Récupérer la connexion MySQLi depuis ta fonction
$mysqli = getConnection(); // getConnection() retourne un objet mysqli

// Préparer la requête d’insertion avec ? anonymes
$stmt = $mysqli->prepare("INSERT INTO mariage 
    (date_mariage, lieu_mariage, nom_epoux, age_epoux, profession_epoux, 
     nom_epouse, age_epouse, profession_epouse, temoin_epoux, temoin_epouse, 
     utilisateur_id, arrondissement_id, officier_id) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

// Vérifier si la préparation a réussi
if (!$stmt) {
    die("Erreur de préparation : " . $mysqli->error);
}


// Lier les paramètres : types s=string, i=int
$stmt->bind_param(
    "sssississsiii",  // attention : corriger selon tes types exacts
    $dateMariage,       // s
    $lieuMariage,       // s
    $nomMari,           // s
    $age_epoux,         // i
    $professionMari,    // s
    $nomFemme,          // s
    $age_epouse,        // i
    $professionFemme,   // s
    $temoin_epoux,      // s
    $temoin_epouse,     // s
    $utilisateur_id,    // i
    $arrondissement,    // i
    $officier_id        // i
);

// Exécuter la requête
if ($stmt->execute()) {
    $_SESSION['success'] = "Mariage ajouté avec succès !" ;
     header("Location: index.php");
     exit;
} else {
    $_SESSION['error'] = "Erreur lors de l’enregistrement : "  . $stmt->error;
    header("Location: act-mariage.php");
    exit;
}
