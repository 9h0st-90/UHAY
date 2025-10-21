<?php

session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE reset_token = ? AND reset_token_expire > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if (!$user) {
        die("<div style='font-family:sans-serif; color:#c10a0a; text-align:center; margin-top:2rem;'>Lien invalide ou expiré.</div>");
    }

    $message = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $newPass = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE utilisateurs SET password = ?, reset_token = NULL, reset_token_expire = NULL WHERE id = ?");
        $stmt->execute([$newPass, $user['id']]);

        $message = "Mot de passe mis à jour avec succès.";
    }
} else {
    die("<div style='font-family:sans-serif; color:#c10a0a; text-align:center; margin-top:2rem;'>Aucun token fourni.</div>");
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <title>Changer mot de passe</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');
        body {
            background: #f7f7f7;
            font-family: 'Montserrat', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 2.5rem 3rem;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h1 {
            color: #c10a0a;
            margin-bottom: 1.5rem;
        }
        label {
            display: block;
            text-align: left;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #333;
        }
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            transition: border-color 0.3s;
        }
        input[type="password"]:focus {
            border-color: #c10a0a;
            outline: none;
            box-shadow: 0 0 5px rgba(193, 10, 10, 0.4);
        }
        button {
            background-color: #c10a0a;
            color: white;
            border: none;
            padding: 12px 0;
            width: 100%;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #8a0606;
        }
        .message {
            margin-bottom: 1rem;
            padding: 12px;
            border-radius: 6px;
            font-weight: 600;
            color: #155724;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Changer votre mot de passe</h1>
        <?php if (!empty($message)) : ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (empty($message)) : ?>
            <form method="post" action="">
                <label for="password">Nouveau mot de passe :</label>
                <input type="password" id="password" name="password" required />
                <button type="submit">Changer le mot de passe</button>
            </form>
        <?php else: ?>
            <p>Vous pouvez maintenant vous connecter avec votre nouveau mot de passe.</p>
            <a href="login.php" style="color:#c10a0a; font-weight:600;">Retour à la connexion</a>
        <?php endif; ?>
    </div>
</body>

</html>
