<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['hasNewNotifications' => false]);
    exit;
}

$user_id = $_SESSION['user_id'];

// Vérifier les nouvelles alertes non vues - ADAPTÉ À TA STRUCTURE
$stmt = $pdo->prepare("
    SELECT COUNT(*) as count 
    FROM alertes 
    WHERE id_utilisateur = ? AND vue = 0
");
$stmt->execute([$user_id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    'hasNewNotifications' => $result['count'] > 0,
    'count' => $result['count']
]);
?>