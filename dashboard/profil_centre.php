<?php
session_start();
$centreId = $_SESSION['ID_CENTREh'] ?? null;

if (!$centreId) {
    die("Centre non défini dans la session.");
}

$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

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
    $stmt->execute([$nom_centre, $adresse_centre, $tel_centre, $latitude, $longitude, $centreId]);

    $successMessage = "Centre mis à jour avec succès !";
}

// Récupérer toutes les infos du centre
$stmt = $pdo->prepare("SELECT * FROM centre_hospitaliere WHERE ID_CENTRE = ?");
$stmt->execute([$centreId]);
$centre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$centre) {
    die("Centre non trouvé.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Profil Centre - <?= htmlspecialchars($centre['NOM_CENTRE']) ?></title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require 'header.php'; ?>

<div class="page-wrapper">
    <div class="content container-fluid">

        <div class="page-header">
            <h5 class="text-uppercase mb-0"><?= htmlspecialchars($centre['NOM_CENTRE']) ?></h5>
        </div>

        <?php if ($successMessage): ?>
            <div class="alert alert-success text-center"><?= htmlspecialchars($successMessage) ?></div>
        <?php endif; ?>

        <div class="card-box">
            <h4>Informations du centre</h4>
            <form method="POST">
                <div class="form-group">
                    <label>Nom du centre</label>
                    <input type="text" name="nom_centre" class="form-control" value="<?= htmlspecialchars($centre['NOM_CENTRE']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Adresse</label>
                    <input type="text" name="adresse_centre" class="form-control" value="<?= htmlspecialchars($centre['ADRSS_CENTRE']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Téléphone</label>
                    <input type="tel" name="tel_centre" class="form-control" value="<?= htmlspecialchars($centre['TEL_CENTRE']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Latitude</label>
                    <input type="text" name="latitude" class="form-control" value="<?= htmlspecialchars($centre['latitude']) ?>">
                </div>
                <div class="form-group">
                    <label>Longitude</label>
                    <input type="text" name="longitude" class="form-control" value="<?= htmlspecialchars($centre['longitude']) ?>">
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer</button>
            </form>
        </div>

    </div>
</div>

<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
