<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");

// Paramètres de pagination
$parPage = 12;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $parPage;

// Recherche
$search = $_GET['search_nom'] ?? '';
$params = [];
$whereClause = "";

if (!empty($search)) {
    $whereClause = "WHERE nom LIKE :search OR prenom LIKE :search";
    $params[':search'] = "%$search%";
}

// Compter le total
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM utilisateurs $whereClause");
$countStmt->execute($params);
$totalUtilisateurs = $countStmt->fetchColumn();
$totalPages = ceil($totalUtilisateurs / $parPage);

if (isset($_POST['confirm_delete']) && isset($_POST['delete_id'])) {
    $id = (int) $_POST['delete_id'];

    // Supprimer d'abord s’il est donneur ou médecin
    $pdo->prepare("DELETE FROM donneur WHERE id_utilisateur = ?")->execute([$id]);
    $pdo->prepare("DELETE FROM medecin WHERE id_utilisateur = ?")->execute([$id]);

    // Supprimer l'utilisateur
    $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?")->execute([$id]);

    // Rediriger pour éviter un double envoi
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}


// Récupérer les utilisateurs paginés
$sql = "
    SELECT * FROM utilisateurs
    $whereClause
    ORDER BY nom ASC, prenom ASC
    LIMIT :offset, :limit
";
$stmt = $pdo->prepare($sql);

// Bind params pour LIMIT/OFFSET (MySQL exige des entiers)
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value, PDO::PARAM_STR);
}
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->bindValue(':limit', $parPage, PDO::PARAM_INT);
$stmt->execute();

$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

<body>
    <?php
    require 'header.php';

    ?>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <h5 class="text-uppercase mb-0 mt-0 page-title">Utilisateur</h5>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <ul class="breadcrumb float-right p-0 mb-0">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><a href="#">utilisateur</a></li>
                            <li class="breadcrumb-item"><span> les utilisateurs</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4 col-12">
                </div>
                <div class="col-sm-8 col-12 text-right add-btn-col">
                    <a href="ajouter_utilisateur.php" class="btn btn-primary btn-rounded float-right"><i class="fas fa-plus"></i> ajouter_utilisater</a>
                    <div class="view-icons">
                        <a href="#" class="grid-view btn btn-link active"><i class="fas fa-th"></i></a>
                        <a href="les_utilisateurs.php">Actualiser</a>
                    </div>

                </div>
            </div>
            <div class="row filter-row">
                <div class="col-sm-6 col-md-3">

                </div>
                <div class="col-sm-6 col-md-3">

                </div>
                <div class="col-sm-6 col-md-3">
                    <form method="GET" action="">
                        <div class="form-group form-focus">
                            <input type="text" name="search_nom" class="form-control floating"
                                value="<?= htmlspecialchars($_GET['search_nom'] ?? '') ?>">
                            <label class="focus-label">Nom ou Prénom</label>
                        </div>
                </div>

                <div class="col-sm-6 col-md-3">
                    <button type="submit" class="btn btn-search rounded btn-block mb-3">Rechercher</button>
                </div>

                </form>
            </div>
            <div class="row staff-grid-row">
                <?php foreach ($utilisateurs as $u): ?>
                    <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-3">
                        <div class="profile-widget">
                            <div class="profile-img">
                                <a href="#" class="avatar"><img src="assets/img/dash.png" alt=""></a>
                            </div>
                            <div class="dropdown profile-action">
                                <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item text-danger" href="#" data-toggle="modal" data-target="#deleteModal<?= $u['id'] ?>">
                                        <i class="fas fa-trash-alt m-r-5"></i> Supprimer
                                    </a>
                                </div>
                            </div>
                            <h4 class="user-name m-t-10 m-b-0 text-ellipsis">
                                <a href="profile.php"><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></a>
                            </h4>
                            <div class="small text-muted"><?= htmlspecialchars($u['email']) ?></div>
                        </div>
                    </div>

                    <!-- 🔻 MODALE DE SUPPRESSION POUR CET UTILISATEUR -->
                    <div class="modal fade" id="deleteModal<?= $u['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel<?= $u['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <form method="POST" action="">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="deleteModalLabel<?= $u['id'] ?>">Confirmation de suppression</h5>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fermer">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        Voulez-vous vraiment supprimer <strong><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></strong> ?
                                    </div>
                                    <div class="modal-footer">
                                        <input type="hidden" name="delete_id" value="<?= $u['id'] ?>">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                        <button type="submit" name="confirm_delete" class="btn btn-danger">Supprimer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- 🔺 FIN DE LA MODALE -->
                <?php endforeach; ?>
            </div>

            <nav>
                <ul class="pagination">
                    <?php if ($page > 1): ?>
                        <li><a href="?search_nom=<?= urlencode($search) ?>&page=<?= $page - 1 ?>">&laquo; Précédent</a></li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li <?= $i == $page ? 'class="active"' : '' ?>>
                            <a href="?search_nom=<?= urlencode($search) ?>&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($page < $totalPages): ?>
                        <li><a href="?search_nom=<?= urlencode($search) ?>&page=<?= $page + 1 ?>">Suivant &raquo;</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </div>

    <div id="delete_employee" class="modal" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-md">
                <div class="modal-header">
                    <h4 class="modal-title">Delete Employee</h4>
                </div>
                <form>
                    <div class="modal-body">
                        <p>Are you sure want to delete this?</p>
                        <div class="m-t-20"> <a href="#" class="btn btn-white" data-dismiss="modal">Close</a>
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </div>
                    </div>
                </form>
            </div>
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