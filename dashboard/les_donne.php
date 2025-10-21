<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$centre = $_SESSION['ID_CENTREh'] ?? null; // Récupère le centre du médecin connecté
if (!$centre) {
    die("Centre hospitalier non défini dans la session.");
}

$donneursParPage = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $donneursParPage;

// Requête de base avec jointure pour filtrer par centre
$sql = "
    SELECT DISTINCT u.prenom, u.nom, g.LIBELLE as groupe, u.email, u.date_inscription, d.*
    FROM donneur d
    JOIN utilisateurs u ON d.id_utilisateur = u.id
    JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
    JOIN don don ON don.ID_DONNEUR = d.ID_DONNEUR
    JOIN medecin m ON don.ID_MEDECIN = m.ID_MEDECIN
    WHERE m.ID_CENTRE = :id_centre
";

$params = [':id_centre' => $centre];
$conditions = [];

// Filtres optionnels
if (!empty($_GET['groupe_sanguin'])) {
    $conditions[] = "d.ID_GRP_SANGUIN = :groupe_sanguin";
    $params[':groupe_sanguin'] = $_GET['groupe_sanguin'];
}

if (!empty($_GET['search_nom'])) {
    $conditions[] = "(u.nom LIKE :search_nom OR u.prenom LIKE :search_nom)";
    $params[':search_nom'] = '%' . $_GET['search_nom'] . '%';
}

// Ajout des conditions dans la requête
if (!empty($conditions)) {
    $sql .= " AND " . implode(" AND ", $conditions);
}

// Tri et pagination
$sql .= " ORDER BY g.LIBELLE ASC, u.date_inscription DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

// Bind des paramètres dynamiques
foreach ($params as $key => $value) {
    if ($key === ':id_centre' || $key === ':groupe_sanguin') {
        $stmt->bindValue($key, $value, PDO::PARAM_INT);
    } else {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
}

$stmt->bindValue(':limit', $donneursParPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$donneurs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calcul du total (pour pagination)
$sqlCount = "
    SELECT COUNT(DISTINCT d.ID_DONNEUR)
    FROM donneur d
    JOIN don don ON don.ID_DONNEUR = d.ID_DONNEUR
    JOIN medecin m ON don.ID_MEDECIN = m.ID_MEDECIN
    JOIN utilisateurs u ON d.id_utilisateur = u.id
    WHERE m.ID_CENTRE = :id_centre
";

$paramsCount = [':id_centre' => $centre];

if (!empty($_GET['groupe_sanguin'])) {
    $sqlCount .= " AND d.ID_GRP_SANGUIN = :groupe_sanguin";
    $paramsCount[':groupe_sanguin'] = $_GET['groupe_sanguin'];
}

if (!empty($_GET['search_nom'])) {
    $sqlCount .= " AND (u.nom LIKE :search_nom OR u.prenom LIKE :search_nom)";
    $paramsCount[':search_nom'] = '%' . $_GET['search_nom'] . '%';
}

$stmtCount = $pdo->prepare($sqlCount);
foreach ($paramsCount as $key => $value) {
    if ($key === ':id_centre' || $key === ':groupe_sanguin') {
        $stmtCount->bindValue($key, $value, PDO::PARAM_INT);
    } else {
        $stmtCount->bindValue($key, $value, PDO::PARAM_STR);
    }
}
$stmtCount->execute();
$totalDonneurs = $stmtCount->fetchColumn();
$totalPages = ceil($totalDonneurs / $donneursParPage);

// Suppression (inchangée)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $id = $_POST['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM donneur WHERE ID_DONNEUR = ?");
    $stmt->execute([$id]);
    header("Location: les_donneurs.php");
    exit;
}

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
                        <h5 class="text-uppercase mb-0 mt-0 page-title">Donneurs</h5>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <ul class="breadcrumb float-right p-0 mb-0">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Donneurs</a></li>
                            <li class="breadcrumb-item"><span> Les_donneurs</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-4 col-12">
                </div>
                <div class="col-sm-8 col-12 text-right add-btn-col">
                    <a href="ajouter_donneur.php" class="btn btn-primary btn-rounded float-right"><i class="fas fa-plus"></i> ajouter_donneur</a>
                    <div class="view-icons">
                        <a href="les_donneurs.php" class="grid-view btn btn-link active"><i class="fas fa-th"></i></a>
                        <a href="les_donneurs.php">Actualiser</a>

                    </div>
                </div>
            </div>
            <div class="row filter-row">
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
                    <div class="form-group form-focus select-focus">
                        <select id="groupe_sanguin" name="groupe_sanguin" class="form-control select">
                            <option value="">Tous les groupes</option>
                            <?php foreach ($grp as $grps): ?>
                                <option value="<?= $grps['ID_GRP_SANGUIN'] ?>"
                                    <?= (isset($_GET['groupe_sanguin']) && $_GET['groupe_sanguin'] == $grps['ID_GRP_SANGUIN'] ? 'selected' : '') ?>>
                                    <?= $grps['LIBELLE'] ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <label class="focus-label">Groupe Sanguin</label>
                    </div>
                </div>
                <div class="col-sm-6 col-md-3">
                    <button type="submit" class="btn btn-search rounded btn-block mb-3">Rechercher</button>
                </div>
                </form>
            </div>
            <div class="row staff-grid-row">
                <?php foreach ($donneurs as $donneur): ?>
                    <div class="col-md-4 col-sm-6 col-12 col-lg-4 col-xl-3">
                        <div class="profile-widget">
                            <div class="profile-img">
                                <a class="avatar" href="profile.php?id=<?= $donneur['ID_DONNEUR'] ?> "><?= htmlspecialchars($donneur['groupe']) ?></a>
                            </div>
                            <div class="dropdown profile-action">
                                <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a class="dropdown-item" href="modifier_donneur.php?id=<?= $donneur['ID_DONNEUR'] ?>"><i class="fas fa-pencil-alt m-r-5"></i>Modifier</a>
                                    <a class="dropdown-item text-danger" href="#" data-toggle="modal" data-target="#deleteModal<?= $donneur['ID_DONNEUR'] ?>">
                                        <i class="fas fa-trash-alt m-r-5"></i> Supprimer
                                    </a>
                                </div>
                            </div>
                            <h4 class="user-name m-t-10 m-b-0 text-ellipsis"><a href="profile.php"><?= htmlspecialchars($donneur['prenom'] . ' ' . $donneur['nom']) ?></a></h4>
                            <div class="small text-muted">
                                <td><?= htmlspecialchars($donneur['TEL_DONNEUR']) ?>
                            </div>
                        </div>
                    </div>

                    <div id="deleteModal<?= $donneur['ID_DONNEUR'] ?>" class="modal fade" role="dialog">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content modal-md">
                                <div class="modal-header">
                                    <h4 class="modal-title">Confirmation de suppression</h4>
                                </div>
                                <form method="POST">
                                    <div class="modal-body">
                                        <p>Voulez-vous vraiment supprimer ce donneur ?</p>
                                        <input type="hidden" name="supprimer" value="<?= $donneur['ID_DONNEUR'] ?>">
                                        <div class="m-t-20">
                                            <a href="#" class="btn btn-white" data-dismiss="modal">Annuler</a>
                                            <button type="submit" class="btn btn-danger">Supprimer</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                <?php endforeach ?>

            </div>
        </div>
        <nav aria-label="Pagination">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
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