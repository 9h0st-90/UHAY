<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Vérifier si l'ID_MEDECIN est fourni
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID médecin manquant.");
}

$idMedecin = (int) $_GET['id'];

// Requête pour récupérer les infos du médecin avec jointure centre hospitalier et utilisateur
$sql = "SELECT m.ID_MEDECIN, u.nom, u.prenom, u.email, c.NOM_CENTRE
        FROM medecin m
        JOIN utilisateurs u ON m.ID_UTILISATEUR = u.id
        JOIN centre_hospitaliere c ON m.ID_CENTRE = c.ID_CENTRE
        WHERE m.ID_MEDECIN = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $idMedecin]);
$medecin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medecin) {
    die("Médecin introuvable.");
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
                        <h5 class="text-uppercase mb-0 mt-0 page-title">Profile medecin</h5>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <ul class="breadcrumb float-right p-0 mb-0">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><span> Profile</span></li>
                        </ul>
                    </div>
                </div>
            </div>
           <div class="card-box m-b-0">
    <div class="row">
        <div class="col-md-12">
            <div class="profile-view">
                <div class="profile-img-wrap">
                    <div class="profile-img">
                        <a href="#"><img class="avatar" src="assets/img/dash.png" alt="Photo de profil"></a>
                    </div>
                </div>
                <div class="profile-basic">
                    <div class="row">
                        <div class="col-md-5">
                            <div class="profile-info-left">
                                <h3 class="user-name m-t-0">
                                    <?= htmlspecialchars($medecin['prenom'] . ' ' . $medecin['nom']) ?>
                                </h3>
                                <br>
                                <h4 class="company-role m-t-0 m-b-0">Email</h4> <!-- Remplacer si besoin -->
                                <h4 style="color: red;">
                                    <strong><?= htmlspecialchars($medecin['email']) ?></strong>
                                </h4>
                            </div>
                        </div>
                        <div class="col-md-7">
                            <ul class="personal-info list-unstyled">
                                <li>
                                    <span class="title">Téléphone :</span>
                                    <span class="text"><?= htmlspecialchars($medecin['telephone'] ?? 'Non renseigné') ?></span>
                                </li>
                                <li>
                                    <span class="title">Email :</span>
                                    <span class="text"><?= htmlspecialchars($medecin['email']) ?></span>
                                </li>
                                <li>
                                    <span class="title">Date d'inscription :</span>
                                    <span class="text">
                                        <?= isset($medecin['date_inscription']) ? date('d/m/Y', strtotime($medecin['date_inscription'])) : 'Non renseignée' ?>
                                    </span>
                                </li>
                                <li>
                                    <span class="title">Centre Hospitalier :</span>
                                    <span class="text"><?= htmlspecialchars($medecin['NOM_CENTRE']) ?></span>
                                </li>
                                <li>
                                    <span class="title">Centre Hospitalier :</span>
                                    <span class="text"><?= htmlspecialchars($medecin['NOM_CENTRE']) ?></span>
                                </li>
                                <!-- Si tu as d'autres champs, ajoute-les ici -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


    </div>

    <script data-cfasync="false" src="../../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="assets/js/jquery-3.6.0.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/jquery.slimscroll.js"></script>

    <script src="assets/js/app.js"></script>
</body>

</html>