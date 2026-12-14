<?php
// ============================================
// check_statut.php
// Vérifie le statut d'une inscription
// ============================================

header("Content-Type: application/json");
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "message" => "Méthode non autorisée."]);
    exit;
}

$cnie  = trim($_POST["cnie"] ?? "");
$email = trim($_POST["email"] ?? "");

if (!$cnie || !$email) {
    echo json_encode(["success" => false, "message" => "Veuillez entrer votre CNIE et email."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Email invalide."]);
    exit;
}

// Rechercher toutes les inscriptions correspondantes
$stmt = $pdo->prepare("
    SELECT nom, prenom, club_desire, statut, created_at
    FROM inscriptions
    WHERE cnie = ? AND email = ?
    ORDER BY created_at DESC
");
$stmt->execute([$cnie, $email]);
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($inscriptions) === 0) {
    echo json_encode(["success" => false, "message" => "Aucune inscription trouvée avec ces informations."]);
    exit;
}

echo json_encode(["success" => true, "inscriptions" => $inscriptions]);
?>
