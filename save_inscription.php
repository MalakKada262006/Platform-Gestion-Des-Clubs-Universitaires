<?php
header("Content-Type: application/json");
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Méthode non autorisée."]);
    exit;
}

$nom    = trim($_POST["nom"] ?? "");
$prenom = trim($_POST["prenom"] ?? "");
$numero = trim($_POST["numero"] ?? "");
$cnie   = trim($_POST["cnie"] ?? "");
$club   = trim($_POST["club_desire"] ?? "");
$email  = trim($_POST["email"] ?? "");

if (!$nom || !$prenom || !$numero || !$cnie || !$club || !$email) {
    echo json_encode(["success" => false, "message" => "Tous les champs sont obligatoires."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Email invalide."]);
    exit;
}

$check = $pdo->prepare("SELECT id FROM inscriptions WHERE cnie = ? AND club_desire = ?");
$check->execute([$cnie, $club]);
if ($check->fetch()) {
    echo json_encode(["success" => false, "message" => "Vous êtes déjà inscrit(e) à ce club."]);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO inscriptions (nom, prenom, numero, cnie, club_desire, email)
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->execute([$nom, $prenom, $numero, $cnie, $club, $email]);

echo json_encode(["success" => true, "message" => "Demande enregistrée avec succès !"]);
?>
