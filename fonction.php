<?php



// Vérifie si la fonction n'existe pas déjà
if (!function_exists('getConnection')) {
    function getConnection() {
        $host = "localhost";
        $user = "root";       // utilisateur par défaut XAMPP
        $pass = "";           // mot de passe vide par défaut
        $db   = "mairiecot";  // nom de la base

        $conn = new mysqli($host, $user, $pass, $db);

        if ($conn->connect_error) {
            die("Erreur de connexion : " . $conn->connect_error);
        }

        return $conn;
    }
}



if (!function_exists('login')) {
    function login($email, $password)
    {
        $logged = false;

        $mysqli = getConnection(); // la connexion en mysqli

        $request = "SELECT utilisateur_id, nom, prenom, email, role_id, arrondissement_id, password 
                    FROM utilisateur WHERE email = ?";

        $stmt = $mysqli->prepare($request);
        $stmt->bind_param("s", $email); // "s" car email = string
        $stmt->execute();

        $result = $stmt->get_result(); 
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_connected'] = $user;
            $logged = true;
        }

        return $logged;
    }
}




if (!function_exists('afficherChampArrondissement')) {
    function afficherChampArrondissement($role, $id) {
        if ($role == 1) {
            // 👉 Cas Administrateur : afficher la liste
            echo '
            <div class="mb-3">
                <label for="arrondissement" class="form-label">Arrondissement</label>
                <select name="arrondissement" id="arrondissement" class="form-control" required>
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
            </div>';
        } else {
            // 👉 Cas Utilisateur simple : champ caché avec son arrondissement
            echo '<input type="hidden" name="arrondissement" value="' . htmlspecialchars($id) . '">';
        }
    }
}




