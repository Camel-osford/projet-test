<?php session_start(); ?>

<?php
include "fonction.php"; // connexion BD
 

    // Récupérer les données envoyées par le formulaire
    $nomDefunt = $_POST['nom_defunt'];
    $sexeDefunt = $_POST['sexe'];
    $causeDeces = $_POST['cause_deces'];
    $dateDeces = $_POST['date_deces'];
    $heureDeces = $_POST['heure_deces'];
    $declarant = $_POST['declarant'] ;
    $utilisateur_id = $_POST['utilisateur_id'];
    $officier_id = $_POST['officier_id'] ;
    $arrondissement = $_POST['arrondissement'] ?? $_SESSION['arrondissement']; 
    // si admin a choisi un arrondissement ou sinon celui de l'utilisateur


    // Vérifier que tous les champs obligatoires sont remplis
    if (!$nomDefunt || !$sexeDefunt || !$causeDeces || !$dateDeces || !$heureDeces || !$declarant || !$arrondissement  || !$utilisateur_id || !$officier_id) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
        header("Location: act-mariage.php");
        exit;
    }

// Récupérer la connexion MySQLi depuis ta fonction
$mysqli = getConnection(); // getConnection() retourne un objet mysqli

// Préparer la requête d’insertion avec ? anonymes
$stmt = $mysqli->prepare("INSERT INTO deces 
    (nom_defunt, sexe_defunt, cause_deces, date_deces, heure_deces, 
     nom_declarant, arrondissement_id, utilisateur_id,  officier_id) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

// Vérifier si la préparation a réussi
if (!$stmt) {
    die("Erreur de préparation : " . $mysqli->error);
}


// Lier les paramètres : types s=string, i=int
$stmt->bind_param(
    "ssssssiii",  // attention : corriger selon tes types exacts
    $nomDefunt,       // s
    $sexeDefunt,       // s
    $causeDeces,           // s
    $dateDeces,         // s
    $heureDeces,    // s
    $declarant,          // s
    $arrondissement,        // i
    $utilisateur_id,   // i
    $officier_id,      // i

);

// Exécuter la requête
if ($stmt->execute()) {
    $_SESSION['success'] = "Mariage ajouté avec succès !" ;
     header("Location: index.php");
     exit;
} else {
    $_SESSION['error'] = "Erreur lors de l’enregistrement : "  . $stmt->error;
    header("Location: act-deces.php");
    exit;
}