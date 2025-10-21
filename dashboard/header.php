<?php
include_once 'session.php';
if (! isset($_SESSION["role"])) {
    header("location:index.php");
}

// Récupérer l'ID du centre depuis la session, sinon null (Super Admin)
$centreId = $_SESSION['ID_CENTREh'] ?? null;

// Récupérer le rôle depuis la session, sinon "superadmin"
$role = $_SESSION['role'] ?? 'superadmin';

// Connexion à la BDD
$pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Nom du centre ou Super Admin
if ($centreId) {
    $stmt = $pdo->prepare("SELECT NOM_CENTRE FROM centre_hospitaliere WHERE ID_CENTRE = ?");
    $stmt->execute([$centreId]);
    $nomCentre = $stmt->fetchColumn();
} else {
    $nomCentre = "Super Admin";
}

// Récupérer engagements non vus pour ce centre ou tous si Super Admin
$centreCondition = $centreId ? "AND ur.ID_CENTRE = :centre" : "";
$stmt = $pdo->prepare("
    SELECT e.id_engagement, e.id_donneur, e.date_engagement,
           u.nom AS nom_donneur, u.prenom AS prenom_donneur,
           g.LIBELLE AS groupe_sanguin
    FROM engagement e
    JOIN donneur d ON e.id_donneur = d.ID_DONNEUR
    JOIN utilisateurs u ON d.id_utilisateur = u.id
    JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
    JOIN urgence ur ON e.id_urgence = ur.ID_URGENCE
    WHERE e.vu = 0 $centreCondition
    ORDER BY e.date_engagement DESC
");
if ($centreId) $stmt->bindValue(':centre', $centreId, PDO::PARAM_INT);
$stmt->execute();
$engagements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <div class="main-wrapper">

        <div class="header-outer">
            <div class="header">
                <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fas fa-bars" aria-hidden="true"></i></a>
                <a id="toggle_btn" class="float-left" href="javascript:void(0);">
                </a>


                <ul class="nav user-menu float-right">
                    <li class="nav-item dropdown d-none d-sm-block">
                        <a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
                            <img src="assets/img/sidebar/icon-22.png" alt="">
                        </a>
                        <div class="dropdown-menu notifications">
                            <div class="topnav-dropdown-header">
                                <span>Notifications</span>
                            </div>
                            <div class="drop-scroll">
                                <ul class="notification-list" id="notificationList">
                                    <!-- Notifications ajoutées par JS -->
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li class="nav-item dropdown has-arrow">
                        <a href="#" class="nav-link user-link" data-toggle="dropdown">
                            <span class="status online"></span>
                            <span><strong><?= htmlspecialchars($nomCentre) ?></strong></span>
                        </a>
                        <div class="dropdown-menu">
                            <?php if ($role !== "préleveur"): ?>
                                <a class="dropdown-item" href="profil_centre.php">Profile</a>
                            <?php endif ?>
                            <a class="dropdown-item" href="deconnexion.php">Déconnexion</a>
                        </div>
                    </li>
                </ul>

            </div>
        </div>


        
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <div class="header-left">
                <a href="Dashboard.php" class="logo">
                    <img src="assets/img/lolo.PNG" width="240" height="60" alt="">
                </a>
            </div>
            <ul class="sidebar-ul">
                <li class="active">
                    <a href="Dashboard.php" img src="assets/img/sidebar/icon-1.png" alt="icon">
                        <span><strong><?= htmlspecialchars($nomCentre) ?></strong></span>
                    </a>
                </li>
                <li class="submenu">
                    <a href="#"><img src="assets/img/sidebar/icon-2.png" alt="icon"> <span> Donneurs</span> <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled" style="display: none;">
                        <li><a href="les_donneurs.php"><span>Les donneurs</span></a></li>
                        <li><a href="ajouter_donneur.php"><span>Ajouter un donneur</span></a></li>
                    </ul>
                </li>

                <?php if ($role !== "préleveur" && $role !== "admin"): ?>
                    <li class="submenu">
                        <a href="#"><img src="assets/img/sidebar/icon-3.png" alt="icon"> <span> Utilisateurs</span> <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled" style="display: none;">
                            <li><a href="les_utilisateurs.php"><span>Les Utilisateurs</span></a></li>
                            <li><a href="ajouter_utilisateurs.php"><span>Ajouter Utilisateur</span></a></li>
                        </ul>
                    </li>
                <?php endif ?>

                <?php if ($role !== "préleveur"): ?>
                    <li class="submenu">
                        <a href="#"><img src="assets/img/sidebar/icon-10.png" alt="icon"> <span> Préleveurs</span> <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled" style="display: none;">
                            <li><a href="les_preleveurs.php"><span>Les préleveurs</span></a></li>
                            <li><a href="ajouter_preleveur.php"><span>Ajouter Préleveur</span></a></li>
                        </ul>
                    </li>
                <?php endif ?>
                <li class="submenu">
                    <a href="#"><img src="assets/img/sidebar/icon-8.png" alt="icon"> <span> Urgence</span> <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled" style="display: none;">
                        <li><a href="les_urgences.php"><span>Toutes les Urgences</span></a></li>
                        <li><a href="ajouter_urgence.php"><span>Ajouter Urgence</span></a></li>
                    </ul>
                </li>

                <li class="submenu">
                    <a href="#"><img src="assets/img/sidebar/icon-19.png" alt="icon"> <span> Enregistrer don</span> <span class="menu-arrow"></span></a>
                    <ul class="list-unstyled" style="display: none;">
                        <li><a href="don_enregistrer.php"><span>Les dons enregistrés</span></a></li>
                        <li><a href="Enregistrer_don.php"><span>Enregistrer un don</span></a></li>
                    </ul>
                </li>

                <?php if ($role !== "préleveur" && $role !== "admin"): ?>
                    <li class="submenu">
                        <a href="#"><img src="assets/img/sidebar/icon-1.png" alt="icon"> <span> Centre</span> <span class="menu-arrow"></span></a>
                        <ul class="list-unstyled" style="display: none;">
                            <li><a href="les_centre.php"><span>Centres hospitaliers</span></a></li>
                            <li><a href="ajouter_centre.php"><span>Ajouter centre</span></a></li>
                        </ul>
                    </li>
                <?php endif ?>
            </ul>
        </div>
    </div>
</div>

<script>
    function jouerSonNotification() {
        const audio = new Audio("assets/sounds/notification.mp3");
        audio.play();
    }

    function ajouterNotification(prenom, nom, initiales, groupe, date, id_donneur, id_engagement) {
        const ul = document.getElementById("notificationList");
        const li = document.createElement("li");
        li.className = "notification-message";
        li.id = "notif-" + id_engagement;

        li.innerHTML = `
        <a href="profile.php?id=${id_donneur}">
            <div class="media">
                <span class="avatar">${initiales}</span>
                <div class="media-body">
                    <p class="noti-details">
                        <span class="noti-title">${prenom} ${nom}</span> est prêt à donner.
                        <br><small>Groupe: ${groupe}, ${date}</small>
                    </p>
                </div>
            </div>
        </a>
        <button class="btn-vu" onclick="marquerVu(${id_engagement})">Vu</button>
    `;

        ul.prepend(li);
        jouerSonNotification();
    }

    function marquerVu(id_engagement) {
        fetch("marquer_vu.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "id_engagement=" + id_engagement
            })
            .then(resp => resp.json())
            .then(res => {
                if (res.success) {
                    const li = document.getElementById("notif-" + id_engagement);
                    if (li) li.remove();
                }
            });
    }

    // Notifications existantes
    <?php foreach ($engagements as $eng):
        $initiales = strtoupper(substr($eng['prenom_donneur'], 0, 1) . substr($eng['nom_donneur'], 0, 1));
        $prenom = htmlspecialchars($eng['prenom_donneur']);
        $nom = htmlspecialchars($eng['nom_donneur']);
        $date = date("Y-m-d H:i:s", strtotime($eng['date_engagement']));
        $groupe = htmlspecialchars($eng['groupe_sanguin']);
        $id_donneur = $eng['id_donneur'];
        $id_engagement = $eng['id_engagement'];
    ?>
        ajouterNotification("<?= $prenom ?>", "<?= $nom ?>", "<?= $initiales ?>", "<?= $groupe ?>", "<?= $date ?>", <?= $id_donneur ?>, <?= $id_engagement ?>);
    <?php endforeach; ?>

    setInterval(() => {
        fetch("check_engagements.php")
            .then(r => r.json())
            .then(data => {
                data.forEach(e => {
                    if (!document.getElementById("notif-" + e.id_engagement)) {
                        ajouterNotification(e.prenom, e.nom, e.initiales, e.groupe, e.date, e.id_donneur, e.id_engagement);
                    }
                });
            });
    }, 5000);
</script>
<br> <br>
</body>

</html>