<?php
// devenir_donneur.php
session_start();

$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$stmt = $pdo->query("SELECT * FROM grp_sanguin");
$grp = $stmt->fetchAll(PDO::FETCH_ASSOC);



// Récupération des données
$prenom = $_POST['prenom'] ?? '';
$nom = $_POST['nom'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validation
$errors = [];

if (empty($prenom)) $errors[] = "Le prénom est obligatoire";
if (empty($nom)) $errors[] = "Le nom est obligatoire";
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
if (strlen($password) < 8) $errors[] = "Le mot de passe doit faire 8 caractères minimum";
if ($password !== $confirm_password) $errors[] = "Les mots de passe ne correspondent pas";

// Vérification email unique
$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) $errors[] = "Cet email est déjà utilisé";

// Si pas d'erreurs, insertion
if (empty($errors)) {
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO utilisateurs (prenom, nom, email, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$prenom, $nom, $email, $hashed_password]);

    // Redirection vers la page de connexion
    header("Location: les_utilisateurs.php");
    exit();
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
                        <h5 class="text-uppercase mb-0 mt-0 page-title">ajouter utilisateur</h5>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-12">
                        <ul class="breadcrumb float-right p-0 mb-0">
                            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><a href="#">utilisateurs</a></li>
                            <li class="breadcrumb-item"><span> Ajouter utilisateurs</span></li>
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
                                                <label for="confirm_password">Confirmer le mot de passe</label>
                                                <input type="password" id="confirm_password" name="confirm_password" required class="form-control">
                                            </div>
                                            <div class="form-group text-center custom-mt-form-group">
                                                <button class="btn btn-primary mr-2" type="submit">Enregister</button>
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