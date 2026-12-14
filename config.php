<?php
$host     = "localhost";
$dbname   = "gestion_clubs";
$username = "root";     
$password = "";         

try {
   $pdo = new PDO(
    "mysql:host=127.0.0.1;port=3307;dbname=gestion_clubs;charset=utf8mb4",
    $username,
    $password,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
} catch (PDOException $e) {
    die(json_encode(["success" => false, "message" => "Connexion BD échouée : " . $e->getMessage()]));
}
?>
