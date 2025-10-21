<?php
// deconnexion.php
session_start();

// Détruire toutes les variables de session
$_SESSION = [];

// Supprimer le cookie de session si utilisé
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Détruire complètement la session
session_destroy();

// Redirection selon le rôle (si on veut différencier)
if (isset($_SESSION['role']) && $_SESSION['role'] === 'medecin') {
    header("Location: Dashboard.php?logout=medecin");
} elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header("Location: Dashboard.php?logout=admin");
} else {
    header("Location: Dashboard.php");
}
exit;
