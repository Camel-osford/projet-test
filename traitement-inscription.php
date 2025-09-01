<?php

session_start();

include "fonction.php"; // connexion BD

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupérer les données du formulaire
    $nom = trim($_POST["nom"]);
    $prenom = trim($_POST["prenom"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $role = $_POST["role"];
    $arrondissement = !empty($_POST["arrondissement"]) ? $_POST["arrondissement"] : NULL;
}


    // Vérification des champs obligatoires
    if (empty($nom) || empty($prenom) || empty($email) || empty($password) || empty($role)) {
        $_SESSION['error'] = "Champs obligatoires manquants";
        header("Location: inscription.php");
        exit;
    }

    // Vérification email valide
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
       $_SESSION['error'] = "Adresse email invalide";
        header("Location: inscription.php");
        exit;
    }

    // Vérification mot de passe (min. 8 caractères par ex.)
    if (strlen($password) < 8) {
        $_SESSION['error'] = "Le mot de passe doit contenir au moins 8 caractères.";
        header("Location: inscription.php");
        exit;
    }

    // Vérifier si email déjà utilisé
    $pdo = getConnection();
    $stmt = $pdo->prepare("SELECT utilisateur_id FROM utilisateur WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
         $_SESSION['error'] = "Cet email est déjà utilisé !";
        header("Location: inscription.php");
        exit;
    }

    // Cas spécial : administrateur => arrondissement NULL
    if ($role === "1") {
        $arrondissement = NULL;
    }

    // Hacher le mot de passe
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Insertion dans la BD
    $sql = "INSERT INTO utilisateur (nom, prenom, email, password, role_id, arrondissement_id) 
        VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute([$nom, $prenom, $email, $hashedPassword, $role, $arrondissement]);

    if ($success) {
    $_SESSION['success'] = "Utilisateur enregistré avec succès !";
    header("Location: index.php");
    exit;
} else {
    $_SESSION['error'] = "Erreur lors de l'enregistrement.";
    header("Location: inscription.php");
    exit;
}
