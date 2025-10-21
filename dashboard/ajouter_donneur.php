<?php
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");

// Récupérer les groupes sanguins
$groupes = $pdo->query("SELECT * FROM grp_sanguin")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les champs du formulaire
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $tel = $_POST['telephone'];
    $date_naissance = $_POST['date_naissance'];
    $sexe = $_POST['sexe'];
    $groupe_sanguin = $_POST['groupe_sanguin'];
    $password = password_hash('donneur123', PASSWORD_DEFAULT); // mot de passe par défaut

    // 1. Créer l'utilisateur
    $stmtUser = $pdo->prepare("INSERT INTO utilisateurs (nom, prenom, email, password) VALUES (?, ?, ?, ?)");
    $stmtUser->execute([$nom, $prenom, $email, $password]);

    $id_utilisateur = $pdo->lastInsertId();

    // 2. Créer le donneur lié
    $stmtDonneur = $pdo->prepare("INSERT INTO donneur (id_utilisateur, TEL_DONNEUR, DATE_NAISSANCE, SEXE, ID_GRP_SANGUIN) VALUES (?, ?, ?, ?, ?)");
    $stmtDonneur->execute([$id_utilisateur, $tel, $date_naissance, $sexe, $groupe_sanguin]);

    echo "<div class='alert alert-success'>✅ Donneur ajouté avec succès.</div>";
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

    <link rel="stylesheet" href="assets/plugins/datetimepicker/css/tempusdominus-bootstrap-4.min.css">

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
                        <h5 class="text-uppercase mb-0 mt-0 page-title">ajouter donneur</h5>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <ul class="breadcrumb float-right p-0 mb-0">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><a href="Dashboard.php">Donneur</a></li>
                            <li class="breadcrumb-item"><span> Ajouter donneurs</span></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="page-content">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <form method="POST">
                                            <div class="form-group">
                                                <label>Prénom</label>
                                                <input type="text" name="prenom" class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Nom</label>
                                                <input type="text" name="nom" class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Email</label>
                                                <input type="email" name="email" class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Téléphone</label>
                                                <input type="tel" name="telephone" class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Date de naissance</label>
                                                <input type="date" name="date_naissance" class="form-control" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Sexe</label>
                                                <select name="sexe" class="form-control" required>
                                                    <option value="homme">Homme</option>
                                                    <option value="femme">Femme</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Groupe sanguin</label>
                                                <select name="groupe_sanguin" class="form-control" required>
                                                    <?php foreach ($groupes as $g): ?>
                                                        <option value="<?= $g['ID_GRP_SANGUIN'] ?>"><?= $g['LIBELLE'] ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Ajouter le donneur</button>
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
    <script src="assets/js/popper.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/jquery.slimscroll.js"></script>

    <script src="assets/js/select2.min.js"></script>

    <script src="assets/js/moment.min.js"></script>
    <script src="assets/plugins/datetimepicker/js/tempusdominus-bootstrap-4.min.js"></script>

    <script src="assets/js/app.js"></script>
</body>

</html>