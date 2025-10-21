<?php
session_start();

$role = $_SESSION['role'] ?? '';
$centre = $_SESSION['ID_CENTREh'] ?? null; // null pour super admin

$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);
$role = $_SESSION['role'] ?? '';
$centre = $_SESSION['ID_CENTREh'] ?? null;

if ($centre !== null) {
    $stmt = $pdo->prepare("SELECT NOM_CENTRE FROM centre_hospitaliere WHERE ID_CENTRE = :centre");
    $stmt->execute(['centre' => $centre]);
    $nomCentreBrut = $stmt->fetchColumn();

    if ($role === 'admin') {
        $nomCentre = "Admin: " . $nomCentreBrut;
    } elseif ($role === 'preleveur') {
        $nomCentre = "Préleveur: " . $nomCentreBrut;
    } else {
        $nomCentre = $nomCentreBrut; // au cas où un autre rôle
    }
} else {
    $nomCentre = "Superadmin";
}



// ===================== PAGINATION DONNEURS =====================
$donneursParPage = 6;
$pageDonneur = isset($_GET['page_donneur']) ? (int)$_GET['page_donneur'] : 1;
$offsetDonneur = ($pageDonneur - 1) * $donneursParPage;
if ($centre === null) {
    // Superadmin : tous les donneurs
    $sqlDonneurs = "
        SELECT d.*, u.prenom, u.nom, g.LIBELLE, d.TEL_DONNEUR
        FROM donneur d
        JOIN utilisateurs u ON d.id_utilisateur = u.id
        JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
        ORDER BY u.date_inscription DESC
        LIMIT :limit OFFSET :offset
    ";
    $stmt = $pdo->prepare($sqlDonneurs);
    $stmt->bindValue(':limit', $donneursParPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offsetDonneur, PDO::PARAM_INT);
} else {
    // Centre : seulement les donneurs ayant au moins un don dans ce centre
    $sqlDonneurs = "
        SELECT DISTINCT d.*, u.prenom, u.nom, g.LIBELLE, d.TEL_DONNEUR
        FROM donneur d
        JOIN utilisateurs u ON d.id_utilisateur = u.id
        JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
        JOIN don don ON don.ID_DONNEUR = d.ID_DONNEUR
        JOIN medecin m ON don.ID_MEDECIN = m.ID_MEDECIN
        WHERE m.ID_CENTRE = :centre
        ORDER BY u.date_inscription DESC
        LIMIT :limit OFFSET :offset
    ";
    $stmt = $pdo->prepare($sqlDonneurs);
    $stmt->bindValue(':centre', $centre, PDO::PARAM_INT);
    $stmt->bindValue(':limit', $donneursParPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offsetDonneur, PDO::PARAM_INT);
}

$stmt->execute();
$donneurs = $stmt->fetchAll(PDO::FETCH_ASSOC);


// Total donneurs pour pagination
$sqlTotalDonneurs = "
    SELECT COUNT(DISTINCT d.ID_DONNEUR)
    FROM donneur d
    JOIN don don ON don.ID_DONNEUR = d.ID_DONNEUR
    JOIN medecin m ON don.ID_MEDECIN = m.ID_MEDECIN
";
if ($centre !== null) {
    $sqlTotalDonneurs .= " WHERE m.ID_CENTRE = :centre ";
    $stmtTotal = $pdo->prepare($sqlTotalDonneurs);
    $stmtTotal->execute(['centre' => $centre]);
} else {
    $stmtTotal = $pdo->query($sqlTotalDonneurs);
}
$totalDonneurs = $stmtTotal->fetchColumn();
$totalPagesDonneurs = ceil($totalDonneurs / $donneursParPage);

// ===================== PAGINATION DONS =====================
$donsParPage = 6;
$pageDon = isset($_GET['page_don']) ? (int)$_GET['page_don'] : 1;
$offsetDon = ($pageDon - 1) * $donsParPage;

$sqlDons = "
    SELECT 
        u1.nom AS nom_donneur, u1.prenom AS prenom_donneur,
        gs.LIBELLE AS groupe_sanguin,
        d.DATE_DON,
        u2.nom AS nom_preleveur, u2.prenom AS prenom_preleveur
    FROM don d
    JOIN donneur do ON d.ID_DONNEUR = do.ID_DONNEUR
    JOIN utilisateurs u1 ON do.id_utilisateur = u1.id
    JOIN grp_sanguin gs ON do.ID_GRP_SANGUIN = gs.ID_GRP_SANGUIN
    JOIN medecin m ON d.ID_MEDECIN = m.ID_MEDECIN
    JOIN utilisateurs u2 ON m.ID_UTILISATEUR = u2.id
";

if ($centre !== null) {
    $sqlDons .= " WHERE m.ID_CENTRE = :centre ";
}

$sqlDons .= " ORDER BY d.DATE_DON DESC LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sqlDons);
if ($centre !== null) $stmt->bindValue(':centre', $centre, PDO::PARAM_INT);
$stmt->bindValue(':limit', $donsParPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offsetDon, PDO::PARAM_INT);
$stmt->execute();
$dons = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total dons pour pagination
$sqlTotalDons = "SELECT COUNT(*) FROM don d JOIN medecin m ON d.ID_MEDECIN = m.ID_MEDECIN";
if ($centre !== null) {
    $sqlTotalDons .= " WHERE m.ID_CENTRE = :centre ";
    $stmtTotal = $pdo->prepare($sqlTotalDons);
    $stmtTotal->execute(['centre' => $centre]);
} else {
    $stmtTotal = $pdo->query($sqlTotalDons);
}
$totalDons = $stmtTotal->fetchColumn();
$totalPagesDons = ceil($totalDons / $donsParPage);

// ===================== PAGINATION UTILISATEURS =====================
$utilisateursParPage = 6;
$pageUtilisateur = isset($_GET['page_utilisateur']) ? (int)$_GET['page_utilisateur'] : 1;
$offsetUtilisateur = ($pageUtilisateur - 1) * $utilisateursParPage;

$totalUtilisateurs = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
$totalPagesUtilisateurs = ceil($totalUtilisateurs / $utilisateursParPage);

$stmt = $pdo->prepare("SELECT * FROM utilisateurs ORDER BY nom ASC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $utilisateursParPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offsetUtilisateur, PDO::PARAM_INT);
$stmt->execute();
$utilisateurs = $stmt->fetchAll();

// ===================== STATISTIQUES =====================
$nbMedecins = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();

if ($centre !== null) {
    $stmt = $pdo->prepare("SELECT COUNT(DISTINCT ID_DONNEUR) FROM don d JOIN medecin m ON d.ID_MEDECIN = m.ID_MEDECIN WHERE m.ID_CENTRE = :centre");
    $stmt->execute(['centre' => $centre]);
    $nbDonneurs = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM don d JOIN medecin m ON d.ID_MEDECIN = m.ID_MEDECIN WHERE m.ID_CENTRE = :centre");
    $stmt->execute(['centre' => $centre]);
    $nbDons = $stmt->fetchColumn();

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM urgence WHERE ID_CENTRE = :centre");
    $stmt->execute(['centre' => $centre]);
    $nbUrgences = $stmt->fetchColumn();

    $stmt = $pdo->prepare("
        SELECT e.id_urgence, e.date, u.nom_centre, g.libelle 
        FROM urgence e 
        JOIN centre_hospitaliere u ON e.id_centre = u.id_centre
        JOIN grp_sanguin g ON e.id_grp_sanguin = g.id_grp_sanguin 
        WHERE e.ID_CENTRE = :centre
        ORDER BY e.id_urgence DESC
    ");
    $stmt->execute(['centre' => $centre]);
    $urgences = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $nbDonneurs = $pdo->query("SELECT COUNT(*) FROM donneur")->fetchColumn();
    $nbDons = $pdo->query("SELECT COUNT(*) FROM don")->fetchColumn();
    $nbUrgences = $pdo->query("SELECT COUNT(*) FROM urgence")->fetchColumn();

    $urgences = $pdo->query("
        SELECT e.id_urgence, e.date, u.nom_centre, g.libelle 
        FROM urgence e 
        JOIN centre_hospitaliere u ON e.id_centre = u.id_centre
        JOIN grp_sanguin g ON e.id_grp_sanguin = g.id_grp_sanguin 
        ORDER BY e.id_urgence DESC
    ")->fetchAll(PDO::FETCH_ASSOC);
}

// ===================== GESTION SUPPRESSION =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'], $_POST['delete_type'])) {
    $id = $_POST['delete_id'];
    $type = $_POST['delete_type'];

    if ($type === 'donneur') {
        $stmt = $pdo->prepare("DELETE FROM donneur WHERE ID_DONNEUR = ?");
        $stmt->execute([$id]);
    } elseif ($type === 'urgence') {
        $stmt = $pdo->prepare("DELETE FROM urgence WHERE ID_URGENCE = ?");
        $stmt->execute([$id]);
    } elseif ($type === 'utilisateur') {
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
        $stmt->execute([$id]);
    }
    header("Location: Dashboard.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>UHAY</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

    <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo1.JPG">

    <link href="../../../../css?family=Roboto:300,400,500,700,900" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">

    <link rel="stylesheet" href="assets/css/fullcalendar.min.css">

    <link rel="stylesheet" href="assets/css/dataTables.bootstrap4.min.css">

    <link rel="stylesheet" href="assets/plugins/morris/morris.css">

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
                    <div class="col-md-6">
                        <h3 class="page-title mb-0">
                            Dashboard
                            <strong>
                                <?php
                                // Récupération du nom du centre avec rôle
                                if ($centre !== null) {
                                    $stmt = $pdo->prepare("SELECT NOM_CENTRE FROM centre_hospitaliere WHERE ID_CENTRE = :centre");
                                    $stmt->execute(['centre' => $centre]);
                                    $nomCentreBase = $stmt->fetchColumn();

                                    // Concaténer le rôle
                                    $role = $_SESSION['role'] ?? '';
                                    if ($role === 'admin') {
                                        echo "Admin: " . htmlspecialchars($nomCentreBase);
                                    } elseif ($role === 'préleveur') {
                                        echo "Préleveur: " . htmlspecialchars($nomCentreBase);
                                    } else {
                                        echo htmlspecialchars($nomCentreBase);
                                    }
                                } else {
                                    echo "Superadmin";
                                }
                                ?>
                            </strong>
                        </h3>
                    </div>

                    <div class="col-md-6">
                        <ul class="breadcrumb mb-0 p-0 float-right">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i></a></li>
                            <li class="breadcrumb-item"><span>Dashboard</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">

                    <div class="dash-widget dash-widget5">
                        <?php if (($_SESSION['role'] != "préleveur") && ($_SESSION['role'] != "admin")): ?>

                            <div class="dash-widget-info text-left d-inline-block">
                                <span>Utilisateurs</span>
                                <h3><?= $nbMedecins ?></h3>
                            </div>
                            <span class="float-right"><a href="les_utilisateurs.php"><img src="assets/img/dash/user.png" width="60" alt=""></a></span>
                        <?php endif ?>

                    </div>

                </div>
                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                    <div class="dash-widget dash-widget5">
                        <span class="float-left"><a href="les_donneurs.php"><img src="assets/img/dash/donneur3.png" alt="" width="80"></a></span>
                        <div class="dash-widget-info text-right">
                            <span>Donneurs</span>
                            <h3><?= $nbDonneurs ?></h3>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                    <div class="dash-widget dash-widget5">
                        <span class="float-left"><a href="les_urgences.php"><img src="assets/img/dash/uergence.jpg" alt="" width="80"></a></span>
                        <div class="dash-widget-info text-right">
                            <span>Urgences</span>
                            <h3><?= $nbUrgences ?></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                    <div class="dash-widget dash-widget5">
                        <div class="dash-widget-info d-inline-block text-left">
                            <span>Dons enregistrés</span>
                            <h3>
                                <div class="stat-box"><?= $nbDons ?></div>
                            </h3>
                        </div>
                        <span class="float-right"><a href="don_enregistrer.php"><img src="assets/img/dash/donneur.png" alt="" width="80"></a></span>
                    </div>
                </div>
            </div>

        </div>
        <div class="row">
            <div class="col-lg-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="page-title">
                                    Urgences en cours
                                </div>
                            </div>
                            <div class="col text-right">
                                <div class=" mt-sm-0 mt-2">
                                    <div class="dropdown-menu dropdown-menu-right">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table custom-table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Groupe</th>
                                                <th>Centre</th>
                                                <th>Date</th>
                                                <th class="text-right">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($urgences as $urgence): ?>
                                                <tr>
                                                    <td>
                                                        <?= htmlspecialchars($urgence['libelle']) ?></td>
                                                    <td><?= htmlspecialchars($urgence['nom_centre']) ?></td>
                                                    <td><?= htmlspecialchars($urgence['date']) ?></td>
                                                    <td class="text-right">
                                                        <button type="button" class="btn btn-danger btn-sm mb-1 btn-delete"
                                                            data-toggle="modal" data-target="#deleteModal"
                                                            data-id="<?= $urgence['id_urgence'] ?>" data-type="urgence">
                                                            <i class="far fa-trash-alt"></i>
                                                        </button>
                                                    </td>


                                                </tr>
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <div class="page-title">
                                    Les Donneurs
                                </div>
                            </div>
                            <div class="col-sm-6 text-sm-right">
                                <div class=" mt-sm-0 mt-2">
                                    <button class="btn btn-outline-danger mr-2"><span class="ml-2"><a href="export_donneurs_pdf.php"><img src="assets/img/pdf.png" alt="" height="18"> les donneurs</a></span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="table-responsive">
                                    <table class="table custom-table">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>Nom</th>
                                                <th>Groupe Sanguin</th>
                                                <th>Telephone</th>
                                                <th class="text-right">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($donneurs as $d): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($d['prenom'] . ' ' . $d['nom']) ?></td>
                                                    <td><?= htmlspecialchars($d['LIBELLE']) ?></td>
                                                    <td><?= htmlspecialchars($d['TEL_DONNEUR']) ?></td>
                                                    <td class="text-right">
                                                        <a href="modifier_donneur.php?id=<?= $d['ID_DONNEUR'] ?>" class="btn btn-primary btn-sm mb-1">
                                                            <i class="far fa-edit"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-danger btn-sm mb-1 btn-delete" data-toggle="modal" data-target="#deleteModal" data-id="<?= $d['ID_DONNEUR'] ?>" data-type="donneur">
                                                            <i class="far fa-trash-alt"></i>
                                                        </button>
                                                    </td>


                                                </tr>
                                            <?php endforeach ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <nav aria-label="Pagination">
                            <ul class="pagination justify-content-center">
                                <?php for (
                                    $i = 1;
                                    $i <= $totalPagesDonneurs;
                                    $i++
                                ): ?>
                                    <li class="page-item <?= $i === $pageDonneur? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <div class="page-title">
                                    Don enregistrés
                                </div>
                            </div>
                            <div class="col-sm-6 text-sm-right">
                                <div class=" mt-sm-0 mt-2">
                                    <button class="btn btn-outline-danger mr-2"><span class="ml-2"><a href="export_dons_pdf.php"><img src="assets/img/pdf.png" alt="" height="18">Liste des dons</a></span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="table-responsive">
                                    <table class="table custom-table">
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
                        
                        <nav aria-label="Pagination">
                            <ul class="pagination justify-content-center">
                                <?php for ($i = 1; $i <= $totalPagesDonneurs; $i++): ?>
                                    <li class="page-item <?= $i === $pageDon ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <?php if (($_SESSION['role'] != "préleveur") && ($_SESSION['role'] != "admin")): ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-sm-6">
                                    <div class="page-title">
                                        Tout les utilisateurs
                                    </div>
                                </div>
                                <div class="col-sm-6 text-sm-right">
                                    <div class=" mt-sm-0 mt-2">

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table custom-table">

                                    <thead class="thead-light">
                                        <tr>
                                            <th>Name </th>
                                            <th>Email</th>
                                            <th>Date d'inscription</th>
                                            <th class="text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($utilisateurs as $u): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></td>
                                                <td><?= htmlspecialchars($u['email']) ?></td>
                                                <td><?= htmlspecialchars($u['date_inscription']) ?></td>
                                                <td class="text-right">
                                                    <button type="button" class="btn btn-danger btn-sm mb-1 btn-delete" data-toggle="modal" data-target="#deleteModal" data-id="<?= $u['id'] ?>" data-type="utilisateur">
                                                        <i class="far fa-trash-alt"></i>
                                                    </button>

                                                </td>


                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <nav aria-label="Pagination utilisateurs">
                            <ul class="pagination justify-content-center">
                                <?php for ($i = 1; $i <= $totalPagesUtilisateurs; $i++): ?>
                                    <li class="page-item <?= ($i === $pageUtilisateur) ? 'active' : '' ?>">
                                        <a class="page-link" href="?page_utilisateur=<?= $i ?>"><?= $i ?></a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>

                    </div>
                </div>
            </div>
        <?php endif ?>

    </div>
    </div>
    </div>

    </div>
    <!-- Modal suppression générique -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <form method="POST" id="deleteForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteModalLabel">Confirmer la suppression</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Êtes-vous sûr de vouloir supprimer cet élément ?
                        <input type="hidden" name="delete_id" id="delete_id" value="">
                        <input type="hidden" name="delete_type" id="delete_type" value="">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const type = this.getAttribute('data-type');
                document.getElementById('delete_id').value = id;
                document.getElementById('delete_type').value = type;
            });
        });
    </script>


    <script src="assets/js/jquery-3.6.0.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/jquery.slimscroll.js"></script>

    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/moment.min.js"></script>

    <script src="assets/js/fullcalendar.min.js"></script>
    <script src="assets/js/jquery.fullcalendar.js"></script>

    <script src="assets/plugins/morris/morris.min.js"></script>
    <script src="assets/plugins/raphael/raphael-min.js"></script>
    <script src="assets/js/apexcharts.js"></script>
    <script src="assets/js/chart-data.js"></script>

    <script src="assets/js/app.js"></script>
</body>

</html>