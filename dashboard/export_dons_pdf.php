<?php

session_start();
$preleveur = $_SESSION['ID_CENTREh'];
require_once('lib/tcpdf/tcpdf.php');
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");

// Requête pour récupérer les dons

$sql = "SELECT 
            u1.nom AS nom_donneur, u1.prenom AS prenom_donneur,
            gs.LIBELLE AS groupe_sanguin,
            d.DATE_DON,
            d.ID_DONNEUR,
            u2.nom AS nom_preleveur, u2.prenom AS prenom_preleveur
        FROM don d
        JOIN donneur do ON d.ID_DONNEUR = do.ID_DONNEUR
        JOIN utilisateurs u1 ON do.id_utilisateur = u1.id
        JOIN grp_sanguin gs ON do.ID_GRP_SANGUIN = gs.ID_GRP_SANGUIN
        JOIN medecin m ON d.ID_MEDECIN = m.ID_MEDECIN
        JOIN utilisateurs u2 ON m.ID_UTILISATEUR = u2.id where m.ID_CENTRE = $preleveur" ;

$stmt = $pdo->prepare($sql);
$stmt->execute();
$dons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Création du PDF
$pdf = new TCPDF();
$pdf->AddPage();
$pdf->SetFont('helvetica', '', 12);

$html = '<h2 style="text-align:center;">Liste des dons enregistrés</h2>';
$html .= '<table border="1" cellpadding="4">
            <thead>
                <tr style="background-color:#f2f2f2;">
                    <th>Donneur</th>
                    <th>Groupe Sanguin</th>
                    <th>Preleveur</th>
                    <th>Date / Heure</th>
                </tr>
            </thead><tbody>';

foreach ($dons as $don) {
    $html .= '<tr>
                <td>' . htmlspecialchars($don['prenom_donneur']) . ' ' . htmlspecialchars($don['nom_donneur']) . '</td>
                <td>' . htmlspecialchars($don['groupe_sanguin']) . '</td>
                <td>' . htmlspecialchars($don['prenom_preleveur']) . ' ' . htmlspecialchars($don['nom_preleveur']) . '</td>
                <td>' . htmlspecialchars($don['DATE_DON']) . '</td>
              </tr>';
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('liste_dons.pdf', 'I'); // 'I' pour afficher dans le navigateur, 'D' pour forcer le téléchargement
?>
