<?php session_start(); ?>

<?php
include "fonction.php"; // connexion BD
 

    // Récupérer les données envoyées par le formulaire
    $nomEnfant = $_POST['nom_enfant'];
    $sexeEnfant = $_POST['sexe'];
    $dateNaissance = $_POST['date_naissance'];
    $heureNaissance = $_POST['heure_naissance'];
    $nomPere = $_POST['nom_mere'];
    $agePere = $_POST['age_pere'] ;
    $professionPere = $_POST['profession_pere'];
    $nomMere = $_POST['nom_mere'] ;
    $ageMere = $_POST['age_mere'] ;
    $professionMere = $_POST['profession_mere'] ;
    $officier_id = $_POST['officier_id'] ;
    $utilisateur_id = $_POST['utilisateur_id'] ?? $_SESSION['utilisateur_id'] ;
    $arrondissement = $_POST['arrondissement'] ?? $_SESSION['arrondissement']; 




    if (!$nomEnfant || !$sexeEnfant || !$dateNaissance || !$heureNaissance || !$nomPere || !$agePere || !$professionPere || !$nomMere || !$ageMere || !$professionMere || !$officier_id || !$utilisateur_id || !$arrondissement) {
        $_SESSION['error'] = "Tous les champs sont obligatoires.";
        header("Location: act-naissance.php");
        exit;
    }
$mysqli = getConnection(); // getConnection() retourne un objet mysqli

// Préparer la requête d’insertion avec ? anonymes
$stmt = $mysqli->prepare("INSERT INTO naissance 
    (nom_enf, sexe_enf, date_naissance, heure_naissance, nom_pere, 
     age_pere, profession_pere, nom_mere, age_mere, profession_mere, 
    arrondissement_id, utilisateur_id,  officier_id) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    die("Erreur de préparation : " . $mysqli->error);
}


// Lier les paramètres : types s=string, i=int
$stmt->bind_param(
    "sssississsiii",  // attention : corriger selon tes types exacts
    $nomEnfant,       // s
    $sexeEnfant,       // s
    $dateNaissance,           // s
    $heureNaissance,         // i
    $nomPere,    // s
    $agePere,          // s
    $professionPere,        // i
    $nomMere,   // s
    $ageMere,      // s
    $professionMere,     // s
    $arrondissement,    // i
    $utilisateur_id,    // i
    $officier_id        // i
);

// Exécuter la requête
if ($stmt->execute()) {
    $_SESSION['success'] = "Mariage ajouté avec succès !" ;
     header("Location: index.php");
     exit;
} else {
    $_SESSION['error'] = "Erreur lors de l’enregistrement : "  . $stmt->error;
    header("Location: act-naissance.php");
    exit;
}
