<?php
session_start();
header('Content-Type: application/json');

try {
    $pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupérer l'ID du centre depuis la session
    $centreId = $_SESSION['ID_CENTREh'] ?? null;

    // Condition si Super Admin ou non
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

    if ($centreId) {
        $stmt->bindValue(':centre', $centreId, PDO::PARAM_INT);
    }

    $stmt->execute();
    $engagements = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $result = [];
    foreach ($engagements as $eng) {
        $initiales = strtoupper(substr($eng['prenom_donneur'],0,1).substr($eng['nom_donneur'],0,1));
        $result[] = [
            'id_engagement' => $eng['id_engagement'],
            'id_donneur' => $eng['id_donneur'],
            'prenom' => $eng['prenom_donneur'],
            'nom' => $eng['nom_donneur'],
            'initiales' => $initiales,
            'groupe' => $eng['groupe_sanguin'],
            'date' => $eng['date_engagement']
        ];
    }

    echo json_encode($result);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
