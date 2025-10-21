<?php
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_centre = $_POST['nom_centre'];
    $adresse_centre = $_POST['adresse_centre'];
    $tel_centre = $_POST['tel_centre'];
    $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : null;
    $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : null;

    $stmt = $pdo->prepare("INSERT INTO centre_hospitaliere (NOM_CENTRE, ADRSS_CENTRE, TEL_CENTRE, latitude, longitude) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom_centre, $adresse_centre, $tel_centre, $latitude, $longitude]);

    echo "<div style='color: green; text-align:center; font-weight: bold;'>Centre ajouté avec succès !</div>";
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Ajouter un centre</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <link href="../../../../css?family=Roboto:300,400,500,700,900" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/select2.min.css">
    <link rel="stylesheet" href="assets/plugins/datetimepicker/css/tempusdominus-bootstrap-4.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<?php require 'header.php'; ?>

<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                    <h5 class="text-uppercase mb-0 mt-0 page-title">Ajouter un centre</h5>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                    <ul class="breadcrumb float-right p-0 mb-0">
                        <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item"><span> Ajouter centre</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="page-content">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label for="nom_centre">Nom du centre</label>
                                    <input type="text" id="nom_centre" name="nom_centre" required class="form-control">
                                </div>

                                <div class="form-group">
                                    <label for="adresse_centre">Adresse</label>
                                    <input type="text" id="adresse_centre" name="adresse_centre" required class="form-control">
                                </div>

                                <div class="form-group">
                                    <label for="tel_centre">Téléphone</label>
                                    <input type="tel" id="tel_centre" name="tel_centre" required class="form-control">
                                </div>

                                <div class="form-group">
                                    <label for="latitude">Latitude</label>
                                    <input type="text" id="latitude" name="latitude" class="form-control" placeholder="Ex: 48.8566">
                                </div>

                                <div class="form-group">
                                    <label for="longitude">Longitude</label>
                                    <input type="text" id="longitude" name="longitude" class="form-control" placeholder="Ex: 2.3522">
                                </div>

                                <div class="form-group text-center custom-mt-form-group">
                                    <button class="btn btn-primary mr-2" type="submit">Enregistrer</button>
                                    <button class="btn btn-secondary" type="reset">Annuler</button>
                                </div>
                            </form>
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
