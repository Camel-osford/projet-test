<?php session_start(); ?>

<?php
include "fonction.php"; // connexion BD

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupérer les données du formulaire
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (login($email, $password)) {
        $_SESSION['success'] = 'Connexion effectuée avec succès.';
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['error'] = "Adresse email ou mot de passe incorrect.";
        header("Location: connexion.php");
        exit;
    }
}
