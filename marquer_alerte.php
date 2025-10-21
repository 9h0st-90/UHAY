<?php
// marquer_alerte.php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'msg' => 'Not logged']);
    exit;
}

$id = isset($_POST['id_alerte']) ? (int)$_POST['id_alerte'] : 0;
if ($id <= 0) {
    echo json_encode(['success' => false, 'msg' => 'Bad id']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("UPDATE alertes SET vue = 1 WHERE id_alerte = :id AND id_utilisateur = :uid");
    $ok = $stmt->execute([':id' => $id, ':uid' => $_SESSION['user_id']]);

    echo json_encode(['success' => $ok ? true : false]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false]);
}
