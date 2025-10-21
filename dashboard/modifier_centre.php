<?php
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Vérifier que l'ID est présent et valide
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID du centre manquant.");
}

$id_centre = (int)$_GET['id'];

// Traitement du formulaire
$successMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_centre = $_POST['nom_centre'];
    $adresse_centre = $_POST['adresse_centre'];
    $tel_centre = $_POST['tel_centre'];
    $latitude = !empty($_POST['latitude']) ? $_POST['latitude'] : null;
    $longitude = !empty($_POST['longitude']) ? $_POST['longitude'] : null;

    $stmt = $pdo->prepare("UPDATE centre_hospitaliere 
                           SET NOM_CENTRE = ?, ADRSS_CENTRE = ?, TEL_CENTRE = ?, latitude = ?, longitude = ? 
                           WHERE ID_CENTRE = ?");
    $stmt->execute([$nom_centre, $adresse_centre, $tel_centre, $latitude, $longitude, $id_centre]);

    $successMessage = "Centre modifié avec succès !";
    
}

// Récupérer les infos du centre
$stmt = $pdo->prepare("SELECT * FROM centre_hospitaliere WHERE ID_CENTRE = ?");
$stmt->execute([$id_centre]);
$centre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$centre) {
    die("Centre non trouvé. Vérifie l'ID passé en GET : " . htmlspecialchars($_GET['id']));
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Modifier Centre</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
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
                    <h5 class="text-uppercase mb-0 mt-0 page-title">Modifier le centre</h5>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                    <ul class="breadcrumb float-right p-0 mb-0">
                        <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                        <li class="breadcrumb-item"><span> Modifier centre</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <?php if($successMessage): ?>
            <div class="alert alert-success text-center"><?= htmlspecialchars($successMessage) ?></div>
        <?php endif; ?>

        <div class="page-content">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                    <div class="card">
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label for="nom_centre">Nom du centre</label>
                                    <input type="text" id="nom_centre" name="nom_centre" required class="form-control" 
                                           value="<?= htmlspecialchars($centre['NOM_CENTRE'] ?? '') ?>">
                                </div>

                                <div class="form-group">
                                    <label for="adresse_centre">Adresse</label>
                                    <input type="text" id="adresse_centre" name="adresse_centre" required class="form-control" 
                                           value="<?= htmlspecialchars($centre['ADRSS_CENTRE'] ?? '') ?>">
                                </div>

                                <div class="form-group">
                                    <label for="tel_centre">Téléphone</label>
                                    <input type="tel" id="tel_centre" name="tel_centre" required class="form-control" 
                                           value="<?= htmlspecialchars($centre['TEL_CENTRE'] ?? '') ?>">
                                </div>

                                <div class="form-group">
                                    <label for="latitude">Latitude</label>
                                    <input type="text" id="latitude" name="latitude" class="form-control" placeholder="Ex: 48.8566"
                                           value="<?= htmlspecialchars($centre['latitude'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label for="longitude">Longitude</label>
                                    <input type="text" id="longitude" name="longitude" class="form-control" placeholder="Ex: 2.3522"
                                           value="<?= htmlspecialchars($centre['longitude'] ?? '') ?>">
                                </div>
                                
                                <div class="form-group text-center custom-mt-form-group">
                                    <button class="btn btn-primary mr-2" type="submit">Enregistrer</button>
                                    <a href="les_centre.php" class="btn btn-secondary">Annuler</a>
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
<script src="assets/js/select2.min.js"></script>
<script src="assets/plugins/datetimepicker/js/tempusdominus-bootstrap-4.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
