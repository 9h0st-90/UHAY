<?php
session_start();

$events = false; // Valeur par défaut

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("
            SELECT 
                e.date,
                e.id_urgence,
                u.nom_centre,
                u.adrss_centre,
                u.tel_centre,
                u.latitude,
                u.longitude,
                p.libelle
            FROM urgence e
            JOIN centre_hospitaliere u ON e.id_centre = u.id_centre
            JOIN grp_sanguin p ON e.id_grp_sanguin = p.id_grp_sanguin
            WHERE e.ID_URGENCE = ?
        ");

        $stmt->execute([$id]);
        $events = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("<div class='error'>Erreur de base de données : " . $e->getMessage() . "</div>");
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urgence Sang O+ | LifeSaver</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Style minimal pour la page urgence seule */
        :root {
            --primary-red: #FF3B30;
            --dark-red: #CC0000;
            --white: #FFFFFF;
            --light-gray: #F5F5F5;
            --dark-gray: #333333;
        }

       
        /* ===== VOTRE CODE EXISTANT ===== */

        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            color: #333;
            line-height: 1.6;
            padding-top: 70px;
            /* Compensation pour la navbar fixe */
        }

        .emergency-header {
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            color: white;
            padding: 2rem 1rem;
            text-align: center;
            margin-top: -70px;
            /* Compensation navbar */
        }

        .urgency-badge {
            background: var(--white);
            color: var(--primary-red);
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 2rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .blood-type {
            font-size: 3rem;
            font-weight: bold;
            margin: 0.5rem 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .emergency-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }

        .map-container {
            background: var(--light-gray);
            border-radius: 10px;
            padding: 1rem;
            height: 300px;
        }

        .progress-bar {
            background: #eee;
            height: 8px;
            border-radius: 4px;
            margin: 1.5rem 0;
        }

        .progress-fill {
            background: var(--primary-red);
            height: 100%;
            border-radius: 4px;
            width: 85%;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 2rem;
            border-radius: 2rem;
            font-weight: bold;
            text-decoration: none;
            margin-right: 1rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--primary-red);
            color: white;
        }

        .btn-primary:hover {
            background: var(--dark-red);
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 2px solid var(--primary-red);
            color: var(--primary-red);
        }

        footer {
            background-color: var(--dark-gray);
            color: var(--white);
            padding: 50px 20px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .emergency-grid {
                grid-template-columns: 1fr;
            }

            .nav-menu {
                gap: 15px;
                font-size: 0.9rem;
            }

            body {
                padding-top: 60px;
            }

            .emergency-header {
                margin-top: -60px;
            }
        }

        .user-dropdown {
            position: relative;
            display: inline-block;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            color: #c10a0a;
            border: none;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background: white;
            min-width: 180px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            z-index: 1;
        }

        .dropdown-content a {
            color: #333;
            padding: 12px 16px;
            display: block;
            text-decoration: none;
        }

        .dropdown-content a:hover {
            background: #f5f5f5;
            color: #FF3B30;
        }

        .user-dropdown:hover .dropdown-content {
            display: block;
            animation: fadeIn 0.3s;
        }
    </style>

</head>

<body>
    <!-- NAVBAR AVEC MENU UTILISATEUR -->
    <?php require 'nav.php'; ?>



    <!-- En-tête d'urgence -->
    <header class="emergency-header"> <br> <br><?php if ($events): ?>
            <h1>Besoin immédiat de sang <span class="blood-type"><?= htmlspecialchars($events['libelle']) ?></span></h1>
            <p><?= htmlspecialchars($events['nom_centre']) ?> – <?= htmlspecialchars($events['adrss_centre']) ?></p>
        <?php else: ?>
            <h2 style="color: red;">Aucune urgence trouvée pour cet identifiant.</h2>
        <?php endif; ?>

    </header>

    <!-- Contenu principal -->
    <main class="container">
        <div class="emergency-grid">
            <!-- Carte -->
            <section class="map-container">
                <h2><i class="fas fa-map-marker-alt"></i> Localisation</h2>
                <p><?= $events['nom_centre'] ?> <?= $events['adrss_centre'] ?></p>
                <!-- Intégration Google Maps simplifiée -->
                <div style="margin-top:1rem;background:#ddd;height:200px;display:flex;align-items:center;justify-content:center;border-radius:8px;">
<iframe 
    width="100%" 
    height="300" 
    style="border:0; border-radius:8px;" 
    allowfullscreen 
    loading="lazy"
    src="https://www.openstreetmap.org/export/embed.html?bbox=<?= $events['longitude']-0.005 ?>,<?= $events['latitude']-0.005 ?>,<?= $events['longitude']+0.005 ?>,<?= $events['latitude']+0.005 ?>&layer=mapnik&marker=<?= $events['latitude'] ?>,<?= $events['longitude'] ?>">
</iframe>

                </div>
            </section>

            <!-- Détails -->
            <section>
                <h2><i class="fas fa-info-circle"></i> Détails de l'urgence</h2>
                <ul style="margin:1rem 0 2rem 1.5rem;">
                    <li style="margin-bottom:0.5rem;">Type sanguin : <strong><?= htmlspecialchars($events['libelle']) ?></strong></li>
                    <li style="margin-bottom:0.5rem;">Necessaire avant le: <strong><?= date('d/m/Y', strtotime($events['date'])) ?></strong></li>
                    <li style="margin-bottom:0.5rem;">Lieu : <strong><?= $events['nom_centre'] ?> <?= $events['adrss_centre'] ?> </strong></li>
                </ul>

                <div class="progress-bar">
                    <div class="progress-fill"></div>
                </div>
                <p>:</p>
                <?php
                // Stocker l'id de l'urgence en session pour l'utiliser dans le lien
                if (isset($events['id_urgence'])) {
                    $_SESSION['id_urgence'] = $events['id_urgence'];
                }
                ?>

                <a href="verif_engagement.php?id=<?= htmlspecialchars($events['id_urgence']) ?>" class="btn btn-primary">
                    <i class="fas fa-tint"></i> Je peux donner
                </a>
        </div>
        </section>
        </div>

        <!-- Témoignage -->
        <section style="margin-top:3rem;background:var(--light-gray);padding:1.5rem;border-radius:10px; text-align:center;">
            <blockquote style="font-style:italic;">
                "Grâce à vos dons, la semaine dernière nous avons pu sauver un enfant de 5 ans. Chaque don compte."
            </blockquote>
        </section>
    </main>
     <?php
    require 'footer.php';
    ?>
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