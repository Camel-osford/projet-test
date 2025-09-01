<?php
session_start(); 
require_once __DIR__ . '/vendor/autoload.php';
require_once 'fonction.php'; // connexion mysqli
$mysqli = getConnection();

if (!isset($_GET['id'])) {
    die("Identifiant de l'acte manquant.");
}

$id = intval($_GET['id']);

$stmt = $mysqli->prepare("
    SELECT d.nom_defunt, d.sexe_defunt, d.heure_deces, d.date_deces, d.cause_deces,
           d.nom_declarant,
           d.arrondissement_id, o.nom_officier
    FROM deces d
    LEFT JOIN officier o ON d.officier_id = o.officier_id
    WHERE d.deces_id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    die("Acte introuvable !");
}

$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor("Mairie de Cotonou");
$pdf->SetTitle("Acte de Décès");
$pdf->SetMargins(15, 20, 15);
$pdf->AddPage();


// En-tête
$html = '
<div style="text-align:center; font-size:12px;">
    <strong>RÉPUBLIQUE DU BÉNIN</strong><br>
    ************<br>
    <strong>MAIRIE DE COTONOU</strong><br>
    Arrondissement : ' . htmlspecialchars($data['arrondissement_id']) . '<br>
    <hr>
    <h2 style="margin-top:10px;">ACTE DE DÉCÈS</h2>
</div>
<br><br>
';

// Infos défunt
$html .= '
<h3>Informations sur le défunt</h3>
<p><strong>Nom & Prénom(s) :</strong> ' . htmlspecialchars($data['nom_defunt']) . '</p>
<p><strong>Sexe :</strong> ' . htmlspecialchars($data['sexe_defunt']) . '</p>
<p><strong>Date et heure du deces :</strong> ' . htmlspecialchars($data['date_deces']) . ' à ' . htmlspecialchars($data['heure_deces']) . ' </p></p>
<p><strong>Cause du décès :</strong> ' . htmlspecialchars($data['cause_deces']) . ' </p>
<p><strong>Nom du déclarant :</strong> ' . htmlspecialchars($data['nom_declarant']) . '</p>
<hr>
';


// Officier
$html .= '
<br><br>
<div style="text-align:right; font-size:12px;">
    Fait à Cotonou, le ' . date("d/m/Y") . '<br><br>
    <strong>Officier de l\'État Civil :</strong><br>
    ' . htmlspecialchars($data['nom_officier']) . '
</div>
';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output("acte_deces_" . $id . ".pdf", "I");
