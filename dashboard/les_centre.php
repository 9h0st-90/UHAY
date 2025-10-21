<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Suppression d'un centre si demandé
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer_centre'])) {
    $id = $_POST['supprimer_centre'];
    $stmt = $pdo->prepare("DELETE FROM centre_hospitaliere WHERE ID_CENTRE = ?");
    $stmt->execute([$id]);
    header("Location: les_centre.php");
    exit;
}

// Récupération des centres
$stmt = $pdo->query("SELECT ID_CENTRE, NOM_CENTRE, ADRSS_CENTRE, TEL_CENTRE FROM centre_hospitaliere");
$centres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Centres Hospitaliers</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require 'header.php'; ?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                    <h5 class="text-uppercase mb-0 mt-0 page-title">Centres Hospitaliers</h5>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                    <ul class="breadcrumb float-right p-0 mb-0">
                        <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item"><span>Centres Hospitaliers</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-sm-12 text-right add-btn-col">
                <a href="ajouter_centre.php" class="btn btn-primary float-right btn-rounded"><i class="fas fa-plus"></i> Ajouter centre</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12 mb-3">
                <div class="table-responsive">
                    <table class="table table-bordered custom-table datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>Nom du Centre</th>
                                <th>Adresse</th>
                                <th>Téléphone</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($centres as $centre): ?>
                                <tr>
                                    <td><?= htmlspecialchars($centre['NOM_CENTRE']) ?></td>
                                    <td><?= htmlspecialchars($centre['ADRSS_CENTRE']) ?></td>
                                    <td><?= htmlspecialchars($centre['TEL_CENTRE']) ?></td>
                                    <td class="text-right">
                                        <a href="modifier_centre.php?id=<?= $centre['ID_CENTRE'] ?>" class="btn btn-sm btn-primary mb-1"><i class="fas fa-pencil-alt"></i> Modifier</a>
                                        <a href="#" class="btn btn-sm btn-danger mb-1" data-toggle="modal" data-target="#deleteModal<?= $centre['ID_CENTRE'] ?>"><i class="fas fa-trash-alt"></i> Supprimer</a>

                                        <!-- Modal de confirmation -->
                                        <div id="deleteModal<?= $centre['ID_CENTRE'] ?>" class="modal fade" role="dialog">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content modal-md">
                                                    <div class="modal-header">
                                                        <h4 class="modal-title">Confirmation de suppression</h4>
                                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                    </div>
                                                    <form method="POST">
                                                        <div class="modal-body">
                                                            <p>Voulez-vous vraiment supprimer ce centre ?</p>
                                                            <input type="hidden" name="supprimer_centre" value="<?= $centre['ID_CENTRE'] ?>">
                                                            <div class="text-right">
                                                                <button type="button" class="btn btn-white" data-dismiss="modal">Annuler</button>
                                                                <button type="submit" class="btn btn-danger">Supprimer</button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
