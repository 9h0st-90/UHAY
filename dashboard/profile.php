<?php
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$id = $_GET['id'] ?? null; // Gère le cas où l'ID n'existe pas
if ($id) {
    // Requête SQL pour afficher les infos du donneur...
    $donneurs = $pdo->query("
    SELECT u.prenom, u.nom, g.LIBELLE as groupe, u.email, u.date_inscription, d.*
    FROM donneur d
    JOIN utilisateurs u ON d.id_utilisateur = u.id
    JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
    WHERE d.ID_DONNEUR = $id
")->fetchAll(PDO::FETCH_ASSOC);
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
                        <h5 class="text-uppercase mb-0 mt-0 page-title">Profile donneur</h5>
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
                                <?php foreach ($donneurs as $donneur): ?>
                                    <div class="profile-img">
                                        <a href=""><img class="avatar" src="assets/img/dash.png" alt=""></a>
                                    </div>
                            </div>
                            <div class="profile-basic">
                                <div class="row">
                                    <div class="col-md-5">
                                        <div class="profile-info-left">

                                            <h3 class="user-name m-t-0"><?= htmlspecialchars($donneur['prenom'] . ' ' . $donneur['nom']) ?></h3><br>
                                            <h4 class="company-role m-t-0 m-b-0">Groupe Sanguin</h4>
                                            <h4 style="color: red;"><strong><?= htmlspecialchars($donneur['groupe']) ?></strong></h4>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <ul class="personal-info">
                                            <li>
                                                <span class="title">Telephone:</span>
                                                <span class="text"><?= htmlspecialchars($donneur['TEL_DONNEUR']) ?></span>
                                            </li>
                                            <li>
                                                <span class="title">Email:</span>
                                                <span class="text"><?= htmlspecialchars($donneur['email']) ?></span>
                                            </li>
                                            <li>
                                                <span class="title">Date de naissance:</span>
                                                <span class="text"><?= htmlspecialchars($donneur['DATE_NAISSANCE']) ?></span>
                                            </li>
                                            <li>
                                                <span class="title">Address:</span>
                                                <span class="text"><?= htmlspecialchars($donneur['ADRSS_DONNEUR']) ?></span>
                                            </li> <br>
                                            <li>
                                                <span class="title">Sexe:</span>
                                                <span class="text"><?= htmlspecialchars($donneur['SEXE']) ?></span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach ?>

    </div>

    <script data-cfasync="false" src="../../../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
    <script src="assets/js/jquery-3.6.0.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/jquery.slimscroll.js"></script>

    <script src="assets/js/app.js"></script>
</body>

</html>