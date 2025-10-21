<?php
// Connexion à la base
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Récupérer tous les centres hospitaliers
$stmt = $pdo->query("SELECT * FROM centre_hospitaliere ORDER BY NOM_CENTRE ASC");
$centres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Centres Hospitaliers</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <style>
        body { background-color: #fff; }
        h1 { text-align:center; margin-top:30px; font-weight:bold; color:#b71c1c; }
        .card { border:none; box-shadow:0 4px 8px rgba(0,0,0,0.1); transition:0.2s; border-top:4px solid #b71c1c; }
        .card:hover { transform:translateY(-5px); box-shadow:0 8px 16px rgba(0,0,0,0.2); }
        .btn-donate { background-color:#b71c1c; color:white; border-radius:50px; padding:8px 20px; font-weight:bold; text-transform:uppercase; }
        .btn-donate:hover { background-color:#8e0000; color:white; }
        .map { width:100%; height:200px; border-radius:8px; margin-top:10px; }
    </style>
</head>
<body>
<?php require 'nav.php'; ?>
<br> <br> <br>
<div class="container">
    <h1>Nos Centres Hospitaliers</h1> <br> 
    <div class="row mt-4">
        <?php foreach ($centres as $centre): 
            $lat = $centre['latitude'] ?? 0;
            $lon = $centre['longitude'] ?? 0;
        ?>
        <div class="col-md-4 mb-4">
            <div class="card p-3">
                <h5 class="card-title text-danger"><?= htmlspecialchars($centre['NOM_CENTRE']) ?></h5>
                <p><strong>Adresse :</strong> <?= htmlspecialchars($centre['ADRSS_CENTRE']) ?></p>
                <p><strong>Téléphone :</strong> <?= htmlspecialchars($centre['TEL_CENTRE']) ?></p>
                <div id="map-<?= $centre['ID_CENTRE'] ?>" class="map"></div>
            </div>
        </div>
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            var map<?= $centre['ID_CENTRE'] ?> = L.map('map-<?= $centre['ID_CENTRE'] ?>').setView([<?= $lat ?>, <?= $lon ?>], 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map<?= $centre['ID_CENTRE'] ?>);
            L.marker([<?= $lat ?>, <?= $lon ?>]).addTo(map<?= $centre['ID_CENTRE'] ?>)
                .bindPopup("<?= htmlspecialchars($centre['NOM_CENTRE']) ?>");
        </script>
        <?php endforeach; ?>
    </div>
</div>
<?php require 'footer.php'; ?>
</body>
</html>
