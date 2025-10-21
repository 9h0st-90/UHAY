<?php
// traitement_donneur.php
session_start();
$redirect = $_POST['redirect'] ?? 'profil.php';

// 1. Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// 3. VÉRIFICATION ANTI-DOUBLON (version améliorée)
$check = $pdo->prepare("SELECT id_utilisateur FROM donneur WHERE id_utilisateur = ?");
$check->execute([$_SESSION['user_id']]);

if ($check->fetch(PDO::FETCH_ASSOC)) {
    $_SESSION['error_message'] = "Vous êtes déjà enregistré comme donneur";
    header("Location: devenirD.php");
    exit();
}

// 4. Validation et nettoyage des données
$telephone = filter_input(INPUT_POST, 'telephone', FILTER_SANITIZE_STRING);
$adresse = filter_input(INPUT_POST, 'adresse', FILTER_SANITIZE_STRING);
$date_naissance = $_POST['date_naissance'];
$sexe = filter_input(INPUT_POST, 'sexe', FILTER_SANITIZE_STRING);
$groupe_sanguin = filter_input(INPUT_POST, 'groupe_sanguin', FILTER_VALIDATE_INT);

// 5. Validations supplémentaires
if (!strtotime($date_naissance)) {
    $_SESSION['error_message'] = "Date de naissance invalide";
    header("Location: devenirD.php");
    exit();
}

$today = new DateTime();
$birthdate = new DateTime($date_naissance);
$age = $today->diff($birthdate)->y;

if ($age < 18) {
    $_SESSION['error_message'] = "Vous devez avoir au moins 18 ans pour devenir donneur";
    header("Location: devenirD.php");
    exit();
}

// 6. Insertion en BDD
try {
    $stmt = $pdo->prepare("
        INSERT INTO donneur 
        (id_utilisateur, TEL_DONNEUR, ADRSS_DONNEUR, DATE_NAISSANCE, SEXE, ID_GRP_SANGUIN) 
        VALUES 
        (:user_id, :telephone, :adresse, :date_naissance, :sexe, :groupe_sanguin_id)
    ");

    $stmt->execute([
        ':user_id' => $_SESSION['user_id'],
        ':telephone' => $telephone,
        ':adresse' => $adresse,
        ':date_naissance' => $date_naissance,
        ':sexe' => $sexe,
        ':groupe_sanguin_id' => $groupe_sanguin
    ]);

    $_SESSION['success_message'] = "Félicitations ! Vous êtes maintenant enregistré comme donneur de sang.";
    if (isset($_GET['redirect'])) {
        $redirect = $_GET['redirect'];
        header("Location: $redirect");
    } else {
        header("Location: profil.php");
    }
    exit();

} catch (PDOException $e) {
    // Gestion plus propre des erreurs SQL
    $_SESSION['error_message'] = "Une erreur technique est survenue. Veuillez réessayer.";
    error_log("Erreur BDD: " . $e->getMessage()); // Log technique
    header("Location: devenirD.php");
    exit();
}
