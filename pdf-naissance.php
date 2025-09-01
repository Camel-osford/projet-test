<?php
session_start(); 
require_once __DIR__ . '/vendor/autoload.php';
require_once 'fonction.php'; // connexion mysqli
$mysqli = getConnection();
if (!isset($_GET['id'])) {
    die("Identifiant de l'acte manquant.");
}

$id = intval($_GET['id']);

// Préparer la requête
$stmt = $mysqli->prepare("
    SELECT n.nom_enf, n.sexe_enf, n.date_naissance, n.heure_naissance, n.nom_mere, n.age_mere, n.profession_mere,
           n.nom_pere, n.age_pere, n.profession_pere,
           n.arrondissement_id, o.nom_officier
    FROM naissance n
    LEFT JOIN officier o ON n.officier_id = o.officier_id
    WHERE n.naissance_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Acte introuvable !");
}

// Créer le PDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor("Mairie de Cotonou");
$pdf->SetTitle("Acte de Naissance");
$pdf->SetMargins(15, 20, 15);
$pdf->AddPage();


// --- En-tête officiel ---
$html = '
<div style="text-align:center; font-size:12px;">
    <strong>RÉPUBLIQUE DU BÉNIN</strong><br>
    ************<br>
    <strong>MAIRIE DE COTONOU</strong><br>
    Arrondissement : ' . htmlspecialchars($data['arrondissement_id']) . '<br>
    <hr>
    <h2 style="margin-top:10px;">ACTE DE NAISSANCE</h2>
</div>
<br><br>
';

// --- Informations enfant ---
$html .= '
<p><strong>Nom & Prénom(s) de l\'enfant :</strong> ' . htmlspecialchars($data['nom_enf']) . '</p>
<p><strong>Sexe :</strong> ' . htmlspecialchars($data['sexe_enf']) . '</p>
<p><strong>Date et heure de naissance :</strong> ' . htmlspecialchars($data['date_naissance']) . ' à ' . htmlspecialchars($data['heure_naissance']) . ' </p>
<hr>
';

// --- Informations mère ---
$html .= '
<h3>Informations sur la mère</h3>
<p><strong>Nom & Prénom(s) :</strong> ' . htmlspecialchars($data['nom_mere']) . '</p>
<p><strong>Âge :</strong> ' . htmlspecialchars($data['age_mere']) . ' ans</p>
<p><strong>Profession :</strong> ' . htmlspecialchars($data['profession_mere']) . '</p>
<hr>
';

// --- Informations père ---
$html .= '
<h3>Informations sur le père</h3>
<p><strong>Nom & Prénom(s) :</strong> ' . htmlspecialchars($data['nom_pere']) . '</p>
<p><strong>Âge :</strong> ' . htmlspecialchars($data['age_pere']) . ' ans</p>
<p><strong>Profession :</strong> ' . htmlspecialchars($data['profession_pere']) . '</p>
<hr>
';

// --- Officier ---
$html .= '
<br><br>
<div style="text-align:right; font-size:12px;">
    Fait à Cotonou, le ' . date("d/m/Y") . '<br><br>
    <strong>Officier de l\'État Civil :</strong><br>
    ' . htmlspecialchars($data['nom_officier']) . '
</div>
';

// Afficher contenu dans le PDF
$pdf->writeHTML($html, true, false, true, false, '');

// Générer le PDF
$pdf->Output("acte_naissance_" . $id . ".pdf", "I");
