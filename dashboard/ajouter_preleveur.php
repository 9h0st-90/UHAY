<?php
// Connexion PDO
$pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$success = "";
$error = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $id_centre = $_POST['id_centre'];

    try {
        $pdo->beginTransaction();

        // Insertion dans la table utilisateurs
        $stmt1 = $pdo->prepare("INSERT INTO utilisateurs (prenom, nom, email, password) VALUES (?, ?, ?, ?)");
        $stmt1->execute([$prenom, $nom, $email, $password]);
        $id_utilisateur = $pdo->lastInsertId();

        // Génération du username
        $username = strtolower($prenom . '.' . $nom);
        $username = preg_replace('/[^a-z0-9._]/', '', $username);

        // Insertion dans la table users
        $stmt2 = $pdo->prepare("INSERT INTO users (username, password, role, ID_CENTREh) VALUES (?, ?, ?, ?)");
        $stmt2->execute([$username, $password, $role, $id_centre]);

        // Si rôle = médecin, on ajoute dans la table medecin
        if ($role === 'préleveur') {
            $stmt3 = $pdo->prepare("INSERT INTO medecin (id_utilisateur, ID_CENTRE) VALUES (?, ?)");
            $stmt3->execute([$id_utilisateur, $id_centre]);
        }

        $pdo->commit();
        $success = "✅ Preleveur ajouter avec succès.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "❌ Erreur : " . $e->getMessage();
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
                        <h5 class="text-uppercase mb-0 mt-0 page-title">ajouter preleveur</h5>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <ul class="breadcrumb float-right p-0 mb-0">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Preleveur</a></li>
                            <li class="breadcrumb-item"><span> Ajouter Preleveur</span></li>
                        </ul>
                    </div>
                </div>
            </div>
            <?php if ($success): ?>
                <div class="message success"><?= $success ?></div>
            <?php elseif ($error): ?>
                <div class="message error"><?= $error ?></div>
            <?php endif; ?>
            <div class="page-content">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                                        <form method="POST">
                                            <div class="form-group">
                                                <label for="prenom">Nom</label>
                                                <input type="text" id="prenom" name="prenom" required class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="nom">Prénom</label>
                                                <input type="text" id="nom" name="nom" required class="form-control">
                                            </div>

                                            <div class="form-group">
                                                <label for="email">Email</label>
                                                <input type="email" id="email" name="email" required class="form-control">
                                            </div>


                                            <div class="form-group">
                                                <label for="password">Mot de passe</label>
                                                <input type="password" id="password" name="password" required minlength="8" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label>Rôle :</label>
                                                <select name="role" required class="form-control select">
                                                    <?php if (($_SESSION['role'] != "préleveur") && ($_SESSION['role'] != "admin")): ?>
                                                        <option value="admin">Admin</option>
                                                    <?php endif ?>
                                                    <option value="préleveur">Preleveur</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Centre hospitalier :</label>
                                                <select name="id_centre" required class="form-control select">
                                                    <?php
                                                    if ($_SESSION['role'] === 'superadmin') {
                                                        // Super-admin voit tous les centres
                                                        $centres = $pdo->query("SELECT ID_CENTRE, NOM_CENTRE FROM centre_hospitaliere")->fetchAll();
                                                    } else {
                                                        // Les autres utilisateurs ne voient que leur centre
                                                        $centreId = $_SESSION['ID_CENTREh'];
                                                        $stmt = $pdo->prepare("SELECT ID_CENTRE, NOM_CENTRE FROM centre_hospitaliere WHERE ID_CENTRE = ?");
                                                        $stmt->execute([$centreId]);
                                                        $centres = $stmt->fetchAll();
                                                    }

                                                    foreach ($centres as $centre) {
                                                        echo "<option value='{$centre['ID_CENTRE']}'>{$centre['NOM_CENTRE']}</option>";
                                                    }
                                                    ?>
                                                </select>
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