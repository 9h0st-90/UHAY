<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Récupérer les donneurs pour la sélection
$donneurs = $pdo->query("SELECT d.ID_DONNEUR, u.nom, u.prenom FROM donneur d JOIN utilisateurs u ON d.id_utilisateur = u.id")->fetchAll(PDO::FETCH_ASSOC);

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_donneur = $_POST['id_donneur'];
    $date_don = $_POST['date_don'];
    $lieu = $_POST['lieu'];

    try {
        // Insertion dans la table don
        $stmt = $pdo->prepare("INSERT INTO don (ID_DONNEUR, DATE_DON, LIEU_DON) VALUES (?, ?, ?)");
        $stmt->execute([$id_donneur, $date_don, $lieu]);

        // Mise à jour de la date du dernier don
        $stmt = $pdo->prepare("UPDATE donneur SET DATE_DERNIER_DON = ? WHERE ID_DONNEUR = ?");
        $stmt->execute([$date_don, $id_donneur]);

        $message = "✅ Don enregistré avec succès.";
    } catch (PDOException $e) {
        $message = "❌ Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrement d'un Don</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            margin: 0;
            padding: 40px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 30px;
            animation: slideIn 0.5s ease-in-out;
        }
        @keyframes slideIn {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        h2 {
            margin-top: 0;
            color: #c62828;
        }
        label {
            display: block;
            margin: 15px 0 5px;
            font-weight: bold;
        }
        select, input[type="date"], input[type="text"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            margin-top: 20px;
            width: 100%;
            padding: 12px;
            background-color: #c62828;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #b71c1c;
        }
        .message {
            margin-top: 20px;
            font-weight: bold;
            color: #388e3c;
        }
        .error {
            color: #d32f2f;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Enregistrer un Don</h2>
    <?php if (isset($message)): ?>
        <div class="message <?= str_starts_with($message, '❌') ? 'error' : '' ?>"> <?= $message ?> </div>
    <?php endif; ?>
    <form method="POST">
        <label for="id_donneur">Donneur</label>
        <select name="id_donneur" required>
            <option value="">-- Sélectionner un donneur --</option>
            <?php foreach ($donneurs as $donneur): ?>
                <option value="<?= $donneur['ID_DONNEUR'] ?>">
                    <?= htmlspecialchars( $donneur['nom']. ' ' . $donneur['prenom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="date_don">Date du Don</label>
        <input type="date" name="date_don" required>

        <label for="lieu">Lieu du Don</label>
        <input type="text" name="lieu" required placeholder="Centre hospitalier, événement, etc...">

        <button type="submit">Enregistrer</button>
    </form>
</div>
</body>
</html>
