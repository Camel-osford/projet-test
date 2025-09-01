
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
    <h3 class="text-danger text-center mb-5 fw-bold">Ajout d'acte de Décès</h3>

    <form action="traitement-deces.php" method="post">
        <div class="row mb-3 ">
            <div class="col pe-3">
                <label for="nom_defunt" class="form-label">Nom du défunt
                    <span class="text-danger">*</span>
                </label>
                <input type="texte" name="nom_defunt" id="nom_defunt" value="" class="form-control" required>
                
            </div>
            <div class="col me-4">
                <label >Sexe
                    <span class="text-danger">*</span>
                </label >
                    <input type="radio" name="sexe" value="M" required> Masculin
                    <input type="radio" name="sexe" value="F"> Féminin
            </div>
        <div class="row mb-3 ">
            <div class="col pe-3">
                <label for="cause_deces" class="form-label">Cause du décès
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="cause_deces" id="cause_deces" value="" class="form-control" required>
            </div>
            <div class="col pe-3">
                <label for="date_deces" class="form-label">Date du décès
                    <span class="text-danger">*</span>
                </label>
                <input type="date" name="date_deces" id="date_deces" value="" class="form-control" required>
            </div>
        <div class="row mb-3 ">
            <div class="col">
                <label for="heure_deces" class="form-label">Heure du décès
                    <span class="text-danger">*</span>
                </label>
                <input type="time" name="heure_deces" id="heure_deces" value="" class="form-control" required>
            </div>
                <div class="col">
                <label for="declarant" class="form-label">Nom du déclarant
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="declarant" id="declarant" value="" class="form-control" required>
            </div>
        </div>
        <div class="row mb-3 ">
             <div class="col">
                <input type="hidden" name="utilisateur_id" value="<?php echo $utilisateur_id ?>">
            </div>
                <div class="col">
                <?php 
                afficherChampArrondissement($role, $id); 
                ?>
            </div>
        </div>
        <div class="row mb-3 ">
            <div class="col">
                <input type="hidden" name="utilisateur_id" value="<?php echo $utilisateur_id ?>">
            </div>
            <div>
                <?php 
                afficherChampArrondissement($role, $id); 
                ?>
            </div>
        </div>
        
        <div class="row mb-3">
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
        </div>

        <div class="mt-5 d-flex justify-content-center">
            <button type="submit" class="btn w-50 btn-danger fw-bold">Créer l'acte de mariage</button>
        </div>
    </form>
</div>

 
</main>