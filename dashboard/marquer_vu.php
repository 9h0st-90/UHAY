<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_POST['id_engagement'])) {
    echo json_encode(['success' => false, 'message' => 'ID manquant']);
    exit;
}

$id_engagement = (int)$_POST['id_engagement'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=bd_don;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Supprimer l'engagement
    $stmt = $pdo->prepare("DELETE FROM engagement WHERE id_engagement = ?");
    $stmt->execute([$id_engagement]);

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
