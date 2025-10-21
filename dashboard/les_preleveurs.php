<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$medecinsParPage = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $medecinsParPage;

// Suppression d'un préleveur
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $id = (int) $_POST['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM medecin WHERE ID_MEDECIN = ?");
    $stmt->execute([$id]);
    header("Location: les_preleveurs.php");
    exit;
}

// Construction de la requête
$sql = "
    SELECT m.ID_MEDECIN, u.prenom, u.nom, u.email, c.NOM_CENTRE
    FROM medecin m
    JOIN utilisateurs u ON m.ID_UTILISATEUR = u.id
    JOIN centre_hospitaliere c ON m.ID_CENTRE = c.ID_CENTRE
    WHERE 1=1
";

$countSql = "
    SELECT COUNT(*)
    FROM medecin m
    JOIN utilisateurs u ON m.ID_UTILISATEUR = u.id
    JOIN centre_hospitaliere c ON m.ID_CENTRE = c.ID_CENTRE
    WHERE 1=1
";

$params = [];
$conditions = [];

// Filtre par nom/prénom
if (!empty($_GET['search_nom'])) {
    $conditions[] = "(u.nom LIKE ? OR u.prenom LIKE ?)";
    $params[] = '%' . $_GET['search_nom'] . '%';
    $params[] = '%' . $_GET['search_nom'] . '%';
}

// Filtre par centre si l'utilisateur n'est pas superadmin
if ($_SESSION['role'] !== 'superadmin' && !empty($_SESSION['ID_CENTREh'])) {
    $conditions[] = "m.ID_CENTRE = ?";
    $params[] = $_SESSION['ID_CENTREh'];
}

// Ajout des conditions à la requête
if (!empty($conditions)) {
    $sql .= " AND " . implode(" AND ", $conditions);
    $countSql .= " AND " . implode(" AND ", $conditions);
}

// Pagination
$sql .= " ORDER BY u.nom ASC LIMIT $medecinsParPage OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params); // On n'inclut plus LIMIT et OFFSET dans $params
$medecins = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total pour la pagination
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalMedecins = $countStmt->fetchColumn();
$totalPages = ceil($totalMedecins / $medecinsParPage);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Preschool - Bootstrap Admin Template</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">

    <link href="../../../../css?family=Roboto:300,400,500,700,900" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">

    <link rel="stylesheet" href="assets/css/select2.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
    <!--[if lt IE 9]>
		<script src="assets/js/html5shiv.min.js"></script>
		<script src="assets/js/respond.min.js"></script>
	<![endif]-->
</head>

<body><?php
        require 'header.php';

        ?>

    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <h5 class="text-uppercase mb-0 mt-0 page-title">Preleveurs</h5>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <ul class="breadcrumb float-right p-0 mb-0">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><a href="#">¨Preleveurs</a></li>
                            <li class="breadcrumb-item"><span> Les_preleveurs</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4 col-12">
                </div>
                <div class="col-sm-8 col-12 text-right add-btn-col">
                    <a href="ajouter_preleveur.php" class="btn btn-primary btn-rounded float-right"><i class="fas fa-plus"></i> ajouter_preleveur</a>
                    <div class="view-icons">
                        <a href="#" class="grid-view btn btn-link active"><i class="fas fa-th"></i></a>
                        <a href="les_preleveurs.php">Actualiser</a>

                    </div>
                </div>
            </div>
           
          <div class="row staff-grid-row">
    <?php foreach ($medecins as $medecin): ?>
        <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-3">
            <div class="profile-widget">
                <div class="profile-img">
                    <a class="avatar" href="profile_medecin.php?id=<?= $medecin['ID_MEDECIN'] ?>">
                        <?= htmlspecialchars($medecin['prenom'][0] . $medecin['nom'][0]) // Initiales ?>
                    </a>
                </div>
                <div class="dropdown profile-action">
                    <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                       
                        <a class="dropdown-item text-danger" href="#" data-toggle="modal" data-target="#deleteModal<?= $medecin['ID_MEDECIN'] ?>">
                            <i class="fas fa-trash-alt m-r-5"></i> Supprimer
                        </a>
                    </div>
                </div>
                <h4 class="user-name m-t-10 m-b-0 text-ellipsis">
                    <a href="profile_medecin.php?id=<?= $medecin['ID_MEDECIN'] ?>">
                        <?= htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']) ?>
                    </a>
                </h4>
                <div class="small text-muted">
                    <?= htmlspecialchars($medecin['email']) ?><br>
                    <small><em><?= htmlspecialchars($medecin['NOM_CENTRE']) ?></em></small>
                </div>
            </div>
        </div>

        <!-- Modal suppression -->
        <div id="deleteModal<?= $medecin['ID_MEDECIN'] ?>" class="modal fade" role="dialog" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content modal-md">
                    <div class="modal-header">
                        <h4 class="modal-title">Confirmation de suppression</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form method="POST">
                        <div class="modal-body">
                            <p>Voulez-vous vraiment supprimer ce préleveur ?</p>
                            <input type="hidden" name="supprimer" value="<?= $medecin['ID_MEDECIN'] ?>">
                            <div class="m-t-20 text-right">
                                <button type="button" class="btn btn-white" data-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

        </div>
    <nav>
    <ul class="pagination">
        <?php for ($i=1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($i === $page) ? 'active' : '' ?>">
                <a href="?page=<?= $i ?>&search_nom=<?= urlencode($_GET['search_nom'] ?? '') ?>" class="page-link"><?= $i ?></a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
    </div>
    </div>

    </div>

    <script src="assets/js/jquery-3.6.0.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/jquery.slimscroll.js"></script>

    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/moment.min.js"></script>

    <script src="assets/js/app.js"></script>
</body>

</html>