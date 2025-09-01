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
    SELECT m.lieu_mariage, m.date_mariage, m.nom_epoux, m.age_epoux, m.profession_epoux, m.temoin_epoux,
           m.nom_epouse, m.age_epouse, m.profession_epouse, m.temoin_epouse,
           m.date_mariage, m.arrondissement_id, o.nom_officier
    FROM mariage m
    LEFT JOIN officier o ON m.officier_id = o.officier_id
    WHERE m.mariage_id = ?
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
$pdf->SetTitle("Acte de Mariage");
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
    <h2 style="margin-top:10px;">ACTE DE MARIAGE</h2>
</div>
<br><br>
';
//Detail sur le mariage
$html .= '
<h3>Informations sur le mariage</h3>
<p><strong>Date du mariage :</strong> ' . htmlspecialchars($data['date_mariage']) . '</p>
<p><strong>Lieu du mariage :</strong> ' . htmlspecialchars($data['lieu_mariage']) . ' </p>

<hr>
';


// Époux
$html .= '
<h3>Informations sur l\'époux</h3>
<p><strong>Nom & Prénom(s) :</strong> ' . htmlspecialchars($data['nom_epoux']) . '</p>
<p><strong>Âge :</strong> ' . htmlspecialchars($data['age_epoux']) . ' ans</p>
<p><strong>Profession :</strong> ' . htmlspecialchars($data['profession_epoux']) . '</p>
<p><strong>Temoin :</strong> ' . htmlspecialchars($data['temoin_epoux']) . '</p>
<hr>
';

// Épouse
$html .= '
<h3>Informations sur l\'épouse</h3>
<p><strong>Nom & Prénom(s) :</strong> ' . htmlspecialchars($data['nom_epouse']) . '</p>
<p><strong>Âge :</strong> ' . htmlspecialchars($data['age_epouse']) . ' ans</p>
<p><strong>Profession :</strong> ' . htmlspecialchars($data['profession_epouse']) . '</p>
<p><strong>Temoin :</strong> ' . htmlspecialchars($data['temoin_epouse']) . '</p>
<hr>
';

// Officier
$html .= '
<p><strong>Date du mariage :</strong> ' . htmlspecialchars($data['date_mariage']) . '</p>
<br><br>
<div style="text-align:right; font-size:12px;">
    Fait à Cotonou, le ' . date("d/m/Y") . '<br><br>
    <strong>Officier de l\'État Civil :</strong><br>
    ' . htmlspecialchars($data['nom_officier']) . '
</div>
';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output("acte_mariage_" . $id . ".pdf", "I");
