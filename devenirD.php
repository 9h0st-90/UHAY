<?php
session_start();
$redirect = $_GET['redirect'] ?? '';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$stmt = $pdo->query("SELECT * FROM grp_sanguin");
$grp = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Devenir donneur</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;

      background: url('https://pngtree.com/free-backgrounds-photos/blood-donation') no-repeat center center fixed;
      background-size: cover;            margin: 0;
            padding-top: 80px;
        }

        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 20px 0;
            background-color: #CC0000;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-logo {
            color: white;
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            gap: 30px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            position: relative;
            padding-bottom: 5px;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: white;
            bottom: 0;
            left: 0;
            transition: width 0.3s ease;
        }

        .nav-menu a:hover::after {
            width: 100%;
        }

        .nav-login {
            background-color: white;
            color: #c10a0a;
            padding: 8px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: 500;
        }

        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            max-width: 700px;
            margin: 2rem auto;
        }

        h1 {
            color: #c10a0a;
            text-align: center;
            margin-bottom: 1rem;
        }

        .intro {
            text-align: center;
            margin-bottom: 2rem;
        }

        .intro h2 {
            color: #c10a0a;
            margin-bottom: 0.5rem;
        }

        .intro p {
            font-size: 1.1rem;
            color: #555;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #333;
        }

        label i {
            margin-right: 8px;
            color: #c10a0a;
        }

        input,
        select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
        }

        button {
            background-color: #c10a0a;
            color: white;
            border: none;
            padding: 1rem;
            width: 100%;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
            font-weight: 600;
            transition: background 0.3s;
        }

        button:hover {
            background-color: #a00808;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
            max-width: 600px;
            margin: 1rem auto;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .testimonial,
        .statistic {
            text-align: center;
            margin-top: 2rem;
            color: #444;
        }

        .testimonial p {
            font-style: italic;
            color: #666;
        }

        @media (max-width: 768px) {
            .nav-menu {
                gap: 15px;
                font-size: 0.9rem;
            }

            .nav-login {
                padding: 6px 15px;
            }
        }
    </style>
</head>

<body>
    <?php require 'nav.php'; ?>

    <div class="form-container">
        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($_SESSION['error_message']); ?>
                <?php unset($_SESSION['error_message']); ?>
            </div>
        <?php endif; ?>

        <h1>Devenir donneur</h1>

        <div class="intro">
            <p>En devenant donneur, vous offrez bien plus qu’un simple geste : vous donnez une chance, un espoir, une vie. Rejoignez une communauté de héros silencieux qui font la différence chaque jour.</p>
        </div>

        <form action="traitement_donneur.php" method="POST">
            <div class="form-group">
                <label for="telephone"><i class="fas fa-phone-alt"></i> Téléphone</label>
                <input type="tel" id="telephone" name="telephone" required>
            </div>

            <div class="form-group">
                <label for="adresse"><i class="fas fa-map-marker-alt"></i> Adresse</label>
                <input type="text" id="adresse" name="adresse" required>
            </div>

            <div class="form-group">
                <label for="date_naissance"><i class="fas fa-calendar-alt"></i> Date de naissance</label>
                <input type="date" id="date_naissance" name="date_naissance" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-venus-mars"></i> Sexe</label>
                <select name="sexe" required>
                    <option value="homme">Homme</option>
                    <option value="femme">Femme</option>
                </select>
            </div>

            <div class="form-group">
                <label for="groupe_sanguin"><i class="fas fa-tint"></i> Groupe sanguin</label>
                <select id="groupe_sanguin" name="groupe_sanguin" required>
                    <option value="">Sélectionnez...</option>
                    <?php foreach ($grp as $grps): ?>
                        <option value="<?= $grps['ID_GRP_SANGUIN'] ?>"><?= $grps['LIBELLE'] ?></option>
                    <?php endforeach ?>
                </select>
            </div>

            <button type="submit"><i class="fas fa-heartbeat"></i> Je veux sauver des vies</button>
        </form>

        <div class="statistic">
            <p><strong>Chaque jour, des centaines de vies sont sauvées grâce aux dons de sang.</strong></p>
            <p>Et si la prochaine vie sauvée était celle d’un proche ?</p>
        </div>
    </div>
    <?php
    require 'footer.php';
    ?>
</body>

</html>
