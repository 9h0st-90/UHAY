<?php
// check_alertes.php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "
        SELECT 
            a.id_alerte,
            a.vue,
            e.DATE AS date_urgence,
            g.LIBELLE AS groupe,
            c.NOM_CENTRE
        FROM alertes a
        JOIN urgence e ON a.id_urgence = e.ID_URGENCE
        JOIN grp_sanguin g ON e.ID_GRP_SANGUIN = g.ID_GRP_SANGUIN
        JOIN centre_hospitaliere c ON e.ID_CENTRE = c.ID_CENTRE
        WHERE a.id_utilisateur = :uid AND a.vue = 0
        ORDER BY a.id_alerte DESC
        LIMIT 50
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':uid' => $_SESSION['user_id']]);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Prépare un message propre côté API (pratique pour l'affichage direct)
    $data = array_map(function($r) {
        return [
            'id_alerte' => (int)$r['id_alerte'],
            'message'   => "Demande de sang {$r['groupe']} à {$r['NOM_CENTRE']}",
            'date'      => $r['date_urgence'],
            'groupe'    => $r['groupe'],
            'centre'    => $r['NOM_CENTRE'],
            'vue'       => (int)$r['vue']
        ];
    }, $rows);

    echo json_encode($data);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}
