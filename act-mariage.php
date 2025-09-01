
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
    <h3 class="text-success text-center mb-5 fw-bold">Ajout d'acte de Mariage</h3>

    <form action="traitement-mariage.php" method="post">
        <div class="row mb-3 ">
            <div class="col pe-3">
                <label for="date" class="form-label">Date de mariage
                    <span class="text-danger">*</span>
                </label>
                <input type="date" name="date_mariage" id="date" value="" class="form-control" required>
                
            </div>
            <div class="col me-4">
                <label for="lieu" class="form-label">Lieu de mariage
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="lieu_mariage" id="lieu" value="" class="form-control" required>
            </div>
        <div class="row mb-3 ">
            <div class="col pe-3">
                <label for="nom_epx" class="form-label">Nom de l'époux
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom_epx" id="nom_epx" value="" class="form-control" required>
            </div>
            <div class="col pe-3">
                <label for="age_epx" class="form-label">Age de l'époux
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="age_epx" id="age_epx" value="" class="form-control" required>
            </div>
        <div class="row mb-3 ">
            <div class="col">
                <label for="profession_epx" class="form-label">Profession de l'époux
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="profession_epx" id="profession_epx" value="" class="form-control" required>
            </div>
                <div class="col">
                <label for="nom_epse" class="form-label">Nom de l'épouse
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom_epse" id="nom_epse" value="" class="form-control" required>
            </div>
        </div>
        <div class="row mb-3 ">
             <div class="col">
                <label for="age_epse" class="form-label">Age de l'épouse
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="age_epse" id="age_epse" value="" class="form-control" required>
            </div>
                <div class="col">
                <label for="profession_epse" class="form-label">Profession de l'épouse
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="profession_epse" id="prof_epse" value="" class="form-control" required>
            </div>
        </div>
        <div class="row mb-3 ">
            <div class="col ">
                <label for="temoin_epx" class="form-label">Temoin de l'époux
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="temoin_epx" id="temoin_epx" value="" class="form-control" required>
            </div>
                <div class="col">
                <label for="temoin_epse" class="form-label">Temoin de l'épouse
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="temoin_epse" id="temoin_epse" value="" class="form-control" required>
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
            <button type="submit" class="btn w-50 btn-success  fw-bold">Créer l'acte de mariage</button>
        </div>
    </form>
</div>

 
</main>