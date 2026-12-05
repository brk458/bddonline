<?php
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=tp2;charset=utf8mb4",
        "root",
        "",                       // WAMP : mot de passe vide par défaut
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>