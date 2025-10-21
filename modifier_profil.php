<!DOCTYPE html>
<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$id_utilisateur = $_SESSION['user_id'] ?? null;

if (!$id_utilisateur) {
    die("Utilisateur non connecté");
}

// 1️⃣ Charger les infos à partir de la BDD
$stmt = $pdo->prepare("
    SELECT d.ID_GRP_SANGUIN, d.TEL_DONNEUR, d.ADRSS_DONNEUR, u.email
    FROM donneur d
    JOIN utilisateurs u ON u.id = d.id_utilisateur
    WHERE d.id_utilisateur = ?
");
$stmt->execute([$id_utilisateur]);
$donneur = $stmt->fetch(PDO::FETCH_ASSOC);

if ($donneur) {
    // Mettre à jour la session avec les infos BDD
    $_SESSION['groupe_sanguin'] = $donneur['ID_GRP_SANGUIN'];
    $_SESSION['TEL_DONNEUR'] = $donneur['TEL_DONNEUR'];
    $_SESSION['ADRSS_DONNEUR'] = $donneur['ADRSS_DONNEUR'];
    $_SESSION['user_email'] = $donneur['email'];
}

// 2️⃣ Traitement si formulaire soumis
if (isset($_POST['modifier'])) {
    $groupe_sanguin = $_POST['groupe_sanguin'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $adresse = $_POST['adresse'];

    $stmt = $pdo->prepare("UPDATE donneur 
        SET ID_GRP_SANGUIN = ?, TEL_DONNEUR = ?, ADRSS_DONNEUR = ?
        WHERE id_utilisateur = ?");
    $stmt->execute([$groupe_sanguin, $telephone, $adresse, $id_utilisateur]);

    $stmt = $pdo->prepare("UPDATE utilisateurs SET email = ? WHERE id = ?");
    $stmt->execute([$email, $id_utilisateur]);

    // Mise à jour session
    $_SESSION['groupe_sanguin'] = $groupe_sanguin;
    $_SESSION['TEL_DONNEUR'] = $telephone;
    $_SESSION['ADRSS_DONNEUR'] = $adresse;
    $_SESSION['user_email'] = $email;

    header("Location: profil.php?modification=success");
    exit;
}
?>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Profil</title>
    <style>
        :root {
            --primary-color: #e53935;
            --primary-dark: #b71c1c;
            --secondary-color: #fafafa;
            --text-color: #333;
            --border-radius: 8px;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #ffefef, #ffe5e5);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 2rem;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            animation: fadeIn 0.5s ease-in-out;
        }

        h1 {
            text-align: center;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.4rem;
            color: var(--text-color);
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            font-size: 1rem;
            background: #fff;
            transition: 0.3s;
        }

        input:focus, select:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 5px rgba(229, 57, 53, 0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            background: var(--primary-color);
            color: white;
            font-size: 1.1rem;
            border: none;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: var(--primary-dark);
        }

        .back-link {
            text-align: center;
            margin-top: 1rem;
        }

        .back-link a {
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 600;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Modifier mon profil</h1>
    <form method="post" action="">
        <div class="form-group">
            <label for="groupe_sanguin">Groupe sanguin :</label>
            <select name="groupe_sanguin" required>
                <option value="1" <?= ($_SESSION['groupe_sanguin'] ?? '') == 1 ? 'selected' : '' ?>>O+</option>
                <option value="2" <?= ($_SESSION['groupe_sanguin'] ?? '') == 2 ? 'selected' : '' ?>>O-</option>
                <option value="3" <?= ($_SESSION['groupe_sanguin'] ?? '') == 3 ? 'selected' : '' ?>>A+</option>
                <option value="4" <?= ($_SESSION['groupe_sanguin'] ?? '') == 4 ? 'selected' : '' ?>>A-</option>
                <option value="5" <?= ($_SESSION['groupe_sanguin'] ?? '') == 5 ? 'selected' : '' ?>>B+</option>
                <option value="6" <?= ($_SESSION['groupe_sanguin'] ?? '') == 6 ? 'selected' : '' ?>>B-</option>
                <option value="7" <?= ($_SESSION['groupe_sanguin'] ?? '') == 7 ? 'selected' : '' ?>>AB+</option>
                <option value="8" <?= ($_SESSION['groupe_sanguin'] ?? '') == 8 ? 'selected' : '' ?>>AB-</option>
            </select>
        </div>

        <div class="form-group">
            <label for="telephone">Téléphone :</label>
            <input type="text" name="telephone" value="<?= htmlspecialchars($_SESSION['TEL_DONNEUR'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['user_email'] ?? '') ?>" required>
        </div>

        <div class="form-group">
            <label for="adresse">Adresse :</label>
            <input type="text" name="adresse" value="<?= htmlspecialchars($_SESSION['ADRSS_DONNEUR'] ?? '') ?>" required>
        </div>

        <button type="submit" name="modifier">Modifier</button>
    </form>
    <div class="back-link">
        <a href="profil.php">← Retour au profil</a>
    </div>
</div>
</body>
</html>
