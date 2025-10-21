<?php
// Connexion PDO
$pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$success = "";
$error = "";

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // Gestion du centre
    $id_centre = null;
    if ($role !== 'superadmin') {
        $id_centre = $_POST['id_centre'] ?? null;
        if (!$id_centre) {
            $error = "Veuillez sélectionner un centre.";
        }
    }

    if (!$error) {
        try {
            $pdo->beginTransaction();

            // Insertion dans la table utilisateurs
            $stmt1 = $pdo->prepare("INSERT INTO utilisateurs (prenom, nom, email, password) VALUES (?, ?, ?, ?)");
            $stmt1->execute([$prenom, $nom, $email, $password]);
            $id_utilisateur = $pdo->lastInsertId();

            // Génération du username
            $username = strtolower($prenom . '.' . $nom);
            $username = preg_replace('/[^a-z0-9._]/', '', $username);

            // Insertion dans la table users
            $stmt2 = $pdo->prepare("INSERT INTO users (username, password, role, ID_CENTREh) VALUES (?, ?, ?, ?)");
            $stmt2->execute([$username, $password, $role, $id_centre]);

            // Si rôle = préleveur, on ajoute dans la table medecin
            if ($role === 'préleveur') {
                $stmt3 = $pdo->prepare("INSERT INTO medecin (id_utilisateur, ID_CENTRE) VALUES (?, ?)");
                $stmt3->execute([$id_utilisateur, $id_centre]);
            }

            $pdo->commit();
            $success = "✅ Utilisateur créé avec succès.";
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "❌ Erreur : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un utilisateur</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; display: flex; justify-content: center; padding: 50px; }
        .card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 0 15px rgba(0,0,0,0.1); width: 400px; }
        .card h2 { text-align: center; margin-bottom: 20px; }
        .form-control { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 10px; }
        button { background: #e60000; color: white; border: none; padding: 12px 20px; width: 100%; border-radius: 30px; cursor: pointer; font-weight: bold; font-size: 16px; }
        button:hover { background: #cc0000; }
        .message { margin-top: 15px; padding: 12px; border-radius: 10px; text-align: center; }
        .success { background: #e6ffed; color: #2e7d32; border: 1px solid #b2dfdb; }
        .error { background: #ffe6e6; color: #c62828; border: 1px solid #ffcdd2; }
    </style>
</head>
<body>
<div class="card">
    <h2>Créer un utilisateur</h2>

    <?php if ($success): ?>
        <div class="message success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="message error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-control">
            <label>Prénom :</label>
            <input type="text" name="prenom" required>
        </div>
        <div class="form-control">
            <label>Nom :</label>
            <input type="text" name="nom" required>
        </div>
        <div class="form-control">
            <label>Email :</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-control">
            <label>Mot de passe :</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-control">
            <label>Rôle :</label>
            <select name="role" required id="roleSelect">
                <option value="superadmin">Super-admin</option>
                <option value="admin">Admin</option>
                <option value="préleveur">Préleveur</option>
            </select>
        </div>
        <div class="form-control" id="centreField">
            <label>Centre hospitalier :</label>
            <select name="id_centre">
                <option value="">Choisir un centre</option>
                <?php
                $centres = $pdo->query("SELECT ID_CENTRE, NOM_CENTRE FROM centre_hospitaliere")->fetchAll();
                foreach ($centres as $centre) {
                    echo "<option value='{$centre['ID_CENTRE']}'>{$centre['NOM_CENTRE']}</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit">Créer</button>
    </form>
</div>

<script>
const roleSelect = document.getElementById('roleSelect');
const centreField = document.getElementById('centreField');

function toggleCentre() {
    if (roleSelect.value === 'superadmin') {
        centreField.style.display = 'none';
    } else {
        centreField.style.display = 'block';
    }
}

// Initialisation
toggleCentre();
roleSelect.addEventListener('change', toggleCentre);
</script>
</body>
</html>
