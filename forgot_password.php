<?php
session_start();
$pdo = new PDO("mysql:host=mysql-uhay.alwaysdata.net;dbname=uhay_base;charset=utf8", "uhay_269", "Mouayad90");


// Inclure PHPMailer
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = trim($_POST['email']);
    
    // Vérifier si l'email existe
    $stmt = $pdo->prepare("SELECT id, prenom, nom FROM utilisateurs WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
   

    if ($user) {
        // Générer un token unique
        $token = bin2hex(random_bytes(50));
        $expires = date('Y-m-d H:i:s', strtotime('+2 hour'));
        
        // Créer la table si elle n'existe pas
 
        
        // Supprimer les anciennes demandes
        $stmt = $pdo->prepare("DELETE FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        
        // Insérer le nouveau token
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (email, reset_token, reset_token_expire) VALUES (?, ?, ?)");
        $stmt->execute([$email, $token, $expires]);

         $stmts = $pdo->prepare("UPDATE utilisateurs SET reset_token=?, reset_token_expire= ? where email = ? ");
        $stmts->execute([ $token, $expires, $email]);
        
        // Préparer l'email
        $reset_link = "http://localhost/don/reset_password.php?token=".$token;
        
        $mail = new PHPMailer(true);
        
        try {
            // Configuration SMTP Gmail
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'don.uhay@gmail.com'; // REMPLACE ÇA
            $mail->Password = 'drjseuaijfimjial'; // REMPLACE ÇA
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            
            // Expéditeur et destinataire
            $mail->setFrom('don.uhay@gmail.com', 'uhay');
            $mail->addAddress($email, $user['prenom'] . ' ' . $user['nom']);
            
            // Contenu de l'email
            $mail->isHTML(true);
            $mail->Subject = 'Reinitialisation de votre mot de passe UHAY';
            $mail->Body = "
                <h2>Bonjour " . $user['prenom'] . " !</h2>
                <p>Vous avez demandé à réinitialiser votre mot de passe.</p>
                <p>Cliquez sur le lien ci-dessous pour créer un nouveau mot de passe :</p>
                <p><a href='$reset_link' style='background: #cc0000; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Réinitialiser mon mot de passe</a></p>
                <p>Ce lien expirera dans 1 heure.</p>
                <p>Si vous n'êtes pas à l'origine de cette demande, ignorez simplement cet email.</p>
            ";
            
            $mail->AltBody = "Bonjour, cliquez sur ce lien pour réinitialiser votre mot de passe : $reset_link";
            
            $mail->send();
            
            $_SESSION['success'] = "Un email de réinitialisation a été envoyé à $email";
            header('Location: login.php');
            exit;
            
        } catch (Exception $e) {
            $_SESSION['error'] = "Erreur lors de l'envoi de l'email: " . $mail->ErrorInfo;
        }
    } else {
        $_SESSION['error'] = "Aucun compte trouvé avec cet email";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <title>Réinitialisation du mot de passe</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap');

        body {
            background: #f7f7f7;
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
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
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

        input[type="email"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            transition: border-color 0.3s;
        }

        input[type="email"]:focus {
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
            font-family: 'Montserrat', sans-serif;

        }

        button:hover {
            background-color: #8a0606;
        }

        .message {
            margin-bottom: 1rem;
            padding: 12px;
            border-radius: 6px;
            font-weight: 600;
        }

        .message.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .message.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>

<body>
    <div class="container">
        <center><img src="logo1.PNG" width="240" height="60" alt=""></center>

        <h1>Réinitialiser votre mot de passe</h1>
           <?php if (isset($_SESSION['error'])): ?>
            <div class="error"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

           <form method="POST">
            <div class="form-group">
                <label for="email">Votre email :</label>
                <input type="email" id="email" name="email"  placeholder="example@gmail.com" require>
            </div>
            <button type="submit">Envoyer le lien de réinitialisation</button>
        </form>
    </div>
</body>

</html>