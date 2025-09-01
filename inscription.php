<?php
session_start();
require_once(__DIR__.'/commun/header.php');

 



if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger col-6 offset-3">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']); // effacer après affichage
}

if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success col-6 offset-3">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}


?>



<main>
    
    <div class="w-50 mx-auto border border-1 p-4 rounded rounded-4">
    <h3 class="text-primary text-center mb-5">création d'un utilisateur</h3>

    <form action="traitement-inscription.php" method="post">
        <div class="row mb-3 ">
            <div class="col pe-3">
                <label for="" class="form-label">Nom
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="nom" id="" value="" class="form-control" required>
                
            </div>
            <div class="col me-4">
                <label for="" class="form-label">Prenom
                    <span class="text-danger">*</span>
                </label>
                <input type="text" name="prenom" id="" value="" class="form-control" required>
            </div>
        <div class="row mb-3 ">
            <div class="col">
                <label for="" class="form-label">Email
                    <span class="text-danger">*</span>
                </label>
                <input type="email" name="email" id="" value="" class="form-control" required>
            </div>
            <div class="col ">
                <label for="role" class="form-label" >Rôle
                    <span class="text-danger">*</span>
                </label>
                <select id="role" name="role" class="form-control"  required onchange="toggleArrondissement()">
                <option value="">-- Sélectionner un rôle --</option>
                <option value="1">Administrateur</option>
                <option value="2">Superviseur</option>
                <option value="3">Analytics</option>
                </select>
            </div>
        </div>
            
        <div class="row mb-3">

            <div class="col " id="arrondissementDiv">
                <label for="arrondissement" class="form-label" >Arrondissement
                    <span class="text-danger">*</span>
                </label>
                <select id="arrondissement" name="arrondissement" class="form-control">
                <option value="">-- Choisir un arrondissement --</option>
                <option value="1">1er arrondissement</option>
                <option value="2">2ème arrondissement</option>
                <option value="3">3ème arrondissement</option>
                <option value="4">4ème arrondissement</option>
                <option value="5">5ème arrondissement</option>
                <option value="6">6ème arrondissement</option>
                <option value="7">7ème arrondissement</option>
                <option value="8">8ème arrondissement</option>
                <option value="9">9ème arrondissement</option>
                <option value="10">10ème arrondissement</option>
                <option value="11">11ème arrondissement</option>
                <option value="12">12ème arrondissement</option>
                <option value="13">13ème arrondissement</option>
                
                </select>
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
            <button type="submit" class="btn w-50 btn-primary">Créer l'utilisateur</button>
        </div>
    </form>
</div>

  <script>
    function toggleArrondissement() {
      let role = document.getElementById("role").value;
      let arrDiv = document.getElementById("arrondissementDiv");
      let arrSelect = document.getElementById("arrondissement");

      if (role === "1") { 
        // Admin : cacher arrondissement
        arrDiv.style.display = "none";
        arrSelect.value = ""; 
        arrSelect.removeAttribute("required"); 
      } else {
        // Sinon : montrer arrondissement
        arrDiv.style.display = "block";
        arrSelect.setAttribute("required", "true");
      }
    }

    // 👉 Appel initial au chargement (au cas où un rôle est déjà sélectionné)
    window.onload = toggleArrondissement;
  </script>

</main>