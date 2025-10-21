<?php
session_start();
// Vérification connexion
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: login.php');
    exit();
}

$_SESSION['TEL_DONNEUR'] = $donneur['TEL_DONNEUR'] ?? 'Non renseigné';

$_SESSION['notifications'] = $_SESSION['notifications'] ?? []; // Initialisation des notifications
// Connexion à la base de données
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['marquer_lue'])) {
    $idAlerte = (int)$_POST['marquer_lue'];
    $stmt = $pdo->prepare("UPDATE alertes SET vue = 1 WHERE id_alerte = ? AND id_utilisateur = ?");
    $stmt->execute([$idAlerte, $_SESSION['user_id']]);
    header("Location: profil.php"); // Recharge la page sans re-soumettre le formulaire
    exit;
}

// Récupération données utilisateur (exemple)
$user = [
    'prenom' => $_SESSION['user_prenom'] ?? 'Prénom',
    'nom' => $_SESSION['user_nom'] ?? 'Nom',
    'email' => $_SESSION['user_email'] ?? 'email@exemple.com',
    'ID_GRP_SANGUIN' => $_SESSION['ID_GRP_SANGUIN'] ?? 'Non renseigné',
    'groupe_sanguin' => $_SESSION['groupe_sanguin'] ?? 'Non renseigné',
    'DATE_DERNIER_DON' => $_SESSION['DATE_DERNIER_DON'] ?? null,
    'ADRSS_DONNEUR' => $_SESSION['ADRSS_DONNEUR'] ?? 'Non renseignée',
    'TEL_DONNEUR' => $_SESSION['TEL_DONNEUR'] ?? 'Non renseigné',
];

// Récupération des données de l'utilisateur depuis la base de données
$stmt = $pdo->prepare("SELECT d.*, g.LIBELLE AS groupe_sanguin, u.nom, u.prenom, u.email,
                      CASE 
                          WHEN d.DATE_DERNIER_DON IS NULL OR d.DATE_DERNIER_DON = '0000-00-00' 
                          THEN NULL 
                          ELSE d.DATE_DERNIER_DON 
                      END as DATE_DERNIER_DON
FROM donneur d
JOIN utilisateurs u ON d.id_utilisateur = u.id
JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
WHERE d.id_utilisateur = ?");
$stmt->execute([$_SESSION['user_id']]);
$userData = $stmt->fetch(PDO::FETCH_ASSOC);
if ($userData) {
    $user = array_merge($user, $userData);
}


$idUtilisateur = $_SESSION['user_id']; // ou la variable que tu utilises pour suivre l'utilisateur
$stmt = $pdo->prepare("
    SELECT e.id_urgence, e.date, c.nom_centre, g.libelle
    FROM donneur d
    JOIN urgence e ON e.ID_GRP_SANGUIN = d.ID_GRP_SANGUIN
    JOIN centre_hospitaliere c ON c.ID_CENTRE = e.ID_CENTRE
    JOIN grp_sanguin g ON g.ID_GRP_SANGUIN = e.ID_GRP_SANGUIN
    WHERE d.id_utilisateur = ?
    ORDER BY e.date DESC
");
$stmt->execute([$idUtilisateur]);
$alertes = $stmt->fetchAll();
$stmt = $pdo->prepare("
    SELECT a.id_alerte, e.date, g.libelle, c.nom_centre 
    FROM alertes a 
    JOIN urgence e ON a.id_urgence = e.ID_URGENCE 
    JOIN grp_sanguin g ON e.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
    JOIN centre_hospitaliere c ON e.ID_CENTRE = c.ID_CENTRE 
    WHERE a.id_utilisateur = ? AND a.vue = 0
    ORDER BY e.date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$mesAlertes = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil | LifeSaver</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* === NAVBAR === */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 15px 0;
            background-color: #c10a0a;
            z-index: 1000;
            transition: all 0.3s;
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
            gap: 25px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            position: relative;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: white;
            bottom: -5px;
            left: 0;
            transition: width 0.3s;
        }

        .nav-menu a:hover::after {
            width: 100%;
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

        :root {
            --primary-red: #FF3B30;
            --dark-red: #CC0000;
            --light-gray: #f5f5f5;
        }

        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
        }

        .container {
            max-width: 1200px;
            margin: 80px auto 40px;
            padding: 20px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-red), var(--dark-red));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
            margin-right: 30px;
        }

        .profile-info h1 {
            margin: 0;
            color: #333;
        }

        .profile-info p {
            color: #666;
            margin: 5px 0;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .profile-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .profile-card h2 {
            color: var(--primary-red);
            margin-top: 0;
            border-bottom: 2px solid var(--light-gray);
            padding-bottom: 10px;
        }

        .info-group {
            margin-bottom: 15px;
        }

        .info-label {
            font-weight: 500;
            color: #555;
            display: block;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 16px;
            padding: 8px 0;
        }

        .btn-edit {
            background: var(--primary-red);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-edit:hover {
            background: var(--dark-red);
        }

        .donation-history {
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .profile-avatar {
                margin-right: 0;
                margin-bottom: 20px;
            }
        }

        /* === NAVBAR === */
        nav {
            position: fixed;
            top: 0;
            width: 100%;
            padding: 15px 0;
            background-color: rgba(255, 59, 48, 0.9);
            z-index: 1000;
            transition: all 0.3s;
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
            gap: 25px;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            position: relative;
        }

        .nav-menu a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: white;
            bottom: -5px;
            left: 0;
            transition: width 0.3s;
        }

        .nav-menu a:hover::after {
            width: 100%;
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
            color: #FF3B30;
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

        /* === PROFIL === */
        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding-top: 70px;
            background: #f9f9f9;
        }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            margin-bottom: 40px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #FF3B30, #CC0000);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
            margin-right: 30px;
        }

        .profile-info h1 {
            margin: 0;
            color: #333;
        }

        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }


        .info-group {
            margin-bottom: 20px;
        }

        .info-label {
            color: #666;
            font-weight: 500;
        }

        .btn-edit {
            background: #FF3B30;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }

            .profile-header {
                flex-direction: column;
                text-align: center;
            }

            .profile-avatar {
                margin-right: 0;
                margin-bottom: 20px;
            }
        }
    </style>
    <style>
        .notif-item {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .notif-badge {
            min-width: 36px;
            min-height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dc3545;
            color: #fff;
            font-weight: 700;
        }

        .notif-body {
            flex: 1;
        }

        .notif-title {
            margin: 0;
            font-weight: 600;
        }

        .notif-meta {
            color: #777;
            font-size: 12px;
            margin-top: 3px;
        }

        .notif-actions {
            display: flex;
            gap: 8px;
        }

        .btn-vu {
            border: 0;
            border-radius: 8px;
            padding: 6px 10px;
            cursor: pointer;
            background: #198754;
            color: #fff;
        }

        .btn-vu:hover {
            filter: brightness(0.95);
        }
    </style>

    <!-- Dans le <head> de votre page -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>

<body>
    <?php
    require 'nav.php';
    ?>
    <div class="container">
        <!-- En-tête du profil -->
        <div class="profile-header">
            <div class="profile-avatar">
                <?= strtoupper(substr($user['prenom'], 0, 1) . substr($user['nom'], 0, 1)) ?>
            </div>
            <div class="profile-info">
                <h1><?= htmlspecialchars($user['prenom'] . ' ' . $user['nom']) ?></h1>
                <p>Membre depuis <?= date('Y') ?></p>
            </div>
        </div>

        <!-- Grille d'informations -->
        <div class="profile-grid">
            <!-- Section Informations personnelles -->
            <div class="profile-card">
                <h2><i class="fas fa-user-circle"></i> Informations</h2>

                <div class="info-group">
                    <span class="info-label">Email</span>
                    <div class="info-value"><?= htmlspecialchars($user['email']) ?></div>
                </div>

                <div class="info-group">
                    <span class="info-label">Groupe sanguin</span>
                    <div class="info-value"><?= htmlspecialchars($user['groupe_sanguin'] ?? 'Non renseigné') ?></div>
                </div>

                <div class="info-group">
                    <span class="info-label">Ville</span>
                    <div class="info-value"><?= htmlspecialchars($user['ADRSS_DONNEUR']) ?></div>
                </div>
                <div class="info-group">
                    <span class="info-label">Téléphone</span>
                    <div class="info-value"><?= htmlspecialchars($user['TEL_DONNEUR'] ?? 'Non renseigné') ?></div>
                </div>



                <button class="btn-edit">
                    <?php if (!empty($user['ID_GRP_SANGUIN']) && $user['ID_GRP_SANGUIN'] !== 'Non renseigné'): ?>
                        <a href="modifier_profil.php" class="btn-edit"><i class="fas fa-edit"></i> Modifier mes informations</a>
                    <?php endif; ?>
                </button>
                <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal">
                    <i class="fas fa-trash-alt"></i> Supprimer mon compte
                </button>
            </div>

            <!-- Section Dons -->
            <div class="profile-card">
                <h2><i class="fas fa-tint"></i> Dons de sang</h2>

                <div class="info-group">
                    <span class="info-label">Dernier don</span>
                    <div class="info-value">
                        <?php
                        // Vérifier si la date est valide et différente de 'Jamais'
                        if (
                            !empty($user['DATE_DERNIER_DON']) &&
                            $user['DATE_DERNIER_DON'] !== 'Jamais' &&
                            $user['DATE_DERNIER_DON'] !== '0000-00-00' &&
                            strtotime($user['DATE_DERNIER_DON']) !== false
                        ) :
                        ?>
                            <?= date('d/m/Y', strtotime($user['DATE_DERNIER_DON'])) ?>
                        <?php else: ?>
                            Jamais
                        <?php endif; ?>
                    </div>
                </div>

                <div class="info-group">
                    <span class="info-label">Prochain don possible</span>
                    <div class="info-value">
                        <?php
                        // Vérification plus robuste pour la date du dernier don
                        if (
                            !empty($user['DATE_DERNIER_DON']) &&
                            $user['DATE_DERNIER_DON'] !== 'Jamais' &&
                            $user['DATE_DERNIER_DON'] !== '0000-00-00' &&
                            strtotime($user['DATE_DERNIER_DON']) !== false
                        ) :

                            $dernierDonTimestamp = strtotime($user['DATE_DERNIER_DON']);
                            $prochainDonTimestamp = strtotime('+8 weeks', $dernierDonTimestamp);
                        ?>
                            <?= date('d/m/Y', $prochainDonTimestamp) ?>
                            <small>(8 semaines après le dernier don)</small>
                        <?php else: ?>
                            Non défini (Première fois)
                        <?php endif; ?>
                    </div>
                </div>
            </div>



        </div>
    </div>

    <?php if (count($mesAlertes) > 0): ?>
        <section class="alertes">

            <!-- Notifications en temps réel -->
            <div class="profile-card" style="border-left:5px solid #dc3545;">
                <h2 style="margin-top:0;">🔔 Notifications</h2>
                <div id="notif-container">
                </div>
            </div>
            <!-- Son de notification -->
            <audio id="notifSound" src="dashboard\assets\sounds/notif.mp3" preload="auto"></audio>
        </section>
    <?php endif ?>
    </div><!-- Modal suppression -->
    <div id="deleteModal" class="modal fade" role="dialog" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content modal-md">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation de suppression</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="supprimer_profil.php"> <!-- Notez le nom du fichier -->
                    <div class="modal-body">
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger"><?= $_SESSION['error'] ?></div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>
                        <p>Voulez-vous vraiment supprimer définitivement votre compte ?</p>
                        <input type="hidden" name="user_id" value="<?= $_SESSION['user_id'] ?>">
                        <div class="form-group">
                            <label for="password">Confirmez par votre mot de passe :</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="m-t-20 text-right">
                            <button type="button" class="btn btn-white" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Son de notification -->

    <script>
        let lastAlertIds = []; // Pour suivre les alertes déjà affichées

        function playNotificationSound() {
            const audio = document.getElementById('notifSound');
            if (audio) {
                audio.currentTime = 0; // Repartir du début si déjà en cours
                audio.play().catch(() => {});
            }
        }

        function addNotification(alerte) {
            const container = document.getElementById('notif-container');

            // Créer l'élément notification
            const initials = alerte.groupe?.replace('+', '＋').replace('-', '－') || 'GS';
            const item = document.createElement('div');
            item.className = 'notif-item';
            item.id = 'notif-' + alerte.id_alerte;
            item.innerHTML = `
      <div class="notif-badge">${initials}</div>
      <div class="notif-body">
        <p class="notif-title">${alerte.message}</p>
        <div class="notif-meta">Le ${alerte.date} • ${alerte.centre}</div>
        <div class="notif-actions">
          <button class="btn-vu" onclick="markRead(${alerte.id_alerte})">Vu</button>
        </div>
      </div>
    `;

            container.prepend(item);
            playNotificationSound();
        }

        async function loadAlertes() {
            try {
                const resp = await fetch('check_alertes.php', {
                    cache: 'no-store'
                });
                const data = await resp.json();

                if (!Array.isArray(data)) return;

                // Détecter les nouvelles alertes
                data.forEach(alerte => {
                    if (!lastAlertIds.includes(alerte.id_alerte)) {
                        addNotification(alerte);
                    }
                });

                // Mettre à jour la liste des IDs déjà affichés
                lastAlertIds = data.map(a => a.id_alerte);

                // Affichage par défaut si aucune notification
                const container = document.getElementById('notif-container');
                if (data.length === 0) {
                    container.innerHTML = '<p class="text-muted">Aucune notification pour l\'instant.</p>';
                }

            } catch (e) {
                console.error(e);
            }
        }

        async function markRead(id) {
            try {
                const formData = new FormData();
                formData.append('id_alerte', id);

                const resp = await fetch('marquer_alerte.php', {
                    method: 'POST',
                    body: formData
                });
                const res = await resp.json();
                if (res.success) {
                    const el = document.getElementById('notif-' + id);
                    el && el.remove();
                    lastAlertIds = lastAlertIds.filter(x => x !== id);

                    if (document.querySelectorAll('.notif-item').length === 0) {
                        document.getElementById('notif-container').innerHTML = '<p class="text-muted">Aucune notification pour l\'instant.</p>';
                    }
                }
            } catch (e) {
                console.error(e);
            }
        }

        // Premier chargement
        loadAlertes();
        // Vérifier toutes les 5 secondes
        setInterval(loadAlertes, 5000);
    </script>


</body>

</html>