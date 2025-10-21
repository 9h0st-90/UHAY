<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");

// Récupération du rôle et de l'ID du centre
$role = $_SESSION['role'] ?? 'superadmin';
$centreConnecte = $_SESSION['ID_CENTREh'] ?? null;

// Récupération des centres hospitaliers selon rôle
if ($role === 'superadmin') {
    $centres = $pdo->query("SELECT ID_CENTRE, NOM_CENTRE FROM centre_hospitaliere")->fetchAll();
} else {
    $stmt = $pdo->prepare("SELECT ID_CENTRE, NOM_CENTRE FROM centre_hospitaliere WHERE ID_CENTRE = ?");
    $stmt->execute([$centreConnecte]);
    $centres = $stmt->fetchAll();
}

// Récupération des groupes sanguins
$groupes = $pdo->query("SELECT ID_GRP_SANGUIN, LIBELLE FROM grp_sanguin")->fetchAll();

$confirmation = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idCentre = $_POST['centre'];
    $idGroupe = $_POST['groupe'];
    $envoyerA = $_POST['destinataires'];

    // Insertion de l’urgence
    $stmt = $pdo->prepare("INSERT INTO urgence (DATE, ID_CENTRE, ID_GRP_SANGUIN) VALUES (?, ?, ?)");
    $stmt->execute([date('Y-m-d'), $idCentre, $idGroupe]);
    $idUrgence = $pdo->lastInsertId();

    // Sélection des utilisateurs cibles
    if ($envoyerA === 'groupe') {
        $stmt = $pdo->prepare("
            SELECT u.id 
            FROM utilisateurs u
            JOIN donneur d ON u.id = d.id_utilisateur 
            WHERE d.ID_GRP_SANGUIN = ?
        ");
        $stmt->execute([$idGroupe]);
    } else {
        $stmt = $pdo->query("
            SELECT u.id 
            FROM utilisateurs u
            JOIN donneur d ON u.id = d.id_utilisateur
        ");
    }

    $utilisateursCibles = $stmt->fetchAll(PDO::FETCH_COLUMN);

    $insert = $pdo->prepare("INSERT INTO alertes (id_utilisateur, id_urgence) VALUES (?, ?)");
    foreach ($utilisateursCibles as $idUser) {
        $insert->execute([$idUser, $idUrgence]);
    }

    $confirmation = "Urgence ajoutée avec succès.";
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

    <link rel="stylesheet" href="assets/plugins/datetimepicker/css/tempusdominus-bootstrap-4.min.css">

    <link rel="stylesheet" href="assets/css/select2.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .success {
            background: green;
            padding: 10px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }
    </style>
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
                        <h5 class="text-uppercase mb-0 mt-0 page-title">Ajouter urgence</h5>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <ul class="breadcrumb float-right p-0 mb-0">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><span> Ajouter urgence</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <?php if ($confirmation): ?>
                <div class="success"><?= $confirmation ?></div>
            <?php endif; ?>
            <div class="page-content">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <form method="POST">
                                            <label for="centre">Centre hospitalier concerné</label>
                                            <select name="centre" required class="form-control select">

                                                <?php foreach ($centres as $c): ?>
                                                    <option value="<?= $c['ID_CENTRE'] ?>"><?= htmlspecialchars($c['NOM_CENTRE']) ?></option>
                                                <?php endforeach ?>
                                            </select>

                                            <div class="form-group">
                                                <label for="groupe">Groupe sanguin requis</label>
                                                <select name="groupe" required class="form-control select">
                                                    <option value="">-- Choisir un groupe --</option>
                                                    <?php foreach ($groupes as $g): ?>
                                                        <option value="<?= $g['ID_GRP_SANGUIN'] ?>"><?= htmlspecialchars($g['LIBELLE']) ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                            <label for="destinataires">Envoyer l'alerte à :</label>
                                            <select name="destinataires" required class="form-control select">
                                                <option value="tous">Tous les donneurs</option>
                                                <option value="groupe">Seulement aux donneurs de ce groupe</option>
                                            </select>


                                            <div class="form-group text-center custom-mt-form-group">
                                                <button type="submit" class="btn btn-primary mr-2">Créer l'urgence</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>

    <script src="assets/js/jquery-3.6.0.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/jquery.slimscroll.js"></script>

    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/moment.min.js"></script>

    <script src="assets/plugins/datetimepicker/js/tempusdominus-bootstrap-4.min.js"></script>

    <script src="assets/js/app.js"></script>
</body>

</html>