<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");

// Statistiques
$nbDonneurs = $pdo->query("SELECT COUNT(*) FROM donneur")->fetchColumn();
$nbDons = $pdo->query("SELECT COUNT(*) FROM don")->fetchColumn();
$nbUrgences = $pdo->query("SELECT COUNT(*) FROM urgence")->fetchColumn();
$nbMedecins = $pdo->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();

// Dernières urgences
$urgences = $pdo->query("
    SELECT e.id_urgence, e.date, u.nom_centre, g.libelle 
    FROM urgence e 
    JOIN centre_hospitaliere u ON e.id_centre = u.id_centre
    JOIN grp_sanguin g ON e.id_grp_sanguin = g.id_grp_sanguin 
    ORDER BY e.id_urgence DESC 
    LIMIT 6
")->fetchAll(PDO::FETCH_ASSOC);

// Derniers donneurs
$donneurs = $pdo->query("
    SELECT d.ID_DONNEUR, u.prenom, u.nom, g.LIBELLE 
    FROM donneur d
    JOIN utilisateurs u ON d.id_utilisateur = u.id
    JOIN grp_sanguin g ON d.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
    ORDER BY u.date_inscription DESC 
    LIMIT 4
")->fetchAll(PDO::FETCH_ASSOC);

// Suppression urgence
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $id = $_POST['supprimer'];
    $stmt = $pdo->prepare("DELETE FROM urgence WHERE id_urgence = ?");
    $stmt->execute([$id]);
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - LifeSaver Admin</title>
    <style>
        :root {
            --primary-red: #FF3B30;
            --dark-red: #CC0000;
            --bg-dark: #1A1A1A;
            --card-dark: #2C2C2C;
            --text-light: #F5F5F5;
            --gray-muted: #888888;
            --white: #FFFFFF;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: var(--card-dark);
            padding: 20px;
            text-align: center;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 40px 20px;
        }

        .card {
            background: var(--card-dark);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        }

        .card h3 {
            color: var(--primary-red);
            margin-bottom: 15px;
        }

        .stats-grid,
        .table-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }

        .stat-box {
            background: var(--dark-red);
            color: white;
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            font-size: 1.5rem;
        }

        .stat-box span {
            display: block;
            font-size: 0.9rem;
            margin-top: 10px;
            color: rgba(255, 255, 255, 0.9);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: var(--text-light);
        }

        th,
        td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--gray-muted);
            text-align: left;
        }

        th {
            color: var(--primary-red);
        }

        form {
            display: inline;
        }

        button {
            padding: 6px 12px;
            background: var(--primary-red);
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: var(--dark-red);
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .action-buttons a {
            padding: 10px 15px;
            background: var(--primary-red);
            color: white;
            border-radius: 8px;
            text-decoration: none;
        }

        .action-buttons a:hover {
            background: var(--dark-red);
        }
    </style>
</head>

<body>
    <header>
        <h1>Tableau de bord LifeSaver - Administrateur</h1>
    </header>

    <div class="container">

        <div class="card">
            <h3>Statistiques</h3>
            <div class="stats-grid">
                <div class="stat-box"><?= $nbDonneurs ?><span>Donneurs</span></div>
                <div class="stat-box"><?= $nbDons ?><span>Dons enregistrés</span></div>
                <div class="stat-box"><?= $nbUrgences ?><span>Urgences en cours</span></div>
                <div class="stat-box"><?= $nbMedecins ?><span>Utilisateurs inscrits</span></div>
            </div>
        </div>

        <div class="card">
            <h3>Dernières urgences</h3>
            <table>
                <thead>
                    <tr>
                        <th>Groupe</th>
                        <th>Centre</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($urgences as $urgence): ?>
                        <tr>
                            <td><?= htmlspecialchars($urgence['libelle']) ?></td>
                            <td><?= htmlspecialchars($urgence['nom_centre']) ?></td>
                            <td><?= htmlspecialchars($urgence['date']) ?></td>
                            <td>
                                <form method="POST">
                                    <input type="hidden" name="supprimer" value="<?= $urgence['id_urgence'] ?>">
                                    <button type="submit">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3>Derniers donneurs inscrits
                <button><a href="liste_donneurs.php" style=" font-weight:bold; float: right; font-size: 0.9rem;">Voir tous les donneurs</a></button>
            </h3>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Groupe Sanguin</th>
                        <th>ID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($donneurs as $d): ?>
                        <tr>
                            <td><?= htmlspecialchars($d['prenom'] . ' ' . $d['nom']) ?></td>
                            <td><?= htmlspecialchars($d['LIBELLE']) ?></td>
                            <td><?= htmlspecialchars($d['ID_DONNEUR']) ?></td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3>Actions rapides</h3>
            <div class="action-buttons">
                <a href="ajouter_urgence.php">+ Ajouter une urgence</a>
                <a href="ajouter_centre.php">+ Ajouter un centre</a>
                <a href="ajouter_utilisateur.php">+ Ajouter un utilisateur</a>
                <a href="liste_centres.php" class="btn-outline">📋 Voir tous les centres</a>
                <a href="liste_utilisateurs.php" class="btn-outline">📋 Voir tous les utilisateurs</a>
            </div>
        </div>
    </div>
</body>

</html>