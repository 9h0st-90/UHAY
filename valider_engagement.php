<?php
session_start();
if (!isset($_SESSION['id_donneur'])) die(json_encode(["success"=>false,"msg"=>"Non connecté"]));
if (!isset($_POST['id_urgence'])) die(json_encode(["success"=>false,"msg"=>"Aucune urgence"]));

$pdo = new PDO(
    'mysql:host=localhost;dbname=bd_don;charset=utf8',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]
);


$id_donneur = intval($_SESSION['id_donneur']);
$id_urgence = intval($_POST['id_urgence']);

// Vérifie doublon
$stmt = $pdo->prepare("SELECT * FROM engagement WHERE id_donneur=? AND id_urgence=?");
$stmt->execute([$id_donneur, $id_urgence]);
if ($stmt->rowCount() > 0) {
    echo json_encode(["success"=>false, "msg"=>"Déjà engagé"]);
    exit;
}

// Insère engagement
$stmt = $pdo->prepare("INSERT INTO engagement (id_donneur,id_urgence,date_engagement,vu) VALUES (?,?,NOW(),0)");
$stmt->execute([$id_donneur,$id_urgence]);
$id_engagement = $pdo->lastInsertId();

// Récupère info donneur
$stmt = $pdo->prepare("SELECT NOM,PRENOM,grp_sanguin FROM donneur WHERE id_donneur=?");
$stmt->execute([$id_donneur]);
$donneur = $stmt->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    "success"=>true,
    "id_engagement"=>$id_engagement,
    "id_donneur"=>$id_donneur,
    "nom"=>$donneur['NOM'].' '.$donneur['PRENOM'],
    "initiales"=>strtoupper(substr($donneur['NOM'],0,1).substr($donneur['PRENOM'],0,1)),
    "groupe"=>$donneur['grp_sanguin'],
    "date"=>date("Y-m-d H:i:s")
]);
