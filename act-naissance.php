<?php
session_start();
if (!isset($_SESSION['user_connected'])) {
    // Pas connecté → rediriger vers la page de connexion
    header("Location: connexion.php");
    exit;
}
require_once(__DIR__.'/commun/header.php');
include "fonction.php"; // connexion BD

$role= $_SESSION['user_connected']['role_id'];
$id= $_SESSION['user_connected']['arrondissement_id'];
$utilisateur_id= $_SESSION['user_connected']['utilisateur_id'];

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger col-6 offset-3">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']); // effacer après affichage
}
?>

<main>
    
    <div class="w-50 mx-auto border border-1 p-4 rounded rounded-4 mb-5">
    <h3 class="text-primary text-center mb-5 fw-bold">Ajout d'acte de naissance</h3>

    <form action="traitement-naissance.php" method="post">
        <div class="row mb-3 ">
            <div class="col pe-3">
                <label for="nom_enfant" class="form-label">Nom et prénom de l'enfant
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom_enfant" id="nom_enfant" value="" class="form-control" required>
                
            </div>
            <div class="col ">
                <label >Sexe
                    <span class="text-danger">*</span>
                </label >
                    <input type="radio" name="sexe" value="M" required> Masculin
                    <input type="radio" name="sexe" value="F"> Féminin
            </div>
        <div class="row mb-3 ">
            <div class="col">
                <label for="date_naissance" class="form-label">Date de naissance
                    <span class="text-danger">*</span>
                </label>
                <input type="date" name="date_naissance" id="date_naissance" value="" class="form-control" required>
            </div>
            <div class="col">
                <label for="heure_naissance" class="form-label">Heure de naissance
                    <span class="text-danger">*</span>
                </label>
                <input type="time" name="heure_naissance" id="heure_naissance" value="" class="form-control" required>
            </div>
        <div class="row mb-3 ">
            <div class="col">
                <label for="nom_pere" class="form-label">Nom du père
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom_pere" id="nom_pere" value="" class="form-control" required>
            </div>
                <div class="col">
                <label for="age_pere" class="form-label">Age du père
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="age_pere" id="age_pere" value="" class="form-control" required>
            </div>
        </div>
        <div class="row mb-3 ">
             <div class="col">
                <label for="profession_pere" class="form-label">Profession du père
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="profession_pere" id="profession_pere" value="" class="form-control" required>
            </div>
                <div class="col">
               <label for="nom_mere" class="form-label">Nom du mère
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom_mere" id="nom_mere" value="" class="form-control" required>
            </div>

        <div class="row mb-3 ">
                <div class="col">
               <label for="age_mere" class="form-label">Age du mère
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="age_mere" id="age_mere" value="" class="form-control" required>
            </div>
            <div class="col ">
                <label for="profession_mere" class="form-label">Profession du mère
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="profession_mere" id="profession_mere" value="" class="form-control" required>
            </div>
         </div>   
        <div class="row mb-3 "> 
            <div class="col">
                <input type="hidden" name="utilisateur_id" value="<?php echo $utilisateur_id ; ?>">
            </div>
            <div>
                <?php 
                afficherChampArrondissement($role, $id); 
                ?>
            </div>
        </div>
        <div class="row mb-3 ">
            <div class="col ">
            <label for="role" class="form-label" >Officier Etat Civile
                    <span class="text-danger">*</span>
                </label>
                <select id="officier" name="officier_id" class="form-control"  required >
                <option value="">-- Sélectionner un officier --</option>
                <option value="2">Maire : Mr Luc ATROKPO</option>
                <option value="3">1er Adjoint : Mr Randyx AHOUANDJINOU</option>
                <option value="4">2ème Adjoint : Mr Gatien ADJAGBONI</option>
                <option value="5">3ème Adjoint : Mme Inène BEHANZIN</option>
                </select>

            </div>
        </div>

        <div class="mt-5 d-flex justify-content-center">
            <button type="submit" class="btn w-50 btn-primary fw-bold">Créer l'acte de mariage</button>
        </div>
    </form>
</div>

 
</main>