<!DOCTYPE html>
<?php
session_start();
try {
    // Connexion à la base de données
    $pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
    // Requête avec jointure pour récupérer le nom du formateur
    $stmt = $pdo->query("
        SELECT 

            
            e.date,
            e.id_urgence,
           
            u.nom_centre,
            p.libelle
        FROM 
            urgence e
         JOIN 
            centre_hospitaliere u ON e.id_centre = u.id_centre JOIN
             grp_sanguin p ON e.id_grp_sanguin = p.id_grp_sanguin
       
    ");

    $events = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("<div class='error'>Erreur de base de données : " . $e->getMessage() . "</div>");
}


?>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UHAY</title>
    <style>
        /* AJOUTS UNIQUEMENT POUR LA NAVBAR */
       
        /* VOTRE CODE CSS ORIGINAL (INCHANGÉ) */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Montserrat', sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.6;
            padding-top: 0;
            /* Aucun décalage */
        }

        :root {
            --primary-red: #FF3B30;
            --dark-red: #CC0000;
            --white: #FFFFFF;
            --light-gray: #F5F5F5;
            --dark-gray: #333333;
        }

        header {
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 80vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: var(--white);
            padding: 0 20px;
            margin-top: 0;
            /* Aucun décalage */
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 800px;
        }

        .cta-buttons {
            display: flex;
            gap: 20px;
        }

        .btn {
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary-red);
            color: var(--white);
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--white);
            border: 2px solid var(--white);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .features {
            padding: 80px 20px;
            text-align: center;
        }

        .features h2 {
            font-size: 2rem;
            margin-bottom: 50px;
            color: var(--dark-red);
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-card {
            background: var(--white);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary-red);
            margin-bottom: 20px;
        }

        .feature-card h3 {
            margin-bottom: 15px;
            color: var(--dark-gray);
        }

        .emergencies {
            padding: 80px 20px;
            background-color: var(--white);
        }

        .emergencies h2 {
            text-align: center;
            font-size: 2rem;
            margin-bottom: 50px;
            color: var(--dark-red);
        }

        .emergency-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .emergency-card {
            background-color: var(--primary-red);
            color: var(--white);
            padding: 30px;
            border-radius: 10px;
            position: relative;
            overflow: hidden;
        }

        .blood-type {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .emergency-info {
            margin-bottom: 20px;
        }

        .emergency-btn {
            display: inline-block;
            background-color: var(--white);
            color: var(--primary-red);
            padding: 10px 20px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .emergency-btn:hover {
            background-color: var(--dark-gray);
            color: var(--white);
        }

        .testimonial {
            padding: 80px 20px;
            text-align: center;
            background-color: var(--light-gray);
        }

        .testimonial h2 {
            font-size: 2rem;
            margin-bottom: 50px;
            color: var(--dark-red);
        }

        .testimonial-content {
            max-width: 800px;
            margin: 0 auto;
            background-color: var(--white);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .testimonial-text {
            font-size: 1.2rem;
            font-style: italic;
            margin-bottom: 20px;
        }

        .testimonial-author {
            font-weight: bold;
            color: var(--primary-red);
        }

        footer {
            background-color: var(--dark-gray);
            color: var(--white);
            padding: 50px 20px;
            text-align: center;
        }

        .copyright {
            margin-top: 30px;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.7);
        }

        /* Styles pour le menu utilisateur */
        .user-dropdown {
            position: relative;
            display: inline-block;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #FF3B30;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .user-avatar:hover {
            background-color: #CC0000;
            transform: scale(1.1);
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: white;
            min-width: 160px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            z-index: 1;
            overflow: hidden;
        }

        .dropdown-content a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: background 0.3s;
        }

        .dropdown-content a:hover {
            background-color: #f5f5f5;
        }

        .dropdown-content i {
            margin-right: 8px;
            width: 20px;
            text-align: center;
        }

        .user-dropdown:hover .dropdown-content {
            display: block;
            animation: fadeIn 0.3s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2rem;
            }

            .cta-buttons {
                flex-direction: column;
                gap: 10px;
            }

            .features-grid,
            .emergency-cards {
                grid-template-columns: 1fr;
            }

            /* Adaptation responsive navbar */
            .nav-menu {
                gap: 15px;
                font-size: 0.9rem;
            }

            .nav-login {
                padding: 6px 15px;
            }
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <!-- NAVBAR AVEC MENU UTILISATEUR -->
    <?php require 'menu.php'; ?>


    <!-- VOTRE CODE EXISTANT (INCHANGÉ) -->
    <header class="hero">
        <h1>Sauvez des vies, donnez votre sang</h1>
        <p>Rejoignez notre communauté de donneurs et soyez alerté en cas d'urgence.</p>
        <div class="cta-buttons">
            <a href="devenirD.php" class="btn btn-primary">Je deviens donneur</a>

        </div>
    </header>

    <section class="emergencies">
        <h2>Urgences en cours</h2>
        <div class="emergency-cards">
            <?php foreach ($events as $event): ?>
                <div class="emergency-card">
                    <div class="blood-type"><?= $event['libelle'] ?></div>
                    <div class="emergency-info">
                        <p><strong><?= $event['nom_centre'] ?></strong></p>
                        <p>Besoin urgent avant le <?= date('d/m/Y', strtotime($event['date'])) ?></p>
                    </div>
                    <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>

                        <a href="urgence.php?id=<?= $event['id_urgence'] ?>" class="emergency-btn">Je peux aider</a>
                    <?php else: ?>
                        <a href="login.php" class="emergency-btn">Je peux aider</a>

                    <?php endif; ?>
                </div>
            <?php endforeach ?>
        </div>
    </section>
    <section class="features">
        <h2>Comment ça marche ?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-bell"></i>
                </div>
                <h3>Alertes urgentes</h3>
                <p>Recevez des notifications lorsque votre groupe sanguin est requis près de chez vous.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Localisation</h3>
                <p>Trouvez le centre de don le plus proche avec notre carte interactive.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <h3>Suivi des dons</h3>
                <p>Suivez vos prochains dons possible.</p>
            </div>
        </div>
    </section>


    <?php
    require 'footer.php';
    ?>
    <script>
        // Fermer le menu si clic à l'extérieur
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.user-dropdown')) {
                document.querySelectorAll('.dropdown-content').forEach(function(content) {
                    content.style.display = 'none';
                });
            }
        });
    </script>
    <script>
        // Script pour la navbar
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });
    </script>
</body>

</html>