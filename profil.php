<?php
session_start();
require_once(__DIR__ . '/commun/header.php');

// Vérifier si utilisateur connecté
if (!isset($_SESSION['user_connected'])) {
    header("Location: connexion.php");
    exit;
}

// Récupérer les infos utilisateur depuis la session
$user_connected = $_SESSION['user_connected'];
?>

<main class="container mt-5">
    <h3 class="text-center text-primary">Mon Profil</h3>
    <div class="card shadow p-4 col-6 mx-auto mt-4">
        <p><strong>Nom :</strong> <?= htmlspecialchars($user_connected['nom']) ?></p>
        <p><strong>Prénom :</strong> <?= htmlspecialchars($user_connected['prenom']) ?></p>
        <p><strong>Email :</strong> <?= htmlspecialchars($user_connected['email']) ?></p>
        <p><strong>Rôle :</strong> <?= $user_connected['role_id'] == 1 ? 'Administrateur' : ($user_connected['role_id'] == 2 ? 'Superviseur' : 'Analyste') ?></p>

        <?php if (!empty($user_connected['arrondissement_id'])): ?>
            <p><strong>Arrondissement :</strong> <?= $user_connected['arrondissement_id'] ?>ème arrondissement</p>
        <?php endif; ?>
    </div>
</main>
