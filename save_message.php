<?php
header("Content-Type: application/json");
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Méthode non autorisée."]);
    exit;
}

$nom_complet   = trim($_POST["nom_complet"] ?? "");
$email         = trim($_POST["email"] ?? "");
$club_concerne = trim($_POST["club_concerne"] ?? "");
$sujet         = trim($_POST["sujet"] ?? "");
$message       = trim($_POST["message"] ?? "");

if (!$nom_complet || !$email || !$club_concerne || !$sujet || !$message) {
    echo json_encode(["success" => false, "message" => "Tous les champs sont obligatoires."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Email invalide."]);
    exit;
}

$stmt = $pdo->prepare("
    INSERT INTO messages (nom_complet, email, club_concerne, sujet, message)
    VALUES (?, ?, ?, ?, ?)
");
$stmt->execute([$nom_complet, $email, $club_concerne, $sujet, $message]);

echo json_encode(["success" => true, "message" => "Message envoyé avec succès !"]);
?>
