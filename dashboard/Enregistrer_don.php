<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$centre = $_SESSION['ID_CENTREh'] ?? null;

// Récupérer les groupes sanguins
$groupes = $pdo->query("SELECT * FROM grp_sanguin")->fetchAll(PDO::FETCH_ASSOC);

// Tous les donneurs
$donneurs = $pdo->query("
    SELECT d.ID_DONNEUR, u.nom, u.prenom, g.LIBELLE as groupe, d.ID_GRP_SANGUIN
    FROM donneur d
    JOIN utilisateurs u ON d.id_utilisateur = u.id
    JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
")->fetchAll(PDO::FETCH_ASSOC);

// Médecins / préleveurs
if ($centre) {
    $stmt = $pdo->prepare("
        SELECT m.ID_MEDECIN, u.nom, u.prenom
        FROM medecin m
        JOIN utilisateurs u ON m.id_utilisateur = u.id
        WHERE m.ID_CENTRE = :centre
    ");
    $stmt->execute([':centre' => $centre]);
    $medecins = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    // Super admin → tous les préleveurs
    $medecins = $pdo->query("
        SELECT m.ID_MEDECIN, u.nom, u.prenom
        FROM medecin m
        JOIN utilisateurs u ON m.id_utilisateur = u.id
    ")->fetchAll(PDO::FETCH_ASSOC);
}

// Enregistrement du don
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_donneur = $_POST['donneur'] ?? null;
    $id_medecin = $_POST['medecin'] ?? null;

    if ($id_donneur && $id_medecin) {
        $date_don = date('Y-m-d H:i:s');

        $stmt = $pdo->prepare("INSERT INTO don (ID_DONNEUR, ID_MEDECIN, DATE_DON) VALUES (?, ?, ?)");
        $stmt->execute([$id_donneur, $id_medecin, $date_don]);

        $update = $pdo->prepare("UPDATE donneur SET DATE_DERNIER_DON = ? WHERE ID_DONNEUR = ?");
        $update->execute([$date_don, $id_donneur]);

        $message = "✅ Don enregistré avec succès.";
    } else {
        $message = "⚠️ Veuillez sélectionner un donneur et un médecin.";
    }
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
                        <h5 class="text-uppercase mb-0 mt-0 page-title">Enregistrer don</h5>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <ul class="breadcrumb float-right p-0 mb-0">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><span> Enregistrer don</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <?php if (isset($message)): ?>
                <div class="success"><?= $message ?></div>
            <?php endif; ?>
            <div class="page-content">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">

                                        <form method="POST">
                                            <label for="recherche"><b>Recherche Donneur( ͡° ͜ʖ ͡°)</b></label>
                                            <input type="text" id="recherche" placeholder="Nom ou groupe sanguin" class="form-control">

                                            <label for="donneur">Donneur</label>
                                            <select name="donneur" id="donneur" required>
                                                <option value="">-- Choisir un donneur --</option>
                                                <?php foreach ($donneurs as $d): ?>
                                                    <option value="<?= $d['ID_DONNEUR'] ?>" data-groupe="<?= $d['groupe'] ?>">
                                                        <?= strtoupper($d['nom']) . " " . ucfirst($d['prenom']) ?> (<?= $d['groupe'] ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <br>
                                            <label for="groupe">Groupe Sanguin</label>
                                            <input type="text" id="groupe" disabled class="form-control">

                                            <label for="datetime">Date et Heure du Don</label>
                                            <input type="datetime-local" id="datetime" name="datetime" disabled class="form-control">

                                            <div class="form-group">
                                                <label for="medecin">Médecin (Préleveur)</label>
                                                <select name="medecin" id="medecin" required class="form-control select">

                                                    <?php foreach ($medecins as $m): ?>
                                                        <option value="<?= $m['ID_MEDECIN'] ?>">
                                                            <?= ucfirst($m['prenom']) . " " . strtoupper($m['nom']) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>

                                            <div class="form-group text-center custom-mt-form-group">
                                                <button class="btn btn-primary mr-2" type="submit">Enregistrer le Don</button>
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
    <script>
        const recherche = document.getElementById('recherche');
        const selectDonneur = document.getElementById('donneur');
        const groupe = document.getElementById('groupe');
        const datetime = document.getElementById('datetime');

        // Auto-remplissage et filtre
        recherche.addEventListener('input', () => {
            const filtre = recherche.value.toLowerCase();
            for (let option of selectDonneur.options) {
                if (option.value === "") continue;
                const texte = option.textContent.toLowerCase();
                option.style.display = texte.includes(filtre) ? 'block' : 'none';
            }
        });

        selectDonneur.addEventListener('change', () => {
            const selected = selectDonneur.options[selectDonneur.selectedIndex];
            groupe.value = selected.dataset.groupe || '';
            const now = new Date();
            now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
            datetime.value = now.toISOString().slice(0, 16);
        });
    </script>
    <script src="assets/js/jquery-3.6.0.min.js"></script>

    <script src="assets/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/jquery.slimscroll.js"></script>

    <script src="assets/js/select2.min.js"></script>
    <script src="assets/js/moment.min.js"></script>

    <script src="assets/plugins/datetimepicker/js/tempusdominus-bootstrap-4.min.js"></script>

    <script src="assets/js/app.js"></script>
</body>

</html>