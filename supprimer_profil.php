<?php
session_start();
        $pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Requête invalide";
    header('Location: profil.php');
    exit();
}

// Vérification mot de passe
$stmt = $pdo->prepare("SELECT id, password FROM utilisateurs WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user || !password_verify($_POST['password'], $user['password'])) {
    $_SESSION['error'] = "Mot de passe incorrect";
    header('Location: profil.php');
    exit();
}

try {
    $pdo->beginTransaction();

    // 1. D'abord supprimer les engagements
    $stmt = $pdo->prepare("DELETE FROM engagement WHERE id_donneur IN (SELECT ID_DONNEUR FROM donneur WHERE id_utilisateur = ?)");
    $stmt->execute([$user['id']]);

    // 2. Puis les alertes
    $stmt = $pdo->prepare("DELETE FROM alertes WHERE id_utilisateur = ?");
    $stmt->execute([$user['id']]);

    // 3. Ensuite le donneur
    $stmt = $pdo->prepare("DELETE FROM donneur WHERE id_utilisateur = ?");
    $stmt->execute([$user['id']]);

    // 4. Enfin l'utilisateur
    $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
    $stmt->execute([$user['id']]);

    $pdo->commit();

    session_destroy();
    header('Location: index.php?account_deleted=1');
    exit();

} catch (PDOException $e) {
    $pdo->rollBack();
    $_SESSION['error'] = "Erreur lors de la suppression : " . $e->getMessage();
    header('Location: profil.php');
    exit();
}