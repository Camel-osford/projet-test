<?php
session_start();
require_once(__DIR__.'/commun/header.php');

 



if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger col-6 offset-3">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']); // effacer après affichage
}




?>



<main>
    
    <div class="w-50 mx-auto border border-1 p-4 rounded rounded-4">
    <h3 class="text-primary text-center mb-5">Connexion</h3>

    <form action="traitement-connexion.php" method="post">
        <div class="row mb-3 ">
            <div class="col">
                <label for="" class="form-label">Email
                    <span class="text-danger">*</span>
                </label>
                <input type="email" name="email" id="" value="" class="form-control" required>
            </div>

             <div class="col">
                <label for="password" class="form-label">Mot de passe
                    <span class="text-danger">*</span>
                </label>
                <input type="password" name="password" id="password"  class="form-control" required>

            </div>
        </div>
        </div>

        <div class="mt-5 d-flex justify-content-center">
            <button type="submit" class="btn w-50 btn-primary">Se connecter</button>
        </div>
    </form>
</div>

 

</main>