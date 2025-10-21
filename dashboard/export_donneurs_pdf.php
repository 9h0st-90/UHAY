<?php
require_once('lib/tcpdf/tcpdf.php'); // Chemin vers TCPDF

session_start();
$centre = $_SESSION['ID_CENTREh'] ?? null;
if (!$centre) {
    die("Centre hospitalier non défini dans la session.");
}

$pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Requête pour récupérer les donneurs qui ont fait un don dans le centre du médecin
$sql = "
    SELECT DISTINCT d.ID_DONNEUR AS id, u.nom, u.prenom, u.email, d.TEL_DONNEUR, g.libelle AS groupe_sanguin
    FROM don don
    INNER JOIN donneur d ON don.ID_DONNEUR = d.ID_DONNEUR
    INNER JOIN utilisateurs u ON d.id_utilisateur = u.id
    INNER JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
    INNER JOIN medecin m ON don.ID_MEDECIN = m.ID_MEDECIN
    WHERE m.ID_CENTRE = :centre
    ORDER BY u.nom ASC
";
$stmt = $pdo->prepare($sql);
$stmt->execute(['centre' => $centre]);
$donneurs = $stmt->fetchAll();

// Création du PDF
$pdf = new TCPDF();
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Ton Application');
$pdf->SetTitle('Liste des Donneurs');
$pdf->SetMargins(10, 10, 10);
$pdf->AddPage();

// Titre
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'Liste des Donneurs de Sang ', 0, 1, 'C');

// Tableau
$pdf->SetFont('helvetica', '', 10);
$html = '<table border="1" cellpadding="4">
            <thead>
                <tr style="background-color:#f2f2f2;">
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Groupe sanguin</th>
                </tr>
            </thead>
            <tbody>';

foreach ($donneurs as $donneur) {
    $html .= '<tr>
                <td>' . htmlspecialchars($donneur['nom']) . '</td>
                <td>' . htmlspecialchars($donneur['prenom']) . '</td>
                <td>' . htmlspecialchars($donneur['email']) . '</td>
                <td>' . htmlspecialchars($donneur['TEL_DONNEUR']) . '</td>
                <td>' . htmlspecialchars($donneur['groupe_sanguin']) . '</td>
              </tr>';
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, true, false, '');

// Affichage ou téléchargement
$pdf->Output('donneurs_centre.pdf', 'I'); // 'I' pour afficher dans le navigateur, 'D' pour forcer téléchargement
