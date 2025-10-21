<?php
session_start();

 $host = 'localhost';
    $dbname = 'bd_don';
    $user = 'root';
    $pass = '';

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Erreur de login.php : " . $e->getMessage());
    }
// Vérifie si l'id d'urgence est bien passé en GET
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Pas d'ID d'urgence valide
    header("Location: urgence.php");
    exit();
}

$id_urgence = (int)$_GET['id'];

// 1. Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Non connecté, redirection vers connexion.php avec paramètre redirect vers cette page (avec id)
    $redirectUrl = "verif_engagement.php?id=$id_urgence";
    header("Location: login.php?redirect=" . urlencode($redirectUrl));
    exit();
}
$idu = $_SESSION['user_id'];

  $stmt = $pdo->prepare("SELECT id_DONNEUR FROM donneur WHERE id_utilisateur = ? ");
    $stmt->execute([$idu]);
    $user = $stmt->fetch();
 var_dump($user);

// 2. Vérifier si l'utilisateur est donneur
if (empty($user)) {
    // Pas encore donneur, redirection vers devenirD.php avec paramètre redirect vers cette page (avec id)
    $redirectUrl = "verif_engagement.php?id=$id_urgence";
    header("Location: devenirD.php?redirect=" . urlencode($redirectUrl));
    exit();
}

// 3. Connecté et donneur → redirection vers quiz
header("Location: quizz.php?id=$id_urgence");
exit();
