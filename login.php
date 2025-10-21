<?php
// connexion.php - Page combinée traitement + formulaire
session_start();
// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    

    // Configuration de la base de données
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

    // Récupération et nettoyage des données
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    // Validation
    $errors = [];
    if (empty($email) || empty($password)) {
        $errors[] = "Tous les champs sont obligatoires";
    }

    if (empty($errors)) {
        // Requête préparée
        $stmt = $pdo->prepare("SELECT id, prenom, nom, email, password, est_actif FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérifications
        if (!$user) {
            $errors[] = "Identifiants incorrects";
        } elseif (!$user['est_actif']) {
            $errors[] = "Votre compte est désactivé";
        } elseif (!password_verify($password, $user['password'])) {
            $errors[] = "Identifiants incorrects";
        }

        if (empty($errors)) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['logged_in'] = true;

            // Vérification donneur - Version optimisée
            $stmtDonneur = $pdo->prepare("SELECT d.ID_DONNEUR, g.LIBELLE 
                                        FROM donneur d
                                        JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
                                        WHERE d.id_utilisateur = ?");
            $stmtDonneur->execute([$user['id']]);
            $donneur = $stmtDonneur->fetch(PDO::FETCH_ASSOC);

            if ($donneur) {
                $_SESSION['id_donneur'] = $donneur['ID_DONNEUR'];
                $_SESSION['blood_type'] = $donneur['LIBELLE']; // Stockage du groupe sanguin
                $_SESSION['is_donor'] = true; // Flag explicite
            }

            // Redirection sécurisée
            $redirect = filter_input(INPUT_GET, 'redirect', FILTER_SANITIZE_STRING) ?? 'index.php';
            header("Location: " . htmlspecialchars($redirect));
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Système de Don de Sang</title>
    <style>
        :root {
            --primary: #d32f2f;
            --primary-dark: #9a0007;
            --primary-light: #ff6659;
            --secondary: #f8f9fa;
            --text: #333;
            --light-text: #6c757d;
            --border: #dee2e6;
            --error: #dc3545;
        }

        /* [Tous vos styles CSS existants...] */

        :root {
            --primary: #d32f2f;
            --primary-dark: #9a0007;
            --primary-light: #ff6659;
            --secondary: #f8f9fa;
            --text: #333;
            --light-text: #6c757d;
            --border: #dee2e6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f9f9f9;
            color: var(--text);
            line-height: 1.6;
            display: flex;
            min-height: 100vh;
        }

        .container {
            display: flex;
            width: 100%;
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.1);
        }

        .hero-section {
            flex: 1;
            background: linear-gradient(rgba(211, 47, 47, 0.9), rgba(211, 47, 47, 0.95)),
                url('https://images.unsplash.com/photo-1576091160550-2173dba999ef?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            position: relative;
            overflow: hidden;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            bottom: -80px;
            left: -80px;
            width: 250px;
            height: 250px;
            background-color: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .hero-content {
            max-width: 500px;
            position: relative;
            z-index: 1;
        }

        .hero-section h1 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            font-weight: 700;
        }

        .hero-section p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .stats {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .stat-label {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .form-section {
            width: 450px;
            background-color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
        }

        .logo {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo h2 {
            color: var(--primary);
            font-size: 1.8rem;
            margin-top: 0.5rem;
            font-weight: 700;
        }

        .logo i {
            font-size: 3rem;
            color: var(--primary);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--text);
        }

        .form-group input {
            width: 100%;
            padding: 0.9rem 1.2rem;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(211, 47, 47, 0.2);
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.8rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-right: 0.5rem;
            accent-color: var(--primary);
        }

        .forgot-password a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .forgot-password a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .btn {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(211, 47, 47, 0.3);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(211, 47, 47, 0.4);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 1.8rem 0;
            color: var(--light-text);
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background-color: var(--border);
        }

        .divider::before {
            margin-right: 1rem;
        }

        .divider::after {
            margin-left: 1rem;
        }

        .social-login {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 1.8rem;
        }

        .social-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--secondary);
            color: var(--text);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-btn:hover {
            background-color: #e9ecef;
            transform: translateY(-3px);
        }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.95rem;
        }

        .register-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .register-link a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        @media (max-width: 992px) {
            .container {
                flex-direction: column;
            }

            .hero-section {
                padding: 2rem;
                align-items: center;
                text-align: center;
            }

            .form-section {
                width: 100%;
                padding: 2rem;
            }

            .hero-content {
                max-width: 100%;
            }
        }

        @media (max-width: 576px) {
            .hero-section h1 {
                font-size: 2rem;
            }

            .stats {
                flex-direction: column;
                gap: 1rem;
            }
        }

        .error-message {
            color: var(--error);
            background-color: rgba(220, 53, 69, 0.1);
            padding: 0.8rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            border-left: 3px solid var(--error);
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <div class="container">
        <div class="hero-section">
            <div class="hero-content">
                <h1>Votre don fait la différence</h1>
                <p>Connectez-vous à votre espace donneur pour suivre vos dons et recevoir des alertes lorsque votre sang est necessité.</p>
            </div>
        </div>
        <div class="form-section">
            <div class="logo"><img src="logo1.PNG" width="300" height="80" alt="">
            </div>
        <h1 style="color: #cc0000;">Connexion</h1>

            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="login.php" id="loginForm">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?? ''; ?>">

                <div class="form-group">
                    <label for="email">Adresse Email</label>
                    <input type="email" id="email" name="email" placeholder="votre@email.com"
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="options">

                    <div class="forgot-password">
                        <a href="forgot_password.php">Mot de passe oublié ?</a>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>

                <div class="register-link">
                    Nouveau donneur ? <a href="inscription.php">Créer un compte</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>