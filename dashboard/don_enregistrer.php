<?php
session_start();
$preleveur = $_SESSION['ID_CENTREh'] ?? null;

try {
    $connexion = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($preleveur) {
    // Utilisateur lié à un centre → filtrer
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
            JOIN utilisateurs u2 ON m.ID_UTILISATEUR = u2.id
            WHERE m.ID_CENTRE = :centre";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([':centre' => $preleveur]);
} else {
    // Super admin → voir tous les dons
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
            JOIN utilisateurs u2 ON m.ID_UTILISATEUR = u2.id";
    $stmt = $connexion->query($sql);
}

$dons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mettre à jour la date du dernier don
foreach ($dons as $don) {
    $updateStmt = $connexion->prepare("UPDATE donneur SET DATE_DERNIER_DON = :date_don WHERE ID_DONNEUR = :id_donneur");
    $updateStmt->execute([
        ':date_don' => $don['DATE_DON'],
        ':id_donneur' => $don['ID_DONNEUR']
    ]);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Les dons enregistrés</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/css/select2.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h5 class="text-uppercase page-title">Les dons enregistrés</h5>
                    </div>
                    <div class="col-auto text-right">
                        <a href="Enregistrer_don.php" class="btn btn-primary btn-rounded">
                            <i class="fas fa-plus"></i> Enregistrer don
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table id="table-dons" class="table custom-table table-bordered">
                            <thead class="thead-light">
                                <tr>
                                    <th>Donneur</th>
                                    <th>Groupe sanguin</th>
                                    <th>Date et heure du don</th>
                                    <th class="text-right">Préleveur</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($dons as $don): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($don['prenom_donneur']) ?> <?= htmlspecialchars($don['nom_donneur']) ?></td>
                                        <td><?= htmlspecialchars($don['groupe_sanguin']) ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($don['DATE_DON'])) ?></td>
                                        <td class="text-right"><?= htmlspecialchars($don['prenom_preleveur']) ?> <?= htmlspecialchars($don['nom_preleveur']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- JS -->
    <script src="assets/js/jquery-3.6.0.min.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/jquery.slimscroll.js"></script>
    <script src="assets/js/jquery.dataTables.min.js"></script>
    <script src="assets/js/dataTables.bootstrap4.min.js"></script>
    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/app.js"></script>

    <script>
    $(document).ready(function () {
        $('#table-dons').DataTable({
            "pageLength": 6,
            "lengthChange": false,
            "ordering": false,
            "language": {
                "search": "Rechercher :",
                "paginate": {
                    "previous": "Précédent",
                    "next": "Suivant"
                },
                "zeroRecords": "Aucun don trouvé",
                "info": "Page _PAGE_ sur _PAGES_",
                "infoEmpty": "Aucun don disponible"
            }
        });
    });
    </script>
</body>
</html>
